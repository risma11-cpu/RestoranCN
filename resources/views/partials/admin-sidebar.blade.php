@php
    $pendingCount = \App\Models\Order::where('status', 'menunggu_konfirmasi')->count();
    $nav = [
        ['Dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard'), null],
        ['Pesanan', route('admin.orders.index'), request()->routeIs('admin.orders.*'), $pendingCount ?: null],
        ['Menu', route('admin.menus.index'), request()->routeIs('admin.menus.*'), null],
        ['Kategori', route('admin.categories.index'), request()->routeIs('admin.categories.*'), null],
        ['Pelanggan', route('admin.customers.index'), request()->routeIs('admin.customers.*'), null],
    ];
@endphp
<div class="flex h-full flex-col overflow-y-auto p-5">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 [font-family:var(--inter-bold)] text-lg font-bold">
        <span aria-hidden="true" class="grid size-11 place-items-center rounded-full bg-[#b73649] text-base tracking-tighter">CN</span>
        Restoran CN
    </a>
    <span class="mt-3 inline-block w-fit rounded-full bg-[#e3c17e] px-3 py-1 text-xs font-extrabold tracking-widest text-[#2d111a]">ADMIN</span>

    <nav aria-label="Navigasi admin" class="mt-6 flex flex-1 flex-col gap-1">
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
        <p class="px-4 pb-2 text-xs text-[#e9cbc1]">{{ auth()->user()->name }}</p>
        <a href="{{ route('menu.index') }}" class="flex min-h-11 items-center rounded-xl px-4 text-sm text-[#e9cbc1] hover:bg-[#3a1622]">Pratinjau menu</a>
        <a href="{{ route('home') }}" class="flex min-h-11 items-center rounded-xl px-4 text-sm text-[#e9cbc1] hover:bg-[#3a1622]">Lihat situs</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex min-h-11 w-full items-center rounded-xl px-4 text-left text-sm text-[#e9cbc1] hover:bg-[#3a1622]">Keluar</button>
        </form>
    </div>
</div>