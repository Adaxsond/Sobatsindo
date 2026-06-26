<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\PayrollComponent; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    private function cekAksesHrd()
    {
        $role_khusus_hrd = [1, 2, 8, 9]; 
        if (!in_array(Auth::user()->role_id, $role_khusus_hrd)) {
            abort(403, 'AKSES DITOLAK: Halaman Manajemen Pegawai khusus untuk Admin Kepegawaian!');
        }
    }

    public function index(Request $request)
    {
        $this->cekAksesHrd();

        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $query = User::with(['role', 'jabatan', 'fungsional', 'pendidikan', 'tarifSks'])->withTrashed()->orderBy('role_id');
        
        $query->withCount(['attendances as hadir_count' => function ($q) use ($bulan, $tahun) {
            $q->where('status_approval', 'approved')->whereMonth('date', $bulan)->whereYear('date', $tahun);
        }]);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('kategori')) { $query->where('kategori_pegawai', $request->kategori); }
        if ($request->filled('role')) { $query->where('role_id', $request->role); }

        $employees = $query->paginate(20);
        $roles = Role::all();
        
        $struktural = PayrollComponent::where('kategori', 'struktural')->get();
        $fungsional = PayrollComponent::where('kategori', 'fungsional')->get();
        $pendidikan = PayrollComponent::where('kategori', 'pendidikan')->get();
        $tarif_sks = PayrollComponent::where('kategori', 'TARIF_SKS')->get();
        
        return view('admin.employees', compact('employees', 'roles', 'bulan', 'tahun', 'struktural', 'fungsional', 'pendidikan', 'tarif_sks'));
    }

    public function store(Request $request)
    {
        $this->cekAksesHrd();
        if(Auth::user()->role_id == 1) { return abort(403, 'Anda tidak punya akses menambah pegawai.'); }

        $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:users',
            'role_id' => 'required',
            'kategori_pegawai' => 'required',
            'password' => 'required|min:6',
            'masa_kerja_tahun' => 'nullable|numeric|min:0',
            // 👇 Validasi diubah jadi nullable (bebas kosong)
            'jabatan_id' => 'nullable', 
            'fungsional_id' => 'nullable', 
        ], [
            'phone.unique' => 'Nomor WhatsApp ini sudah terdaftar di sistem!'
        ]);

        User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'kategori_pegawai' => $request->kategori_pegawai,
            
            // 👇 SIMPAN AKSES ABSEN
            'akses_wfo' => $request->has('akses_wfo') ? 1 : 0,
            'akses_lembur' => $request->has('akses_lembur') ? 1 : 0,
            'akses_sks' => $request->has('akses_sks') ? 1 : 0,

            'golongan' => $request->golongan,
            'masa_kerja_tahun' => $request->masa_kerja_tahun ?? 0,
            'jabatan_id' => $request->jabatan_id,       
            'fungsional_id' => $request->fungsional_id, 
            'pendidikan_id' => $request->pendidikan_id, 
            'tarif_sks_id' => $request->tarif_sks_id, 
            'pph_persen' => $request->pph_persen ?? 0, 
            'potong_bpjs' => $request->has('potong_bpjs') ? 1 : 0,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Pegawai baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $this->cekAksesHrd();
        if(Auth::user()->role_id == 1) { return abort(403, 'Anda tidak punya akses mengedit pegawai.'); }
        
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'phone' => 'required|unique:users,phone,' . $id,
            'role_id' => 'required',
            'kategori_pegawai' => 'required',
            'masa_kerja_tahun' => 'nullable|numeric|min:0',
            // 👇 Validasi diubah jadi nullable (bebas kosong)
            'jabatan_id' => 'nullable', 
            'fungsional_id' => 'nullable',
        ], [
            'phone.unique' => 'Nomor WhatsApp ini sudah digunakan oleh pegawai lain!'
        ]);
        
        $data = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'kategori_pegawai' => $request->kategori_pegawai,
            
            // 👇 UPDATE AKSES ABSEN
            'akses_wfo' => $request->has('akses_wfo') ? 1 : 0,
            'akses_lembur' => $request->has('akses_lembur') ? 1 : 0,
            'akses_sks' => $request->has('akses_sks') ? 1 : 0,

            'golongan' => $request->golongan,
            'masa_kerja_tahun' => $request->masa_kerja_tahun ?? 0,
            'jabatan_id' => $request->jabatan_id,
            'fungsional_id' => $request->fungsional_id,
            'pendidikan_id' => $request->pendidikan_id,
            'tarif_sks_id' => $request->tarif_sks_id, 
            'pph_persen' => $request->pph_persen ?? 0, 
            'potong_bpjs' => $request->has('potong_bpjs') ? 1 : 0,
        ];

        if ($request->filled('password') && Auth::user()->role_id == 8) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Data pegawai berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->cekAksesHrd();
        if(Auth::user()->role_id == 1) { return abort(403, 'Anda tidak punya akses menonaktifkan pegawai.'); }
        $user = User::findOrFail($id);
        if ($user->id == Auth::id()) { return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.'); }
        $user->delete(); 
        return back()->with('success', 'Akun pegawai berhasil dinonaktifkan.');
    }

    public function restore($id)
    {
        $this->cekAksesHrd();
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        return back()->with('success', 'Akun pegawai berhasil diaktifkan kembali!');
    }

    public function forceDestroy($id)
    {
        $this->cekAksesHrd();
        $user = User::withTrashed()->findOrFail($id);
        $user->forceDelete(); 
        return back()->with('success', 'Akun pegawai telah dihapus PERMANEN.');
    }
    // --- FITUR BARU: BUKU REKAP ABSENSI BULANAN (TIMESHEET) ---
    public function timesheet(Request $request, $id)
    {
        $this->cekAksesHrd();
        $employee = User::with(['role', 'jabatan'])->withTrashed()->findOrFail($id);

        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $startDate = \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
        $endDate = $startDate->copy()->endOfMonth();

        // 1. Ambil data Kehadiran (Hadir Reguler, Lembur, Mengajar)
        $attendances = \App\Models\Attendance::where('user_id', $id)
            ->whereMonth('date', $bulan)->whereYear('date', $tahun)
            ->where('status_approval', 'approved')
            ->get();

        // 2. Ambil data Cuti/Izin/Sakit/WFH
        $leaves = \App\Models\Leave::where('user_id', $id)
            ->where('status', 'approved')
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate]);
            })->get();

        $daysInMonth = $startDate->daysInMonth;
        $timesheet = [];
        $summary = ['hadir' => 0, 'telat' => 0, 'cuti_sakit' => 0, 'alpha' => 0, 'lembur' => 0];

        // 3. Looping dari tanggal 1 sampai akhir bulan
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $currentDate = \Carbon\Carbon::createFromDate($tahun, $bulan, $i);
            $dateString = $currentDate->format('Y-m-d');
            $isWeekend = $currentDate->isWeekend();

            // Template harian default (Alpha atau Libur)
            $dayData = [
                'tanggal' => $currentDate,
                'status' => $isWeekend ? 'Libur Akhir Pekan' : 'Alpha',
                'jenis' => '-',
                'time_in' => '-',
                'time_out' => '-',
                'keterlambatan' => '-',
                'color' => $isWeekend ? '#9CA3AF' : '#DC2626', // Abu-abu atau Merah
                'bg' => $isWeekend ? '#F9FAFB' : '#FEF2F2'
            ];

            // Cek apakah hari ini Cuti / Sakit / WFH
            foreach ($leaves as $leave) {
                if ($currentDate->between($leave->start_date, $leave->end_date)) {
                    $dayData['status'] = strtoupper($leave->type);
                    $dayData['color'] = '#D97706'; $dayData['bg'] = '#FFFBEB';
                    if (!$isWeekend) { $summary['cuti_sakit']++; }
                    break;
                }
            }

            // Cek apakah hari ini Absen Hadir
            $absenHariIni = $attendances->where('date', $dateString);
            if ($absenHariIni->count() > 0) {
                $dayData['status'] = 'Hadir';
                $dayData['color'] = '#16A34A'; $dayData['bg'] = '#ECFDF5';
                
                // Prioritaskan absen reguler untuk jam in/out
                $utama = $absenHariIni->firstWhere('jenis_absen', 'reguler') ?? $absenHariIni->first();
                
                $dayData['jenis'] = strtoupper($utama->jenis_absen ?? 'REGULER');
                $dayData['time_in'] = substr($utama->time_in, 0, 5);
                $dayData['time_out'] = $utama->time_out ? substr($utama->time_out, 0, 5) : 'Belum';

                // Hitung Keterlambatan (Hanya untuk WFO Reguler)
                if ($utama->jenis_absen == 'reguler' && $utama->time_in > '08:00:00') {
                    // Ambil total selisih dalam bentuk angka bulat (integer)
                    $totalMenit = (int) \Carbon\Carbon::parse('08:00:00')->diffInMinutes(\Carbon\Carbon::parse($utama->time_in));
                    
                    // Pecah jadi Jam dan Menit
                    $jam = floor($totalMenit / 60);
                    $menit = $totalMenit % 60;
                    
                    $teksTelat = '';
                    if ($jam > 0) { $teksTelat .= $jam . ' Jam '; }
                    if ($menit > 0) { $teksTelat .= $menit . ' Menit'; }
                    
                    // Jika telatnya hitungan detik (di bawah 1 menit)
                    if ($teksTelat == '') { $teksTelat = 'Kurang dari 1 Menit'; }

                    $dayData['keterlambatan'] = trim($teksTelat);
                    $summary['telat']++;
                }

                // Cek apakah ada lembur/mengajar tambahan di hari yang sama
                if ($absenHariIni->count() > 1) {
                    $dayData['jenis'] .= ' + Lainya';
                }

                if ($utama->jenis_absen == 'lembur') { $summary['lembur']++; }

                if (!$isWeekend && !in_array($dayData['status'], ['CUTI','SAKIT'])) { $summary['hadir']++; }
            }

            // Hitung Alpha (Jika hari kerja, bukan libur, belum ada absen, dan tanggalnya sudah lewat)
            if (!$isWeekend && $dayData['status'] == 'Alpha') {
                if ($currentDate->isBefore(\Carbon\Carbon::today('Asia/Jakarta'))) {
                    $summary['alpha']++;
                } else {
                    $dayData['status'] = 'Belum Ada Data';
                    $dayData['color'] = '#9CA3AF'; $dayData['bg'] = '#FFFFFF';
                }
            }

            $timesheet[] = $dayData;
        }

        return view('admin.timesheet', compact('employee', 'timesheet', 'summary', 'bulan', 'tahun'));
    }
}