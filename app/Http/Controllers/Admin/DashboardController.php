<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::where('role', 'customer')->count(),
            'menus' => Menu::count(),
            'orders' => Order::count(),
            'revenue' => (int) Order::whereIn('status', Order::PAID)->sum('total'),
        ];

        $pending = Order::where('status', 'menunggu_konfirmasi')->count();
        $byStatus = Order::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');
        $recent = Order::with('user')->latest()->limit(6)->get();

        $top = OrderItem::selectRaw('name, sum(quantity) as qty, sum(subtotal) as revenue')
            ->whereHas('order', fn ($q) => $q->whereIn('status', Order::PAID))
            ->groupBy('name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // Pendapatan 6 bulan terakhir
        $paid = Order::whereIn('status', Order::PAID)
            ->where('created_at', '>=', now()->startOfMonth()->subMonths(5))
            ->get();

        $names = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $months = collect(range(5, 0))->map(function ($i) use ($paid, $names) {
            $date = now()->startOfMonth()->subMonths($i);

            return [
                'label' => $names[$date->month - 1],
                'total' => (int) $paid->filter(fn ($o) => $o->created_at->isSameMonth($date))->sum('total'),
            ];
        });
        $maxMonth = max(1, $months->max('total'));

        return view('admin.dashboard', compact('stats', 'pending', 'byStatus', 'recent', 'top', 'months', 'maxMonth'));
    }
}