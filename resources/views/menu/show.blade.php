@extends('layouts.page')

@section('title', $menu->name)
@section('bodyClass', $menu->category->slug === 'sushi' ? 'bg-[#2d111a] text-[#fff4e2]' : 'bg-[#f3c2cc] text-[#3a1f17]')

@section('content')
@php
    $luxe = $menu->category->slug === 'sushi';
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $wrap = 'mx-auto w-full max-w-[1500px] px-[clamp(1.25rem,5vw,6rem)]';
    $label = 'font-bold [font-family:var(--inter-bold)] text-[clamp(0.75rem,0.85vw,1rem)] leading-[1.18] tracking-[0.16em]';
@endphp

<section class="{{ $wrap }} pt-8">
    <a href="{{ route('menu.index') }}" class="{{ $label }} inline-flex min-h-11 items-center hover:underline">← KEMBALI KE MENU</a>

    <div class="mt-4 grid items-center gap-10 pb-12 md:grid-cols-2 md:gap-14">
        @if ($luxe)
            <div class="grid aspect-square place-items-center overflow-hidden rounded-[2.5rem] border border-[#c9a15b]/40 bg-[radial-gradient(circle_at_50%_42%,#8a2a3b_0%,#42182a_58%,#25090f_100%)] shadow-[0_30px_80px_-30px_rgba(0,0,0,0.9)]">
                <x-photo :name="$menu->image" :alt="$menu->name" class="h-[82%] w-[82%] object-contain drop-shadow-[0_30px_32px_rgba(0,0,0,0.55)]" />
            </div>
        @else
            <div class="grid aspect-square place-items-center overflow-hidden rounded-[2.5rem] bg-[#f6cdd5] shadow-[0_18px_40px_-24px_rgba(122,50,70,0.6)]">
                <x-photo :name="$menu->image" :alt="$menu->name" class="h-[82%] w-[82%] object-contain drop-shadow-[0_20px_20px_rgba(122,50,70,0.35)]" />
            </div>
        @endif

        <div>
            <p class="{{ $label }} {{ $luxe ? 'text-[#e3c17e]' : 'text-[#a42c3c]' }}">{{ strtoupper($menu->category->name) }}</p>
            <h1 class="display {{ $luxe ? '' : 'display-soft' }} mt-3 text-[clamp(2.5rem,5.5vw,5rem)] leading-[1] tracking-[-0.035em]">{{ $menu->name }}</h1>
            <p class="mt-5 max-w-[30rem] text-lg leading-relaxed {{ $luxe ? 'text-[#e9cbc1]' : 'text-[#6a4b3e]' }}">{{ $menu->description }}</p>
            <p class="mt-6 [font-family:var(--figtree-bold)] text-3xl font-bold {{ $luxe ? 'text-[#e3c17e]' : 'text-[#a42c3c]' }}">{{ $menu->price_label }}</p>

            <div class="mt-8">
                @guest
                    @include('partials.order-button', ['menu' => $menu, 'tone' => $luxe ? 'luxe' : 'pink', 'text' => 'Pesan sekarang'])
                    <p class="mt-4 max-w-[26rem] text-sm {{ $luxe ? 'text-[#e9cbc1]' : 'text-[#6a4b3e]' }}">Masuk dulu untuk memesan dan dapatkan voucher diskon khusus pengguna.</p>
                @else
                    @if ($isAdmin)
                        <a href="{{ route('admin.menus.edit', $menu) }}" class="inline-flex min-h-11 items-center justify-center rounded-full px-7 py-3 text-sm font-bold {{ $luxe ? 'bg-[#f7e7d2] text-[#2d111a] hover:bg-white' : 'bg-[#3a1f17] text-[#fbede6] hover:bg-[#573228]' }}">Ubah menu ini</a>
                        <p class="mt-4 text-sm {{ $luxe ? 'text-[#e9cbc1]' : 'text-[#6a4b3e]' }}">Ini pratinjau tampilan pelanggan. Akun admin tidak bisa memesan.</p>
                    @else
                        <form method="POST" action="{{ route('cart.store') }}" class="flex flex-wrap items-center gap-3">
                            @csrf
                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                            <label for="qty" class="sr-only">Jumlah</label>
                            <input id="qty" name="qty" type="number" value="1" min="1" max="{{ config('shop.max_qty') }}"
                                   class="w-24 rounded-full border border-black/10 bg-white px-4 py-3 text-center font-bold text-[#24201b] outline-none">
                            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-full px-7 py-3 text-sm font-bold {{ $luxe ? 'bg-[#f7e7d2] text-[#2d111a] hover:bg-white' : 'bg-[#3a1f17] text-[#fbede6] hover:bg-[#573228]' }}">Tambah ke keranjang</button>
                            <a href="{{ route('cart.index') }}" class="text-sm font-bold underline">Lihat keranjang</a>
                        </form>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</section>

@if ($related->isNotEmpty())
<section class="{{ $wrap }} pb-16">
    <h2 class="display {{ $luxe ? '' : 'display-soft' }} text-3xl">Menu lainnya</h2>
    <div class="mt-6 grid gap-6 sm:grid-cols-3">
        @foreach ($related as $item)
            <a href="{{ route('menu.show', $item) }}" class="group rounded-[1.5rem] p-4 {{ $luxe ? 'border border-[#c9a15b]/40 bg-gradient-to-b from-[#3d1824] to-[#25090f] hover:border-[#e3c17e]' : 'bg-[#fdf1ea] shadow-[0_18px_40px_-24px_rgba(122,50,70,0.6)]' }}">
                <div class="grid aspect-square place-items-center rounded-2xl {{ $luxe ? 'bg-[radial-gradient(circle_at_50%_42%,#8a2a3b_0%,#42182a_58%,#25090f_100%)]' : 'bg-[#f6cdd5]' }}">
                    <x-photo :name="$item->image" :alt="$item->name" class="h-[80%] w-[80%] object-contain transition-transform duration-500 group-hover:scale-105" />
                </div>
                <p class="display mt-3 text-lg">{{ $item->name }}</p>
                <p class="text-sm {{ $luxe ? 'text-[#e3c17e]' : 'text-[#a42c3c]' }}">{{ $item->price_label }}</p>
            </a>
        @endforeach
    </div>
</section>
@endif
@endsection