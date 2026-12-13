<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $order->code }} — Restoran CN</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; background: #f1ebe0; color: #24201b; font: 14px/1.5 system-ui, -apple-system, 'Segoe UI', sans-serif; }
        .paper { max-width: 420px; margin: 0 auto; padding: 28px 24px; background: #fff; border-radius: 12px; box-shadow: 0 10px 30px -15px rgba(0,0,0,.3); }
        h1 { margin: 0; font-size: 22px; text-align: center; letter-spacing: .02em; }
        .sub { margin: 2px 0 0; text-align: center; color: #6a4b3e; font-size: 12px; }
        hr { border: 0; border-top: 1px dashed #bbb; margin: 16px 0; }
        .row { display: flex; justify-content: space-between; gap: 12px; }
        .muted { color: #6a4b3e; font-size: 12px; }
        .item { margin-bottom: 8px; }
        .total { font-size: 17px; font-weight: 700; }
        .center { text-align: center; }
        .actions { max-width: 420px; margin: 16px auto 0; display: flex; gap: 8px; justify-content: center; }
        .btn { display: inline-block; padding: 10px 20px; border-radius: 999px; border: 0; background: #3a1f17; color: #fbede6; font: inherit; font-weight: 700; text-decoration: none; cursor: pointer; }
        .btn.light { background: #fff; color: #24201b; border: 1px solid #ccc; }
        @media print {
            body { background: #fff; padding: 0; }
            .paper { box-shadow: none; border-radius: 0; max-width: none; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
@php
    $rp = fn ($n) => \App\Support\Money::rp($n);
    $paymentNames = ['qris' => 'QRIS', 'transfer' => 'Transfer bank', 'ewallet' => 'E-Wallet'];
@endphp
<div class="paper">
    <h1>Restoran CN</h1>
    <p class="sub">Sushi &amp; Dessert</p>
    <hr>

    <div class="row"><span class="muted">Kode</span><strong>{{ $order->code }}</strong></div>
    <div class="row"><span class="muted">Tanggal</span><span>{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span class="muted">Penerima</span><span>{{ $order->recipient_name }}</span></div>
    <div class="row"><span class="muted">HP</span><span>{{ $order->recipient_phone }}</span></div>
    <div class="row"><span class="muted">Pengambilan</span><span>{{ $order->pickup_label }}</span></div>
    @if ($order->address)
        <div class="muted" style="margin-top:4px">{{ $order->address }}</div>
    @endif
    <hr>

    @foreach ($order->items as $item)
        <div class="item">
            <div>{{ $item->name }}</div>
            <div class="row muted"><span>{{ $item->quantity }} × {{ $rp($item->price) }}</span><span>{{ $rp($item->subtotal) }}</span></div>
        </div>
    @endforeach
    <hr>

    <div class="row"><span>Subtotal</span><span>{{ $rp($order->subtotal) }}</span></div>
    @if ($order->discount > 0)
        <div class="row"><span>Diskon Plus</span><span>− {{ $rp($order->discount) }}</span></div>
    @endif
    <div class="row"><span>Ongkir</span><span>{{ $order->shipping_fee > 0 ? $rp($order->shipping_fee) : 'Gratis' }}</span></div>
    <div class="row total" style="margin-top:8px"><span>Total</span><span>{{ $rp($order->total) }}</span></div>
    <hr>

    <div class="row"><span class="muted">Status</span><span>{{ $order->status_label }}</span></div>
    <div class="row">
        <span class="muted">Pembayaran</span>
        <span>{{ $order->paid_at ? ($paymentNames[$order->payment_method] ?? $order->payment_method) . ' (simulasi)' : 'Belum dibayar' }}</span>
    </div>
    <hr>
    <p class="center muted">Terima kasih sudah memesan di Restoran CN!<br>Struk ini dibuat dari transaksi simulasi.</p>
</div>

<div class="actions">
    <button type="button" class="btn" onclick="window.print()">Cetak struk</button>
    <a class="btn light" href="{{ $back }}">Kembali</a>
</div>
</body>
</html>