<section id="pilihan-kotak" aria-labelledby="judul-kotak" class="{{ $cookieBody }} bg-[#fbf5ee] text-[#34190f]">
    <div class="{{ $cookieWrap }} py-[clamp(2.5rem,6.85vw,8.125rem)]">
        <h2 id="judul-kotak" class="{{ $label }} mb-5"><x-section-number :number="12" />PILIHAN KOTAK</h2>
        <div role="group" aria-labelledby="judul-kotak" class="grid gap-[clamp(1.5rem,2.95vw,3.5rem)] sm:grid-cols-3">
            @foreach ($boxes as $option)
                <button type="button" data-box-button="{{ $option['quantity'] }}" aria-pressed="{{ $box === $option['quantity'] ? 'true' : 'false' }}" class="group min-w-0 cursor-pointer rounded-xl pb-3 text-center">
                    <span class="relative block aspect-[565/540]">
                        <span aria-hidden="true" class="display display-soft absolute -top-[4%] right-0 text-[clamp(4.5rem,15.7vw,18.625rem)] leading-none tracking-[-0.022em] {{ $option['color'] }}">{{ (int) $option['quantity'] }}</span>
                        <img alt="" src="{{ asset('assets/' . $option['shadow']) }}" width="{{ $option['shadow_width'] }}" height="50" style="width: {{ round($option['shadow_width'] / 565 * 100, 4) }}%" class="absolute top-[95.4%] h-auto {{ $option['shadow_position'] }}" />
                        <x-photo :name="$option['image']" alt="" :class="'absolute bottom-0 object-contain ' . $option['image_position']" />
                    </span>
                    <span class="display display-soft mt-[5%] block text-[clamp(1.25rem,2vw,2.375rem)] leading-none tracking-[-0.022em] group-hover:underline group-aria-pressed:underline">{{ $option['name'] }}</span>
                    <span class="mt-2 flex flex-wrap justify-center gap-x-2 text-[clamp(0.875rem,1.35vw,1.59375rem)]">
                        <span class="[font-family:var(--figtree-semi)] font-semibold">{{ (int) $option['quantity'] }} cookie</span>
                        <span class="{{ $cookieHeavy }} text-[#a8284a]">{{ $option['price'] }}</span>
                    </span>
                    <span class="mt-1 block text-[#6a4b3e]">{{ $option['note'] }}</span>
                </button>
            @endforeach
        </div>
    </div>
</section>