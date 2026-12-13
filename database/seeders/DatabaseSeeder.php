<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin: email dan password diambil dari .env (ADMIN_EMAIL, ADMIN_PASSWORD).
        $email = config('shop.admin_email');
        $password = config('shop.admin_password');

        if ($email && $password) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => config('shop.admin_name'), 'password' => $password, 'role' => 'admin']
            );
        } else {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD belum diisi di .env, akun admin dilewati.');
        }

        $sushi = Category::updateOrCreate(['slug' => 'sushi'], ['name' => 'Sushi']);
        $cookie = Category::updateOrCreate(['slug' => 'cookie'], ['name' => 'Cookie Lookie']);

        // Nama, deskripsi, dan harga di bawah ini contoh. Nanti bisa diubah lewat halaman admin.
        $menus = [
            [$sushi, 'crimson-nigiri', 'Crimson Nigiri', 48000, '0.png', 'Nigiri salmon segar dengan saus merah manis pedas.'],
            [$sushi, 'emerald-roll', 'Emerald Roll', 52000, '1.png', 'Roll alpukat dan timun yang segar dengan topping hijau.'],
            [$sushi, 'golden-crunch', 'Golden Crunch', 55000, '2.png', 'Roll tempura renyah dengan taburan keemasan.'],
            [$sushi, 'midnight-roll', 'Midnight Roll', 58000, '3.png', 'Roll nori gelap berisi unagi dengan saus manis pekat.'],
            [$cookie, 'chocolate-chip', 'Chocolate Chip', 25000, '01_chocolate_chip.png', 'Cookie klasik dengan potongan cokelat leleh.'],
            [$cookie, 'caramel-cookie', 'Caramel Cookie', 25000, '02_caramel_cookie.png', 'Cookie lembut dengan lelehan karamel.'],
            [$cookie, 'red-velvet', 'Red Velvet', 25000, '03_red_velvet.png', 'Red velvet dengan cokelat putih.'],
            [$cookie, 'peanut-cookie', 'Peanut Cookie', 25000, '04_peanut_cookie_center.png', 'Cookie kacang gurih dan renyah.'],
            [$cookie, 'peanut-toffee', 'Peanut Toffee', 25000, '05_peanut_fork_cookie.png', 'Cookie kacang bergaris dengan serpihan toffee.'],
            [$cookie, 'matcha-cookie', 'Matcha Cookie', 25000, '06_matcha_cookie.png', 'Matcha harum dengan cokelat putih.'],
            [$cookie, 'dark-chocolate-sea-salt', 'Dark Chocolate Sea Salt', 25000, '07_dark_chocolate_sea_salt.png', 'Cokelat pekat dengan taburan garam laut.'],
            [$cookie, 'smores-cookie', "S'mores Cookie", 25000, '08_smores_cookie.png', 'Cookie dengan marshmallow panggang.'],
        ];

        foreach ($menus as [$category, $slug, $name, $price, $image, $description]) {
            Menu::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'name' => $name,
                    'price' => $price,
                    'image' => $image,
                    'description' => $description,
                    'is_available' => true,
                ]
            );
        }
    }
}