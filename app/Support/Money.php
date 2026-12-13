<?php

namespace App\Support;

class Money
{
    public static function rp(int|float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}