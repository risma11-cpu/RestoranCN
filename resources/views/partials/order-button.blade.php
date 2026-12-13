@php
    $tone = $tone ?? 'luxe';
    $text = $text ?? 'Pesan';
    $authText = $authText ?? '+ Keranjang';
    $btn = $tone === 'luxe'
        ? 'inline-flex min-h-11 items-center justify-center rounded-full bg-[#f7e7d2] px-6 py-2.5 text-sm font-bold text-[#2d111a] hover:bg-white'
        : 'inline-flex min-h-11 items-center justify-center rounded-full bg-[#3a1f17] px-6 py-2.5 text-sm font-bold text-[#fbede6] hover:bg-[#573228]';
@endphp
@guest
    <a href="{{ route('login') }}" data-login-prompt data-login-name="{{ $menu->name }}"
       data-login-url="{{ route('login') }}" data-register-url="{{ route('register') }}" class="{{ $btn }}">{{ $text }}</a>
@else
    @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.menus.edit', $menu) }}" class="{{ $btn }}">Ubah menu</a>
    @else
        <form method="POST" action="{{ route('cart.store') }}">
            @csrf
            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
            <input type="hidden" name="qty" value="1">
            <button type="submit" class="{{ $btn }}">{{ $authText }}</button>
        </form>
    @endif
@endguest