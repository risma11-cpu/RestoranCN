<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $items = Cart::items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Keranjangmu masih kosong.');
        }

        $subtotal = (int) $items->sum('subtotal');
        $percent = auth()->user()->discountPercent();
        $discount = intdiv($subtotal * $percent, 100);
        $gojekFee = (int) config('shop.gojek_fee');

        return view('checkout.create', compact('items', 'subtotal', 'percent', 'discount', 'gojekFee'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pickup_method' => ['required', 'in:pickup,gojek'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'address' => ['required_if:pickup_method,gojek', 'nullable', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'pickup_method.required' => 'Pilih cara pengambilan.',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor HP wajib diisi.',
            'address.required_if' => 'Alamat pengiriman wajib diisi untuk Gojek.',
        ]);

        $items = Cart::items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Keranjangmu masih kosong.');
        }

        $user = $request->user();
        $subtotal = (int) $items->sum('subtotal');
        $discount = intdiv($subtotal * $user->discountPercent(), 100);
        $shipping = $data['pickup_method'] === 'gojek' ? (int) config('shop.gojek_fee') : 0;
        $total = $subtotal - $discount + $shipping;

        $order = DB::transaction(function () use ($data, $items, $user, $subtotal, $discount, $shipping, $total) {
            $order = Order::create([
                'user_id' => $user->id,
                'code' => Order::generateCode(),
                'pickup_method' => $data['pickup_method'],
                'status' => 'menunggu_pembayaran',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shipping,
                'total' => $total,
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'address' => $data['pickup_method'] === 'gojek' ? $data['address'] : null,
                'note' => $data['note'] ?? null,
            ]);

            $order->items()->createMany($items->map(fn ($item) => [
                'menu_id' => $item->menu->id,
                'name' => $item->menu->name,
                'image' => $item->menu->image,
                'price' => $item->menu->price,
                'quantity' => $item->qty,
                'subtotal' => $item->subtotal,
            ])->all());

            return $order;
        });

        Cart::clear();

        return redirect()->route('orders.pay', $order)->with('status', 'Pesanan dibuat. Silakan selesaikan pembayaran.');
    }
}