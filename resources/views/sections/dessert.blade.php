<section id="dessert" aria-labelledby="judul-dessert" class="bg-[#f1d2d1] text-[#35201d]">
    <div class="{{ $wrap }} pt-[clamp(2rem,3.85vw,4.6rem)]">
        <div class="grid items-end gap-3 border-b border-[#c49698] pb-[clamp(1.25rem,2vw,2.5rem)] md:grid-cols-[1fr_36%]">
            <div>
                <p class="{{ $label }} mb-3 text-[#84283d]"><x-section-number :number="8" />02&nbsp; / &nbsp;DESSERT</p>
                <h2 id="judul-dessert" class="display text-[clamp(2.55rem,5.6vw,6.625rem)] leading-[1.02] tracking-[-0.038em]">Cookie Lookie</h2>
            </div>
            <p class="display text-[clamp(1.25rem,2.06vw,2.4375rem)] leading-[1.07] tracking-[-0.018em]">Menyediakan menu<br class="hidden md:block" /> lucu juga!!</p>
        </div>
        <div class="grid gap-[clamp(1.25rem,2.85vw,3.375rem)] py-[clamp(1.25rem,2.16vw,2.6rem)] md:grid-cols-[minmax(0,1.43fr)_minmax(0,1fr)]">
            <x-photo name="e0445.png" alt="kotak Cookie Lookie dengan aneka rasa" class="aspect-[970/607] w-full rounded-[clamp(0.875rem,1.16vw,1.375rem)] object-cover" />
            <div>
                <fieldset id="pilih-kotak" class="min-w-0">
                    <legend class="{{ $label }} mb-[clamp(0.75rem,1.55vw,1.85rem)] text-[#84283d]">PILIH UKURAN KOTAK</legend>
                    <div class="grid gap-[clamp(0.5rem,1.16vw,1.375rem)]">
                        @foreach ($boxes as $option)
                            <label class="relative cursor-pointer rounded-[clamp(0.65rem,0.95vw,1.125rem)]">
                                <input id="kotak-{{ $option['quantity'] }}" class="peer sr-only" type="radio" name="kotak" value="{{ $option['quantity'] }}" @checked($box === $option['quantity'])>
                                <span class="flex items-center gap-[clamp(0.75rem,1.26vw,1.5rem)] rounded-[inherit] bg-[#f7dde0] p-[clamp(0.65rem,0.95vw,1.125rem)] peer-checked:bg-[#fff5e7] peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[#84283d]">
                                    <span aria-hidden="true" data-box-tile="{{ $option['quantity'] }}" data-active="{{ $box === $option['quantity'] ? 'true' : 'false' }}" class="display grid size-[clamp(2.75rem,4.48vw,5.375rem)] shrink-0 place-items-center rounded-[clamp(0.45rem,0.64vw,0.75rem)] bg-[#e9bbbf] text-[clamp(1.25rem,2.16vw,2.5625rem)] leading-[1.18] text-[#84283d] data-[active=true]:bg-[#84283d] data-[active=true]:text-[#fff5e7]">{{ $option['quantity'] }}</span>
                                    <span>
                                        <span class="display block text-[clamp(1.125rem,1.9vw,2.25rem)] leading-[1.18] tracking-[-0.02em]">{{ $option['name'] }}</span>
                                        <span class="mt-1 block text-[clamp(0.875rem,1.16vw,1.375rem)] leading-[1.18] text-[#62413d]">{{ $option['details'] }}</span>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="mt-[clamp(1.125rem,2.6vw,3.125rem)] border-t border-[#c49698] pt-[clamp(0.75rem,1.55vw,1.85rem)]">
                    <p class="{{ $label }} text-[#84283d]">VARIAN RASA</p>
                    <p class="display mt-2 text-[clamp(1.125rem,1.64vw,1.9375rem)] leading-[1.18]">Red Velvet&nbsp; / &nbsp;Matcha</p>
                </div>
            </div>
        </div>
        <div class="{{ $label }} flex flex-wrap justify-between gap-2 border-t border-[#c49698] py-[clamp(0.875rem,1.2vw,1.5rem)] text-[#84283d]">
            <span>LOOKIE&nbsp; / &nbsp;COOKIE</span><span>DESSERT&nbsp; / &nbsp;RESTORAN CN</span>
        </div>
    </div>
</section>