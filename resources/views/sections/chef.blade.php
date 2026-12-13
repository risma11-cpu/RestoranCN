@php($plates = ['emerald' => '1.png', 'golden' => '2.png', 'midnight' => '3.png'])
<section id="pilihan-chef" aria-label="Pilihan chef">
    @foreach (array_slice($menu, 1) as $index => $item)
        @php($reverse = $item['id'] === 'golden')
        <article id="{{ $item['id'] }}" class="{{ $item['tone'] }} text-[#fff4e2]">
            <div class="{{ $wrap }} grid items-center gap-[clamp(1.5rem,3.2vw,4rem)] py-[clamp(1.75rem,2.96vw,3.5rem)] {{ $reverse ? 'md:grid-cols-[1.24fr_1fr]' : 'md:grid-cols-[0.55fr_1fr]' }}">
                <div class="{{ $reverse ? 'md:order-2' : '' }}">
                    <p class="{{ $label }} {{ $item['accent'] }}"><x-section-number :number="$index + 4" />{{ $item['number'] }}&nbsp; / &nbsp;PILIHAN CHEF</p>
                    <h2 class="display my-[clamp(0.75rem,2.2vw,2.6rem)] text-[clamp(2.65rem,5.48vw,6.5rem)] leading-[0.91] tracking-[-0.035em]">{{ $item['short'] }}<br />{{ $item['second'] }}</h2>
                    <p class="max-w-[37rem] text-[clamp(0.9375rem,1.27vw,1.5rem)] leading-[1.42] text-[#f1e8db]">{{ $item['feature'] }}</p>
                    <p class="{{ $label }} {{ $item['accent'] }} {{ $item['rule'] }} mt-[clamp(1.25rem,3.7vw,4.4rem)] max-w-[36rem] border-t pt-[clamp(0.75rem,1.65vw,2rem)] !tracking-[0.107em]">{{ $item['ingredients'] }}</p>
                </div>
                <x-photo :name="$item['image']" :alt="$item['title']" :data-fly-to="$item['id']" :data-fly-plate="asset('assets/' . $plates[$item['id']])" :class="'w-full rounded-[clamp(0.75rem,1.06vw,1.25rem)] object-cover ' . ($reverse ? 'aspect-[917/538]' : 'aspect-[1065/538]')" />
            </div>
        </article>
    @endforeach
</section>