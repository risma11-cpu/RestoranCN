<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('status');

        $orders = $request->user()->orders()
            ->with('items')
            ->when($filter === 'aktif', fn ($q) => $q->whereIn('status', Order::ACTIVE))
            ->when($filter === 'selesai', fn ($q) => $q->where('status', 'selesai'))
            ->when($filter === 'dibatalkan', fn ($q) => $q->where('status', 'dibatalkan'))
            ->latest()
            ->limit(100)
            ->get();

        return view('orders.index', compact('orders', 'filter'));
    }

    public function show(Order $order): View
    {
        $this->owned($order);
        $order->load('items');

        return view('orders.show', compact('order'));
    }

    public function receipt(Order $order): View
    {
        $this->owned($order);
        $order->load('items');

        return view('receipt', ['order' => $order, 'back' => route('orders.show', $order)]);
    }

    /** Layar "Pembayaran berhasil" (hanya untuk pesanan yang sudah dibayar). */
    public function success(Order $order): View|RedirectResponse
    {
        $this->owned($order);

        if (! $order->paid_at || $order->status === 'dibatalkan') {
            return redirect()->route('orders.show', $order);
        }

        $order->load('items');

        return view('orders.success', compact('order'));
    }

    public function payForm(Order $order): View|RedirectResponse
    {
        $this->owned($order);

        if (! $order->canPay()) {
            return redirect()->route('orders.show', $order);
        }

        return view('orders.pay', compact('order'));
    }

    /** Pembayaran simulasi: tidak ada uang sungguhan, hanya mengubah status pesanan. */
    public function pay(Request $request, Order $order): RedirectResponse
    {
        $this->owned($order);

        if (! $order->canPay()) {
            return redirect()->route('orders.show', $order);
        }

        $data = $request->validate([
            'payment_method' => ['required', 'in:qris,transfer,ewallet'],
        ], [
            'payment_method.required' => 'Pilih metode pembayaran.',
        ]);

        $order->update([
            'payment_method' => $data['payment_method'],
            'paid_at' => now(),
            'status' => 'menunggu_konfirmasi',
        ]);

        return redirect()->route('orders.success', $order);
    }

    public function cancel(Order $order): RedirectResponse
    {
        $this->owned($order);

        if (! $order->canPay()) {
            return back()->with('status', 'Pesanan yang sudah dibayar tidak bisa dibatalkan sendiri.');
        }

        $order->update(['status' => 'dibatalkan']);

        return redirect()->route('orders.show', $order)->with('status', 'Pesanan dibatalkan.');
    }

    private function owned(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 404);
    }
}