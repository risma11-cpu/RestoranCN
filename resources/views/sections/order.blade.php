<section id="cara-pesan" aria-labelledby="judul-pesan" class="{{ $cookieBody }} bg-[#3a1f17] text-[#fbede6]">
    <div class="mx-auto max-w-[1896px] px-[clamp(1.25rem,1.69vw,2rem)] pt-[clamp(2rem,3.7vw,4.375rem)] pb-[clamp(1.5rem,2.2vw,2.625rem)]">
        <div class="mb-[clamp(1.5rem,5.5vw,6.5rem)] grid gap-4 md:grid-cols-[53%_34%] md:items-center md:gap-[5.5%]">
            <div>
                <p class="{{ $cookieHeavy }} mb-3 text-[clamp(0.875rem,1.03vw,1.21875rem)] tracking-[0.16em] text-[#f3c2cc]"><x-section-number :number="10" />CARA PESAN</p>
                <h2 id="judul-pesan" class="display display-soft text-[clamp(2rem,3.32vw,3.9375rem)] leading-[1.02] tracking-[-0.022em]">Dari satu klik di ponselmu<br class="hidden xl:block" /> ke kotak di depan pintu.</h2>
            </div>
            <div class="text-[#d5bcb1]">
                                <p class="text-[clamp(0.875rem,1.27vw,1.5rem)]">Pilih menu, bayar langsung di website, dan pesananmu langsung masuk ke dapur.</p>
            </div>
        </div>
        <ol class="grid gap-[clamp(0.875rem,1.48vw,1.75rem)] sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($orderSteps as $index => [$title, $description, $bg])
                <li @if ($index === 1) id="papan-dapur" @endif class="{{ $bg }} flex min-w-0 flex-col gap-2 rounded-[clamp(1rem,2.06vw,2.4375rem)] p-[clamp(1rem,1.69vw,2rem)] text-[#34190f]">
                    <p class="{{ $cookieHeavy }} text-[#6a4b3e]"><span class="sr-only">Langkah </span>0{{ $index + 1 }}</p>
                    <div class="grid aspect-[373/340] w-full place-items-center">
                        @switch($index)
                            @case(0)
                                <div class="grid size-full content-center rounded-[10%] bg-[#3a1f17] px-[5%]"><x-cookie-images :indices="[0, 1, 2, 3, 4, 5]" /></div>
                                @break
                            @case(1)
                                <div class="size-[95%] -rotate-3 rounded-lg bg-[#fffaf6] px-[7%] py-[9%] text-[clamp(0.875rem,1vw,1.1875rem)]">
                                    <p class="{{ $cookieHeavy }} flex flex-wrap items-center justify-center gap-2">LK-1042 <span class="rounded border-2 border-current px-1.5 text-[#a8284a]">BARU</span></p>
                                    <dl class="mt-[8%] grid gap-y-[clamp(0.5rem,1.25vw,1.5rem)]">
                                        <div class="flex justify-between gap-2"><dt class="text-[#6a4b3e]">Isi</dt><dd class="{{ $cookieBold }} text-right" data-box-count>{{ (int) $box }} cookie</dd></div>
                                        <div class="flex justify-between gap-2"><dt class="text-[#6a4b3e]">Kapan</dt><dd class="{{ $cookieBold }} text-right">Jum, 12.00–14.00</dd></div>
                                        <div class="flex justify-between gap-2"><dt class="text-[#6a4b3e]">Cara</dt><dd class="{{ $cookieBold }} text-right">Ambil sendiri</dd></div>
                                    </dl>
                                </div>
                                @break
                            @case(2)
                                <div class="grid w-full gap-4">
                                    <div class="{{ $cookieBold }} flex flex-wrap justify-center gap-1 text-[clamp(0.75rem,0.95vw,1.125rem)]">
                                        @foreach (['Hari ini', 'Besok', 'Jum', 'Sab', 'Min'] as $day)
                                            <span class="rounded-full border px-2 py-0.5 {{ $day === 'Jum' ? 'border-[#3a1f17] bg-[#3a1f17] text-[#fbede6]' : 'border-[#ded5cc] bg-[#fbf5ee]' }}">{{ $day }}</span>
                                        @endforeach
                                    </div>
                                    <div class="rounded-2xl bg-[#e9e2da] p-[5%]"><x-cookie-images :indices="[1, 0, 3]" /></div>
                                </div>
                                @break
                            @case(3)
                                <div class="grid aspect-square w-[68%] place-items-center rounded-[10%] bg-[#d6b48d]">
                                    <span class="display display-soft grid aspect-square w-[47%] -rotate-10 place-items-center rounded-full bg-[#3a1f17] text-[clamp(1rem,1.53vw,1.8125rem)] tracking-[-0.022em] text-[#f3c2cc]">cookie</span>
                                </div>
                                @break
                        @endswitch
                    </div>
                    <h3 class="display display-soft text-[clamp(1.25rem,1.95vw,2.3125rem)] leading-[1.02] tracking-[-0.022em]">{{ $title }}</h3>
                    <p class="text-[#6a4b3e]">{{ $description }}</p>
                    @if ($index === 3)
                        <a href="#pilihan-kotak" class="{{ $cookiePill }} self-start">Susun kotakmu</a>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</section>