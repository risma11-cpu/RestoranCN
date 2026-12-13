@extends('layouts.page')

@section('title', 'Profil')

@section('content')
@php $input = 'w-full rounded-2xl border border-black/15 px-4 py-3 outline-none focus:border-[#3a1f17]'; @endphp

<section class="mx-auto max-w-[680px] px-5 py-8 lg:px-10">
    <h1 class="display display-soft text-4xl leading-none lg:text-6xl">Profil</h1>
    <p class="mt-3 text-[#6a4b3e]">Data akunmu di Restoran CN.</p>

    <form method="POST" action="{{ route('profile.update') }}" class="mt-8 space-y-5 rounded-3xl bg-white p-6 shadow-sm lg:p-8">
        @csrf @method('PUT')
        <h2 class="display text-2xl">Data diri</h2>

        <div>
            <label for="email" class="mb-1 block text-sm font-bold">Email</label>
            <input id="email" type="email" value="{{ $user->email }}" disabled class="{{ $input }} bg-[#f7efdf] text-[#6a4b3e]">
        </div>
        <div>
            <label for="name" class="mb-1 block text-sm font-bold">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="{{ $input }}">
            @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="phone" class="mb-1 block text-sm font-bold">Nomor HP</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" required class="{{ $input }}">
            @error('phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="inline-flex min-h-12 items-center rounded-full bg-[#3a1f17] px-8 text-sm font-bold text-[#fbede6] hover:bg-[#573228]">Simpan profil</button>
    </form>

    <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-5 rounded-3xl bg-white p-6 shadow-sm lg:p-8">
        @csrf @method('PUT')
        <h2 class="display text-2xl">Ganti kata sandi</h2>

        <div>
            <label for="current_password" class="mb-1 block text-sm font-bold">Kata sandi lama</label>
            <input id="current_password" name="current_password" type="password" required class="{{ $input }}">
            @error('current_password', 'password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-bold">Kata sandi baru (min. 8 karakter)</label>
            <input id="password" name="password" type="password" required class="{{ $input }}">
            @error('password', 'password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-bold">Ulangi kata sandi baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="{{ $input }}">
        </div>
        <button type="submit" class="inline-flex min-h-12 items-center rounded-full border border-black/15 px-8 text-sm font-bold hover:bg-[#f7efdf]">Ganti kata sandi</button>
    </form>
</section>
@endsection