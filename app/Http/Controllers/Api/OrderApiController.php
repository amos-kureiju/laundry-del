<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\LaundryCatalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Order::with(['user:id,name,email,nim', 'issues', 'statusHistories']);

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('dormitory', 'like', "%{$search}%")
                    ->orWhere('tracking_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $perPage = min(max((int) $request->get('per_page', 10), 1), 50);
        $orders = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar pesanan berhasil diambil.',
            'data' => $orders,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'dormitory' => ['required', 'string', Rule::in(LaundryCatalog::dormitoryNames())],
            'room_number' => ['nullable', 'string', 'max:20'],
            'clothing_items' => ['nullable', 'array'],
            'clothing_items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
            'clothing_list' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:500'],
            'weight' => ['required', 'numeric', 'min:0.1', 'max:' . LaundryCatalog::MAX_WEIGHT_KG],
        ]);

        $items = LaundryCatalog::sanitizeClothingItems($validated['clothing_items'] ?? null);
        $customText = trim((string) ($validated['clothing_list'] ?? ''));

        if (empty($items) && $customText === '') {
            return response()->json([
                'success' => false,
                'message' => 'Pilih minimal 1 item pakaian atau isi clothing_list.',
            ], 422);
        }

        $order = Order::create([
            'user_id' => $user->id,
            'customer_name' => $validated['customer_name'],
            'dormitory' => $validated['dormitory'],
            'room_number' => $validated['room_number'] ?? $user->room_number,
            'clothing_items' => !empty($items) ? $items : null,
            'clothing_list' => !empty($items) ? LaundryCatalog::formatClothingList($items, $customText) : $customText,
            'notes' => $validated['notes'] ?? null,
            'weight' => $validated['weight'],
            'status' => 'Dijemput',
            'expected_delivery_at' => now()->addDay()->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat.',
            'data' => $order->load('statusHistories'),
        ], 201);
    }

    public function show(Request $request, Order $order)
    {
        if (!$request->user()->can('view', $order)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan.',
            'data' => $order->load(['user:id,name,email,nim', 'issues', 'statusHistories']),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $user = $request->user();

        if (!$user->can('update', $order)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak diizinkan mengubah pesanan ini.',
            ], 403);
        }

        $rules = [
            'customer_name' => ['sometimes', 'string', 'max:255'],
            'dormitory' => ['sometimes', 'string', Rule::in(LaundryCatalog::dormitoryNames())],
            'room_number' => ['sometimes', 'nullable', 'string', 'max:20'],
            'clothing_items' => ['sometimes', 'nullable', 'array'],
            'clothing_items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
            'clothing_list' => ['sometimes', 'string', 'max:2000'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:500'],
            'weight' => ['sometimes', 'numeric', 'min:0.1', 'max:' . LaundryCatalog::MAX_WEIGHT_KG],
        ];

        if ($user->isAdmin()) {
            $rules['status'] = ['sometimes', 'string', Rule::in(LaundryCatalog::statusKeys())];
            $rules['status_note'] = ['sometimes', 'nullable', 'string', 'max:255'];
        }

        $validated = $request->validate($rules);

        if (array_key_exists('clothing_items', $validated)) {
            $items = LaundryCatalog::sanitizeClothingItems($validated['clothing_items']);
            $validated['clothing_items'] = !empty($items) ? $items : null;
            if (!empty($items)) {
                $validated['clothing_list'] = LaundryCatalog::formatClothingList($items, $validated['clothing_list'] ?? null);
            }
        }

        $newStatus = $validated['status'] ?? null;
        $statusNote = $validated['status_note'] ?? null;
        unset($validated['status'], $validated['status_note']);

        if (!empty($validated)) {
            $order->update($validated);
        }

        if ($user->isAdmin() && $newStatus) {
            $order->transitionStatus($newStatus, $user, $statusNote);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil diupdate.',
            'data' => $order->fresh()->load('statusHistories'),
        ]);
    }

    public function destroy(Request $request, Order $order)
    {
        if (!$request->user()->can('delete', $order)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak diizinkan menghapus pesanan ini.',
            ], 403);
        }

        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dihapus.',
        ]);
    }
}
