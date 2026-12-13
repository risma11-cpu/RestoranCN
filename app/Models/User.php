<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }

    /** Total belanja makanan (setelah diskon, tanpa ongkir) dari pesanan yang sudah dibayar dan tidak dibatalkan. */
    public function totalSpent(): int
    {
        return (int) $this->orders()
            ->whereIn('status', Order::PAID)
            ->get()
            ->sum(fn ($order) => $order->subtotal - $order->discount);
    }

    public function isPlus(): bool
    {
        return $this->totalSpent() >= config('shop.plus_threshold');
    }

    /** Persen diskon yang berlaku untuk pesanan berikutnya. */
    public function discountPercent(): int
    {
        return $this->isPlus() ? (int) config('shop.plus_discount_percent') : 0;
    }
}