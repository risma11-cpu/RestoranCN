@php
    $user = auth()->user();
    $cartCount = \App\Support\Cart::count();
    $unread = $user->userNotifications()->whereNull('read_at')->count();
    $nav = [
        ['Dashboard', route('dashboard'), request()->routeIs('dashboard'), null],
        ['Jelajahi menu', route('menu.index'), request()->routeIs('menu.*'), null],
        ['Keranjang', route('cart.index'), request()->routeIs('cart.*') || request()->routeIs('checkout.*'), $cartCount ?: null],
        ['Pesanan saya', route('orders.index'), request()->routeIs('orders.*'), null],
        ['Notifikasi', route('notifications.index'), request()->routeIs('notifications.*'), $unread ?: null],
        ['Profil', route('profile.edit'), request()->routeIs('profile.*'), null],
    ];
@endphp
<div class="flex h-full flex-col overflow-y-auto p-5">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 [font-family:var(--inter-bold)] text-lg font-bold">
        <span aria-hidden="true" class="grid size-11 place-items-center rounded-full bg-[#b73649] text-base tracking-tighter">CN</span>
        Restoran CN
    </a>

    <div class="mt-8 rounded-2xl border border-[#62323c] bg-[#3a1622] p-4">
        <p class="text-xs tracking-[0.16em] text-[#f3adab] uppercase">Halo,</p>
        <p class="display mt-1 text-xl leading-tight">{{ \Illuminate\Support\Str::before($user->name, ' ') }}</p>
        @if ($user->isPlus())
            <span class="mt-3 inline-block rounded-full bg-[#e3c17e] px-3 py-1 text-xs font-extrabold tracking-widest text-[#2d111a]">MEMBER PLUS</span>
        @else
            <span class="mt-3 inline-block rounded-full border border-[#d9a2a0] px-3 py-1 text-xs font-bold tracking-widest">REGULER</span>
        @endif
    </div>

    <nav aria-label="Navigasi akun" class="mt-6 flex flex-1 flex-col gap-1">
        @foreach ($nav as [$name, $href, $active, $badge])
            <a href="{{ $href }}" class="flex min-h-11 items-center justify-between rounded-xl px-4 text-sm font-bold {{ $active ? 'bg-[#62323c] text-white' : 'text-[#e9cbc1] hover:bg-[#3a1622]' }}">
                <span>{{ $name }}</span>
                @if ($badge)
                    <span class="grid min-w-6 place-items-center rounded-full bg-[#b73649] px-1.5 text-xs">{{ $badge }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="mt-6 border-t border-[#62323c] pt-4">
        <a href="{{ route('home') }}" class="flex min-h-11 items-center rounded-xl px-4 text-sm text-[#e9cbc1] hover:bg-[#3a1622]">Beranda situs</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex min-h-11 w-full items-center rounded-xl px-4 text-left text-sm text-[#e9cbc1] hover:bg-[#3a1622]">Keluar</button>
        </form>
    </div>
</div>