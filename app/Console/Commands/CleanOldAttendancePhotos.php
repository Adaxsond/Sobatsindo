<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CleanOldAttendancePhotos extends Command
{
    // Nama perintah yang akan dipanggil di terminal
    protected $signature = 'attendance:clean-photos';

    // Deskripsi perintah
    protected $description = 'Menghapus foto absensi yang usianya lebih dari 30 hari untuk menghemat storage server.';

    public function handle()
    {
        // 1. Cari data absensi yang tanggalnya lebih dari 30 hari yang lalu DAN masih punya foto
        $oldAttendances = Attendance::where('date', '<', Carbon::now()->subDays(30))
                                    ->whereNotNull('photo_in')
                                    ->get();

        $count = 0;

        foreach ($oldAttendances as $absen) {
            // 2. Hapus file fisik fotonya dari folder storage/app/public/
            if (Storage::disk('public')->exists($absen->photo_in)) {
                Storage::disk('public')->delete($absen->photo_in);
            }

            // 3. Kosongkan (null) nama file di database agar gambar tidak "pecah" (error 404) di UI
            $absen->update(['photo_in' => null]);
            $count++;
        }

        // Tampilkan pesan sukses di terminal
        $this->info("Pembersihan selesai! {$count} foto absensi lama berhasil dihapus.");
    }
}