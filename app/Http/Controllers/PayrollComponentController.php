<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PayrollComponent;

class PayrollComponentController extends Controller
{
    public function index()
    {
        // 1. Auto-generate aturan global (KITA HAPUS SKS DARI SINI)
        $globals = [
            ['kode' => 'HADIR', 'nama' => 'Tunjangan Hadir (Per Hari)', 'nominal' => 50000],
            ['kode' => 'TELAT', 'nama' => 'Denda Keterlambatan / Setengah Hari', 'nominal' => 25000],
            ['kode' => 'BPJS', 'nama' => 'Potongan BPJS Tetap', 'nominal' => 4],
            // SKS Dihapus dari daftar global
            ['kode' => 'LEMBUR', 'nama' => 'Uang Lembur (Per Jam)', 'nominal' => 20000],
            ['kode' => 'MASA_KERJA', 'nama' => 'Tunj. Masa Kerja (Per Tahun)', 'nominal' => 150000], 
        ];

        foreach ($globals as $g) {
            \App\Models\PayrollComponent::firstOrCreate(
                ['kategori' => 'global', 'kode' => $g['kode']],
                ['nama' => $g['nama'], 'nominal' => $g['nominal']]
            );
        }

        // 2. Ambil semua data untuk ditampilkan di web
        // 👇 LOGIKA BARU: Tarik data global TAPI sembunyikan yang kodenya 'SKS'
        $aturan_global = \App\Models\PayrollComponent::where('kategori', 'global')
                            ->where('kode', '!=', 'SKS') 
                            ->get();
                            
        $struktural = \App\Models\PayrollComponent::where('kategori', 'struktural')->get();
        $fungsional = \App\Models\PayrollComponent::where('kategori', 'fungsional')->get();
        $pendidikan = \App\Models\PayrollComponent::where('kategori', 'pendidikan')->get();
        
        // Tarik data Master Tarif SKS (Yang pakai list ke bawah)
        $tarif_sks = \App\Models\PayrollComponent::where('kategori', 'TARIF_SKS')->get();

        return view('keuangan.master_komponen', compact('aturan_global', 'struktural', 'fungsional', 'pendidikan', 'tarif_sks'));
    }

    public function store(Request $request)
    {
        $request->validate(['kategori' => 'required', 'nama' => 'required', 'nominal' => 'required|numeric']);
        PayrollComponent::create($request->all());
        return back()->with('success', 'Komponen baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nominal' => 'required|numeric']);
        $komponen = PayrollComponent::findOrFail($id);
        
        if ($komponen->kategori != 'global' && $request->filled('nama')) {
            $komponen->nama = $request->nama;
        }
        
        $komponen->nominal = $request->nominal;
        $komponen->save();

        return back()->with('success', 'Nominal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        PayrollComponent::findOrFail($id)->delete();
        return back()->with('success', 'Komponen berhasil dihapus!');
    }
}