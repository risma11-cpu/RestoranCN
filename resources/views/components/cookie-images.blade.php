@props(['indices'])
@php($flavors = config('restoran.flavors'))
<div class="grid w-full grid-cols-3 gap-[5%]">
    @foreach ($indices as $index)
        <x-photo :name="$flavors[$index][0]" :alt="$flavors[$index][1]" class="aspect-square w-full object-contain" />
    @endforeach
</div>