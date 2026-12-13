@php($crimsonPlate = '0.png')
<section id="menu" aria-labelledby="judul-menu" class="{{ $wrap }} pt-[clamp(2.5rem,4.6vw,5.5rem)]">
    <div class="grid items-end gap-3 border-b border-[#d8ccba] pb-[clamp(1.25rem,2vw,2.5rem)] md:grid-cols-[1fr_30%]">
        <div>
            <p class="{{ $label }} mb-3 text-[#a42c3c]"><x-section-number :number="3" />01&nbsp; / &nbsp;SUSHI</p>
            <h2 id="judul-menu" class="display text-[clamp(2.3rem,4.8vw,5.6875rem)] leading-[1.06] tracking-[-0.033em]">Menu andalan CN</h2>
        </div>
        <p class="text-[clamp(0.9375rem,1.22vw,1.4375rem)] leading-[1.45] text-[#57493d]">Satu nigiri dan tiga roll, dari rasa tuna yang lembut hingga udang tempura yang renyah.</p>
    </div>
    <div class="grid grid-cols-1 gap-[clamp(0.75rem,1.27vw,1.5rem)] pt-[clamp(1.25rem,2.3vw,2.75rem)] min-[480px]:grid-cols-2 lg:grid-cols-4">
        @foreach ($menu as $item)
            <article class="min-w-0 rounded-[clamp(0.875rem,1.16vw,1.375rem)] border border-[#d8ccba] bg-[#fff8ec] p-[clamp(0.5rem,0.58vw,0.6875rem)]">
                <a href="#{{ $item['id'] }}" class="group block rounded-xl">
                    <x-photo :name="$item['image']" :alt="$item['title']" :data-fly-from="$item['id'] !== 'crimson' ? $item['id'] : null" :data-fly-to="$item['id'] === 'crimson' ? 'crimson' : null" :data-fly-plate="$item['id'] === 'crimson' ? asset('assets/' . $crimsonPlate) : null" class="aspect-[384/326] w-full rounded-[clamp(0.625rem,1.06vw,1.25rem)] object-cover" />
                    <div class="px-[clamp(0.5rem,0.64vw,0.75rem)] pt-[clamp(1rem,1.6vw,1.875rem)] pb-[clamp(1.25rem,3.2vw,3.8rem)]">
                        <p class="{{ $label }} {{ $item['card_tone'] }} !text-[clamp(0.75rem,0.69vw,0.8125rem)] !tracking-[0.115em]">{{ $item['number'] }}&nbsp; / &nbsp;{{ $item['type'] }}</p>
                        <h3 class="display mt-[clamp(0.45rem,0.98vw,1.15rem)] text-[clamp(1.25rem,2vw,2.375rem)] leading-[1.12] tracking-[-0.024em] group-hover:underline">{{ $item['title'] }}</h3>
                        <p class="mt-[clamp(0.5rem,1.18vw,1.4rem)] text-[clamp(0.875rem,1.11vw,1.3125rem)] leading-[1.42] text-[#57493d]">{{ $item['description'] }}</p>
                    </div>
                </a>
            </article>
        @endforeach
    </div>
    <div class="flex justify-end py-[clamp(0.35rem,1.2vw,1.5rem)]">
        <a href="#dessert" class="{{ $label }} inline-flex min-h-11 items-center text-[#84283d] hover:underline">BERIKUTNYA&nbsp; / &nbsp;COOKIE LOOKIE&nbsp; ↓</a>
    </div>
</section>