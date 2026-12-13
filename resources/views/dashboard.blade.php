@extends('layouts.page')

@section('title', 'Dashboard')

@section('content')
@php $rp = fn ($n) => \App\Support\Money::rp($n); @endphp

<section class="px-5 py-8 lg:px-10">
    <p class="text-xs font-bold tracking-[0.16em] text-[#a42c3c] uppercase">Dashboard</p>
    <h1 class="display display-soft mt-2 text-4xl leading-none lg:text-6xl">Halo, {{ \Illuminate\Support\Str::before($user->name, ' ') }}!</h1>
    <p class="mt-3 text-[#6a4b3e]">Ringkasan pesanan dan belanjamu di Restoran CN.</p>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-[#6a4b3e]">Total pesanan</p>
            <p class="display mt-2 text-4xl">{{ $paid->count() }}</p>
            <p class="mt-1 text-xs text-[#6a4b3e]">yang sudah dibayar</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-[#6a4b3e]">Total belanja</p>
            <p class="display mt-2 text-3xl">{{ $rp($spent) }}</p>
            <p class="mt-1 text-xs text-[#6a4b3e]">tanpa ongkir</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-[#6a4b3e]">Pesanan aktif</p>
            <p class="display mt-2 text-4xl">{{ $active->count() }}</p>
            <p class="mt-1 text-xs text-[#6a4b3e]">sedang berjalan</p>
        </div>
        <div class="rounded-3xl p-6 shadow-sm {{ $isPlus ? 'bg-[#e3c17e] text-[#2d111a]' : 'bg-white' }}">
            <p class="text-sm {{ $isPlus ? '' : 'text-[#6a4b3e]' }}">Level</p>
            <p class="display mt-2 text-4xl">{{ $isPlus ? 'Plus' : 'Reguler' }}</p>
            <p class="mt-1 text-xs {{ $isPlus ? '' : 'text-[#6a4b3e]' }}">{{ $isPlus ? "Diskon {$percent}% setiap pesanan" : 'Belanja terus untuk naik level' }}</p>
        </div>
    </div>

    {{-- Progres menuju Plus --}}
    <div class="mt-6 rounded-3xl border border-[#c9a15b]/40 bg-gradient-to-br from-[#3d1824] to-[#25090f] p-6 text-[#fff4e2] lg:p-8">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-xs font-bold tracking-[0.16em] text-[#e3c17e] uppercase">Member Plus</p>
                @if ($isPlus)
                    <h2 class="display mt-2 text-2xl lg:text-3xl">Kamu member Plus! Diskon {{ $percent }}% otomatis di setiap pesanan.</h2>
                @else
                    <h2 class="display mt-2 text-2xl lg:text-3xl">Belanja {{ $rp($remaining) }} lagi untuk jadi member Plus.</h2>
                    <p class="mt-2 text-sm text-[#e9cbc1]">Dapatkan diskon {{ $percent }}% di setiap pesanan setelah total belanjamu mencapai {{ $rp($threshold) }}.</p>
                @endif
            </div>
            <p class="[font-family:var(--figtree-bold)] text-lg font-bold text-[#e3c17e]">{{ $rp(min($spent, $threshold)) }} / {{ $rp($threshold) }}</p>
        </div>
        <div class="mt-5 h-3 overflow-hidden rounded-full bg-[#62323c]" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progress }}">
            <div class="h-full rounded-full bg-gradient-to-r from-[#c9a15b] to-[#e3c17e]" style="width: {{ $progress }}%"></div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.2fr_1fr]">
        {{-- Grafik belanja --}}
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="display text-2xl">Belanja 6 bulan terakhir</h2>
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

        {{-- Pesanan terbaru --}}
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="display text-2xl">Pesanan terbaru</h2>
                <a href="{{ route('orders.index') }}" class="text-sm font-bold underline">Semua</a>
            </div>
            @forelse ($recent as $order)
                <a href="{{ route('orders.show', $order) }}" class="mt-4 flex items-center justify-between gap-3 rounded-2xl border border-black/10 p-4 hover:bg-[#f7efdf]">
                    <div class="min-w-0">
                        <p class="font-bold">{{ $order->code }}</p>
                        <p class="truncate text-xs text-[#6a4b3e]">{{ $order->created_at->format('d/m/Y H:i') }} · {{ $rp($order->total) }}</p>
                    </div>
                    @include('partials.status-badge', ['status' => $order->status])
                </a>
            @empty
                <p class="mt-4 text-sm text-[#6a4b3e]">Belum ada pesanan. <a href="{{ route('menu.index') }}" class="font-bold underline">Jelajahi menu</a> dan pesan sekarang.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection