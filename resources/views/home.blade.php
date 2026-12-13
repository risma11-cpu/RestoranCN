@extends('layouts.app')

@section('content')
@php
    // Gaya yang dipakai berulang (disalin 1:1 dari desain asli)
    $wrap = 'mx-auto w-full max-w-[1896px] px-[clamp(1.25rem,5.06vw,6rem)]';
    $label = 'font-bold [font-family:var(--inter-bold)] text-[clamp(0.75rem,0.85vw,1rem)] leading-[1.18] tracking-[0.16em]';
    $pill = 'inline-flex min-h-11 items-center justify-center rounded-full px-[clamp(1.25rem,1.8vw,2.25rem)] py-3 [font-family:var(--inter-medium)] text-[clamp(0.875rem,1.11vw,1.3125rem)] font-medium';

    $cookieWrap = 'mx-auto w-full max-w-[1896px] px-[clamp(1.25rem,2.32vw,2.75rem)]';
    $cookieBody = '[font-family:var(--figtree-regular)] text-[clamp(0.875rem,1.19vw,1.40625rem)] leading-[1.55]';
    $cookieBold = '[font-family:var(--figtree-bold)] font-bold';
    $cookieHeavy = '[font-family:var(--figtree-extra)] font-extrabold';
    $cookiePill = $cookieBold . ' inline-flex min-h-11 items-center justify-center rounded-full bg-[#3a1f17] px-5 py-3 text-[clamp(0.875rem,1.19vw,1.40625rem)] text-[#fbede6] hover:bg-[#573228]';
@endphp

<a href="#menu" class="sr-only focus:not-sr-only focus:absolute focus:z-10 focus:bg-[#fff4e2] focus:p-4">Lewati ke daftar menu</a>

<div id="beranda" class="bg-[#2d111a] text-[#fff4e2]">
    @include('sections.header')
</div>

<main>
    @include('sections.hero')
    @include('sections.band')
    @include('sections.menu')
    @include('sections.chef')
    @include('sections.guide')
    @include('sections.dessert')
    @include('sections.sweet')
    @include('sections.order')
    @include('sections.lookie')
    @include('sections.instagram')
    @include('sections.boxes')
    @include('sections.closing')
</main>

@include('sections.footer')
@endsection