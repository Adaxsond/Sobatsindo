<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leave;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    // AREA PEGAWAI
    // AREA PEGAWAI
    public function index(Request $request)
    {
        $query = Leave::where('user_id', Auth::id());

        // 1. Filter Tipe
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // 2. Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 3. FILTER TANGGAL SPESIFIK (Sesuai Kalender Harian)
        if ($request->filled('filter_date')) {
            // Menggunakan whereDate agar mencari format (YYYY-MM-DD) yang tepat
            $query->whereDate('created_at', $request->filter_date);
        }

        // 4. Sorting urutan
        $sortOrder = $request->get('sort', 'desc');
        $query->orderBy('created_at', $sortOrder);

        $leaves = $query->paginate(20);

        return view('employee.leave', compact('leaves'));
    }
    public function store(Request $request)
    {
        $request->validate([
            // TAMBAHKAN wfh DAN wfa DI SINI 👇
            'type' => 'required|in:cuti,izin,sakit,wfh,wfa', 
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required',
            'document_proof' => 'required_if:type,sakit|nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
        // ...

        $filePath = null;
        if ($request->hasFile('document_proof')) {
            $filePath = $request->file('document_proof')->store('leaves', 'public');
        }

        Leave::create([
            'user_id' => Auth::id(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'type' => $request->type,
            'reason' => $request->reason,
            'document_proof' => $filePath,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pengajuan ' . $request->type . ' berhasil dikirim. Menunggu validasi HRD.');
    }

    // AREA HRD (Admin Kepegawaian)
    public function indexAdmin(Request $request)
    {
        $query = Leave::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaves = $query->paginate(20);
        return view('hrd.validasi_cuti', compact('leaves'));
    }

    public function validateLeave($id, $status)
    {
        $leave = \App\Models\Leave::findOrFail($id);
        
        // Izinkan status pending agar bisa mereset (ralat)
        if (in_array($status, ['approved', 'rejected', 'pending'])) {
            
            // Sesuaikan nama kolom status di database kamu (misal: 'status' atau 'status_approval')
            $leave->update(['status' => $status]);
            
            if ($status == 'pending') {
                $pesan = 'Validasi dibatalkan. Status pengajuan cuti dikembalikan ke Pending.';
            } else {
                $pesan = 'Status pengajuan atas nama ' . $leave->user->name . ' berhasil di-' . strtoupper($status) . '.';
            }

            return back()->with('success', $pesan);
        }

        return back()->with('error', 'Status validasi tidak dikenali.');
    }
}