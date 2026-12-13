<section id="crimson" aria-labelledby="judul-utama" class="bg-[#2d111a] text-[#fff4e2]">
    <div class="{{ $wrap }}">
        <div class="grid gap-7 pt-[clamp(1.5rem,2vw,2.4rem)] pb-[clamp(1.25rem,2.4vw,2.9rem)] md:grid-cols-[minmax(0,0.61fr)_minmax(0,1fr)] xl:gap-[3vw]">
            <div class="flex flex-col items-start justify-between gap-6 md:pt-[2.1vw]">
                <p class="{{ $label }} text-[#f3adab]"><x-section-number :number="1" />RESTORAN CN&nbsp; / &nbsp;SUSHI &amp; DESSERT</p>
                <h1 id="judul-utama" class="display text-[clamp(2.35rem,4.54vw,5.375rem)] leading-[0.98] tracking-[-0.041em]">Empat sajian,<br />empat karakter.</h1>
                <p class="max-w-[35rem] text-[clamp(1rem,1.43vw,1.6875rem)] leading-[1.44] text-[#e9cbc1]">Dari nigiri tuna akami hingga roll beras hitam, lalu tutup dengan cookie Lookie.</p>
                <a href="#menu" class="{{ $pill }} bg-[#f7e7d2] text-[#2d111a] hover:bg-white">Lihat daftar menu&nbsp; ↓</a>
                <div class="mt-1 w-full max-w-[33.75rem] border-t border-[#62323c] pt-[clamp(0.75rem,1.3vw,1.65rem)]">
                    <p class="{{ $label }} text-[#f3adab]">PILIHAN CHEF&nbsp; / &nbsp;01</p>
                    <p class="display mt-2 text-[clamp(1.4rem,2vw,2.375rem)] leading-[1.12]">Crimson Nigiri</p>
                </div>
            </div>
            <div class="relative self-start">
                                <x-photo name="83ab5.png" alt="Crimson Nigiri" :priority="true" data-fly-from="crimson" class="aspect-[1035/750] w-full rounded-[clamp(0.75rem,1.06vw,1.25rem)] object-cover" />
                <span class="{{ $label }} absolute left-[3%] top-[4%] rounded-full bg-[#2d111a] px-4 py-2 text-[#fce0cd] !text-[clamp(0.75rem,0.69vw,0.8125rem)]">01 / 04 &nbsp; • &nbsp; SIGNATURE</span>
            </div>
        </div>
        <nav aria-label="Sorotan menu" class="grid grid-cols-2 border-t border-[#62323c] md:grid-cols-4 {{ $label }} !text-[clamp(0.875rem,0.85vw,1rem)]">
            @foreach ($menu as $item)
                <a href="#{{ $item['id'] === 'crimson' ? 'menu' : $item['id'] }}" class="flex min-h-11 items-center py-[clamp(0.75rem,1.85vw,2.25rem)] uppercase hover:underline md:last:justify-end {{ $item['id'] === 'crimson' ? 'text-[#f3adab]' : '' }}">{{ $item['number'] }}&nbsp; {{ $item['short'] }}</a>
            @endforeach
        </nav>
    </div>
</section>