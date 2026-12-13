@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php $rp = fn ($n) => \App\Support\Money::rp($n); @endphp

<section class="px-5 py-8 lg:px-10">
    <p class="text-xs font-bold tracking-[0.16em] text-[#a42c3c] uppercase">Admin</p>
    <h1 class="display display-soft mt-2 text-4xl leading-none lg:text-6xl">Dashboard</h1>

    @if ($pending > 0)
        <a href="{{ route('admin.orders.index', ['status' => 'menunggu_konfirmasi']) }}" class="mt-6 flex items-center justify-between gap-3 rounded-2xl bg-[#f3c2cc] px-5 py-4 font-bold text-[#3a1f17] hover:bg-[#efb3c0]">
            <span>{{ $pending }} pesanan menunggu konfirmasi kamu</span>
            <span aria-hidden="true">→</span>
        </a>
    @endif

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-[#6a4b3e]">Total pelanggan</p>
            <p class="display mt-2 text-4xl">{{ $stats['users'] }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-[#6a4b3e]">Total menu</p>
            <p class="display mt-2 text-4xl">{{ $stats['menus'] }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-[#6a4b3e]">Total pesanan</p>
            <p class="display mt-2 text-4xl">{{ $stats['orders'] }}</p>
        </div>
        <div class="rounded-3xl bg-[#2d111a] p-6 text-[#fff4e2] shadow-sm">
            <p class="text-sm text-[#e9cbc1]">Pendapatan (transaksi dummy)</p>
            <p class="display mt-2 text-3xl text-[#e3c17e]">{{ $rp($stats['revenue']) }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.2fr_1fr]">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="display text-2xl">Pendapatan 6 bulan terakhir</h2>
            <div class="mt-6 flex h-48 items-end gap-3">
                @foreach ($months as $month)
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-[0.65rem] text-[#6a4b3e]">{{ $month['total'] > 0 ? $rp($month['total']) : '' }}</span>
                        <div class="w-full rounded-t-xl bg-gradient-to-t from-[#b73649] to-[#f3adab]" style="height: {{ max(2, round($month['total'] / $maxMonth * 70)) }}%"></div>
                        <span class="text-xs font-bold">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="display text-2xl">Pesanan per status</h2>
            <ul class="mt-4 space-y-2">
                @foreach (\App\Models\Order::STATUSES as $key => $label)
                    <li>
                        <a href="{{ route('admin.orders.index', ['status' => $key]) }}" class="flex items-center justify-between rounded-xl px-3 py-2 hover:bg-[#f7efdf]">
                            @include('partials.status-badge', ['status' => $key])
                            <span class="font-bold">{{ $byStatus[$key] ?? 0 }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="display text-2xl">Pesanan terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold underline">Semua</a>
            </div>
            @forelse ($recent as $order)
                <a href="{{ route('admin.orders.show', $order) }}" class="mt-3 flex items-center justify-between gap-3 rounded-2xl border border-black/10 p-4 hover:bg-[#f7efdf]">
                    <div class="min-w-0">
                        <p class="font-bold">{{ $order->code }}</p>
                        <p class="truncate text-xs text-[#6a4b3e]">{{ $order->user->name }} · {{ $rp($order->total) }}</p>
                    </div>
                    @include('partials.status-badge', ['status' => $order->status])
                </a>
            @empty
                <p class="mt-4 text-sm text-[#6a4b3e]">Belum ada pesanan.</p>
            @endforelse
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="display text-2xl">Menu terlaris</h2>
            @forelse ($top as $i => $row)
                <div class="mt-3 flex items-center justify-between gap-3 rounded-2xl border border-black/10 p-4">
                    <div class="flex items-center gap-3">
                        <span class="grid size-8 place-items-center rounded-full bg-[#3a1f17] text-sm font-bold text-[#fbede6]">{{ $i + 1 }}</span>
                        <p class="font-bold">{{ $row->name }}</p>
                    </div>
                    <p class="text-sm text-[#6a4b3e]">{{ $row->qty }} terjual · {{ $rp($row->revenue) }}</p>
                </div>
            @empty
                <p class="mt-4 text-sm text-[#6a4b3e]">Belum ada penjualan.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection