<section id="semua-rasa" aria-labelledby="judul-rasa" class="bg-[#e7a1b1] text-[#34190f]">
    <div class="{{ $cookieWrap }} pt-[clamp(2.5rem,7.9vw,9.375rem)] pb-4">
        <p class="{{ $label }} mb-4"><x-section-number :number="11" />INSTAGRAM</p>
        <h2 id="judul-rasa" class="display display-soft mb-[clamp(1.5rem,3.8vw,4.5rem)] text-[clamp(2.25rem,8vw,9.5rem)] leading-none tracking-[-0.022em]">Renyah di luar,<span class="mt-[clamp(0.75rem,3.8vw,4.5rem)] block text-[#84283d]">lumer di dalam.</span></h2>
        <div class="grid gap-[clamp(0.625rem,1vw,1.1875rem)] sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($posts as $post)
                @php($cover = $post['cover'] ?? false)
                <article class="{{ $post['bg'] }} relative isolate aspect-square overflow-hidden rounded-[clamp(0.625rem,0.79vw,0.9375rem)]">
                    <x-photo :name="$post['image']" :alt="$post['title']" :class="'absolute -z-10 ' . $post['position'] . ' ' . ($cover ? 'object-cover' : 'object-contain')" />
                    <div class="p-[7%] {{ $cover ? 'bg-[#34190f]/85' : '' }}">
                        <p class="{{ $cookieBold }} text-[clamp(0.75rem,0.87vw,1.03125rem)] tracking-[0.1em]">{{ $post['label'] }}</p>
                        <h3 class="display display-soft mt-1 text-[clamp(1.25rem,2.11vw,2.5rem)] leading-none tracking-[-0.022em]">{{ $post['title'] }}</h3>
                        @isset($post['price'])
                            <p class="{{ $cookieBold }} mt-1 text-[clamp(0.875rem,1.03vw,1.21875rem)]">{{ $post['price'] }}</p>
                        @endisset
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>