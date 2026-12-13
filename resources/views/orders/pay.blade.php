@extends('layouts.page')

@section('title', 'Pembayaran')

@section('content')
@php $rp = fn ($n) => \App\Support\Money::rp($n); @endphp

<section class="mx-auto max-w-[640px] px-5 py-8 lg:px-10">
    <p class="text-xs font-bold tracking-[0.16em] text-[#a42c3c] uppercase">Pembayaran · {{ $order->code }}</p>
    <h1 class="display display-soft mt-2 text-4xl leading-none lg:text-5xl">Selesaikan pembayaran</h1>

    <div class="mt-6 rounded-2xl bg-[#f3c2cc] px-5 py-4 text-sm font-bold text-[#3a1f17]">
        Ini pembayaran simulasi untuk percobaan website. Tidak ada uang sungguhan yang ditarik.
    </div>

    <div class="mt-6 rounded-3xl bg-white p-6 shadow-sm">
        <p class="text-sm text-[#6a4b3e]">Total yang harus dibayar</p>
        <p class="display mt-1 text-4xl">{{ $rp($order->total) }}</p>
    </div>

    <form method="POST" action="{{ route('orders.pay.store', $order) }}" class="mt-6 space-y-3">
        @csrf
        @foreach (['qris' => ['QRIS', 'Scan dengan aplikasi pembayaran apa pun'], 'transfer' => ['Transfer bank', 'Virtual account (simulasi)'], 'ewallet' => ['E-Wallet', 'Dompet digital (simulasi)']] as $value => [$name, $hint])
            <div>
                <input id="pay-{{ $value }}" type="radio" name="payment_method" value="{{ $value }}" class="peer sr-only" {{ old('payment_method') === $value ? 'checked' : '' }}>
                <label for="pay-{{ $value }}" class="block cursor-pointer rounded-2xl border-2 border-black/10 bg-white p-4 peer-checked:border-[#3a1f17] peer-checked:bg-[#f7efdf]">
                    <span class="block font-bold">{{ $name }}</span>
                    <span class="block text-sm text-[#6a4b3e]">{{ $hint }}</span>
                </label>
            </div>
        @endforeach
        @error('payment_method') <p class="text-sm text-red-700">{{ $message }}</p> @enderror

        <button type="submit" class="mt-2 flex min-h-12 w-full items-center justify-center rounded-full bg-[#3a1f17] px-6 py-3 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Bayar sekarang</button>
    </form>

    <div class="mt-4 flex items-center justify-between text-sm">
        <a href="{{ route('orders.show', $order) }}" class="font-bold underline">Bayar nanti</a>
        <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
            @csrf
            <button type="submit" class="text-[#a42c3c] underline">Batalkan pesanan</button>
        </form>
    </div>
</section>
@endsection