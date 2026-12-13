@extends('layouts.admin')

@section('title', 'Pelanggan')

@section('content')
@php $rp = fn ($n) => \App\Support\Money::rp($n); @endphp

<section class="px-5 py-8 lg:px-10">
    <h1 class="display display-soft text-4xl leading-none lg:text-6xl">Pelanggan</h1>
    <p class="mt-3 text-sm text-[#6a4b3e]">
        {{ $customers->count() }} pelanggan · {{ $customers->where('spent', '>=', $threshold)->count() }} Member Plus
        (total belanja ≥ {{ $rp($threshold) }}).
    </p>

    <form method="GET" action="{{ route('admin.customers.index') }}" class="mt-6 flex flex-wrap gap-3">
        <label for="q" class="sr-only">Cari pelanggan</label>
        <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Cari nama, email, atau HP"
               class="min-w-[16rem] flex-1 rounded-full border border-black/15 bg-white px-5 py-3 outline-none focus:border-[#3a1f17]">
        <button type="submit" class="inline-flex min-h-12 items-center rounded-full bg-[#3a1f17] px-7 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Cari</button>
        @if ($q !== '')
            <a href="{{ route('admin.customers.index') }}" class="inline-flex min-h-12 items-center rounded-full border border-black/15 px-6 text-sm font-bold hover:bg-white">Reset</a>
        @endif
    </form>

    <div class="mt-6 overflow-x-auto rounded-3xl bg-white shadow-sm">
        <table class="w-full min-w-[820px] text-left text-sm">
            <thead class="border-b border-black/10 text-xs tracking-wider text-[#6a4b3e] uppercase">
                <tr>
                    <th class="px-5 py-4">Nama</th>
                    <th class="px-5 py-4">Email</th>
                    <th class="px-5 py-4">HP</th>
                    <th class="px-5 py-4">Pesanan</th>
                    <th class="px-5 py-4">Total belanja</th>
                    <th class="px-5 py-4">Level</th>
                    <th class="px-5 py-4">Bergabung</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/5">
                @forelse ($customers as $customer)
                    <tr class="hover:bg-[#f7efdf]/60">
                        <td class="px-5 py-4 font-bold">{{ $customer->name }}</td>
                        <td class="px-5 py-4">{{ $customer->email }}</td>
                        <td class="px-5 py-4">{{ $customer->phone ?: '-' }}</td>
                        <td class="px-5 py-4">{{ $customer->paid_orders }}</td>
                        <td class="px-5 py-4 font-bold">{{ $rp($customer->spent) }}</td>
                        <td class="px-5 py-4">
                            @if ($customer->spent >= $threshold)
                                <span class="inline-flex rounded-full bg-[#e3c17e] px-3 py-1 text-xs font-extrabold tracking-wider text-[#2d111a]">PLUS</span>
                            @else
                                <span class="inline-flex rounded-full border border-black/15 px-3 py-1 text-xs font-bold tracking-wider">REGULER</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-[#6a4b3e]">{{ $customer->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-8 text-center text-[#6a4b3e]">Tidak ada pelanggan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection