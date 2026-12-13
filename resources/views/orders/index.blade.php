@extends('layouts.page')

@section('title', 'Pesanan saya')

@section('content')
@php
    $rp = fn ($n) => \App\Support\Money::rp($n);
    $tabs = [null => 'Semua', 'aktif' => 'Aktif', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
@endphp

<section class="px-5 py-8 lg:px-10">
    <h1 class="display display-soft text-4xl leading-none lg:text-6xl">Pesanan saya</h1>
    <p class="mt-3 text-[#6a4b3e]">Riwayat pembelian dan status pesananmu.</p>

    <div class="mt-6 flex flex-wrap gap-2">
        @foreach ($tabs as $key => $name)
            <a href="{{ $key ? route('orders.index', ['status' => $key]) : route('orders.index') }}"
               class="inline-flex min-h-11 items-center rounded-full px-5 text-sm font-bold {{ $filter === $key ? 'bg-[#3a1f17] text-[#fbede6]' : 'bg-white hover:bg-[#f3c2cc]' }}">{{ $name }}</a>
        @endforeach
    </div>

    <div class="mt-6 space-y-4">
        @forelse ($orders as $order)
            <article class="rounded-3xl bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="display text-xl">{{ $order->code }}</p>
                        <p class="text-xs text-[#6a4b3e]">{{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->pickup_label }}</p>
                    </div>
                    @include('partials.status-badge', ['status' => $order->status])
                </div>
                <p class="mt-3 text-sm text-[#6a4b3e]">
                    {{ $order->items->map(fn ($i) => $i->quantity . '× ' . $i->name)->take(3)->join(', ') }}{{ $order->items->count() > 3 ? ', …' : '' }}
                </p>
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                    <p class="[font-family:var(--figtree-bold)] text-lg font-bold">{{ $rp($order->total) }}</p>
                    <div class="flex gap-2">
                        @if ($order->canPay())
                            <a href="{{ route('orders.pay', $order) }}" class="inline-flex min-h-11 items-center rounded-full bg-[#3a1f17] px-5 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Bayar</a>
                        @endif
                        <a href="{{ route('orders.show', $order) }}" class="inline-flex min-h-11 items-center rounded-full border border-black/15 px-5 text-sm font-bold hover:bg-[#f7efdf]">Detail</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                <p class="text-[#6a4b3e]">Belum ada pesanan di sini.</p>
                <a href="{{ route('menu.index') }}" class="mt-4 inline-flex min-h-11 items-center rounded-full bg-[#3a1f17] px-7 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Jelajahi menu</a>
            </div>
        @endforelse
    </div>
</section>
@endsection