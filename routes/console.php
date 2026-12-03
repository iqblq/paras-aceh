<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Cek dan tutup tiket yang batas waktu feedbacknya sudah lewat (setiap jam)
Schedule::command('tiket:auto-tutup')->hourly();

// Hapus pesan chat lebih dari 20 hari (setiap hari tengah malam)
Schedule::call(function () {
    \App\Models\ChatMessage::where('created_at', '<', now()->subDays(20))->delete();
    // Hapus private room kosong yang sudah lebih dari 1 jam
    \App\Models\ChatRoom::where('type', 'private')
        ->whereDoesntHave('messages')
        ->where('created_at', '<', now()->subHour())
        ->delete();
})->daily()->name('chat:bersihkan');
