@extends('layouts.page')

@section('title', 'Daftar')

@section('content')
<section class="mx-auto max-w-[460px] px-5 pt-14">
    <h1 class="display display-soft text-5xl leading-none">Daftar</h1>
    <p class="mt-3 text-[#6a4b3e]">Buat akun supaya bisa memesan dan melacak pesananmu.</p>

    <form method="POST" action="{{ url('/daftar') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="name" class="mb-1 block text-sm [font-family:var(--figtree-bold)] font-bold">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                   class="w-full rounded-2xl border border-[#34190f]/20 bg-white px-4 py-3 outline-none focus:border-[#34190f]">
            @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="mb-1 block text-sm [font-family:var(--figtree-bold)] font-bold">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="w-full rounded-2xl border border-[#34190f]/20 bg-white px-4 py-3 outline-none focus:border-[#34190f]">
            @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="phone" class="mb-1 block text-sm [font-family:var(--figtree-bold)] font-bold">Nomor HP</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required
                   class="w-full rounded-2xl border border-[#34190f]/20 bg-white px-4 py-3 outline-none focus:border-[#34190f]">
            @error('phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm [font-family:var(--figtree-bold)] font-bold">Kata sandi (min. 8 karakter)</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded-2xl border border-[#34190f]/20 bg-white px-4 py-3 outline-none focus:border-[#34190f]">
            @error('password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm [font-family:var(--figtree-bold)] font-bold">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   class="w-full rounded-2xl border border-[#34190f]/20 bg-white px-4 py-3 outline-none focus:border-[#34190f]">
        </div>
        <button type="submit" class="w-full rounded-full bg-[#3a1f17] px-6 py-3 [font-family:var(--figtree-bold)] font-bold text-[#fbede6] hover:bg-[#573228]">Buat akun</button>
    </form>

    <p class="mt-6 text-sm text-[#6a4b3e]">Sudah punya akun? <a href="{{ route('login') }}" class="[font-family:var(--figtree-bold)] font-bold text-[#34190f] underline">Masuk</a></p>
</section>
@endsection