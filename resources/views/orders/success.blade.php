<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran berhasil — Restoran CN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght,SOFT,WONK@0,9..144,100..900,0..100,0..1&family=Figtree:wght@400..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body { font-family: 'Figtree', system-ui, sans-serif; }
        .serif { font-family: 'Fraunces', Georgia, serif; }
        @keyframes pop { 0% { transform: scale(0); opacity: 0; } 60% { transform: scale(1.15); opacity: 1; } 100% { transform: scale(1); } }
        @keyframes rise { from { transform: translateY(18px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes ring { from { transform: scale(.6); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes glow { 0%, 100% { box-shadow: 0 0 0 0 rgba(243,194,204,.35); } 50% { box-shadow: 0 0 0 18px rgba(243,194,204,0); } }
        .a-ring { animation: ring .5s cubic-bezier(.2,.9,.3,1.2) both, glow 2.4s ease-out .8s 2; }
        .a-pop { animation: pop .6s cubic-bezier(.2,.9,.3,1.2) .15s both; }
        .a-rise { animation: rise .55s ease-out both; }
        .roll { font-variant-numeric: tabular-nums; }
        .roll .col { display: inline-block; height: 1em; line-height: 1; overflow: hidden; vertical-align: top; }
        .roll .strip { display: block; transition: transform 1.5s cubic-bezier(.16, 1, .3, 1); }
        .roll .strip span { display: block; height: 1em; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        @media (prefers-reduced-motion: reduce) {
            .a-ring, .a-pop, .a-rise { animation: none; }
            .roll .strip { transition: none; }
        }
    </style>
</head>
<body class="min-h-screen overflow-x-clip bg-[#2d111a] text-[#fff4e2]">
@php
    $rp = fn ($n) => \App\Support\Money::rp($n);
    $paymentNames = ['qris' => 'QRIS', 'transfer' => 'Transfer bank', 'ewallet' => 'E-Wallet'];
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $paid = $order->paid_at;
    $when = $paid->day . ' ' . $months[$paid->month - 1] . ' ' . $paid->year . ', ' . $paid->format('H.i');
@endphp

{{-- Latar: burgundy hero dengan cahaya merah muda --}}
<div aria-hidden="true" class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_50%_18%,#7a2a3e_0%,#4a1a28_38%,#2d111a_72%)]"></div>
<div aria-hidden="true" class="pointer-events-none fixed inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-[#1f0a11] to-transparent"></div>

<canvas id="confetti" class="pointer-events-none fixed inset-0 z-30" aria-hidden="true"></canvas>

<main class="relative z-20 mx-auto flex min-h-screen w-full max-w-[440px] flex-col items-center px-5 pt-14 pb-8">
    <div class="flex w-full flex-1 flex-col items-center justify-center">
        <div id="badge" class="a-ring grid size-36 place-items-center rounded-full bg-[#f3c2cc]/20">
            <div class="a-pop grid size-24 place-items-center rounded-full bg-[#fbf3ea] shadow-[0_10px_30px_-8px_rgba(0,0,0,.6)]">
                <svg viewBox="0 0 24 24" class="size-12 text-[#b73649]" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
            </div>
        </div>

        <h1 class="serif a-rise mt-8 text-center text-[1.9rem] leading-tight font-bold" style="animation-delay:.35s">Pembayaran berhasil!</h1>

        <p id="roll" class="roll serif a-rise mt-3 text-[3.25rem] leading-none font-bold text-[#e3c17e]" style="animation-delay:.45s"
           data-total="{{ (int) $order->total }}" aria-label="{{ $rp($order->total) }}">{{ $rp($order->total) }}</p>

        <p class="a-rise mt-3 text-sm text-[#e9cbc1]" style="animation-delay:.55s">Restoran CN · {{ $when }}</p>

        <div class="a-rise mt-7 w-full rounded-2xl border border-[#c9a15b]/40 bg-[#fbf3ea] p-5 text-[#3a1f17] shadow-[0_24px_50px_-24px_rgba(0,0,0,.7)]" style="animation-delay:.65s">
            <dl class="space-y-3 text-[0.95rem]">
                <div class="flex justify-between gap-4"><dt class="text-[#7a5a4d]">No. pesanan</dt><dd class="font-extrabold">{{ $order->code }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-[#7a5a4d]">Metode bayar</dt><dd class="font-bold">{{ $paymentNames[$order->payment_method] ?? $order->payment_method }} (simulasi)</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-[#7a5a4d]">Pengambilan</dt><dd class="text-right font-bold">{{ $order->pickup_label }}</dd></div>
            </dl>

            <details class="group mt-4 border-t border-[#3a1f17]/15 pt-4">
                <summary class="flex min-h-11 cursor-pointer items-center justify-between font-extrabold text-[#b73649]">
                    Rincian pembayaran
                    <svg viewBox="0 0 24 24" class="size-5 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                </summary>
                <ul class="mt-2 space-y-2 text-sm">
                    @foreach ($order->items as $item)
                        <li class="flex justify-between gap-4">
                            <span>{{ $item->quantity }} × {{ $item->name }}</span>
                            <span class="shrink-0 font-bold">{{ $rp($item->subtotal) }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="mt-3 space-y-2 border-t border-[#3a1f17]/15 pt-3 text-sm">
                    <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ $rp($order->subtotal) }}</dd></div>
                    @if ($order->discount > 0)
                        <div class="flex justify-between text-[#2f7a4b]"><dt>Diskon Plus</dt><dd>− {{ $rp($order->discount) }}</dd></div>
                    @endif
                    <div class="flex justify-between"><dt>Ongkir</dt><dd>{{ $order->shipping_fee > 0 ? $rp($order->shipping_fee) : 'Gratis' }}</dd></div>
                    <div class="flex justify-between border-t border-[#3a1f17]/15 pt-2 text-base font-extrabold"><dt>Total</dt><dd>{{ $rp($order->total) }}</dd></div>
                </dl>
            </details>
        </div>
    </div>

    <div class="a-rise mt-8 w-full" style="animation-delay:.8s">
        <a href="{{ route('orders.show', $order) }}" class="flex min-h-14 w-full items-center justify-center rounded-full bg-[#b73649] text-lg font-extrabold text-white shadow-[0_14px_30px_-12px_rgba(183,54,73,.8)] hover:bg-[#c9435a] active:scale-[.98]">Selesai</a>
        <a href="{{ route('orders.receipt', $order) }}" target="_blank" rel="noopener" class="mt-3 flex min-h-11 items-center justify-center text-sm font-bold text-[#f3c2cc] underline">Lihat struk</a>
    </div>
</main>

<script>
(function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Angka berputar (rolling number) ---------- */
    var roll = document.getElementById('roll');
    var total = parseInt(roll.dataset.total, 10) || 0;
    var text = total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    var html = '<span aria-hidden="true">Rp';
    text.split('').forEach(function (ch) {
        if (ch === '.') { html += '.'; return; }
        var s = '';
        for (var d = 0; d <= 9; d++) s += '<span>' + d + '</span>';
        html += '<span class="col"><span class="strip" data-d="' + ch + '">' + s + '</span></span>';
    });
    html += '</span>';
    roll.innerHTML = html;
    roll.querySelectorAll('.strip').forEach(function (el, i) {
        if (reduce) { el.style.transform = 'translateY(-' + el.dataset.d + 'em)'; return; }
        el.style.transitionDelay = (0.5 + i * 0.1) + 's';
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                el.style.transform = 'translateY(-' + el.dataset.d + 'em)';
            });
        });
    });

    if (reduce) return;

    /* ---------- Konfeti (warna tema) ---------- */
    var cv = document.getElementById('confetti');
    var ctx = cv.getContext('2d');
    var badge = document.getElementById('badge');
    var W, H, dpr = Math.min(window.devicePixelRatio || 1, 2);
    function size() {
        W = window.innerWidth; H = window.innerHeight;
        cv.width = W * dpr; cv.height = H * dpr;
        cv.style.width = W + 'px'; cv.style.height = H + 'px';
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    size();
    window.addEventListener('resize', size);

    var colors = ['#b73649', '#e5566b', '#f3c2cc', '#e3c17e', '#c9a15b', '#fbf3ea', '#f3adab', '#ffffff'];
    var ps = [], frame = 0, running = false;

    function pick() { return colors[Math.floor(Math.random() * colors.length)]; }

    function burst(n) {
        var r = badge.getBoundingClientRect();
        var ox = r.left + r.width / 2, oy = r.top + r.height / 2;
        for (var i = 0; i < n; i++) {
            var a = Math.random() * Math.PI * 2, s = 5 + Math.random() * 11;
            ps.push({ x: ox, y: oy, vx: Math.cos(a) * s, vy: Math.sin(a) * s - 6,
                w: 6 + Math.random() * 6, h: 4 + Math.random() * 5,
                rot: Math.random() * 6.28, vr: (Math.random() - 0.5) * 0.4,
                c: pick(), life: 0, max: 170 + Math.random() * 90 });
        }
        start();
    }

    function rain() {
        for (var i = 0; i < 2; i++) {
            ps.push({ x: Math.random() * W, y: -10, vx: (Math.random() - 0.5) * 2, vy: 1 + Math.random() * 2,
                w: 6 + Math.random() * 6, h: 4 + Math.random() * 5,
                rot: Math.random() * 6.28, vr: (Math.random() - 0.5) * 0.3,
                c: pick(), life: 0, max: 260 + Math.random() * 100 });
        }
    }

    function tick() {
        ctx.clearRect(0, 0, W, H);
        frame++;
        if (frame > 20 && frame < 130) rain();
        for (var i = ps.length - 1; i >= 0; i--) {
            var p = ps[i];
            p.vx *= 0.985; p.vy += 0.26; p.vy *= 0.99;
            p.x += p.vx; p.y += p.vy; p.rot += p.vr; p.life++;
            if (p.life > p.max || p.y > H + 30) { ps.splice(i, 1); continue; }
            var left = p.max - p.life;
            ctx.globalAlpha = left < 40 ? left / 40 : 1;
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rot);
            ctx.fillStyle = p.c;
            ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
            ctx.restore();
        }
        ctx.globalAlpha = 1;
        if (ps.length || frame < 130) { requestAnimationFrame(tick); } else { running = false; ctx.clearRect(0, 0, W, H); }
    }

    function start() { if (!running) { running = true; requestAnimationFrame(tick); } }

    setTimeout(function () { burst(150); }, 350);
    setTimeout(function () { burst(70); }, 950);
})();
</script>
</body>
</html>