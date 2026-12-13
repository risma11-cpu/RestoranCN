<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $paid = fn ($orders) => $orders->whereIn('status', Order::PAID);

        $customers = User::where('role', 'customer')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->withCount(['orders as paid_orders' => $paid])
            ->withSum(['orders as paid_subtotal' => $paid], 'subtotal')
            ->withSum(['orders as paid_discount' => $paid], 'discount')
            ->latest()
            ->limit(300)
            ->get()
            ->each(function ($user) {
                $user->spent = (int) $user->paid_subtotal - (int) $user->paid_discount;
            });

        $threshold = (int) config('shop.plus_threshold');

        return view('admin.customers.index', compact('customers', 'q', 'threshold'));
    }
}