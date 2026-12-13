<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Restoran CN') — Restoran CN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght,SOFT,WONK@0,9..144,100..900,0..100,0..1;1,9..144,100..900,0..100,0..1&family=Figtree:wght@400..900&family=Inter:wght@400..800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-clip [font-family:var(--figtree-medium)] @yield('bodyClass', 'bg-[#f7efdf] text-[#24201b]')">

@auth
    {{-- Sudah login: sidebar (admin dan pelanggan punya sidebar sendiri) --}}
    <div class="min-h-screen lg:flex lg:items-start">
        <input id="sidebar-toggle" type="checkbox" class="peer sr-only" aria-label="Buka menu samping">
        <label for="sidebar-toggle" aria-label="Tutup menu samping"
               class="pointer-events-none fixed inset-0 z-40 bg-black/60 opacity-0 transition-opacity peer-checked:pointer-events-auto peer-checked:opacity-100 lg:hidden"></label>

        <aside class="fixed inset-y-0 left-0 z-50 w-[17rem] max-w-[85vw] -translate-x-full bg-[#2d111a] text-[#fff4e2] transition-transform duration-300 peer-checked:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:max-w-none lg:shrink-0 lg:translate-x-0">
            <label for="sidebar-toggle" aria-label="Tutup menu samping"
                   class="absolute top-4 right-3 z-10 grid size-10 cursor-pointer place-items-center rounded-full border border-[#62323c] text-lg hover:bg-[#3a1622] lg:hidden">✕</label>
            @if (auth()->user()->isAdmin())
                @include('partials.admin-sidebar')
            @else
                @include('partials.sidebar')
            @endif
        </aside>

        <div class="min-w-0 flex-1">
            <div class="sticky top-0 z-30 flex items-center justify-between bg-[#2d111a] px-4 py-3 text-[#fff4e2] lg:hidden">
                <label for="sidebar-toggle" class="flex min-h-11 cursor-pointer items-center gap-3 rounded-full border border-[#d9a2a0] px-4 text-sm font-bold">
                    <span aria-hidden="true" class="flex flex-col gap-[4px]">
                        <span class="block h-0.5 w-5 rounded bg-[#fff4e2]"></span>
                        <span class="block h-0.5 w-5 rounded bg-[#fff4e2]"></span>
                        <span class="block h-0.5 w-5 rounded bg-[#fff4e2]"></span>
                    </span>
                    Menu
                </label>
                <span class="[font-family:var(--inter-bold)] font-bold">{{ auth()->user()->isAdmin() ? 'Admin' : 'Restoran CN' }}</span>
            </div>

            @if (session('status'))
                <div class="px-5 pt-5 lg:px-10">
                    <p class="rounded-2xl bg-[#f3c2cc] px-5 py-3 text-sm font-bold text-[#3a1f17]">{{ session('status') }}</p>
                </div>
            @endif

            <main>
                @yield('content')
            </main>

            <footer class="px-5 py-8 text-center text-sm opacity-70 lg:px-10">
                <p>© 2026 Restoran CN</p>
            </footer>
        </div>
    </div>
@else
    {{-- Pengunjung: navbar (hamburger di HP) --}}
    <div class="bg-[#2d111a] text-[#fff4e2]">
        @include('partials.site-header')
    </div>

    @if (session('status'))
        <div class="mx-auto mt-4 max-w-[1200px] px-5">
            <p class="rounded-2xl bg-[#f3c2cc] px-5 py-3 text-sm font-bold text-[#3a1f17]">{{ session('status') }}</p>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-[#62323c] bg-[#2d111a] py-8 text-center text-sm text-[#e9cbc1]">
        <p>© 2026 Restoran CN</p>
    </footer>
@endauth

@stack('scripts')
</body>
</html>