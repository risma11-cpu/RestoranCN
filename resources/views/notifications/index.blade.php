@extends('layouts.page')

@section('title', 'Notifikasi')

@section('content')
@php
    /** Warna kartu menurut jenis notifikasi (dibaca dari judulnya, termasuk notifikasi lama). */
    $tones = [
        'batal' => ['new' => 'bg-red-200 border-red-600', 'read' => 'bg-red-50 border-red-400 hover:bg-red-100', 'chip' => 'bg-red-600 text-white', 'text' => 'text-red-900'],
        'kirim' => ['new' => 'bg-sky-200 border-blue-600', 'read' => 'bg-sky-50 border-blue-400 hover:bg-sky-100', 'chip' => 'bg-blue-600 text-white', 'text' => 'text-blue-900'],
        'selesai' => ['new' => 'bg-green-200 border-green-600', 'read' => 'bg-green-50 border-green-500 hover:bg-green-100', 'chip' => 'bg-green-600 text-white', 'text' => 'text-green-900'],
        'siap' => ['new' => 'bg-amber-200 border-amber-500', 'read' => 'bg-amber-50 border-amber-400 hover:bg-amber-100', 'chip' => 'bg-amber-500 text-white', 'text' => 'text-amber-900'],
        'proses' => ['new' => 'bg-violet-200 border-violet-600', 'read' => 'bg-violet-50 border-violet-400 hover:bg-violet-100', 'chip' => 'bg-violet-600 text-white', 'text' => 'text-violet-900'],
        'lain' => ['new' => 'bg-[#f3c2cc] border-[#b73649]', 'read' => 'bg-white border-black/10 hover:bg-[#f7efdf]', 'chip' => 'bg-[#b73649] text-white', 'text' => 'text-[#3a1f17]'],
    ];

    $kind = function (string $title): string {
        $t = strtolower($title);
        return match (true) {
            str_contains($t, 'dibatalkan') => 'batal',
            str_contains($t, 'sedang diantar'), str_contains($t, 'pengiriman') => 'kirim',
            str_contains($t, 'sudah diantar'), str_contains($t, 'sudah diambil'), str_contains($t, 'selesai') => 'selesai',
            str_contains($t, 'siap') => 'siap',
            str_contains($t, 'diproses'), str_contains($t, 'dimasak') => 'proses',
            default => 'lain',
        };
    };
@endphp

<section class="mx-auto max-w-[760px] px-5 py-8 lg:px-10">
    <h1 class="display display-soft text-4xl leading-none lg:text-6xl">Notifikasi</h1>
    <p class="mt-3 text-[#6a4b3e]">Kabar terbaru tentang pesananmu.</p>

    <div class="mt-6 space-y-3">
        @forelse ($notifications as $n)
            @php
                $isNew = $n->read_at === null || $n->read_at->gte(now()->subSeconds(5));
                $tone = $tones[$kind($n->title)];
            @endphp
            <a href="{{ $n->order ? route('orders.show', $n->order) : '#' }}"
               class="block rounded-3xl border-l-[6px] p-5 shadow-sm transition-colors {{ $isNew ? $tone['new'] : $tone['read'] }}">
                <div class="flex items-center justify-between gap-3">
                    <p class="flex items-center gap-2 font-bold {{ $tone['text'] }}">
                        {{ $n->title }}
                        @if ($isNew)
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-extrabold tracking-wider {{ $tone['chip'] }}">BARU</span>
                        @endif
                    </p>
                    <p class="shrink-0 text-xs text-[#6a4b3e]">{{ $n->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <p class="mt-1 text-sm text-[#3a1f17]/80">{{ $n->body }}</p>
            </a>
        @empty
            <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                <p class="text-[#6a4b3e]">Belum ada notifikasi. Kabar status pesananmu akan muncul di sini.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection