@extends('layouts.page')

@section('title', 'Checkout')

@section('content')
@php
    $rp = fn ($n) => \App\Support\Money::rp($n);
    $user = auth()->user();
    $method = old('pickup_method', 'pickup');
@endphp

<section class="px-5 py-8 lg:px-10">
    <h1 class="display display-soft text-4xl leading-none lg:text-6xl">Checkout</h1>

    <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}"
          data-subtotal="{{ $subtotal }}" data-discount="{{ $discount }}" data-fee="{{ $gojekFee }}"
          class="mt-8 grid items-start gap-6 xl:grid-cols-[1fr_22rem]">
        @csrf

        <div class="space-y-6">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="display text-2xl">Cara pengambilan</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div>
                        <input id="m-pickup" type="radio" name="pickup_method" value="pickup" class="peer sr-only" {{ $method === 'pickup' ? 'checked' : '' }}>
                        <label for="m-pickup" class="block cursor-pointer rounded-2xl border-2 border-black/10 p-4 peer-checked:border-[#3a1f17] peer-checked:bg-[#f7efdf]">
                            <span class="block font-bold">Ambil sendiri</span>
                            <span class="block text-sm text-[#6a4b3e]">Ambil di restoran · Gratis</span>
                        </label>
                    </div>
                    <div>
                        <input id="m-gojek" type="radio" name="pickup_method" value="gojek" class="peer sr-only" {{ $method === 'gojek' ? 'checked' : '' }}>
                        <label for="m-gojek" class="block cursor-pointer rounded-2xl border-2 border-black/10 p-4 peer-checked:border-[#3a1f17] peer-checked:bg-[#f7efdf]">
                            <span class="block font-bold">Pengiriman Gojek</span>
                            <span class="block text-sm text-[#6a4b3e]">Diantar ke alamatmu · {{ $rp($gojekFee) }}</span>
                        </label>
                    </div>
                </div>
                @error('pickup_method') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="display text-2xl">Data penerima</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="recipient_name" class="mb-1 block text-sm font-bold">Nama penerima</label>
                        <input id="recipient_name" name="recipient_name" type="text" value="{{ old('recipient_name', $user->name) }}" required
                               class="w-full rounded-2xl border border-black/15 px-4 py-3 outline-none focus:border-[#3a1f17]">
                        @error('recipient_name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="recipient_phone" class="mb-1 block text-sm font-bold">Nomor HP</label>
                        <input id="recipient_phone" name="recipient_phone" type="tel" value="{{ old('recipient_phone', $user->phone) }}" required
                               class="w-full rounded-2xl border border-black/15 px-4 py-3 outline-none focus:border-[#3a1f17]">
                        @error('recipient_phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div id="address-box" class="mt-4 {{ $method === 'gojek' ? '' : 'hidden' }}">
                    <label for="address" class="mb-1 block text-sm font-bold">Alamat pengiriman</label>
                    <textarea id="address" name="address" rows="3" class="w-full rounded-2xl border border-black/15 px-4 py-3 outline-none focus:border-[#3a1f17]">{{ old('address') }}</textarea>
                    @error('address') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="mt-4">
                    <label for="note" class="mb-1 block text-sm font-bold">Catatan (opsional)</label>
                    <input id="note" name="note" type="text" value="{{ old('note') }}" maxlength="255"
                           class="w-full rounded-2xl border border-black/15 px-4 py-3 outline-none focus:border-[#3a1f17]">
                </div>
            </div>
        </div>

        <aside class="rounded-3xl bg-white p-6 shadow-sm xl:sticky xl:top-6">
            <h2 class="display text-2xl">Pesananmu</h2>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($items as $item)
                    <li class="flex justify-between gap-3"><span>{{ $item->qty }}× {{ $item->menu->name }}</span><span class="font-bold">{{ $rp($item->subtotal) }}</span></li>
                @endforeach
            </ul>
            <dl class="mt-5 space-y-3 border-t border-black/10 pt-4 text-sm">
                <div class="flex justify-between"><dt>Subtotal</dt><dd class="font-bold">{{ $rp($subtotal) }}</dd></div>
                @if ($discount > 0)
                    <div class="flex justify-between text-[#2f7a4b]"><dt>Diskon Plus {{ $percent }}%</dt><dd class="font-bold">− {{ $rp($discount) }}</dd></div>
                @endif
                <div class="flex justify-between"><dt>Ongkir</dt><dd id="fee-label" class="font-bold">{{ $method === 'gojek' ? $rp($gojekFee) : 'Gratis' }}</dd></div>
                <div class="flex justify-between border-t border-black/10 pt-3 text-lg"><dt class="font-bold">Total</dt><dd id="total-label" class="font-bold">{{ $rp($subtotal - $discount + ($method === 'gojek' ? $gojekFee : 0)) }}</dd></div>
            </dl>
            <button type="submit" class="mt-6 flex min-h-12 w-full items-center justify-center rounded-full bg-[#3a1f17] px-6 py-3 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Buat pesanan &amp; bayar</button>
        </aside>
    </form>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('checkout-form');
        if (!form) return;
        var subtotal = +form.dataset.subtotal, discount = +form.dataset.discount, fee = +form.dataset.fee;
        var address = document.getElementById('address-box');
        var feeLabel = document.getElementById('fee-label');
        var totalLabel = document.getElementById('total-label');
        var rp = function (n) { return 'Rp ' + n.toLocaleString('id-ID'); };

        function update() {
            var gojek = form.querySelector('input[name="pickup_method"]:checked').value === 'gojek';
            address.classList.toggle('hidden', !gojek);
            feeLabel.textContent = gojek ? rp(fee) : 'Gratis';
            totalLabel.textContent = rp(subtotal - discount + (gojek ? fee : 0));
        }

        form.querySelectorAll('input[name="pickup_method"]').forEach(function (el) {
            el.addEventListener('change', update);
        });
        update();
    })();
</script>
@endpush