@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
@php $rp = fn ($n) => \App\Support\Money::rp($n); @endphp

<section class="px-5 py-8 lg:px-10">
    <h1 class="display display-soft text-4xl leading-none lg:text-6xl">Pesanan</h1>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="mt-6 flex flex-wrap gap-3">
        @if ($filter) <input type="hidden" name="status" value="{{ $filter }}"> @endif
        <label for="q" class="sr-only">Cari pesanan</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Cari kode pesanan, nama pelanggan, atau HP"
               class="min-w-[16rem] flex-1 rounded-full border border-black/15 bg-white px-5 py-3 outline-none focus:border-[#3a1f17]">
        <button type="submit" class="inline-flex min-h-12 items-center rounded-full bg-[#3a1f17] px-7 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Cari</button>
        @if ($q !== '')
            <a href="{{ route('admin.orders.index', array_filter(['status' => $filter])) }}" class="inline-flex min-h-12 items-center rounded-full border border-black/15 px-6 text-sm font-bold hover:bg-white">Reset</a>
        @endif
    </form>

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.orders.index', array_filter(['q' => $q])) }}" class="inline-flex min-h-11 items-center rounded-full px-5 text-sm font-bold {{ ! $filter ? 'bg-[#3a1f17] text-[#fbede6]' : 'bg-white hover:bg-[#f3c2cc]' }}">Semua</a>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'q' => $q])) }}" class="inline-flex min-h-11 items-center gap-2 rounded-full px-5 text-sm font-bold {{ $filter === $key ? 'bg-[#3a1f17] text-[#fbede6]' : 'bg-white hover:bg-[#f3c2cc]' }}">
                {{ $label }} <span class="opacity-60">{{ $counts[$key] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <div class="mt-6 overflow-x-auto rounded-3xl bg-white shadow-sm">
        <table class="w-full min-w-[860px] text-left text-sm">
            <thead class="border-b border-black/10 text-xs tracking-wider text-[#6a4b3e] uppercase">
                <tr>
                    <th class="px-5 py-4">Kode</th>
                    <th class="px-5 py-4">Pelanggan</th>
                    <th class="px-5 py-4">Pengambilan</th>
                    <th class="px-5 py-4">Total</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Tanggal</th>
                    <th class="px-5 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/5">
                @forelse ($orders as $order)
                    <tr class="hover:bg-[#f7efdf]/60">
                        <td class="px-5 py-4 font-bold">{{ $order->code }}</td>
                        <td class="px-5 py-4">{{ $order->user->name }}<br><span class="text-xs text-[#6a4b3e]">{{ $order->recipient_phone }}</span></td>
                        <td class="px-5 py-4">{{ $order->pickup_label }}</td>
                        <td class="px-5 py-4 font-bold">{{ $rp($order->total) }}</td>
                        <td class="px-5 py-4">@include('partials.status-badge', ['status' => $order->status])</td>
                        <td class="px-5 py-4 text-[#6a4b3e]">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4 text-right"><a href="{{ route('admin.orders.show', $order) }}" class="inline-flex min-h-10 items-center rounded-full border border-black/15 px-4 font-bold hover:bg-[#f7efdf]">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-8 text-center text-[#6a4b3e]">{{ $q !== '' ? 'Tidak ada pesanan yang cocok dengan pencarianmu.' : 'Belum ada pesanan di sini.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection