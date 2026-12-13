<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('status');
        if (! array_key_exists((string) $filter, Order::STATUSES)) {
            $filter = null;
        }

        $q = trim((string) $request->query('q', ''));

        $orders = Order::with(['user', 'items'])
            ->when($filter, fn ($query) => $query->where('status', $filter))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('code', 'like', "%{$q}%")
                        ->orWhere('recipient_name', 'like', "%{$q}%")
                        ->orWhere('recipient_phone', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->limit(200)
            ->get();

        $counts = Order::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('admin.orders.index', compact('orders', 'filter', 'counts', 'q'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items']);

        return view('admin.orders.show', compact('order'));
    }

    public function receipt(Order $order): View
    {
        $order->load(['user', 'items']);

        return view('receipt', ['order' => $order, 'back' => route('admin.orders.show', $order)]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $allowed = $order->nextStatuses();

        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', $allowed ?: ['-'])],
            'courier_name' => ['required_if:status,dalam_pengiriman', 'nullable', 'string', 'max:100'],
            'courier_phone' => ['nullable', 'string', 'max:20'],
            'shipping_note' => ['nullable', 'string', 'max:255'],
        ], [
            'status.required' => 'Pilih status berikutnya.',
            'status.in' => 'Status itu tidak bisa dipilih dari status sekarang.',
            'courier_name.required_if' => 'Isi nama driver sebelum menandai "Dalam pengiriman".',
        ]);

        if ($order->pickup_method === 'gojek') {
            $order->fill([
                'courier_name' => $data['courier_name'] ?? $order->courier_name,
                'courier_phone' => $data['courier_phone'] ?? $order->courier_phone,
                'shipping_note' => $data['shipping_note'] ?? $order->shipping_note,
            ])->save();
        }

        $order->changeStatus($data['status']);

        return back()->with('status', 'Status diubah menjadi "' . $order->status_label . '". Pelanggan sudah diberi notifikasi.');
    }

    public function updateShipping(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->pickup_method === 'gojek', 404);

        $data = $request->validate([
            'courier_name' => ['nullable', 'string', 'max:100'],
            'courier_phone' => ['nullable', 'string', 'max:20'],
            'shipping_note' => ['nullable', 'string', 'max:255'],
        ]);

        $order->update($data);

        return back()->with('status', 'Info pengiriman disimpan.');
    }
}