<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class AdminITController extends Controller
{
    // --- HALAMAN PENGATURAN IP ---
    public function settings()
    {
        // =========================================================================
        // 🚨 GEMBOK WHITELIST: HANYA STAFF IT / SUPERADMIN (Misal Role 8 & 9)
        // =========================================================================
        $role_khusus_it = [8, 9]; // Sesuaikan dengan angka Role Admin IT di database kamu!

        if (!in_array(Auth::user()->role_id, $role_khusus_it)) {
            abort(403, 'AKSES DITOLAK: Maaf, Pengaturan Jaringan ini khusus untuk Staff IT / Superadmin!');
        }
        // =========================================================================

        $dataSetting = Setting::where('key', 'campus_ip')->first();
        
        return view('admin_it.settings', [
            // 👇 INI YANG DIBENARKAN: variabel disamakan dengan yang ada di blade ($campus_ip)
            'campus_ip' => $dataSetting ? $dataSetting->value : ''
        ]);
    }

    // --- PROSES SIMPAN IP BARU ---
    public function updateSettings(Request $request)
    {
        // =========================================================================
        // 🚨 GEMBOK WHITELIST: Amankan juga proses simpannya!
        // =========================================================================
        $role_khusus_it = [8, 9]; 

        if (!in_array(Auth::user()->role_id, $role_khusus_it)) {
            abort(403, 'AKSES DITOLAK: Anda tidak memiliki wewenang mengubah IP Kampus!');
        }
        // =========================================================================

        $request->validate([
            'campus_ip' => 'required|ip'
        ], [
            'campus_ip.required' => 'IP Address kampus tidak boleh kosong.',
            'campus_ip.ip' => 'Format IP Address tidak valid.'
        ]);

        Setting::updateOrCreate(
            ['key' => 'campus_ip'],
            ['value' => $request->campus_ip]
        );

        return back()->with('success', 'Konfigurasi IP Wi-Fi Kampus berhasil diperbarui!');
    }
}