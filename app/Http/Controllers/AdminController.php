<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderIssue;
use App\Models\User;
use App\Notifications\OrderIssueResolved;
use App\Support\LaundryCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $todayDate = today()->toDateString();

        $statusRow = Order::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status IN ('Dijemput', 'Menunggu', 'Pending', 'Diproses') THEN 1 ELSE 0 END) as dijemput,
            SUM(CASE WHEN status = 'Diantar' THEN 1 ELSE 0 END) as diantar,
            SUM(CASE WHEN status IN ('Selesai', 'Diambil') THEN 1 ELSE 0 END) as selesai,
            SUM(CASE WHEN status = 'Ada Masalah' THEN 1 ELSE 0 END) as ada_masalah,
            COALESCE(SUM(weight), 0) as total_weight
        ")->first();

        $overdueCount = Order::whereIn('status', ['Dijemput', 'Menunggu', 'Pending', 'Diproses'])
            ->whereNotNull('expected_delivery_at')
            ->whereDate('expected_delivery_at', '<', $todayDate)
            ->count();

        $dueTodayCount = Order::whereIn('status', ['Dijemput', 'Menunggu', 'Pending', 'Diproses'])
            ->whereDate('expected_delivery_at', $todayDate)
            ->count();

        $openIssuesCount = OrderIssue::where('status', '!=', 'Terselesaikan')->count();

        $totalCount = (int) ($statusRow->total ?? 0);
        $totalWeight = round((float) ($statusRow->total_weight ?? 0), 2);

        $stats = [
            'total' => $totalCount,
            'dijemput' => (int) ($statusRow->dijemput ?? 0),
            'diantar' => (int) ($statusRow->diantar ?? 0),
            'selesai' => (int) ($statusRow->selesai ?? 0),
            'ada_masalah' => (int) ($statusRow->ada_masalah ?? 0),
            'overdue' => $overdueCount,
            'due_today' => $dueTodayCount,
            'open_issues' => $openIssuesCount,
        ];

        $todayStart = now()->startOfDay();
        $yesterdayStart = now()->subDay()->startOfDay();

        $ordersToday = Order::where('created_at', '>=', $todayStart)->count();
        $ordersYesterday = Order::whereBetween('created_at', [$yesterdayStart, $todayStart->copy()->subSecond()])->count();

        $laundryManagement = [
            'orders_today' => $ordersToday,
            'orders_yesterday' => $ordersYesterday,
            'trend' => $ordersToday - $ordersYesterday,
            'total_weight' => $totalWeight,
            'avg_weight' => $totalCount > 0 ? round($totalWeight / $totalCount, 2) : 0,
        ];

        // Orders per Dormitory
        $ordersByDorm = Order::selectRaw('dormitory, COUNT(*) as total')
            ->groupBy('dormitory')
            ->orderByDesc('total')
            ->pluck('total', 'dormitory')
            ->toArray();

        // 7-day trend
        $trendLabels = [];
        $trendCounts = [];
        $trendWeights = [];
        $recentOrders = Order::where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get(['created_at', 'weight']);

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $key = $day->format('Y-m-d');
            $dayOrders = $recentOrders->filter(fn ($o) => $o->created_at->format('Y-m-d') === $key);
            $trendLabels[] = $day->format('d M');
            $trendCounts[] = $dayOrders->count();
            $trendWeights[] = round((float) $dayOrders->sum('weight'), 2);
        }

        // 16 Clothing Categories
        $clothingStats = LaundryCatalog::analyzeClothingCollection(
            Order::select(['id', 'clothing_items', 'clothing_list'])->cursor()
        );

        // Filtered Orders Table
        $filteredQuery = $this->applyFilters(Order::query(), $request);
        $orders = $filteredQuery->with(['user', 'openIssues'])->latest()->paginate(15)->withQueryString();

        // Complaints / Issues Center with smart swap candidates
        $issues = OrderIssue::with(['order.user', 'reporter', 'resolver'])
            ->orderByRaw("CASE status WHEN 'Terbuka' THEN 0 WHEN 'Ditangani' THEN 1 ELSE 2 END")
            ->latest()
            ->get();

        $swapCandidatesByIssue = [];
        foreach ($issues as $issue) {
            if (in_array($issue->issue_type, ['pakaian_tertukar', 'pakaian_kurang'], true) && $issue->order) {
                $affectedKeys = is_array($issue->affected_items) ? array_keys($issue->affected_items) : [];
                $swapCandidatesByIssue[$issue->id] = $issue->order->potentialSwapMatches($affectedKeys, 4);
            }
        }

        // Users for Role Management
        $users = User::withCount('orders')
            ->orderByDesc('is_admin')
            ->orderBy('name')
            ->get();

        $dormitories = LaundryCatalog::dormitoryNames();
        $statuses = LaundryCatalog::statusKeys();

        return view('admin.dashboard', compact(
            'orders',
            'stats',
            'ordersByDorm',
            'clothingStats',
            'laundryManagement',
            'trendLabels',
            'trendCounts',
            'trendWeights',
            'issues',
            'swapCandidatesByIssue',
            'users',
            'dormitories',
            'statuses'
        ));
    }

    /**
     * Resolve or update a student-reported issue and notify the student.
     */
    public function updateIssue(Request $request, OrderIssue $issue)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(LaundryCatalog::issueStatusKeys())],
            'admin_resolution' => ['required', 'string', 'min:3', 'max:1000'],
            'order_status' => ['nullable', 'string', Rule::in(LaundryCatalog::statusKeys())],
        ]);

        $issue->update([
            'status' => $validated['status'],
            'admin_resolution' => $validated['admin_resolution'],
            'resolved_by' => $request->user()->id,
            'resolved_at' => $validated['status'] === 'Terselesaikan' ? now() : $issue->resolved_at,
        ]);

        $order = $issue->order()->with('user')->first();
        if ($order) {
            $nextOrderStatus = $validated['order_status'] ?? ($validated['status'] === 'Terselesaikan' ? 'Diantar' : null);
            if ($nextOrderStatus) {
                $order->transitionStatus(
                    $nextOrderStatus,
                    $request->user(),
                    "Tindak lanjut laporan ({$issue->status}): {$validated['admin_resolution']}",
                    false
                );
            }
        }

        if ($issue->reporter) {
            $issue->reporter->notify(new OrderIssueResolved($issue->fresh()->load('order')));
        }

        return redirect()
            ->route('admin.dashboard', ['tab' => 'issues'])
            ->with('success', "Laporan #{$issue->id} berhasil diperbarui menjadi '{$issue->status}' dan mahasiswa telah diberi notifikasi.");
    }

    public function export(Request $request)
    {
        $orders = $this->applyFilters(Order::query(), $request)
            ->with('user')
            ->latest()
            ->get();

        $filename = 'laundry_del_orders_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $sanitizeCsv = static function ($value): string {
            $str = (string) $value;
            if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                return "'" . $str;
            }
            return $str;
        };

        $callback = function () use ($orders, $sanitizeCsv) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Kode Order',
                'Nama Pelanggan',
                'NIM',
                'Email',
                'Asrama',
                'Kamar',
                'Daftar Pakaian',
                'Total Item',
                'Berat (Kg)',
                'Status',
                'Target Antar (H+1)',
                'Terlambat?',
                'Catatan',
                'Tanggal Drop',
            ]);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $sanitizeCsv($order->tracking_code ?? "#{$order->id}"),
                    $sanitizeCsv($order->customer_name),
                    $sanitizeCsv($order->user->nim ?? '-'),
                    $sanitizeCsv($order->user->email ?? '-'),
                    $sanitizeCsv($order->dormitory),
                    $sanitizeCsv($order->room_number ?? '-'),
                    $sanitizeCsv(str_replace(["\r", "\n"], ' | ', $order->clothing_list)),
                    $order->totalItemsCount(),
                    $order->weight,
                    $order->normalizedStatus(),
                    $order->expected_delivery_at?->format('Y-m-d') ?? '-',
                    $order->isOverdue() ? 'YA (TERLAMBAT)' : 'Tidak',
                    $sanitizeCsv($order->notes ?? '-'),
                    $order->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function toggleAdmin(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('admin.dashboard', ['tab' => 'users'])
                ->with('error', 'Anda tidak dapat mengubah peran admin akun Anda sendiri.');
        }

        $user->update(['is_admin' => !$user->isAdmin()]);

        $roleLabel = $user->isAdmin() ? 'Admin' : 'Mahasiswa';

        return redirect()->route('admin.dashboard', ['tab' => 'users'])
            ->with('success', "Peran {$user->name} berhasil diubah menjadi {$roleLabel}.");
    }

    private function applyFilters(Builder $query, Request $request): Builder
    {
        $search = trim((string) $request->input('search', ''));
        $statusFilter = trim((string) $request->input('status', ''));
        $dormFilter = trim((string) $request->input('dormitory', ''));
        $deliveryFilter = trim((string) $request->input('delivery', ''));
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $todayDate = today()->toDateString();

        $query->when($search !== '', function (Builder $q) use ($search) {
            $q->where(function (Builder $sub) use ($search) {
                $sub->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('dormitory', 'like', "%{$search}%")
                    ->orWhere('tracking_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function (Builder $u) use ($search) {
                        $u->where('nim', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        });

        $query->when($statusFilter !== '' && $statusFilter !== 'Semua', function (Builder $q) use ($statusFilter) {
            if ($statusFilter === 'Dijemput') {
                $q->whereIn('status', ['Dijemput', 'Menunggu', 'Pending', 'Diproses']);
            } elseif ($statusFilter === 'Selesai') {
                $q->whereIn('status', ['Selesai', 'Diambil']);
            } else {
                $q->where('status', $statusFilter);
            }
        });

        $query->when($deliveryFilter === 'overdue', function (Builder $q) use ($todayDate) {
            $q->whereIn('status', ['Dijemput', 'Menunggu', 'Pending', 'Diproses'])
              ->whereNotNull('expected_delivery_at')
              ->whereDate('expected_delivery_at', '<', $todayDate);
        });

        $query->when($deliveryFilter === 'due_today', function (Builder $q) use ($todayDate) {
            $q->whereIn('status', ['Dijemput', 'Menunggu', 'Pending', 'Diproses'])
              ->whereDate('expected_delivery_at', $todayDate);
        });

        $query->when($dormFilter !== '', fn (Builder $q) => $q->where('dormitory', $dormFilter));
        $query->when($dateFrom, fn (Builder $q) => $q->whereDate('created_at', '>=', $dateFrom));
        $query->when($dateTo, fn (Builder $q) => $q->whereDate('created_at', '<=', $dateTo));

        return $query;
    }
}
