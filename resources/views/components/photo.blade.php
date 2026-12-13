@props(['name', 'alt' => '', 'class' => '', 'priority' => false])
@php
    // Pakai versi .webp bila ada di samping PNG-nya (lebih ringan).
    $webp = preg_replace('/\.png$/i', '.webp', $name);
    $hasWebp = $webp !== $name && is_file(public_path('assets/' . $webp));
@endphp
@if ($hasWebp)<picture class="contents"><source srcset="{{ asset('assets/' . $webp) }}" type="image/webp">@endif
<img src="{{ asset('assets/' . $name) }}" alt="{{ $alt }}" class="{{ $class }}" loading="{{ $priority ? 'eager' : 'lazy' }}" fetchpriority="{{ $priority ? 'high' : 'auto' }}" decoding="async" data-photo {{ $attributes }}>
@if ($hasWebp)</picture>@endif