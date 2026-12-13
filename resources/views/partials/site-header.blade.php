@php
    $wrap = $wrap ?? 'mx-auto w-full max-w-[1896px] px-[clamp(1.25rem,5.06vw,6rem)]';
    $label = $label ?? 'font-bold [font-family:var(--inter-bold)] text-[clamp(0.75rem,0.85vw,1rem)] leading-[1.18] tracking-[0.16em]';
    $pill = $pill ?? 'inline-flex min-h-11 items-center justify-center rounded-full px-[clamp(1.25rem,1.8vw,2.25rem)] py-3 [font-family:var(--inter-medium)] text-[clamp(0.875rem,1.11vw,1.3125rem)] font-medium';

    $onHome = request()->routeIs('home');
    $base = $onHome ? '' : route('home');
    $links = [
        ['BERANDA', $base . '#beranda'],
        ['MENU', $onHome ? '#menu' : route('menu.index')],
        ['PILIHAN CHEF', $base . '#pilihan-chef'],
        ['DESSERT', $base . '#dessert'],
        ['CARA PESAN', $base . '#cara-pesan'],
    ];

    $account = auth()->check()
        ? (auth()->user()->isAdmin() ? ['ADMIN', route('admin.dashboard')] : ['DASHBOARD', route('dashboard')])
        : ['MASUK', route('login')];
@endphp
<div class="{{ $wrap }}">
    <header class="flex flex-wrap items-center justify-between gap-x-6 border-b border-[#62323c] py-[clamp(0.75rem,1.6vw,2rem)]">
        <input id="nav-toggle" type="checkbox" class="peer sr-only" aria-label="Buka menu navigasi">

        <a href="{{ $onHome ? '#beranda' : route('home') }}" class="inline-flex min-h-11 items-center gap-3 [font-family:var(--inter-bold)] text-[clamp(1rem,1.38vw,1.625rem)] font-bold">
            <span aria-hidden="true" class="grid size-[clamp(2.5rem,2.8vw,3.3125rem)] place-items-center rounded-full bg-[#b73649] text-[clamp(0.875rem,1.16vw,1.375rem)] tracking-[-0.05em]">CN</span>
            Restoran CN
        </a>

        {{-- Navigasi desktop --}}
        <nav aria-label="Navigasi utama" class="hidden lg:flex lg:gap-[clamp(1rem,2.65vw,3.15rem)] {{ $label }} !text-[clamp(0.875rem,0.85vw,1rem)]">
            @foreach ($links as [$name, $href])
                <a href="{{ $href }}" class="flex min-h-11 items-center hover:underline {{ in_array($name, ['MENU', 'DESSERT']) ? 'text-[#f3adab]' : '' }}">{{ $name }}</a>
            @endforeach
        </nav>

        {{-- Akun + tombol (desktop) --}}
        <div class="flex items-center gap-5 max-lg:hidden">
            <a href="{{ $account[1] }}" class="{{ $label }} flex min-h-11 items-center text-[#f3adab] hover:underline !text-[clamp(0.875rem,0.85vw,1rem)]">{{ $account[0] }}</a>
            <a href="{{ route('menu.index') }}" class="{{ $pill }} border border-[#d9a2a0] hover:bg-[#62323c]">Jelajahi menu&nbsp; ↘</a>
        </div>

        {{-- Tombol hamburger (HP & tablet) --}}
        <label for="nav-toggle" aria-label="Menu"
               class="flex size-11 cursor-pointer flex-col items-center justify-center gap-[5px] rounded-full border border-[#d9a2a0] hover:bg-[#62323c] lg:hidden
                      peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[#f3adab]
                      peer-checked:[&>span:nth-child(1)]:translate-y-[7px] peer-checked:[&>span:nth-child(1)]:rotate-45
                      peer-checked:[&>span:nth-child(2)]:opacity-0
                      peer-checked:[&>span:nth-child(3)]:-translate-y-[7px] peer-checked:[&>span:nth-child(3)]:-rotate-45">
            <span class="block h-0.5 w-5 rounded bg-[#fff4e2] transition-all duration-300"></span>
            <span class="block h-0.5 w-5 rounded bg-[#fff4e2] transition-all duration-300"></span>
            <span class="block h-0.5 w-5 rounded bg-[#fff4e2] transition-all duration-300"></span>
        </label>

        {{-- Panel menu (HP & tablet) --}}
        <nav aria-label="Menu seluler" data-no-reveal class="order-last hidden w-full flex-col pt-3 pb-2 max-lg:peer-checked:flex">
            @foreach ($links as [$name, $href])
                <a href="{{ $href }}" data-no-reveal class="{{ $label }} flex min-h-12 items-center border-t border-[#62323c] !text-sm {{ in_array($name, ['MENU', 'DESSERT']) ? 'text-[#f3adab]' : '' }}">{{ $name }}</a>
            @endforeach
            <a href="{{ $account[1] }}" data-no-reveal class="{{ $label }} flex min-h-12 items-center border-t border-[#62323c] !text-sm text-[#f3adab]">{{ $account[0] }}</a>
            <a href="{{ route('menu.index') }}" data-no-reveal class="mt-3 inline-flex min-h-12 items-center justify-center rounded-full border border-[#d9a2a0] text-sm font-bold hover:bg-[#62323c]">Jelajahi menu&nbsp; ↘</a>
        </nav>
    </header>
</div>