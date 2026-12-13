@extends('layouts.page')

@section('title', 'Keranjang')

@section('content')
@php $rp = fn ($n) => \App\Support\Money::rp($n); @endphp

<section class="px-5 py-8 lg:px-10">
    <h1 class="display display-soft text-4xl leading-none lg:text-6xl">Keranjang</h1>

    @if ($items->isEmpty())
        <div class="mt-8 rounded-3xl bg-white p-8 text-center shadow-sm">
            <p class="text-lg text-[#6a4b3e]">Keranjangmu masih kosong.</p>
            <a href="{{ route('menu.index') }}" class="mt-5 inline-flex min-h-11 items-center rounded-full bg-[#3a1f17] px-7 py-3 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Jelajahi menu</a>
        </div>
    @else
        <div class="mt-8 grid items-start gap-6 xl:grid-cols-[1fr_22rem]">
            <div class="space-y-4">
                @foreach ($items as $item)
                    <article class="flex flex-wrap items-center gap-4 rounded-3xl bg-white p-4 shadow-sm">
                        <div class="grid size-24 shrink-0 place-items-center rounded-2xl {{ $item->menu->category->slug === 'sushi' ? 'bg-[#3a1622]' : 'bg-[#f6cdd5]' }}">
                            <x-photo :name="$item->menu->image" :alt="$item->menu->name" class="h-[85%] w-[85%] object-contain" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('menu.show', $item->menu) }}" class="display text-xl hover:underline">{{ $item->menu->name }}</a>
                            <p class="text-sm text-[#6a4b3e]">{{ $item->menu->price_label }} / porsi</p>

                            <div class="mt-3 flex items-center gap-2">
                                <form method="POST" action="{{ route('cart.update', $item->menu) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="qty" value="{{ $item->qty - 1 }}">
                                    <button type="submit" aria-label="Kurangi" class="grid size-10 place-items-center rounded-full border border-black/15 text-lg font-bold hover:bg-[#f7efdf]">−</button>
                                </form>
                                <span class="w-8 text-center font-bold">{{ $item->qty }}</span>
                                <form method="POST" action="{{ route('cart.update', $item->menu) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="qty" value="{{ $item->qty + 1 }}">
                                    <button type="submit" aria-label="Tambah" class="grid size-10 place-items-center rounded-full border border-black/15 text-lg font-bold hover:bg-[#f7efdf]">+</button>
                                </form>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="[font-family:var(--figtree-bold)] text-lg font-bold">{{ $rp($item->subtotal) }}</p>
                            <form method="POST" action="{{ route('cart.destroy', $item->menu) }}" class="mt-2">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-sm text-[#a42c3c] underline">Hapus</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <aside class="rounded-3xl bg-white p-6 shadow-sm xl:sticky xl:top-6">
                <h2 class="display text-2xl">Ringkasan</h2>
                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between"><dt>Subtotal</dt><dd class="font-bold">{{ $rp($subtotal) }}</dd></div>
                    @if ($discount > 0)
                        <div class="flex justify-between text-[#2f7a4b]"><dt>Diskon Plus {{ $percent }}%</dt><dd class="font-bold">− {{ $rp($discount) }}</dd></div>
                    @endif
                    <div class="flex justify-between text-[#6a4b3e]"><dt>Ongkir</dt><dd>dihitung di checkout</dd></div>
                    <div class="flex justify-between border-t border-black/10 pt-3 text-base"><dt class="font-bold">Perkiraan total</dt><dd class="font-bold">{{ $rp($subtotal - $discount) }}</dd></div>
                </dl>
                <a href="{{ route('checkout.create') }}" class="mt-6 flex min-h-12 items-center justify-center rounded-full bg-[#3a1f17] px-6 py-3 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Lanjut ke checkout</a>
                <a href="{{ route('menu.index') }}" class="mt-3 block text-center text-sm font-bold underline">Tambah menu lain</a>
            </aside>
        </div>
    @endif
</section>
@endsection