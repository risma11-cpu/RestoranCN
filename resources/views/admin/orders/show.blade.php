@extends('layouts.admin')

@section('title', 'Pesanan ' . $order->code)

@section('content')
@php
    $rp = fn ($n) => \App\Support\Money::rp($n);
    $next = $order->nextStatuses();
    $isGojek = $order->pickup_method === 'gojek';
    $steps = $order->steps();
    $current = array_search($order->status, $steps, true);
    $paymentNames = ['qris' => 'QRIS', 'transfer' => 'Transfer bank', 'ewallet' => 'E-Wallet'];
    $input = 'w-full rounded-2xl border border-black/15 px-4 py-3 outline-none focus:border-[#3a1f17]';
@endphp

<section class="px-5 py-8 lg:px-10">
    <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold underline">← Semua pesanan</a>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="display display-soft text-3xl leading-none lg:text-5xl">{{ $order->code }}</h1>
            <p class="mt-2 text-sm text-[#6a4b3e]">Dipesan {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @include('partials.status-badge', ['status' => $order->status])
            <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center rounded-full border border-black/15 px-5 text-sm font-bold hover:bg-white">Cetak struk</a>
        </div>
    </div>

    {{-- Alur pesanan --}}
    <div class="mt-6 rounded-3xl bg-white p-6 shadow-sm">
        <h2 class="display text-2xl">Alur pesanan</h2>
        @if ($order->status === 'dibatalkan')
            <p class="mt-3 font-bold text-red-800">Pesanan ini dibatalkan.</p>
        @else
            <ol class="mt-4 grid gap-4 sm:grid-cols-5">
                @foreach ($steps as $i => $step)
                    @php
                        $done = $current !== false && $i < $current;
                        $now = $current !== false && $i === $current;
                    @endphp
                    <li class="flex items-center gap-3 sm:flex-col sm:text-center">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full text-sm font-bold {{ $done ? 'bg-[#3a1f17] text-[#fbede6]' : ($now ? 'bg-[#b73649] text-white ring-4 ring-[#f3c2cc]' : 'bg-[#f7efdf] text-[#6a4b3e]') }}">{{ $done ? '✓' : $i + 1 }}</span>
                        <span class="text-sm {{ $now ? 'font-extrabold text-[#b73649]' : ($done ? 'font-bold' : 'text-[#6a4b3e]') }}">{{ $order->stepLabel($step) }}@if ($now) <span class="block text-xs font-bold">(sekarang)</span>@endif</span>
                    </li>
                @endforeach
            </ol>
            @if (! empty($next))
                <p class="mt-5 rounded-2xl bg-[#f7efdf] px-4 py-3 text-sm">
                    <strong>Langkah berikutnya:</strong> {{ $order->optionLabel($next[0]) }}.
                    Setiap perubahan status otomatis dikabarkan ke pelanggan lewat notifikasi.
                </p>
            @endif
        @endif
    </div>

    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[1.4fr_1fr]">
        <div class="space-y-6">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="display text-2xl">Item pesanan</h2>
                <ul class="mt-4 divide-y divide-black/10">
                    @foreach ($order->items as $item)
                        <li class="flex items-center gap-4 py-3">
                            <div class="grid size-14 shrink-0 place-items-center rounded-xl bg-[#f6cdd5]">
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

            <div class="grid gap-6 sm:grid-cols-2">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <h2 class="display text-2xl">Pelanggan</h2>
                    <p class="mt-3 font-bold">{{ $order->user->name }}</p>
                    <p class="text-sm text-[#6a4b3e]">{{ $order->user->email }}</p>
                    <p class="mt-3 text-sm font-bold">{{ $order->pickup_label }}</p>
                    <p class="text-sm">{{ $order->recipient_name }} · {{ $order->recipient_phone }}</p>
                    @if ($order->address) <p class="mt-2 text-sm">{{ $order->address }}</p> @endif
                    @if ($order->note) <p class="mt-2 text-sm text-[#6a4b3e]">Catatan: {{ $order->note }}</p> @endif
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <h2 class="display text-2xl">Pembayaran</h2>
                    @if ($order->paid_at)
                        <p class="mt-3 font-bold">{{ $paymentNames[$order->payment_method] ?? $order->payment_method }} (simulasi)</p>
                        <p class="text-sm text-[#6a4b3e]">Dibayar {{ $order->paid_at->format('d/m/Y H:i') }}</p>
                    @else
                        <p class="mt-3 text-sm text-[#6a4b3e]">Belum dibayar.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-6">
            {{-- Ubah status --}}
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="display text-2xl">Ubah status</h2>
                @if (empty($next))
                    <p class="mt-3 text-sm text-[#6a4b3e]">Pesanan ini sudah final, status tidak bisa diubah lagi.</p>
                @else
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-4 space-y-4">
                        @csrf @method('PATCH')
                        <div>
                            <label for="status" class="mb-1 block text-sm font-bold">Status berikutnya</label>
                            <select id="status" name="status" class="{{ $input }}">
                                @foreach ($next as $key)
                                    <option value="{{ $key }}" @selected(old('status') === $key)>{{ $order->optionLabel($key) }}</option>
                                @endforeach
                            </select>
                            @error('status') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                        </div>

                        @if ($isGojek)
                            <div>
                                <label for="courier_name" class="mb-1 block text-sm font-bold">Nama driver Gojek</label>
                                <input id="courier_name" name="courier_name" type="text" value="{{ old('courier_name', $order->courier_name) }}" class="{{ $input }}">
                                <p class="mt-1 text-xs text-[#6a4b3e]">Wajib diisi saat memilih "Dalam pengiriman".</p>
                                @error('courier_name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="courier_phone" class="mb-1 block text-sm font-bold">HP driver</label>
                                <input id="courier_phone" name="courier_phone" type="tel" value="{{ old('courier_phone', $order->courier_phone) }}" class="{{ $input }}">
                            </div>
                            <div>
                                <label for="shipping_note" class="mb-1 block text-sm font-bold">Catatan pengiriman</label>
                                <input id="shipping_note" name="shipping_note" type="text" value="{{ old('shipping_note', $order->shipping_note) }}" class="{{ $input }}">
                            </div>
                        @endif

                        <button type="submit" class="flex min-h-12 w-full items-center justify-center rounded-full bg-[#3a1f17] px-6 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Simpan &amp; beri tahu pelanggan</button>
                    </form>
                @endif
            </div>

            {{-- Info pengiriman --}}
            @if ($isGojek)
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <h2 class="display text-2xl">Info pengiriman</h2>
                    <form method="POST" action="{{ route('admin.orders.shipping', $order) }}" class="mt-4 space-y-4">
                        @csrf @method('PATCH')
                        <div>
                            <label for="s_courier_name" class="mb-1 block text-sm font-bold">Nama driver</label>
                            <input id="s_courier_name" name="courier_name" type="text" value="{{ $order->courier_name }}" class="{{ $input }}">
                        </div>
                        <div>
                            <label for="s_courier_phone" class="mb-1 block text-sm font-bold">HP driver</label>
                            <input id="s_courier_phone" name="courier_phone" type="tel" value="{{ $order->courier_phone }}" class="{{ $input }}">
                        </div>
                        <div>
                            <label for="s_shipping_note" class="mb-1 block text-sm font-bold">Catatan</label>
                            <input id="s_shipping_note" name="shipping_note" type="text" value="{{ $order->shipping_note }}" class="{{ $input }}">
                        </div>
                        <button type="submit" class="flex min-h-11 w-full items-center justify-center rounded-full border border-black/15 px-6 text-sm font-bold hover:bg-[#f7efdf]">Simpan info pengiriman</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection