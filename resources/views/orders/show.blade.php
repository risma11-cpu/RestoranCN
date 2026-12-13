@extends('layouts.page')

@section('title', 'Pesanan ' . $order->code)

@section('content')
@php
    $rp = fn ($n) => \App\Support\Money::rp($n);
    $steps = $order->steps();
    $current = array_search($order->status, $steps, true);
    $paymentNames = ['qris' => 'QRIS', 'transfer' => 'Transfer bank', 'ewallet' => 'E-Wallet'];
@endphp

<section class="px-5 py-8 lg:px-10">
    <a href="{{ route('orders.index') }}" class="text-sm font-bold underline">← Semua pesanan</a>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="display display-soft text-3xl leading-none lg:text-5xl">{{ $order->code }}</h1>
            <p class="mt-2 text-sm text-[#6a4b3e]">Dipesan {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @include('partials.status-badge', ['status' => $order->status])
            <a href="{{ route('orders.receipt', $order) }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center rounded-full border border-black/15 px-5 text-sm font-bold hover:bg-white">Cetak struk</a>
        </div>
    </div>

    {{-- Tahapan pesanan --}}
    <div class="mt-6 rounded-3xl bg-white p-6 shadow-sm">
        @if ($order->status === 'dibatalkan')
            <p class="font-bold text-red-800">Pesanan ini dibatalkan.</p>
        @else
            <ol class="grid gap-4 sm:grid-cols-5">
                @foreach ($steps as $i => $step)
                    @php $done = $current !== false && $i <= $current; @endphp
                    <li class="flex items-center gap-3 sm:flex-col sm:text-center">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full text-sm font-bold {{ $done ? 'bg-[#3a1f17] text-[#fbede6]' : 'bg-[#f7efdf] text-[#6a4b3e]' }}">{{ $done ? '✓' : $i + 1 }}</span>
                        <span class="text-sm {{ $done ? 'font-bold' : 'text-[#6a4b3e]' }}">{{ $order->stepLabel($step) }}</span>
                    </li>
                @endforeach
            </ol>
            <p class="mt-5 rounded-2xl bg-[#f3c2cc] px-4 py-3 text-sm font-bold text-[#3a1f17]">{{ $order->customerHint() }}</p>
        @endif
    </div>

    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[1.4fr_1fr]">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="display text-2xl">Item pesanan</h2>
            <ul class="mt-4 divide-y divide-black/10">
                @foreach ($order->items as $item)
                    <li class="flex items-center gap-4 py-3">
                        <div class="grid size-16 shrink-0 place-items-center rounded-xl bg-[#f6cdd5]">
                            @if ($item->image)
                                <x-photo :name="$item->image" :alt="$item->name" class="h-[85%] w-[85%] object-contain" />
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold">{{ $item->name }}</p>
                            <p class="text-sm text-[#6a4b3e]">{{ $item->quantity }} × {{ $rp($item->price) }}</p>
                        </div>
                        <p class="font-bold">{{ $rp($item->subtotal) }}</p>
                    </li>
                @endforeach
            </ul>

            <dl class="mt-4 space-y-2 border-t border-black/10 pt-4 text-sm">
                <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ $rp($order->subtotal) }}</dd></div>
                @if ($order->discount > 0)
                    <div class="flex justify-between text-[#2f7a4b]"><dt>Diskon Plus</dt><dd>− {{ $rp($order->discount) }}</dd></div>
                @endif
                <div class="flex justify-between"><dt>Ongkir</dt><dd>{{ $order->shipping_fee > 0 ? $rp($order->shipping_fee) : 'Gratis' }}</dd></div>
                <div class="flex justify-between border-t border-black/10 pt-3 text-lg"><dt class="font-bold">Total</dt><dd class="font-bold">{{ $rp($order->total) }}</dd></div>
            </dl>
        </div>

        <div class="space-y-6">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="display text-2xl">Pengambilan</h2>
                <p class="mt-3 font-bold">{{ $order->pickup_label }}</p>
                <p class="text-sm text-[#6a4b3e]">{{ $order->recipient_name }} · {{ $order->recipient_phone }}</p>
                @if ($order->address)
                    <p class="mt-2 text-sm">{{ $order->address }}</p>
                @endif
                @if ($order->note)
                    <p class="mt-2 text-sm text-[#6a4b3e]">Catatan: {{ $order->note }}</p>
                @endif

                @if ($order->courier_name)
                    <div class="mt-4 rounded-2xl bg-[#f7efdf] p-4 text-sm">
                        <p class="font-bold">Driver Gojek</p>
                        <p>{{ $order->courier_name }}@if ($order->courier_phone) · {{ $order->courier_phone }}@endif</p>
                        @if ($order->shipping_note)
                            <p class="mt-1 text-[#6a4b3e]">{{ $order->shipping_note }}</p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="display text-2xl">Pembayaran</h2>
                @if ($order->paid_at)
                    <p class="mt-3 font-bold">{{ $paymentNames[$order->payment_method] ?? $order->payment_method }} (simulasi)</p>
                    <p class="text-sm text-[#6a4b3e]">Dibayar {{ $order->paid_at->format('d/m/Y H:i') }}</p>
                @elseif ($order->canPay())
                    <p class="mt-3 text-sm text-[#6a4b3e]">Pesanan ini belum dibayar.</p>
                    <a href="{{ route('orders.pay', $order) }}" class="mt-4 flex min-h-12 items-center justify-center rounded-full bg-[#3a1f17] px-6 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Bayar sekarang</a>
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-3 text-center" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button type="submit" class="text-sm text-[#a42c3c] underline">Batalkan pesanan</button>
                    </form>
                @else
                    <p class="mt-3 text-sm text-[#6a4b3e]">Tidak ada pembayaran.</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection