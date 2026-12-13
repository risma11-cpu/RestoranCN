@php
    $colors = [
        'menunggu_pembayaran' => 'bg-amber-100 text-amber-900',
        'menunggu_konfirmasi' => 'bg-sky-100 text-sky-900',
        'diproses' => 'bg-violet-100 text-violet-900',
        'siap_diambil' => 'bg-emerald-100 text-emerald-900',
        'dalam_pengiriman' => 'bg-indigo-100 text-indigo-900',
        'selesai' => 'bg-green-200 text-green-900',
        'dibatalkan' => 'bg-red-100 text-red-900',
    ];
@endphp
<span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $colors[$status] ?? 'bg-gray-100 text-gray-800' }}">{{ \App\Models\Order::STATUSES[$status] ?? $status }}</span>