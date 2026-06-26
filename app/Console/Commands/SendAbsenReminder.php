<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class SendAbsenReminder extends Command
{
    // Nama perintah untuk dijalankan di terminal
    protected $signature = 'wa:remind-absen';

    // Deskripsi
    protected $description = 'Kirim notifikasi WA ke pegawai yang belum absen hari ini';

    public function handle()
    {
        $today = Carbon::today()->format('Y-m-d');

        // 1. Cari ID siapa saja yang SUDAH absen hari ini
        $sudahAbsenIds = Attendance::whereDate('date', $today)->pluck('user_id')->toArray();

        // 2. Cari yang BELUM absen (Kecuali Rektor/Yayasan di Role 1 & 2)
        $belumAbsen = User::whereNotIn('id', $sudahAbsenIds)
                          ->whereNotIn('role_id', [1, 2])
                          ->whereNotNull('phone')
                          ->get();

        $tokenFonnte = env('FONNTE_TOKEN');
        $count = 0;

        foreach ($belumAbsen as $user) {
            $pesan = "Halo *{$user->name}*,\n\n";
            $pesan .= "Sistem SOBATSINDO mendeteksi Anda belum melakukan *Absensi Kehadiran* untuk hari ini (" . Carbon::now()->translatedFormat('d F Y') . ").\n\n";
            $pesan .= "Mohon segera melakukan absensi melalui dashboard Anda agar tidak tercatat alpa.\n\n";
            $pesan .= "Terima kasih,\n*Admin HRD SOBATSINDO*";

            // Tembak API Fonnte menggunakan Laravel HTTP Client
            $response = Http::withHeaders([
                'Authorization' => $tokenFonnte,
            ])->post('https://api.fonnte.com/send', [
                'target' => $user->phone,
                'message' => $pesan,
                'countryCode' => '62', // Memastikan nomor 08... otomatis jadi 628...
            ]);

            if ($response->successful()) {
                $count++;
                $this->info("Berhasil mengirim pengingat ke: {$user->name}");
            } else {
                $this->error("Gagal mengirim ke: {$user->name}");
            }
        }

        $this->info("Eksekusi selesai! Total {$count} pesan WA berhasil dikirim.");
    }
}