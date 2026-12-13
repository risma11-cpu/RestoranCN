<?php

return [
    'gojek_fee' => 10000,            // ongkir flat Gojek (rupiah)
    'plus_threshold' => 500000,      // total belanja untuk jadi member Plus
    'plus_discount_percent' => 10,   // diskon member Plus di setiap pesanan
    'max_qty' => 20,                 // jumlah maksimal per menu

    // Akun admin dibuat oleh seeder dari nilai di .env (tidak ada password bawaan).
    'admin_name' => env('ADMIN_NAME', 'Admin Restoran CN'),
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),
];