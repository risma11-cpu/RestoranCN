<section aria-labelledby="judul-panduan" class="bg-[#eadfc9]">
    <div class="{{ $wrap }} py-[clamp(1.25rem,2.3vw,2.75rem)]">
        <h2 id="judul-panduan" class="{{ $label }} mb-3 text-[#773242]"><x-section-number :number="7" />PANDUAN RASA SUSHI</h2>
        <dl class="grid grid-cols-2 gap-y-5 md:grid-cols-4">
            @foreach ($menu as $item)
                <div class="pr-3 md:border-r md:border-[#c7b9a1] md:pl-[1.35vw] md:first:pl-0 md:last:border-r-0">
                    <dt class="{{ $label }} text-[#773242]">{{ $item['number'] }} / {{ $item['guide_type'] }}</dt>
                    <dd class="mt-2 [font-family:var(--inter-medium)] text-[clamp(0.875rem,1.16vw,1.375rem)] font-medium leading-[1.12]">{{ $item['guide'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>