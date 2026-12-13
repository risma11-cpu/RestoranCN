<section aria-labelledby="footer-lookie" class="{{ $cookieBody }} bg-[#3a1f17] text-[#fbede6]">
    <div class="{{ $cookieWrap }} pt-[clamp(2rem,5vw,6rem)]">
        <h2 id="footer-lookie" class="{{ $label }} mb-4 text-[#f3c2cc]"><x-section-number :number="11" />COOKIE LOOKIE</h2>
        <div class="grid gap-5 md:grid-cols-[1fr_1.15fr]">
            <nav aria-label="Navigasi Cookie Lookie" class="{{ $cookieBold }} flex flex-wrap items-start gap-x-5">
                @foreach ([['Susun kotak', '#pilihan-kotak'], ['Semua rasa', '#semua-rasa'], ['Papan dapur', '#papan-dapur']] as [$title, $href])
                    <a href="{{ $href }}" class="inline-flex min-h-11 items-center hover:underline">{{ $title }}</a>
                @endforeach
            </nav>
            <div class="text-[clamp(0.875rem,1.07vw,1.265625rem)] text-[#cfb8ad]">
                <p>© 2026 Restoran CN. Hak cipta dilindungi.</p>
            </div>
        </div>
        <div data-lookie role="img" aria-label="Lookie" class="display display-soft mt-[clamp(1.5rem,4.75vw,5.625rem)] flex items-end justify-center gap-[0.37vw] text-[min(30.38vw,36rem)] leading-none tracking-[-0.022em] text-[#f3c2cc]">
            <span aria-hidden="true" data-lookie-letter>l</span>
            <x-photo name="dca2e.png" alt="" data-lookie-cookie class="aspect-square w-[17.9%] object-contain" />
            <x-photo name="c6504.png" alt="" data-lookie-cookie class="aspect-square w-[17.9%] object-contain" />
            <span aria-hidden="true" data-lookie-letter>kie</span>
        </div>
    </div>
</section>