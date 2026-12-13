@extends('layouts.admin')

@section('title', 'Menu')

@section('content')
@php $rp = fn ($n) => \App\Support\Money::rp($n); @endphp

<section class="px-5 py-8 lg:px-10">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <h1 class="display display-soft text-4xl leading-none lg:text-6xl">Menu</h1>
        <a href="{{ route('admin.menus.create') }}" class="inline-flex min-h-11 items-center rounded-full bg-[#3a1f17] px-6 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">+ Tambah menu</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-3xl bg-white shadow-sm">
        <table class="w-full min-w-[780px] text-left text-sm">
            <thead class="border-b border-black/10 text-xs tracking-wider text-[#6a4b3e] uppercase">
                <tr>
                    <th class="px-5 py-4">Menu</th>
                    <th class="px-5 py-4">Kategori</th>
                    <th class="px-5 py-4">Harga</th>
                    <th class="px-5 py-4">Tampil</th>
                    <th class="px-5 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-black/5">
                @forelse ($menus as $menu)
                    <tr class="hover:bg-[#f7efdf]/60">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="grid size-14 shrink-0 place-items-center rounded-xl {{ $menu->category->slug === 'sushi' ? 'bg-[#3a1622]' : 'bg-[#f6cdd5]' }}">
                                    @if ($menu->image)
                                        <x-photo :name="$menu->image" :alt="$menu->name" class="h-[85%] w-[85%] object-contain" />
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold">{{ $menu->name }}</p>
                                    <p class="max-w-[22rem] truncate text-xs text-[#6a4b3e]">{{ $menu->description }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3">{{ $menu->category->name }}</td>
                        <td class="px-5 py-3 font-bold">{{ $rp($menu->price) }}</td>
                        <td class="px-5 py-3">
                            <form method="POST" action="{{ route('admin.menus.toggle', $menu) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="inline-flex min-h-9 items-center rounded-full px-4 text-xs font-bold {{ $menu->is_available ? 'bg-green-200 text-green-900' : 'bg-gray-200 text-gray-700' }}">{{ $menu->is_available ? 'Tampil' : 'Disembunyikan' }}</button>
                            </form>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="inline-flex min-h-10 items-center rounded-full border border-black/15 px-4 font-bold hover:bg-[#f7efdf]">Ubah</a>
                                <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" onsubmit="return confirm('Hapus menu {{ $menu->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex min-h-10 items-center rounded-full border border-red-200 px-4 font-bold text-red-700 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-[#6a4b3e]">Belum ada menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection