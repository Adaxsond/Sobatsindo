<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use App\Models\PayrollHistory;
use App\Models\PayrollComponent; 
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now('Asia/Jakarta')->month;
        $tahun = $request->tahun ?? Carbon::now('Asia/Jakarta')->year;

        $query = PayrollHistory::with('user.pendidikan', 'user.jabatan', 'user.fungsional')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $payrolls = $query->get(); 
        $komp_bpjs = PayrollComponent::where('kode', 'BPJS')->first();
        $persen_bpjs = $komp_bpjs ? $komp_bpjs->nominal : 4;

        return view('finance.payroll', compact('payrolls', 'bulan', 'tahun', 'persen_bpjs'));
    }

    public function calculate(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $kategori = $request->kategori_pegawai;

        // Tarik Semua Aturan Global
        $komp_lembur = PayrollComponent::firstOrCreate(['kode' => 'LEMBUR', 'kategori' => 'global'], ['nama' => 'Uang Lembur (Per Jam)', 'nominal' => 20000]);
        $nom_lembur = $komp_lembur->nominal;

        $komp_denda = PayrollComponent::firstOrCreate(['kode' => 'TELAT', 'kategori' => 'global'], ['nama' => 'Denda Keterlambatan / Setengah Hari', 'nominal' => 25000]);
        $nom_denda = $komp_denda->nominal;

        $komp_bpjs = PayrollComponent::where('kode', 'BPJS')->first();
        $persen_bpjs = $komp_bpjs ? $komp_bpjs->nominal : 4; 

        $komp_hadir = PayrollComponent::where('kode', 'HADIR')->first();
        $nom_hadir = $komp_hadir ? $komp_hadir->nominal : 50000; 

        $komp_masa_kerja = PayrollComponent::where('kode', 'MASA_KERJA')->first();
        $nom_masa_kerja = $komp_masa_kerja ? $komp_masa_kerja->nominal : 150000; 

        $pegawais = User::with(['jabatan', 'fungsional', 'pendidikan', 'tarifSks'])->where('kategori_pegawai', $kategori)->get();
        $hitungSukses = 0;

        foreach ($pegawais as $pegawai) {
            
            // 👇 1. HITUNG HARI HADIR UNIK (REGULER / MENGAJAR) & HONOR SKS
            $absenHadir = Attendance::where('user_id', $pegawai->id)
                ->whereMonth('date', $bulan)->whereYear('date', $tahun)
                ->where('status_approval', 'approved')
                ->whereIn('jenis_absen', ['reguler', 'mengajar'])
                ->get();

            $hariUnik = [];
            $jumlahPelanggaran = 0;
            $totalJamMengajar = 0;

            foreach($absenHadir as $absen) {
                $hariUnik[$absen->date] = true; 
                
                if ($absen->jenis_absen == 'reguler') {
                    if ($absen->time_in > '08:00:00') { $jumlahPelanggaran++; }
                    if ($absen->time_out && $absen->time_out < '16:00:00') { $jumlahPelanggaran++; }
                }

                if ($absen->jenis_absen == 'mengajar') {
                    $totalJamMengajar += $absen->jam_mengajar;
                }
            }

            $jumlahHadir = count($hariUnik);
            
            // Uang SKS = Total SKS * Tarif Dosen tersebut
            $tarifSksNominal = $pegawai->tarifSks->nominal ?? 0;
            $uangSks = $totalJamMengajar * $tarifSksNominal;

            // 2. CEK ABSENSI LEMBUR
            $absenLembur = Attendance::where('user_id', $pegawai->id)
                ->whereMonth('date', $bulan)->whereYear('date', $tahun)
                ->where('status_approval', 'approved')
                ->where('jenis_absen', 'lembur')
                ->whereNotNull('time_out') 
                ->get();

            $totalJamLembur = 0;
            foreach($absenLembur as $lembur) {
                $masuk = Carbon::parse($lembur->time_in);
                $keluar = Carbon::parse($lembur->time_out);
                $totalJamLembur += round($masuk->diffInMinutes($keluar) / 60, 2);
            }

            // ==========================================
            // RUMUS UANG & POTONGAN 
            // ==========================================
            $nomPendidikan = $pegawai->pendidikan->nominal ?? 0;
            $gajiPokok = $nomPendidikan + ($pegawai->masa_kerja_tahun * $nom_masa_kerja);
            if ($kategori == 'dosen_luar') { $gajiPokok = 0; } 

            $tJabatan = $pegawai->jabatan->nominal ?? 0; 
            $tFungsional = $pegawai->fungsional->nominal ?? 0;
            
            // Transport Harian + Uang SKS digabung dalam 1 kolom agar hemat database
            $tTransport = ($jumlahHadir * $nom_hadir) + $uangSks;
            
            $tLembur = $totalJamLembur * $nom_lembur; 

            $bruto = $gajiPokok + $tJabatan + $tFungsional + $tTransport + $tLembur;
            
            $potonganDenda = $jumlahPelanggaran * $nom_denda; 
            $potonganBpjs = $pegawai->potong_bpjs ? ($bruto * ($persen_bpjs / 100)) : 0;
            $potonganPph = $bruto * (($pegawai->pph_persen ?? 0) / 100);

            $thp = $bruto - $potonganBpjs - $potonganDenda - $potonganPph;

            // Simpan Data
            PayrollHistory::updateOrCreate(
                ['user_id' => $pegawai->id, 'bulan' => $bulan, 'tahun' => $tahun],
                [
                    'kategori_pegawai' => $kategori,
                    'gaji_pokok' => $gajiPokok,
                    't_jabatan' => $tJabatan,
                    't_fungsional' => $tFungsional,
                    't_transport' => $tTransport,
                    't_lembur' => $tLembur,            
                    'potongan_bpjs' => $potonganBpjs,
                    'potongan_denda' => $potonganDenda + $potonganPph,
                    'total_take_home_pay' => $thp,
                    'status_pencairan' => 'draft_keuangan'
                ]
            );

            $hitungSukses++;
        }

        return back()->with('success', "Kalkulasi Selesai! Gaji $hitungSukses pegawai " . strtoupper(str_replace('_', ' ', $kategori)) . " telah diperbarui.");
    }

    // --- TAMPILAN HALAMAN EXPORT ---
    public function exportIndex(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        $kategori = $request->kategori ?? 'semua';
        $search = $request->search;

        $query = \App\Models\PayrollHistory::with('user')->where('bulan', $bulan)->where('tahun', $tahun);

        if ($search) {
            $query->whereHas('user', function($q) use ($search) { $q->where('name', 'like', "%{$search}%"); });
        }

        if ($kategori !== 'semua') {
            $query->whereHas('user', function($q) use ($kategori) { $q->where('kategori_pegawai', $kategori); });
        }

        $payrolls = $query->paginate(20);
        
        $isApproved = \App\Models\PayrollHistory::where('bulan', $bulan)
                        ->where('tahun', $tahun)
                        ->where('status_pencairan', 'approved_rektor')
                        ->exists();

        return view('finance.export', compact('payrolls', 'bulan', 'tahun', 'kategori', 'isApproved')); 
    }

    // --- CETAK SLIP ---
    public function printSlip($id)
    {
        $payroll = PayrollHistory::with('user.jabatan', 'user.fungsional')->findOrFail($id);
        if ($payroll->status_pencairan == 'draft_keuangan') {
            abort(403, 'AKSES DITOLAK: Slip Gaji belum disetujui oleh Rektor.');
        }
        return view('finance.slip_gaji', compact('payroll'));
    }

    // --- DOWNLOAD EXCEL (SUPER RINCI & GROUPING KATEGORI) ---
    public function exportCsv(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        $kategori = $request->kategori ?? 'semua';
        
        $hasDraft = \App\Models\PayrollHistory::where('bulan', $bulan)
                        ->where('tahun', $tahun)
                        ->whereIn('status_pencairan', ['draft_keuangan', 'pending_warek'])
                        ->exists();

        if ($hasDraft) {
            return back()->with('error', 'GAGAL EXPORT: Data gaji bulan ini belum disetujui oleh Pimpinan.');
        }

        $query = \App\Models\PayrollHistory::with('user')->where('bulan', $bulan)->where('tahun', $tahun);

        if ($request->search) {
            $query->whereHas('user', function($q) use ($request) { $q->where('name', 'like', "%{$request->search}%"); });
        }
        if ($kategori !== 'semua') {
            $query->whereHas('user', function($q) use ($kategori) { $q->where('kategori_pegawai', $kategori); });
        }

        $payrolls = $query->get();

        if ($payrolls->isEmpty()) { return back()->with('error', 'Gagal Download: Tidak ada data gaji.'); }

        $adaRekeningKosong = $payrolls->contains(function ($pay) { return empty(optional($pay->user)->no_rekening); });
        if ($adaRekeningKosong) { return back()->with('error', 'GAGAL DOWNLOAD: Ada pegawai "Belum Disetting" pada Nomor Rekening.'); }

        $namaFile = $kategori == 'semua' ? 'ALL' : strtoupper($kategori);
        $fileName = "Rekap_Gaji_USINDO_{$namaFile}_{$tahun}_{$bulan}.xls";

        $output = '<html><head><meta charset="utf-8"></head><body>';
        
        // =======================================================
        // 1. HITUNG GRAND TOTAL KESELURUHAN DI PHP
        // =======================================================
        $gGaji = $payrolls->sum('gaji_pokok');
        $gJabatan = $payrolls->sum('t_jabatan');
        $gFungsional = $payrolls->sum('t_fungsional');
        $gTransport = $payrolls->sum('t_transport');
        $gLembur = $payrolls->sum('t_lembur');
        $gBpjs = $payrolls->sum('potongan_bpjs');
        $gDenda = $payrolls->sum('potongan_denda');
        $gThp = $payrolls->sum('total_take_home_pay');

        // KOP SURAT
        $output .= '<h2 style="text-align:center;">LAPORAN RINCIAN GAJI PEGAWAI USINDO</h2>';
        $output .= '<h4 style="text-align:center;">Periode: Bulan ' . $bulan . ' Tahun ' . $tahun . '</h4><br>';

        // TABEL SUMMARY (BAGIAN ATAS)
        $output .= '<h3>1. REKAPITULASI KESELURUHAN (GRAND TOTAL)</h3>';
        $output .= '<table border="1" cellpadding="6" cellspacing="0" style="font-family: Arial; font-size: 12px; border-collapse: collapse; width:100%;">';
        $output .= '<thead style="background-color: #111; color:#F5C400; font-weight: bold; text-align: center;">';
        $output .= '<tr><th>Total Gaji Pokok</th><th>Total Tunj. Jabatan</th><th>Total Tunj. Fungsional</th><th>Total Transport/SKS</th><th>Total Lembur</th><th>Total Pot. BPJS</th><th>Total Pot. Denda/PPh</th><th>GRAND TOTAL TAKE HOME PAY</th></tr></thead><tbody>';
        // 👇 INI DIA KODINGAN YANG BENAR (Pakai kutip ganda)
        $output .= "<tr style='font-weight:bold; background-color:#E5E7EB; text-align:right;'>
            <td style='mso-number-format:\"\#\,\#\#0\";'>{$gGaji}</td>
            <td style='mso-number-format:\"\#\,\#\#0\";'>{$gJabatan}</td>
            <td style='mso-number-format:\"\#\,\#\#0\";'>{$gFungsional}</td>
            <td style='mso-number-format:\"\#\,\#\#0\";'>{$gTransport}</td>
            <td style='mso-number-format:\"\#\,\#\#0\";'>{$gLembur}</td>
            <td style='mso-number-format:\"\#\,\#\#0\";'>{$gBpjs}</td>
            <td style='mso-number-format:\"\#\,\#\#0\";'>{$gDenda}</td>
            <td style='mso-number-format:\"\#\,\#\#0\"; color:#DC2626; font-size:14px;'>{$gThp}</td>
        </tr></tbody></table><br><br><br>";

        // =======================================================
        // 2. GROUPING DETAIL BERDASARKAN KATEGORI (BAGIAN BAWAH)
        // =======================================================
        $groupedPayrolls = $payrolls->groupBy(function($item) {
            return strtoupper(str_replace('_', ' ', $item->user->kategori_pegawai ?? 'LAINNYA'));
        });

        $output .= '<h3>2. RINCIAN DETAIL PER KATEGORI</h3>';

        foreach ($groupedPayrolls as $namaKategori => $items) {
            $output .= '<h4 style="margin-top:20px; color:#1D4ED8;">KATEGORI PEGAWAI: ' . $namaKategori . '</h4>';
            $output .= '<table border="1" cellpadding="5" cellspacing="0" style="font-family: Arial; font-size: 12px; border-collapse: collapse;">';
            $output .= '<thead style="background-color: #F5C400; font-weight: bold; text-align: center;">';
            $output .= '<tr><th>No</th><th>Nama Pegawai</th><th>Bank</th><th>Nomor Rekening</th><th>Gaji Pokok</th><th>Tunj. Jabatan</th><th>Tunj. Fungsional</th><th>Tunj. Transport / SKS</th><th>Tunj. Lembur</th><th>Potongan BPJS</th><th>Potongan Denda/PPh</th><th>Total Take Home Pay</th></tr></thead><tbody>';

            $no = 1;
            // Variabel penyimpan subtotal
            $sGaji=0; $sJab=0; $sFung=0; $sTrans=0; $sLemb=0; $sBpjs=0; $sDen=0; $sThp=0;

            foreach ($items as $pay) {
                $output .= "<tr>
                    <td style='text-align:center;'>{$no}</td>
                    <td>" . ($pay->user->name ?? '-') . "</td>
                    <td style='text-align:center;'>" . ($pay->user->nama_bank ?? '-') . "</td>
                    <td style='mso-number-format:\"\@\";'>" . ($pay->user->no_rekening ?? '-') . "</td>
                    <td style='mso-number-format:\"\#\,\#\#0\";'>{$pay->gaji_pokok}</td>
                    <td style='mso-number-format:\"\#\,\#\#0\";'>{$pay->t_jabatan}</td>
                    <td style='mso-number-format:\"\#\,\#\#0\";'>{$pay->t_fungsional}</td>
                    <td style='mso-number-format:\"\#\,\#\#0\";'>{$pay->t_transport}</td>
                    <td style='mso-number-format:\"\#\,\#\#0\";'>{$pay->t_lembur}</td>
                    <td style='mso-number-format:\"\#\,\#\#0\";'>{$pay->potongan_bpjs}</td>
                    <td style='mso-number-format:\"\#\,\#\#0\";'>{$pay->potongan_denda}</td>
                    <td style='mso-number-format:\"\#\,\#\#0\"; font-weight:bold; color:#1D4ED8;'>{$pay->total_take_home_pay}</td>
                </tr>";
                
                // Tambahkan nilai ke subtotal
                $sGaji+=$pay->gaji_pokok; $sJab+=$pay->t_jabatan; $sFung+=$pay->t_fungsional;
                $sTrans+=$pay->t_transport; $sLemb+=$pay->t_lembur; $sBpjs+=$pay->potongan_bpjs;
                $sDen+=$pay->potongan_denda; $sThp+=$pay->total_take_home_pay;
                $no++;
                
                // Ubah status jadi selesai (sudah diexport bank)
                try { $pay->update(['status_pencairan' => 'selesai']); } catch (\Exception $e) { }
            }

            // BARIS SUBTOTAL PER KATEGORI
            $output .= "<tr style='font-weight:bold; background-color:#FEF9C3;'>
                <td colspan='4' style='text-align:right;'>SUBTOTAL {$namaKategori}</td>
                <td style='mso-number-format:\"\#\,\#\#0\";'>{$sGaji}</td>
                <td style='mso-number-format:\"\#\,\#\#0\";'>{$sJab}</td>
                <td style='mso-number-format:\"\#\,\#\#0\";'>{$sFung}</td>
                <td style='mso-number-format:\"\#\,\#\#0\";'>{$sTrans}</td>
                <td style='mso-number-format:\"\#\,\#\#0\";'>{$sLemb}</td>
                <td style='mso-number-format:\"\#\,\#\#0\";'>{$sBpjs}</td>
                <td style='mso-number-format:\"\#\,\#\#0\";'>{$sDen}</td>
                <td style='mso-number-format:\"\#\,\#\#0\"; color:#DC2626;'>{$sThp}</td>
            </tr>";

            $output .= '</tbody></table><br>';
        }

        $output .= '</body></html>';

        return response($output)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
}