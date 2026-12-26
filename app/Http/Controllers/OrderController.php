<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Models\OrderIssue;
use App\Models\User;
use App\Notifications\OrderIssueReported;
use App\Support\LaundryCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function welcome()
    {
        $orders = collect();
        $activeUserOrders = collect();

        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin()) {
                $orders = Order::with('user')->latest()->take(8)->get();
            } else {
                $activeUserOrders = $user->activeOrders()->latest()->take(4)->get();
            }
        }

        $campusStats = [
            'total_orders' => Order::count(),
            'completed_orders' => Order::whereIn('status', ['Selesai', 'Diambil'])->count(),
            'delivered_today' => Order::where('status', 'Diantar')->count(),
            'open_issues' => OrderIssue::where('status', '!=', 'Terselesaikan')->count(),
        ];

        return view('welcome', compact('orders', 'activeUserOrders', 'campusStats'));
    }

    public function index(Request $request)
    {
        if (Auth::user()?->isAdmin()) {
            return redirect()->route('admin.dashboard', $request->query());
        }

        return redirect()->route('profile');
    }

    public function create()
    {
        $user = Auth::user();
        $groupedCategories = LaundryCatalog::groupedCategories();
        $dormitories = LaundryCatalog::DORMITORIES;

        return view('orders.create', compact('user', 'groupedCategories', 'dormitories'));
    }

    public function store(StoreOrderRequest $request)
    {
        $items = LaundryCatalog::sanitizeClothingItems($request->input('clothing_items'));
        $customText = trim((string) $request->input('clothing_list'));
        $formattedList = !empty($items)
            ? LaundryCatalog::formatClothingList($items, $customText)
            : $customText;

        $order = Order::create([
            'user_id' => $request->user()->id,
            'customer_name' => $request->customer_name,
            'dormitory' => $request->dormitory,
            'room_number' => $request->room_number,
            'clothing_items' => !empty($items) ? $items : null,
            'clothing_list' => $formattedList,
            'notes' => $request->notes,
            'weight' => $request->weight,
            'status' => 'Dijemput',
            'expected_delivery_at' => now()->addDay()->toDateString(),
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->tracking_code} terdaftar! Target pengantaran kembali: " . $order->expected_delivery_at->format('d M Y') . ' (sore s/d 20:00 WIB).');
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        $order->load(['user', 'statusHistories.changedBy', 'issues.resolver']);

        return view('orders.show', compact('order'));
    }

    public function tag(Order $order)
    {
        $this->authorize('view', $order);
        $order->load('user');

        return view('orders.tag', compact('order'));
    }

    /**
     * Student confirms that all returned garments match their drop checklist.
     */
    public function confirmReceipt(Request $request, Order $order)
    {
        $this->authorize('confirm', $order);

        $order->transitionStatus(
            'Selesai',
            $request->user(),
            'Mahasiswa memeriksa isi laundry bag dan mengonfirmasi seluruh pakaian lengkap & sesuai.',
            false
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Terima kasih! Laundry telah dikonfirmasi lengkap dan selesai.');
    }

    /**
     * Student reports a discrepancy (missing, swapped, damaged, or overdue/not delivered).
     */
    public function reportIssue(Request $request, Order $order)
    {
        $this->authorize('reportIssue', $order);

        $validated = $request->validate([
            'issue_type' => ['required', 'string', Rule::in(LaundryCatalog::issueTypeKeys())],
            'affected_items' => ['nullable', 'array'],
            'affected_items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
            'description' => ['required', 'string', 'min:5', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'description.required' => 'Jelaskan detail kendala yang terjadi (misal: baju kurang, warna/ukuran tertukar, dll).',
            'description.min' => 'Deskripsi kendala minimal 5 karakter.',
        ]);

        $affected = LaundryCatalog::sanitizeClothingItems($validated['affected_items'] ?? null);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = 'issue_' . $order->id . '_' . time() . '.' . $photo->getClientOriginalExtension();
            $photoPath = $photo->storeAs('issues', $filename, 'public');
        }

        $issue = OrderIssue::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'issue_type' => $validated['issue_type'],
            'affected_items' => !empty($affected) ? $affected : null,
            'description' => $validated['description'],
            'photo_path' => $photoPath,
            'status' => 'Terbuka',
        ]);

        $issueLabel = $issue->typeMeta()['short'];
        $order->transitionStatus(
            'Ada Masalah',
            $request->user(),
            "Mahasiswa melaporkan kendala ({$issueLabel}): {$validated['description']}",
            false
        );

        // Notify all admins immediately
        $admins = User::where('is_admin', true)->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new OrderIssueReported($issue->load('order')));
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Laporan kendala berhasil dikirim ke petugas Laundry Del. Kami akan segera menindaklanjutinya.');
    }

    public function edit(Order $order)
    {
        $this->authorize('update', $order);

        $groupedCategories = LaundryCatalog::groupedCategories();
        $dormitories = LaundryCatalog::DORMITORIES;
        $existingItems = $order->structuredItems();

        return view('orders.edit', compact('order', 'groupedCategories', 'dormitories', 'existingItems'));
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $items = LaundryCatalog::sanitizeClothingItems($request->input('clothing_items'));
        $customText = trim((string) $request->input('clothing_list'));
        $formattedList = !empty($items)
            ? LaundryCatalog::formatClothingList($items, $customText)
            : $customText;

        $order->update([
            'customer_name' => $request->customer_name,
            'dormitory' => $request->dormitory,
            'room_number' => $request->room_number,
            'clothing_items' => !empty($items) ? $items : null,
            'clothing_list' => $formattedList,
            'notes' => $request->notes,
            'weight' => $request->weight,
        ]);

        if ($request->user()->isAdmin() && $request->filled('status')) {
            $order->transitionStatus(
                $request->status,
                $request->user(),
                $request->input('status_note')
            );
        }

        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', "Order {$order->tracking_code} berhasil diperbarui!");
        }

        return redirect()->route('orders.show', $order)->with('success', "Order {$order->tracking_code} berhasil diperbarui!");
    }

    public function destroy(Order $order)
    {
        $this->authorize('delete', $order);

        $code = $order->tracking_code ?: "#{$order->id}";
        $order->delete();

        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', "Order {$code} berhasil dihapus.");
        }

        return redirect()->route('profile')->with('success', "Order {$code} berhasil dihapus.");
    }

    public function profile()
    {
        $user = Auth::user();

        $allOrders = Order::withCount('openIssues')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12);

        $stats = $user->getStats();
        $dormitories = LaundryCatalog::dormitoryNames();
        $studyPrograms = LaundryCatalog::STUDY_PROGRAMS;

        return view('profile.index', compact('user', 'allOrders', 'stats', 'dormitories', 'studyPrograms'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['nullable', 'string', 'max:20', Rule::unique('users', 'nim')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'dormitory' => ['nullable', 'string', Rule::in(LaundryCatalog::dormitoryNames())],
            'room_number' => ['nullable', 'string', 'max:20'],
            'program_studi' => ['nullable', 'string', 'max:100'],
            'angkatan' => ['nullable', 'integer', 'min:2010', 'max:' . (date('Y') + 1)],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        unset($validated['profile_photo']);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $photo = $request->file('profile_photo');
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $photo->getClientOriginalExtension();
            $validated['profile_photo'] = $photo->storeAs('profiles', $filename, 'public');
        }

        $user->update($validated);

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui!');
    }

    public function bulkUpdate(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'selected_orders' => ['required', 'array', 'min:1'],
            'selected_orders.*' => ['integer', 'exists:orders,id'],
            'action' => ['required', 'string', Rule::in(array_merge(LaundryCatalog::statusKeys(), ['Hapus']))],
        ]);

        $orders = Order::with('user')->whereIn('id', $validated['selected_orders'])->get();

        if ($validated['action'] === 'Hapus') {
            $count = $orders->count();
            Order::whereIn('id', $validated['selected_orders'])->delete();
            return redirect()->route('admin.dashboard')->with('success', "{$count} order berhasil dihapus.");
        }

        $updated = 0;
        foreach ($orders as $order) {
            if ($order->transitionStatus($validated['action'], $request->user())) {
                $updated++;
            }
        }

        return redirect()->route('admin.dashboard')
            ->with('success', "{$updated} order berhasil diubah statusnya menjadi '{$validated['action']}'.");
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('updateStatus', $order);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(LaundryCatalog::statusKeys())],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $order->load('user');
        $order->transitionStatus($validated['status'], $request->user(), $validated['note'] ?? null);
        $meta = $order->statusMeta();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Status {$order->tracking_code} diubah menjadi {$order->status}.",
                'status' => $order->status,
                'badge_class' => $meta['badge'],
            ]);
        }

        return redirect()->back()->with('success', "Status {$order->tracking_code} berhasil diubah menjadi {$order->status}.");
    }

    public function markNotificationRead(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->where('id', $id)->first();
        if ($notification) {
            $notification->markAsRead();
            $url = $notification->data['url'] ?? route('profile');
            return redirect($url);
        }

        return redirect()->back();
    }

    public function markAllNotificationsRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();
        return redirect()->back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }
}
