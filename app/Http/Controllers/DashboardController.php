<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $orders = $user->orders()->with('items')->latest()->get();

        $paid = $orders->whereIn('status', Order::PAID);
        $spent = (int) $paid->sum(fn ($o) => $o->subtotal - $o->discount);

        $threshold = (int) config('shop.plus_threshold');
        $percent = (int) config('shop.plus_discount_percent');
        $isPlus = $spent >= $threshold;
        $remaining = max(0, $threshold - $spent);
        $progress = (int) min(100, round($spent / $threshold * 100));

        $active = $orders->whereIn('status', Order::ACTIVE);
        $recent = $orders->take(5);

        // Belanja 6 bulan terakhir untuk grafik
        $names = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $months = collect(range(5, 0))->map(function ($i) use ($paid, $names) {
            $date = now()->startOfMonth()->subMonths($i);

            return [
                'label' => $names[$date->month - 1],
                'total' => (int) $paid
                    ->filter(fn ($o) => $o->created_at->isSameMonth($date))
                    ->sum(fn ($o) => $o->subtotal - $o->discount),
            ];
        });
        $maxMonth = max(1, $months->max('total'));

        return view('dashboard', compact(
            'user', 'orders', 'paid', 'spent', 'threshold', 'percent', 'isPlus',
            'remaining', 'progress', 'active', 'recent', 'months', 'maxMonth'
        ));
    }
}