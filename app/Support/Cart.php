<?php

namespace App\Support;

use App\Models\Menu;
use Illuminate\Support\Collection;

/** Keranjang disimpan di session: [id menu => jumlah]. */
class Cart
{
    private const KEY = 'cart';

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function add(int $menuId, int $qty): void
    {
        $cart = self::raw();
        $cart[$menuId] = min((int) config('shop.max_qty'), ($cart[$menuId] ?? 0) + $qty);
        session([self::KEY => $cart]);
    }

    public static function set(int $menuId, int $qty): void
    {
        $cart = self::raw();

        if ($qty <= 0) {
            unset($cart[$menuId]);
        } else {
            $cart[$menuId] = min((int) config('shop.max_qty'), $qty);
        }

        session([self::KEY => $cart]);
    }

    public static function remove(int $menuId): void
    {
        self::set($menuId, 0);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    /** Isi keranjang: tiap item punya menu, qty, subtotal. Menu yang sudah tidak tersedia dilewati. */
    public static function items(): Collection
    {
        $cart = self::raw();

        if (! $cart) {
            return collect();
        }

        $menus = Menu::with('category')
            ->whereIn('id', array_keys($cart))
            ->where('is_available', true)
            ->get()
            ->keyBy('id');

        return collect($cart)
            ->map(function ($qty, $id) use ($menus) {
                $menu = $menus->get($id);

                return $menu
                    ? (object) ['menu' => $menu, 'qty' => (int) $qty, 'subtotal' => $menu->price * (int) $qty]
                    : null;
            })
            ->filter()
            ->values();
    }

    public static function subtotal(): int
    {
        return (int) self::items()->sum('subtotal');
    }
}