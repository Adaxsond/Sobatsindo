<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PayrollHistory;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ApprovalController extends Controller
{
    // Menampilkan Dashboard Pimpinan (Dengan Filter)
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->month;
        $tahun = $request->tahun ?? Carbon::now()->year;

        // Bikin Query dasarnya
        $query = PayrollHistory::with('user')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_pegawai', $request->kategori);
        }

        // HITUNG TOTAL ANGGARAN SEBELUM DI-PAGINATE
        $totalAnggaran = clone $query;
        $totalAnggaran = $totalAnggaran->sum('total_take_home_pay');
        
        // HITUNG TOTAL DRAFT SEBELUM DI-PAGINATE
        $totalDraft = clone $query;
        $totalDraft = $totalDraft->whereIn('status_pencairan', ['draft_keuangan', 'pending_warek'])->count();

        // BARU DIPOTONG BARIS UNTUK TABEL
        $payrolls = $query->paginate(10);

        return view('pimpinan.approval', compact('payrolls', 'bulan', 'tahun', 'totalAnggaran', 'totalDraft'));
    }

    // Aksi "Tanda Tangan" / Setujui Semua
    public function approveAll(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        PayrollHistory::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->whereIn('status_pencairan', ['draft_keuangan', 'pending_warek'])
            ->update(['status_pencairan' => 'approved_rektor']); 

        return back()->with('success', 'Luar biasa! Seluruh anggaran gaji bulan ' . $bulan . '/' . $tahun . ' telah resmi disetujui. Admin Keuangan kini bisa mencetak Slip dan file CSV Bank.');
    }
}