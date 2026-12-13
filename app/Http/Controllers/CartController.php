<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $items = Cart::items();
        $subtotal = (int) $items->sum('subtotal');
        $percent = auth()->user()->discountPercent();
        $discount = intdiv($subtotal * $percent, 100);

        return view('cart.index', compact('items', 'subtotal', 'percent', 'discount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:' . config('shop.max_qty')],
        ]);

        $menu = Menu::where('is_available', true)->findOrFail($data['menu_id']);
        Cart::add($menu->id, $data['qty'] ?? 1);

        return back()->with('status', $menu->name . ' ditambahkan ke keranjang.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0', 'max:' . config('shop.max_qty')],
        ]);

        Cart::set($menu->id, $data['qty']);

        return back();
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        Cart::remove($menu->id);

        return back()->with('status', $menu->name . ' dihapus dari keranjang.');
    }
}