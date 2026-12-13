@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
@php $input = 'rounded-2xl border border-black/15 px-4 py-3 outline-none focus:border-[#3a1f17]'; @endphp

<section class="mx-auto max-w-[760px] px-5 py-8 lg:px-10">
    <h1 class="display display-soft text-4xl leading-none lg:text-6xl">Kategori</h1>
    <p class="mt-3 text-sm text-[#6a4b3e]">Kategori "sushi" tampil bertema mewah dan kategori lain bertema pink di halaman menu pelanggan.</p>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-6 flex flex-wrap items-start gap-3 rounded-3xl bg-white p-5 shadow-sm">
        @csrf
        <div class="min-w-[14rem] flex-1">
            <label for="new-name" class="sr-only">Nama kategori baru</label>
            <input id="new-name" name="name" type="text" value="{{ old('name') }}" placeholder="Nama kategori baru" class="{{ $input }} w-full">
            @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="inline-flex min-h-12 items-center rounded-full bg-[#3a1f17] px-6 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">+ Tambah</button>
    </form>

    <div class="mt-6 space-y-3">
        @foreach ($categories as $category)
            <div class="flex flex-wrap items-center gap-3 rounded-3xl bg-white p-4 shadow-sm">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex min-w-[14rem] flex-1 items-center gap-3">
                    @csrf @method('PUT')
                    <label for="cat-{{ $category->id }}" class="sr-only">Nama kategori</label>
                    <input id="cat-{{ $category->id }}" name="name" type="text" value="{{ $category->name }}" class="{{ $input }} min-w-0 flex-1">
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-full border border-black/15 px-5 text-sm font-bold hover:bg-[#f7efdf]">Simpan</button>
                </form>
                <span class="text-sm text-[#6a4b3e]">{{ $category->menus_count }} menu</span>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-full border border-red-200 px-5 text-sm font-bold text-red-700 hover:bg-red-50">Hapus</button>
                </form>
            </div>
        @endforeach
    </div>
</section>
@endsection