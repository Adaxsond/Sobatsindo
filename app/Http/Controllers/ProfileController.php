<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('employee.profile', compact('user'));
    }

    // ==========================================
    // 1. UPDATE REKENING & PROFIL UMUM
    // ==========================================
    // ==========================================
    // 1. UPDATE REKENING & PROFIL UMUM
    // ==========================================
    public function updateProfile(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . Auth::id(), // Validasi Email Baru!
            'nama_bank' => 'required|string',
            'no_rekening' => 'required|string|min:8',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user(); 
        $user->update([
            'email' => $request->email, // Simpan Email
            'nama_bank' => $request->nama_bank,
            'no_rekening' => $request->no_rekening,
        ]);

        return back()->with('success', 'Informasi pribadi & rekening berhasil diperbarui! Data ini sudah diamankan.');
    }
    // ==========================================
    // 2. SISTEM GANTI PASSWORD (OTP FONNTE)
    // ==========================================
    
    public function requestOtp(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);
        
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama salah!');
        }

        $otp = rand(100000, 999999);
        
        // JURUS TEMBUS DATABASE: Gunakan .save() agar tidak diblokir $fillable
        $user->otp_code = $otp;
        $user->save();

        $this->sendWhatsAppOtp($user->phone, $otp);
        
        session(['new_password' => $request->password]);
        session(['otp_expires' => time() + 300]); 

        return redirect()->route('profile.otp.view')->with('success', 'Kode OTP telah dikirim ke WhatsApp Anda.');
    }

    public function resendOtp()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!session()->has('new_password')) {
            return redirect()->route('profile')->with('error', 'Sesi ganti password tidak ditemukan. Silakan mulai ulang dari profil.');
        }

        $otp = rand(100000, 999999);
        
        // JURUS TEMBUS DATABASE
        $user->otp_code = $otp;
        $user->save();

        $this->sendWhatsAppOtp($user->phone, $otp);
        session(['otp_expires' => time() + 300]); 

        return back()->with('success', 'Kode OTP BARU telah dikirim ulang ke WhatsApp Anda.');
    }
    private function sendWhatsAppOtp($target, $otp)
    {
        $token = env('FONNTE_TOKEN'); 
        if(empty($token)) { $token = 'qGHXCVP7GhWb2ShCFskv'; }

        // Format nomor ke 62
        $target = preg_replace('/[^0-9]/', '', $target); 
        if (substr($target, 0, 1) == '0') {
            $target = '62' . substr($target, 1);
        }

        Http::withHeaders([
            'Authorization' => $token
        ])->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => "🔒 *KODE RAHASIA SOBATSINDO* \n\nKode OTP Anda adalah: *$otp* \n\nJangan berikan kode ini kepada siapapun. Kode ini berlaku selama 5 menit.",
        ]);
    }

    public function otpView()
    {
        if (!session()->has('new_password')) {
            return redirect()->route('profile');
        }
        $user = Auth::user();
        return view('employee.verify_otp', compact('user'));
    }

    public function verifyOtp(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $newPassword = session('new_password');

        // Pastikan bersih dari spasi tidak terlihat
        $inputOtp = is_array($request->otp) ? implode('', $request->otp) : trim($request->otp);
        
        if (empty($inputOtp) || strlen($inputOtp) < 6) {
            return back()->with('error', 'Harap masukkan 6 digit OTP dengan lengkap!');
        }

        $batasWaktu = session('otp_expires', 0);
        $waktuSekarang = time();

        // Samakan tipe datanya jadi teks agar pasti cocok
        if ((string)$inputOtp === (string)$user->otp_code && $waktuSekarang <= $batasWaktu) {
            
            // Simpan password baru
            $user->password = \Illuminate\Support\Facades\Hash::make($newPassword);
            $user->otp_code = null;
            $user->save(); // Tembus proteksi database lagi
            
            session()->forget(['new_password', 'otp_expires']);
            return redirect()->route('profile')->with('success', 'Password berhasil diperbarui dengan aman!');
        }

        return back()->with('error', 'Kode OTP salah atau sudah kadaluwarsa!');
    }
}