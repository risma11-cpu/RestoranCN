<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\CustomerOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Menu (bebas dilihat siapa saja)
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{menu:slug}', [MenuController::class, 'show'])->name('menu.show');

// Akun
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Khusus pelanggan (admin diarahkan ke /admin)
Route::middleware(['auth', CustomerOnly::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{menu}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{menu}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:code}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order:code}/struk', [OrderController::class, 'receipt'])->name('orders.receipt');
    Route::get('/pesanan/{order:code}/berhasil', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/pesanan/{order:code}/bayar', [OrderController::class, 'payForm'])->name('orders.pay');
    Route::post('/pesanan/{order:code}/bayar', [OrderController::class, 'pay'])->name('orders.pay.store');
    Route::post('/pesanan/{order:code}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/sandi', [ProfileController::class, 'password'])->name('profile.password');
});

// Khusus admin
Route::middleware(['auth', AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pesanan', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order:code}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order:code}/struk', [Admin\OrderController::class, 'receipt'])->name('orders.receipt');
    Route::patch('/pesanan/{order:code}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::patch('/pesanan/{order:code}/pengiriman', [Admin\OrderController::class, 'updateShipping'])->name('orders.shipping');

    Route::get('/pelanggan', [Admin\CustomerController::class, 'index'])->name('customers.index');

    Route::get('/menu', [Admin\MenuController::class, 'index'])->name('menus.index');
    Route::get('/menu/tambah', [Admin\MenuController::class, 'create'])->name('menus.create');
    Route::post('/menu', [Admin\MenuController::class, 'store'])->name('menus.store');
    Route::get('/menu/{menu}/ubah', [Admin\MenuController::class, 'edit'])->name('menus.edit');
    Route::put('/menu/{menu}', [Admin\MenuController::class, 'update'])->name('menus.update');
    Route::patch('/menu/{menu}/tersedia', [Admin\MenuController::class, 'toggle'])->name('menus.toggle');
    Route::delete('/menu/{menu}', [Admin\MenuController::class, 'destroy'])->name('menus.destroy');

    Route::get('/kategori', [Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');
});