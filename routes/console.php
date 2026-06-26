<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// --- TAMBAHKAN KODE INI DI BAWAH ---
// Menjalankan pembersihan foto absensi setiap bulan (tanggal 1 jam 00:00)
// Jadwal pembersih foto bulanan
Schedule::command('attendance:clean-photos')->monthly();

// JADWAL BARU: Pengingat absen jam 10 pagi setiap hari kerja (Senin-Jumat)
Schedule::command('wa:remind-absen')->dailyAt('10:00')->weekdays();