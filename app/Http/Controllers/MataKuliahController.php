<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataKuliah;

class MataKuliahController extends Controller
{
    public function index(Request $request)
{
    // Cek apakah ada pencarian
    if ($request->filled('search')) {
        $matkuls = MataKuliah::where('nama_matkul', 'like', '%' . $request->search . '%')
                         ->orderBy('created_at', 'desc')
                         ->get();
    } else {
        $matkuls = MataKuliah::orderBy('created_at', 'desc')->get();
    }

    return view('hrd.mata_kuliah', compact('matkuls'));
}

    public function store(Request $request)
    {
        $request->validate([
            // Tambahkan unique:mata_kuliahs agar tidak bisa kembar
            'nama_matkul' => 'required|string|max:255|unique:mata_kuliahs,nama_matkul',
            'sks' => 'required|integer|min:1'
        ], [
            // Pesan error custom biar HRD paham
            'nama_matkul.unique' => 'Gagal! Mata Kuliah tersebut sudah ada di daftar.'
        ]);

        MataKuliah::create($request->all());
        return back()->with('success', 'Mata Kuliah berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        MataKuliah::findOrFail($id)->delete();
        return back()->with('success', 'Mata Kuliah berhasil dihapus!');
    }
}