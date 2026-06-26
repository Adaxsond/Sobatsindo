<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\User;
use App\Models\Leave; 
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    // --- FUNGSI BANTUAN: Ambil IP WiFi Kampus dari Database ---
    private function getCampusIp()
    {
        $setting = Setting::where('key', 'campus_ip')->first();
        return $setting ? $setting->value : '';
    }

    // --- FUNGSI BANTUAN: Cek Izin WFH / WFA Hari Ini ---
    private function hasApprovedRemoteToday($user_id)
    {
        $today = Carbon::today('Asia/Jakarta');
        return Leave::where('user_id', $user_id)
            ->whereIn('type', ['wfh', 'wfa'])
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->exists();
    }

    // --- 1.A ABSEN MASUK REGULER (WFO) ---
    public function checkIn(Request $request)
    {
        $request->validate(['latitude' => 'required', 'longitude' => 'required', 'photo' => 'required']);
        $user = Auth::user();
        $user_ip = $request->ip();
        $campus_ip = $this->getCampusIp();

        if (!$this->hasApprovedRemoteToday($user->id)) {
            if ($user_ip !== $campus_ip) {
                return back()->with('error', 'Absensi ditolak! Harap hubungkan ke Wi-Fi Kampus. (IP Anda: ' . $user_ip . ' | Target IP Kampus: ' . $campus_ip . ')');
            }
        }

        $today = Carbon::today('Asia/Jakarta');
        $existing = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->where(function($q) {
                $q->where('jenis_absen', 'reguler')->orWhereNull('jenis_absen');
            })->first();

        if ($existing) { return back()->with('error', 'Anda sudah merekam absensi harian hari ini.'); }

        // --- PENGAMAN ERROR KAMERA ---
        if (!str_contains($request->photo, ';base64,')) {
            return back()->with('error', 'Gagal menangkap foto! Pastikan kamera Anda menyala dan sudah diizinkan (Allow) oleh browser.');
        }

        $image_parts = explode(";base64,", $request->photo);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'attendance/reguler_' . $user->id . '_' . time() . '.png';
        Storage::disk('public')->put($fileName, $image_base64);

        $now = Carbon::now('Asia/Jakarta');
        
        Attendance::create([
            'user_id' => $user->id, 'date' => $today, 'time_in' => $now->format('H:i:s'),
            'status' => 'hadir', 'jenis_absen' => 'reguler', 'ip_address' => $user_ip,
            'latitude' => $request->latitude, 'longitude' => $request->longitude,
            'photo_in' => $fileName, 'status_approval' => 'approved' 
        ]);

        if ($now->format('H:i:s') > '08:00:00') {
            return back()->with('warning', 'Absen Masuk berhasil direkam. PERINGATAN: Anda TERLAMBAT karena lewat dari jam 08:00 WIB.');
        }

        return back()->with('success', 'Absensi berhasil direkam!');
    }

    // --- 1.B ABSEN PULANG REGULER (WFO) ---
    public function checkOut(Request $request)
    {
        $request->validate(['latitude' => 'required', 'longitude' => 'required', 'photo' => 'required']);

        $user = Auth::user();
        $user_ip = $request->ip();
        $campus_ip = $this->getCampusIp();

        if (!$this->hasApprovedRemoteToday($user->id)) {
            if ($user_ip !== $campus_ip) {
                return back()->with('error', 'Absen pulang ditolak! Status Anda WFO, harap hubungkan ke Wi-Fi Kampus. (IP Anda: ' . $user_ip . ')');
            }
        }

        $today = Carbon::today('Asia/Jakarta');
        
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->where(function($q) {
                $q->where('jenis_absen', 'reguler')->orWhereNull('jenis_absen');
            })->first();

        if (!$attendance) {
            return back()->with('error', 'Anda belum melakukan Absen Masuk hari ini!');
        }
        if ($attendance->time_out) {
            return back()->with('error', 'Anda sudah merekam Absen Pulang hari ini.');
        }

        // --- PENGAMAN ERROR KAMERA ---
        if (!str_contains($request->photo, ';base64,')) {
            return back()->with('error', 'Gagal menangkap foto! Pastikan kamera Anda menyala dan sudah diizinkan (Allow) oleh browser.');
        }

        $image_parts = explode(";base64,", $request->photo);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'attendance/reguler_out_' . $user->id . '_' . time() . '.png';
        Storage::disk('public')->put($fileName, $image_base64);

        $now = Carbon::now('Asia/Jakarta');

        $attendance->update([
            'time_out' => $now->format('H:i:s'),
            'photo_out' => $fileName,
        ]);

        if ($now->format('H:i:s') < '16:00:00') {
            return back()->with('warning', 'Absen Pulang direkam. PERINGATAN: Anda PULANG CEPAT sebelum jam 16:00 WIB (Sistem akan menghitung denda otomatis).');
        }

        return back()->with('success', 'Absensi Pulang berhasil direkam! Selamat beristirahat.');
    }

    // --- 2.A CHECK-IN LEMBUR ---
    public function checkInLembur(Request $request)
    {
        $request->validate(['latitude'=>'required','longitude'=>'required','photo'=>'required','keterangan_lembur'=>'required']);
        $user = Auth::user();
        $user_ip = $request->ip();
        $campus_ip = $this->getCampusIp();

        if (!$this->hasApprovedRemoteToday($user->id)) {
            if ($user_ip !== $campus_ip) {
                return back()->with('error', 'Absen lembur ditolak! Hubungkan ke Wi-Fi Kampus. (IP Anda: ' . $user_ip . ')');
            }
        }

        // --- PENGAMAN ERROR KAMERA ---
        if (!str_contains($request->photo, ';base64,')) {
            return back()->with('error', 'Gagal menangkap foto! Pastikan kamera Anda menyala dan sudah diizinkan (Allow) oleh browser.');
        }

        $today = Carbon::today('Asia/Jakarta');
        $image_parts = explode(";base64,", $request->photo);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'attendance/lembur_' . $user->id . '_' . time() . '.png';
        Storage::disk('public')->put($fileName, $image_base64);

        Attendance::create([
            'user_id' => $user->id, 'date' => $today, 'time_in' => Carbon::now('Asia/Jakarta')->format('H:i:s'),
            'status' => 'hadir', 'jenis_absen' => 'lembur', 'keterangan_lembur' => $request->keterangan_lembur,
            'ip_address' => $user_ip, 'latitude' => $request->latitude, 'longitude' => $request->longitude,
            'photo_in' => $fileName, 'status_approval' => 'approved'
        ]);

        return back()->with('success', 'Absensi Lembur berhasil direkam!');
    }

    // --- 2.B CHECK-OUT LEMBUR ---
    public function checkOutLembur(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
            'photo' => 'required'
        ]);

        $user = Auth::user();

        $absen = Attendance::where('user_id', $user->id)
            ->where('jenis_absen', 'lembur')
            ->whereDate('date', Carbon::today('Asia/Jakarta'))
            ->whereNull('time_out')
            ->first();

        if (!$absen) {
            return back()->with('error', 'Gagal! Data lembur tidak ditemukan atau Anda sudah checkout.');
        }

        // --- PENGAMAN ERROR KAMERA ---
        if (!str_contains($request->photo, ';base64,')) {
            return back()->with('error', 'Gagal menangkap foto! Pastikan kamera Anda menyala dan sudah diizinkan (Allow) oleh browser.');
        }

        $image_parts = explode(";base64,", $request->photo);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'attendance/lembur_out_' . $user->id . '_' . time() . '.png';
        Storage::disk('public')->put($fileName, $image_base64);

        $timeOut = Carbon::now('Asia/Jakarta')->format('H:i:s');
        
        $absen->update([
            'time_out' => $timeOut,
            'photo_out' => $fileName,
        ]);

        return back()->with('success', 'Berhasil mengakhiri sesi lembur! Jam kerja dan foto Anda telah direkam.');
    }

    // --- 3. CHECK-IN MENGAJAR SKS (SEKARANG BERLAKU HYBRID/SEMUA DOSEN) ---
    public function checkInMengajar(Request $request)
    {
        $request->validate(['latitude'=>'required','longitude'=>'required','photo'=>'required','matkul'=>'required','jam_mengajar'=>'required|numeric|min:1']);
        $user = Auth::user();
        $user_ip = $request->ip();
        $campus_ip = $this->getCampusIp();

        if (!$this->hasApprovedRemoteToday($user->id)) {
            if ($user_ip !== $campus_ip) {
                return back()->with('error', 'Absen mengajar ditolak! Hubungkan ke Wi-Fi Kampus. (IP Anda: ' . $user_ip . ')');
            }
        }

        // --- PENGAMAN ERROR KAMERA ---
        if (!str_contains($request->photo, ';base64,')) {
            return back()->with('error', 'Gagal menangkap foto! Pastikan kamera Anda menyala dan sudah diizinkan (Allow) oleh browser.');
        }

        $image_parts = explode(";base64,", $request->photo);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'attendance/mengajar_' . $user->id . '_' . time() . '.png';
        Storage::disk('public')->put($fileName, $image_base64);

        // BAGIAN PENTING: status_approval di-set 'pending' agar HRD ACC dulu
        Attendance::create([
            'user_id' => $user->id, 'date' => Carbon::today('Asia/Jakarta'), 'time_in' => Carbon::now('Asia/Jakarta')->format('H:i:s'),
            'status' => 'hadir', 'jenis_absen' => 'mengajar', 'matkul' => $request->matkul,
            'jam_mengajar' => $request->jam_mengajar, 'ip_address' => $user_ip, 'latitude' => $request->latitude,
            'longitude' => $request->longitude, 'photo_in' => $fileName, 'status_approval' => 'pending'
        ]);

        return back()->with('success', 'Kehadiran Mengajar berhasil direkam! Status saat ini: "Menunggu Validasi" dari Admin HRD.');
    }

    // --- 4. DASHBOARD HRD (Validasi Absen) ---
    public function indexAdmin(Request $request)
    {
        // =========================================================================
        // 🚨 GEMBOK WHITELIST: HRD (1,2) & STAFF IT/SUPERADMIN (8,9) BEBAS AKSES
        // =========================================================================
        $role_khusus_admin = [1, 2, 8, 9]; 

        if (!in_array(Auth::user()->role_id, $role_khusus_admin)) {
            abort(403, 'AKSES DITOLAK: Maaf, halaman Validasi Absensi ini khusus untuk Admin & Staff IT!');
        }
        // =========================================================================
        
        $query = Attendance::with('user');
        $tanggal = $request->tanggal ?? Carbon::today('Asia/Jakarta')->format('Y-m-d');
        $query->whereDate('date', $tanggal);
        
        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        
        $attendances = $query->orderBy('time_in', 'desc')->paginate(20, ['*'], 'page_absen');
        $sudahAbsenIds = Attendance::whereDate('date', $tanggal)->pluck('user_id')->unique()->toArray();
        
        // Pengecekan pegawai yang belum absen (kecuali Superadmin & HRD)
        $queryBelumAbsen = User::whereNotIn('id', $sudahAbsenIds)->whereNotIn('role_id', [1, 2, 8, 9]);
        $belumAbsen = $queryBelumAbsen->paginate(20, ['*'], 'page_belum');

        return view('hrd.validasi_absen', [
            'attendances' => $attendances,
            'tanggal' => $tanggal,
            'belumAbsen' => $belumAbsen,
            'totalWajibAbsen' => User::whereNotIn('role_id', [1, 2, 8, 9])->count(),
            'totalSudahAbsen' => count($sudahAbsenIds),
            'totalBelum' => $queryBelumAbsen->count()
        ]);
    }

    public function validateAttendance($id, $status)
    {
        $attendance = Attendance::findOrFail($id);
        if (in_array($status, ['approved', 'rejected', 'pending'])) {
            $attendance->update(['status_approval' => $status]);
            return back()->with('success', 'Status absensi diperbarui.');
        }
        return back()->with('error', 'Status tidak valid.');
    }   

    // --- EXPORT REKAP ABSENSI DETAIL PER PEGAWAI (EXCEL) ---
    public function exportCsv(Request $request)
    {
        $tanggal = $request->tanggal ?? \Carbon\Carbon::today('Asia/Jakarta')->format('Y-m-d');
        $bulan = \Carbon\Carbon::parse($tanggal)->format('m');
        $tahun = \Carbon\Carbon::parse($tanggal)->format('Y');

        // Ambil data absensi sebulan penuh
        $query = \App\Models\Attendance::with('user')
                    ->whereMonth('date', $bulan)
                    ->whereYear('date', $tahun)
                    ->orderBy('date', 'asc')
                    ->orderBy('time_in', 'asc');

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        
        $attendances = $query->get();

        $fileName = "Rekap_Absen_Detail_{$tahun}_{$bulan}.xls";
        $output = '<html><head><meta charset="utf-8"></head><body>';
        
        $output .= '<h2 style="text-align:center;">LAPORAN DETAIL ABSENSI PEGAWAI BULANAN</h2>';
        $output .= '<h4 style="text-align:center;">Periode: Bulan ' . $bulan . ' Tahun ' . $tahun . '</h4><br>';

        if ($attendances->isEmpty()) {
            $output .= '<p style="text-align:center;">Tidak ada data absensi sesuai pencarian.</p></body></html>';
            return response($output)->header('Content-Type', 'application/vnd.ms-excel')->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
        }

        // GROUPING DATA BERDASARKAN NAMA PEGAWAI
        $groupedAttendances = $attendances->groupBy(function($item) {
            return $item->user->name ?? 'Pegawai Tidak Diketahui / Terhapus';
        });

        foreach ($groupedAttendances as $namaPegawai => $absens) {
            $user = $absens->first()->user;
            $kategori = strtoupper(str_replace('_', ' ', $user->kategori_pegawai ?? '-'));
            
            // JUDUL PER PEGAWAI
            $output .= "<h3 style='margin-top:20px; color:#1D4ED8; font-family: Arial;'>NAMA PEGAWAI: {$namaPegawai} ({$kategori})</h3>";
            $output .= '<table border="1" cellpadding="6" cellspacing="0" style="font-family: Arial, sans-serif; font-size: 12px; border-collapse: collapse; width:100%;">';
            $output .= '<thead style="background-color: #F5C400; font-weight: bold; text-align: center;">';
            $output .= '<tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Jenis Absen / Keterangan</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Keterlambatan</th>
                            <th>Status Validasi</th>
                        </tr>';
            $output .= '</thead><tbody>';

            $no = 1;
            $totalTelat = 0;
            $totalHadir = 0;

            foreach ($absens as $absen) {
                $jenis = strtoupper($absen->jenis_absen ?? 'REGULER');
                $hari = \Carbon\Carbon::parse($absen->date)->translatedFormat('l');
                
                // Tambahan info untuk Mengajar/Lembur
                $infoTambahan = $jenis;
                if ($absen->jenis_absen == 'mengajar') {
                    $infoTambahan = "MENGAJAR: " . $absen->matkul . " (" . $absen->jam_mengajar . " SKS)";
                } elseif ($absen->jenis_absen == 'lembur') {
                    $infoTambahan = "LEMBUR: " . $absen->keterangan_lembur;
                }

                $statusTelat = '-';
                $colorTelat = '#000000'; 
                
                // Hitung Keterlambatan dengan format Jam & Menit
                if (in_array($absen->jenis_absen, ['reguler', 'wfh', 'wfa', null])) {
                    if ($absen->time_in > '08:00:00') {
                        $totalMenit = (int) \Carbon\Carbon::parse('08:00:00')->diffInMinutes(\Carbon\Carbon::parse($absen->time_in));
                        $jam = floor($totalMenit / 60);
                        $menit = $totalMenit % 60;
                        
                        $teksTelat = '';
                        if ($jam > 0) { $teksTelat .= $jam . ' Jam '; }
                        if ($menit > 0) { $teksTelat .= $menit . ' Menit'; }
                        if ($teksTelat == '') { $teksTelat = '< 1 Menit'; }

                        $statusTelat = "Telat " . trim($teksTelat);
                        $colorTelat = '#DC2626'; 
                        $totalTelat++;
                    } else {
                        $statusTelat = "Tepat Waktu";
                        $colorTelat = '#16A34A'; 
                    }
                }

                $waktuPulang = $absen->time_out ? substr($absen->time_out, 0, 5) : 'BELUM PULANG';
                $waktuMasuk = substr($absen->time_in, 0, 5);
                $status = strtoupper($absen->status_approval);
                $totalHadir++;

                $output .= "<tr>
                                <td style='text-align:center;'>{$no}</td>
                                <td style='text-align:center; mso-number-format:\"\@\";'>" . \Carbon\Carbon::parse($absen->date)->format('d/m/Y') . "</td>
                                <td style='text-align:center;'>{$hari}</td>
                                <td>{$infoTambahan}</td>
                                <td style='text-align:center; mso-number-format:\"\@\";'>{$waktuMasuk}</td>
                                <td style='text-align:center; mso-number-format:\"\@\";'>{$waktuPulang}</td>
                                <td style='text-align:center; color:{$colorTelat}; font-weight:bold;'>{$statusTelat}</td>
                                <td style='text-align:center;'>{$status}</td>
                            </tr>";
                $no++;
            }
            
            // Baris Subtotal Per Pegawai
            $output .= "<tr style='font-weight:bold; background-color:#FEF9C3;'>
                            <td colspan='4' style='text-align:right;'>TOTAL KEHADIRAN & KETERLAMBATAN:</td>
                            <td colspan='2' style='text-align:center;'>{$totalHadir} Kehadiran</td>
                            <td colspan='2' style='text-align:center; color:#DC2626;'>{$totalTelat} Kali Terlambat</td>
                        </tr>";

           // 👇 Tambahkan CSS page-break-after agar Excel memotong kertas saat di-Print
           $output .= '</tbody></table><br>';
           $output .= '<div style="page-break-after: always;"></div>';
       
        }

        $output .= '</body></html>';

        return response($output)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
}