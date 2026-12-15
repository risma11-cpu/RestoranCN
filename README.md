<div align="center">

<br>

# 🍣 Restoran CN 🍪

### Restaurant Online Ordering System
*Sushi & Cookie Lookie, dipesan semudah beberapa ketukan.*

<br>

[![Live Demo](https://img.shields.io/badge/🌐_Live_Demo-restorancn.great--site.net-B73649?style=for-the-badge)](https://restorancn.great-site.net)

![Laravel](https://img.shields.io/badge/Laravel_12-2D111A?style=flat-square&logo=laravel&logoColor=F3C2CC)
![PHP](https://img.shields.io/badge/PHP_8.2-2D111A?style=flat-square&logo=php&logoColor=F3C2CC)
![MySQL](https://img.shields.io/badge/MySQL-2D111A?style=flat-square&logo=mysql&logoColor=F3C2CC)
![Tailwind](https://img.shields.io/badge/Tailwind_CSS_v4-2D111A?style=flat-square&logo=tailwindcss&logoColor=F3C2CC)
![GSAP](https://img.shields.io/badge/GSAP-2D111A?style=flat-square&logo=greensock&logoColor=F3C2CC)
![Vite](https://img.shields.io/badge/Vite-2D111A?style=flat-square&logo=vite&logoColor=F3C2CC)

<br>

</div>

---

## ✨ Tentang Proyek

**Restoran CN** adalah aplikasi web pemesanan makanan online untuk restoran yang menjual **sushi** dan **cookie** dengan merek **Cookie Lookie**. Pelanggan bisa melihat menu, memesan, membayar (simulasi), dan memantau status pesanan secara langsung. Admin mengelola menu, pesanan, dan pelanggan dari dashboard sendiri.

Proyek ini dibuat oleh **Kelompok CNcode** untuk mata kuliah **Rekayasa Perangkat Lunak 2 (2026)**.

> 💡 Pembayaran bersifat **simulasi**: tidak ada uang sungguhan yang berpindah.

---

## 🛍️ Fitur

<table>
<tr>
<td width="50%" valign="top">

### 👤 Pelanggan
- Daftar, masuk, dan keluar akun
- Menu per kategori beserta halaman detail
- Keranjang: tambah, ubah jumlah, hapus
- Checkout: **Ambil Sendiri** (gratis) atau **Gojek** (ongkir Rp10.000)
- Pembayaran simulasi: QRIS, transfer, e-wallet
- Layar pembayaran berhasil dengan animasi konfetti
- Pelacakan status pesanan dan pembatalan sebelum dibayar
- Riwayat pesanan dan **cetak struk**
- Notifikasi berwarna setiap status berubah
- Dashboard: statistik belanja dan grafik 6 bulan
- Ubah profil dan kata sandi
- 👑 **Member Plus**: total belanja ≥ Rp500.000 otomatis dapat diskon **10%**

</td>
<td width="50%" valign="top">

### 🛠️ Admin
- Dashboard statistik: pelanggan, menu, pesanan, pendapatan, menu terlaris
- Tambah, ubah, hapus, dan sembunyikan menu (termasuk unggah gambar)
- Kelola kategori
- Daftar pesanan dengan **pencarian** (kode, nama, HP) dan filter status
- Ubah status pesanan secara berurutan dengan panduan "Alur pesanan"
- Isi info driver untuk pengiriman Gojek
- Notifikasi otomatis ke pelanggan di setiap perubahan status
- Daftar pelanggan beserta total belanja dan level
- Cetak struk pesanan

</td>
</tr>
</table>

> 🔒 Admin hanya melihat fitur admin, pelanggan hanya melihat fitur pelanggan (dipisah dengan middleware).

---

## 🔄 Alur Status Pesanan

```mermaid
flowchart LR
    A([Menunggu pembayaran]) --> B([Menunggu konfirmasi])
    B --> C([Diproses])
    C --> D([Siap diambil])
    C --> E([Dalam pengiriman])
    D --> F([Selesai])
    E --> F
    A -.-> X([Dibatalkan])
    B -.-> X
    C -.-> X
```

| Metode | Tahap khusus |
|---|---|
| 🏪 Ambil Sendiri | Diproses → **Siap diambil** → Sudah diambil |
| 🛵 Gojek | Diproses → **Dalam pengiriman** → Sudah diantar |

---

## 🧰 Teknologi

| Bagian | Yang dipakai |
|---|---|
| Backend | Laravel 12, PHP 8.2 |
| Basis data | MySQL |
| Tampilan | Blade, Tailwind CSS v4, JavaScript |
| Animasi | GSAP |
| Build | Vite, Composer, npm |
| Hosting | InfinityFree |

🎨 Tema warna: burgundy `#2D111A` · crimson `#B73649` · pink `#F3C2CC` · krem `#F7EFDF` · emas `#E3C17E`

---

## 🚀 Menjalankan di Komputer Sendiri

Butuh: **PHP 8.2+**, **Composer**, **Node.js**, dan **MySQL** (misalnya lewat XAMPP).

```bash
# 1. Unduh proyek
git clone https://github.com/risma11-cpu/RestoranCN.git
cd RestoranCN

# 2. Pasang dependensi
composer install
npm install

# 3. Siapkan konfigurasi
cp .env.example .env
php artisan key:generate
```

Buka `.env`, lalu isi:

- koneksi database (`DB_DATABASE=restoran_cn`, `DB_USERNAME`, `DB_PASSWORD`)
- akun admin (`ADMIN_EMAIL` dan `ADMIN_PASSWORD`)

Buat database kosong bernama `restoran_cn` di phpMyAdmin, lalu:

```bash
# 4. Buat tabel dan data awal
php artisan migrate --seed

# 5. Jalankan
npm run build
php artisan serve
```

Buka **http://localhost:8000** 🎉

> ⚠️ Jangan pernah mengunggah file `.env` ke GitHub. File itu berisi kunci aplikasi dan kata sandi.

---

## 📁 Struktur Singkat

```
RestoranCN/
├── app/
│   ├── Http/Controllers/    # logika halaman (pelanggan & Admin/)
│   ├── Http/Middleware/     # AdminOnly, CustomerOnly
│   ├── Models/              # User, Menu, Category, Order, OrderItem, ...
│   └── Support/             # Cart, Money
├── database/migrations/     # struktur tabel
├── resources/
│   ├── views/               # Blade (layouts, menu, orders, admin, ...)
│   └── js/                  # animasi GSAP
├── routes/web.php           # semua rute
└── public/assets/           # gambar menu (WebP)
```

---

## 🧪 Pengujian

Pengujian **black box** pada 39 skenario (21 pelanggan, 15 admin, 3 non-fungsional) dan seluruhnya berstatus **Berhasil** ✅

---

Mata kuliah Rekayasa Perangkat Lunak 2 · 2026

---

<div align="center">

Dibangun dengan ❤️ dan 🍣 oleh **Kelompok CNcode**

</div>
