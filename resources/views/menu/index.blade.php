@extends('layouts.page')

@section('title', 'Menu')
@section('bodyClass', 'bg-[#2d111a] text-[#fff4e2]')

@section('content')
@php
    $wrap = 'mx-auto w-full max-w-[1896px] px-[clamp(1.25rem,5.06vw,6rem)]';
    $label = 'font-bold [font-family:var(--inter-bold)] text-[clamp(0.75rem,0.85vw,1rem)] leading-[1.18] tracking-[0.16em]';
@endphp

{{-- Pembuka --}}
<section class="bg-[#2d111a]">
    <div class="{{ $wrap }} pt-[clamp(2rem,4vw,4.5rem)] pb-[clamp(1.5rem,3vw,3.5rem)]">
        <p class="{{ $label }} text-[#f3adab]">MENU&nbsp; / &nbsp;PESAN LANGSUNG</p>
        <h1 class="display mt-4 text-[clamp(2.5rem,6vw,6.5rem)] leading-[0.98] tracking-[-0.041em]">Jelajahi menu</h1>
        <p class="mt-4 max-w-[35rem] text-[clamp(1rem,1.43vw,1.6875rem)] leading-[1.44] text-[#e9cbc1]">Sushi pilihan chef dan cookie Lookie, dipesan langsung di website ini.</p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('menu.index') }}"
               class="inline-flex min-h-11 items-center rounded-full px-6 text-sm font-bold {{ $active ? 'border border-[#d9a2a0] hover:bg-[#62323c]' : 'bg-[#f7e7d2] text-[#2d111a]' }}">Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('menu.index', ['kategori' => $category->slug]) }}"
                   class="inline-flex min-h-11 items-center rounded-full px-6 text-sm font-bold {{ $active === $category->slug ? 'bg-[#f7e7d2] text-[#2d111a]' : 'border border-[#d9a2a0] hover:bg-[#62323c]' }}">{{ $category->name }}</a>
            @endforeach
        </div>
    </div>
</section>

@forelse ($groups as $category)
    @if ($category->slug === 'sushi')
        {{-- SUSHI: gelap dan mewah --}}
        <section id="{{ $category->slug }}" class="bg-[#2d111a] pb-[clamp(3rem,6vw,7rem)]">
            <div class="{{ $wrap }}">
                <div class="flex items-end justify-between gap-6 border-b border-[#c9a15b]/40 pb-6">
                    <div>
                        <p class="{{ $label }} text-[#e3c17e]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}&nbsp; / &nbsp;SUSHI</p>
                        <h2 class="display mt-3 text-[clamp(2rem,4.2vw,4.75rem)] leading-[1.06] tracking-[-0.033em]">Sajian pilihan chef</h2>
                    </div>
                    <p class="{{ $label }} text-[#e3c17e] max-sm:hidden">{{ $category->menus->count() }} SAJIAN</p>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($category->menus as $menu)
                        <article class="group flex flex-col overflow-hidden rounded-[1.75rem] border border-[#c9a15b]/40 bg-gradient-to-b from-[#3d1824] to-[#25090f] p-5 shadow-[0_24px_60px_-28px_rgba(0,0,0,0.9)] hover:border-[#e3c17e]">
                            <a href="{{ route('menu.show', $menu) }}" class="relative grid aspect-square place-items-center overflow-hidden rounded-[1.25rem] bg-[radial-gradient(circle_at_50%_42%,#8a2a3b_0%,#42182a_58%,#25090f_100%)]">
                                <span class="absolute top-4 left-4 [font-family:var(--inter-bold)] text-xs tracking-[0.2em] text-[#e3c17e]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <x-photo :name="$menu->image" :alt="$menu->name" class="h-[84%] w-[84%] object-contain drop-shadow-[0_26px_28px_rgba(0,0,0,0.55)] transition-transform duration-500 group-hover:scale-105" />
                            </a>
                            <h3 class="display mt-5 text-2xl leading-tight text-[#fff4e2]">{{ $menu->name }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-[#e9cbc1]/80">{{ $menu->description }}</p>
                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-[#c9a15b]/30 pt-4">
                                <span class="[font-family:var(--figtree-bold)] text-lg font-bold text-[#e3c17e]">{{ $menu->price_label }}</span>
                                @include('partials.order-button', ['menu' => $menu, 'tone' => 'luxe'])
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @else
        {{-- COOKIE / DESSERT: pink manis --}}
        <section id="{{ $category->slug }}" class="rounded-t-[clamp(1.5rem,3vw,3.5rem)] bg-[#f3c2cc] pt-[clamp(2.5rem,5vw,5.5rem)] pb-[clamp(3rem,6vw,7rem)] text-[#3a1f17]">
            <div class="{{ $wrap }}">
                <div class="flex items-end justify-between gap-6 border-b border-[#3a1f17]/20 pb-6">
                    <div>
                        <p class="{{ $label }} text-[#a42c3c]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}&nbsp; / &nbsp;DESSERT</p>
                        <h2 class="display display-soft mt-3 text-[clamp(2rem,4.2vw,4.75rem)] leading-[1.06] tracking-[-0.033em]">Manis, hangat, baru dipanggang</h2>
                    </div>
                    <p class="{{ $label }} text-[#a42c3c] max-sm:hidden">{{ $category->menus->count() }} RASA</p>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($category->menus as $menu)
                        <article class="group flex flex-col rounded-[2rem] bg-[#fdf1ea] p-5 shadow-[0_18px_40px_-24px_rgba(122,50,70,0.6)]">
                            <a href="{{ route('menu.show', $menu) }}" class="grid aspect-square place-items-center overflow-hidden rounded-[1.5rem] bg-[#f6cdd5]">
                                <x-photo :name="$menu->image" :alt="$menu->name" class="h-[84%] w-[84%] object-contain drop-shadow-[0_16px_16px_rgba(122,50,70,0.35)] transition-transform duration-500 group-hover:rotate-6 group-hover:scale-105" />
                            </a>
                            <h3 class="display display-soft mt-5 text-2xl leading-tight">{{ $menu->name }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-[#6a4b3e]">{{ $menu->description }}</p>
                            <div class="mt-5 flex items-center justify-between gap-3">
                                <span class="[font-family:var(--figtree-bold)] text-lg font-bold text-[#a42c3c]">{{ $menu->price_label }}</span>
                                @include('partials.order-button', ['menu' => $menu, 'tone' => 'pink'])
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@empty
    <section class="{{ $wrap }} pb-16">
        <p class="rounded-2xl bg-[#3d1824] p-6 text-[#e9cbc1]">Belum ada menu di kategori ini.</p>
    </section>
@endforelse
@endsection