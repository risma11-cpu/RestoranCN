@extends('layouts.page')

@section('title', 'Masuk')

@section('content')
<section class="mx-auto max-w-[460px] px-5 pt-14">
    <h1 class="display display-soft text-5xl leading-none">Masuk</h1>
    <p class="mt-3 text-[#6a4b3e]">Masuk dulu untuk memesan menu favoritmu.</p>

    <form method="POST" action="{{ url('/masuk') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-1 block text-sm [font-family:var(--figtree-bold)] font-bold">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-2xl border border-[#34190f]/20 bg-white px-4 py-3 outline-none focus:border-[#34190f]">
            @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm [font-family:var(--figtree-bold)] font-bold">Kata sandi</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded-2xl border border-[#34190f]/20 bg-white px-4 py-3 outline-none focus:border-[#34190f]">
            @error('password') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" value="1" class="size-4"> Ingat saya
        </label>
        <button type="submit" class="w-full rounded-full bg-[#3a1f17] px-6 py-3 [font-family:var(--figtree-bold)] font-bold text-[#fbede6] hover:bg-[#573228]">Masuk</button>
    </form>

    <p class="mt-6 text-sm text-[#6a4b3e]">Belum punya akun? <a href="{{ route('register') }}" class="[font-family:var(--figtree-bold)] font-bold text-[#34190f] underline">Daftar</a></p>
</section>
@endsection