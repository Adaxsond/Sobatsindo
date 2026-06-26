@extends('layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    
    * { box-sizing: border-box; }
    body, input, select, textarea, button { font-family: 'Poppins', sans-serif; -webkit-font-smoothing: antialiased; }

    .page-title { font-size: 1.4rem; font-weight: 800; letter-spacing: -0.4px; color: #111; margin-bottom: 4px; }
    .page-sub   { font-size: 0.85rem; color: #6B7280; margin: 0; }
    .header-wrap { margin-bottom: 24px; }

    .alert-ok  { display:flex; align-items:center; gap:10px; background:#ECFDF5; border-radius:12px; padding:14px 18px; margin-bottom:24px; color:#065F46; font-size:13.5px; font-weight:600; border-left:4px solid #16A34A; }
    .alert-err { background:#FFF0F0; border-radius:12px; padding:14px 18px; margin-bottom:24px; color:#B91C1C; font-size:13.5px; font-weight:600; border-left:4px solid #EF4444; }

    .main-card { background:#fff; border:1px solid #EAEBE6; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.02); margin-bottom:24px; }
    .main-card-header { padding:16px 20px; border-bottom:1px solid #F0F0EC; display:flex; align-items:center; background:#FAFAF8; }
    .section-chip { display:inline-flex; align-items:center; gap:8px; background:#F3F4F6; border-radius:8px; padding:6px 14px; font-size:11px; font-weight:800; color:#4B5563; letter-spacing:.05em; text-transform:uppercase; }

    .f-label { font-size: 10.5px; font-weight: 800; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; display: block; }
    .f-ctrl { background: #fff; border: 1.5px solid #E5E7EB; border-radius: 9px; font-size: 14px; font-weight: 600; padding: 12px 16px; color: #111; width: 100%; transition: all 0.2s; font-family: monospace;}
    .f-ctrl:focus { border-color: #F5C400; box-shadow: 0 0 0 3px rgba(245,196,0,.12); outline: none; }
    
    .btn-save { padding:12px 24px; border-radius:10px; background:#111; color:#fff; font-size:13.5px; font-weight:700; border:none; cursor:pointer; transition:background .15s; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);}
    .btn-save:hover { background:#333; transform: translateY(-1px); }

    .info-box { background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 12px; padding: 16px; margin-bottom: 24px; display: flex; gap: 12px; align-items: flex-start; }
    .info-box i { font-size: 20px; color: #1D4ED8; }
    .info-box p { margin: 0; font-size: 12.5px; color: #1E3A8A; line-height: 1.5; font-weight: 500;}

    @media (max-width: 768px) {
        .main-card { border-radius:12px; box-shadow: none; border: none; background: transparent; }
        .main-card-header { border-radius: 14px; background: white; border: 1px solid #EAEBE6; margin-bottom: 16px; padding: 16px;}
        .form-body { background: white; border: 1px solid #EAEBE6; border-radius: 14px; padding: 20px;}
        .btn-save { width: 100%; justify-content: center;}
    }
</style>

<div class="container-fluid py-3">

    {{-- ── Header ── --}}
    <div class="header-wrap">
        <div>
            <div class="page-title">Pengaturan Sistem IT</div>
            <p class="page-sub">Kelola konfigurasi jaringan dan keamanan aplikasi SOBATSINDO.</p>
        </div>
    </div>

    {{-- ── Alerts ── --}}
    @if(session('success'))
    <div class="alert-ok">
        <i class="bi bi-check-circle-fill" style="font-size:18px; flex-shrink:0;"></i>
        {{ session('success') }}
    </div>
    @endif
    @if($errors->any())
    <div class="alert-err">
        <i class="bi bi-exclamation-triangle-fill" style="font-size:18px; flex-shrink:0;"></i>
        <ul style="margin: 0; padding-left: 0; list-style: none;">
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
    @endif

    <div class="info-box">
        <i class="bi bi-info-circle-fill"></i>
        <p><strong>Penting:</strong> IP Address ini digunakan sebagai validasi absensi (WFO). Pegawai yang melakukan absensi menggunakan koneksi dengan IP ini akan otomatis terdeteksi "Hadir di Kampus" tanpa mempengaruhi fitur izin/WFH lainnya.</p>
    </div>

    <div class="main-card">
        <div class="main-card-header">
            <div class="section-chip"><i class="bi bi-router-fill" style="color:#111;"></i> Konfigurasi Jaringan Kampus</div>
        </div>
        
        <div class="form-body" style="padding: 24px;">
            <form action="{{ route('admin.it.settings.update') }}" method="POST">
                @csrf
                <div class="row g-4">
                    {{-- Input IP Kampus --}}
                    <div class="col-md-6">
                        <label class="f-label">Alamat IP WiFi Kampus (WFO) <span class="text-danger">*</span></label>
                        <input type="text" name="campus_ip" class="f-ctrl" value="{{ $campus_ip }}" placeholder="Contoh: 103.22.xxx.xxx" required>
                        <div style="font-size: 11px; color: #6B7280; margin-top: 8px;">
                            Masukkan IP Publik dari jaringan WiFi kampus USINDO.
                        </div>
                    </div>

                    {{-- Info Deteksi IP Admin Saat Ini --}}
                    <div class="col-md-6">
                        <label class="f-label">IP Anda Saat Ini (Deteksi Otomatis)</label>
                        <div class="f-ctrl" style="background: #F3F4F6; color: #4B5563; border-style: dashed; cursor: not-allowed;">
                            {{ request()->ip() }}
                        </div>
                        <div style="font-size: 11px; color: #6B7280; margin-top: 8px;">
                            Jika Anda saat ini sedang terhubung ke WiFi Kampus, *copy* angka di atas dan *paste* ke kolom di sebelah kiri.
                        </div>
                    </div>
                </div>

                <hr style="margin: 32px 0 24px; border-color: #EAEBE6;">

                <button type="submit" class="btn-save">
                    <i class="bi bi-save2-fill" style="color:#F5C400;"></i> Simpan Konfigurasi
                </button>
            </form>
        </div>
    </div>

</div>

@endsection