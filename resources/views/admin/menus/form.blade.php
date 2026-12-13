@extends('layouts.admin')

@section('title', $menu->exists ? 'Ubah menu' : 'Tambah menu')

@section('content')
@php
    $input = 'w-full rounded-2xl border border-black/15 px-4 py-3 outline-none focus:border-[#3a1f17]';
@endphp

<section class="mx-auto max-w-[760px] px-5 py-8 lg:px-10">
    <a href="{{ route('admin.menus.index') }}" class="text-sm font-bold underline">← Semua menu</a>
    <h1 class="display display-soft mt-4 text-4xl leading-none lg:text-5xl">{{ $menu->exists ? 'Ubah menu' : 'Tambah menu' }}</h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $menu->exists ? route('admin.menus.update', $menu) : route('admin.menus.store') }}"
          class="mt-8 space-y-5 rounded-3xl bg-white p-6 shadow-sm lg:p-8">
        @csrf
        @if ($menu->exists) @method('PUT') @endif

        <div>
            <label for="category_id" class="mb-1 block text-sm font-bold">Kategori</label>
            <select id="category_id" name="category_id" class="{{ $input }}">
                <option value="">Pilih kategori…</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $menu->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="name" class="mb-1 block text-sm font-bold">Nama menu</label>
            <input id="name" name="name" type="text" value="{{ old('name', $menu->name) }}" class="{{ $input }}">
            @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="mb-1 block text-sm font-bold">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="{{ $input }}">{{ old('description', $menu->description) }}</textarea>
            @error('description') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="price" class="mb-1 block text-sm font-bold">Harga (rupiah, tanpa titik)</label>
            <input id="price" name="price" type="number" min="0" step="1000" value="{{ old('price', $menu->price) }}" class="{{ $input }}">
            @error('price') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="image" class="mb-1 block text-sm font-bold">Gambar (JPG, PNG, atau WebP, maks. 4 MB)</label>
            @if ($menu->image)
                <div class="mb-3 grid size-28 place-items-center rounded-2xl bg-[#f6cdd5]">
                    <x-photo :name="$menu->image" :alt="$menu->name" class="h-[85%] w-[85%] object-contain" />
                </div>
                <p class="mb-2 text-xs text-[#6a4b3e]">Biarkan kosong kalau tidak ingin mengganti gambar.</p>
            @endif
            <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" class="{{ $input }}">
            @error('image') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-3 text-sm font-bold">
            <input type="hidden" name="is_available" value="0">
            <input type="checkbox" name="is_available" value="1" class="size-5" @checked(old('is_available', $menu->is_available))>
            Tampilkan di menu pelanggan
        </label>

        <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" class="inline-flex min-h-12 items-center rounded-full bg-[#3a1f17] px-8 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Simpan</button>
            <a href="{{ route('admin.menus.index') }}" class="inline-flex min-h-12 items-center rounded-full border border-black/15 px-8 text-sm font-bold hover:bg-[#f7efdf]">Batal</a>
        </div>
    </form>
</section>
@endsection