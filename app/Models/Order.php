<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = [
        'menunggu_pembayaran' => 'Menunggu pembayaran',
        'menunggu_konfirmasi' => 'Menunggu konfirmasi',
        'diproses' => 'Diproses',
        'siap_diambil' => 'Siap diambil',
        'dalam_pengiriman' => 'Dalam pengiriman',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    /** Status pesanan yang sudah dibayar dan tidak dibatalkan (dihitung sebagai belanja). */
    public const PAID = ['menunggu_konfirmasi', 'diproses', 'siap_diambil', 'dalam_pengiriman', 'selesai'];

    /** Status pesanan yang masih berjalan. */
    public const ACTIVE = ['menunggu_pembayaran', 'menunggu_konfirmasi', 'diproses', 'siap_diambil', 'dalam_pengiriman'];

    protected $fillable = [
        'user_id', 'code', 'pickup_method', 'status', 'subtotal', 'discount', 'shipping_fee', 'total',
        'payment_method', 'paid_at', 'recipient_name', 'recipient_phone', 'address', 'note',
        'courier_name', 'courier_phone', 'shipping_note',
    ];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'CN-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getPickupLabelAttribute(): string
    {
        return $this->pickup_method === 'gojek' ? 'Pengiriman Gojek' : 'Ambil sendiri';
    }

    /** Belanja makanan setelah diskon (tanpa ongkir). */
    public function getNetItemsAttribute(): int
    {
        return $this->subtotal - $this->discount;
    }

    public function canPay(): bool
    {
        return $this->status === 'menunggu_pembayaran';
    }

    /** Urutan tahap pesanan: "Siap diambil" hanya untuk ambil sendiri, "Dalam pengiriman" hanya untuk Gojek. */
    public function steps(): array
    {
        return $this->pickup_method === 'gojek'
            ? ['menunggu_pembayaran', 'menunggu_konfirmasi', 'diproses', 'dalam_pengiriman', 'selesai']
            : ['menunggu_pembayaran', 'menunggu_konfirmasi', 'diproses', 'siap_diambil', 'selesai'];
    }

    /** Nama tahap di timeline (tahap terakhir menyesuaikan metode pengambilan). */
    public function stepLabel(string $step): string
    {
        if ($step === 'selesai') {
            return $this->pickup_method === 'gojek' ? 'Sudah diantar' : 'Sudah diambil';
        }

        return self::STATUSES[$step] ?? $step;
    }

    /** Teks pilihan status untuk admin, lengkap dengan penjelasan. */
    public function optionLabel(string $status): string
    {
        return match ($status) {
            'diproses' => 'Diproses — dapur mulai memasak',
            'siap_diambil' => 'Siap diambil — makanan sudah matang, pelanggan boleh datang',
            'dalam_pengiriman' => 'Dalam pengiriman — driver Gojek berangkat',
            'selesai' => $this->pickup_method === 'gojek'
                ? 'Selesai — pesanan sudah diantar driver'
                : 'Selesai — pesanan sudah diambil pelanggan',
            'dibatalkan' => 'Batalkan pesanan',
            default => self::STATUSES[$status] ?? $status,
        };
    }

    /** Kalimat status untuk pelanggan. */
    public function customerHint(): string
    {
        return match ($this->status) {
            'menunggu_pembayaran' => 'Selesaikan pembayaran agar pesananmu bisa diproses.',
            'menunggu_konfirmasi' => 'Pembayaran diterima. Restoran akan segera mengonfirmasi pesananmu.',
            'diproses' => 'Dapur sedang memasak pesananmu.',
            'siap_diambil' => 'Pesananmu sudah siap! Silakan ambil di restoran dan sebutkan kode pesanan.',
            'dalam_pengiriman' => 'Pesananmu sedang diantar driver Gojek.',
            'selesai' => $this->pickup_method === 'gojek'
                ? 'Pesananmu sudah diantar. Selamat menikmati!'
                : 'Pesananmu sudah diambil. Selamat menikmati!',
            'dibatalkan' => 'Pesanan ini dibatalkan.',
            default => '',
        };
    }

    /** Status berikutnya yang boleh dipilih admin dari status sekarang. */
    public function nextStatuses(): array
    {
        return match ($this->status) {
            'menunggu_pembayaran' => ['dibatalkan'],
            'menunggu_konfirmasi' => ['diproses', 'dibatalkan'],
            'diproses' => [$this->pickup_method === 'gojek' ? 'dalam_pengiriman' : 'siap_diambil', 'dibatalkan'],
            'siap_diambil', 'dalam_pengiriman' => ['selesai', 'dibatalkan'],
            default => [],
        };
    }

    /** Ubah status dan kirim notifikasi ke pelanggan. */
    public function changeStatus(string $status): void
    {
        $this->update(['status' => $status]);

        $gojek = $this->pickup_method === 'gojek';

        $courier = '';
        if ($this->courier_name) {
            $courier = " Driver: {$this->courier_name}" . ($this->courier_phone ? " ({$this->courier_phone})" : '') . '.';
        }

        $title = match ($status) {
            'diproses' => 'Pesanan sedang dimasak',
            'siap_diambil' => 'Pesanan siap diambil',
            'dalam_pengiriman' => 'Pesanan sedang diantar',
            'selesai' => $gojek ? 'Pesanan sudah diantar' : 'Pesanan sudah diambil',
            'dibatalkan' => 'Pesanan dibatalkan',
            default => 'Pesanan ' . strtolower($this->status_label),
        };

        $body = match ($status) {
            'diproses' => "Pesanan {$this->code} sedang dimasak oleh dapur. Kami kabari lagi kalau sudah siap.",
            'siap_diambil' => "Pesanan {$this->code} sudah siap! Silakan ambil di restoran dan sebutkan kode pesananmu.",
            'dalam_pengiriman' => "Pesanan {$this->code} sedang diantar via Gojek." . $courier,
            'selesai' => $gojek
                ? "Pesanan {$this->code} sudah diantar oleh driver Gojek sampai tujuan. Selamat menikmati!"
                : "Pesanan {$this->code} sudah diambil di restoran. Terima kasih, selamat menikmati!",
            'dibatalkan' => "Pesanan {$this->code} dibatalkan oleh restoran.",
            default => "Status pesanan {$this->code}: {$this->status_label}.",
        };

        UserNotification::create([
            'user_id' => $this->user_id,
            'order_id' => $this->id,
            'title' => $title,
            'body' => $body,
        ]);
    }
}