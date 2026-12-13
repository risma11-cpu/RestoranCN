<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $notifications = $user->userNotifications()->with('order')->latest()->limit(50)->get();

        // Ambil dulu daftarnya (yang baru tetap tampil sebagai "baru"), lalu tandai semua sudah dibaca.
        $user->userNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return view('notifications.index', compact('notifications'));
    }
}