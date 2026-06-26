@extends('layouts.app')

@section('content')

<style>
/* Import Poppins */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --ink-darkest: #020617;
    --ink-primary: #0F172A;
    --ink-secondary: #475569;
    --ink-muted: #94A3B8;
    --surface-white: #FFFFFF;
    --surface-light: #F8FAFC;
    --surface-border: #E2E8F0;
    --surface-hover: #F1F5F9;
    --accent-main: #0F172A;
    --accent-gold: #F59E0B;
    --status-success: #059669;
    --status-success-bg: #D1FAE5;
    --status-error: #DC2626;
    --status-error-bg: #FEE2E2;
    --radius-sm: 8px;
    --radius-md: 14px;
    --radius-lg: 20px;
    --font-main: 'Poppins', sans-serif;
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
    --shadow-hover: 0 10px 15px -3px rgb(0 0 0 / 0.08), 0 4px 6px -4px rgb(0 0 0 / 0.05);
}

body, input, select, textarea, button, .alert { 
    font-family: var(--font-main); 
    -webkit-font-smoothing: antialiased;
}

/* ═══════════════════════════════════
   PAGE HEADER
═══════════════════════════════════ */
.page-header-wrap {
    margin-bottom: 32px;
}
.header-title-box h2 {
    font-size: 1.75rem;
    font-weight: 800;
    color: var(--ink-darkest);
    letter-spacing: -0.03em;
    margin: 0;
}
.header-title-box p {
    font-size: 13.5px;
    color: var(--ink-secondary);
    margin-top: 4px;
    font-weight: 400;
}

/* ═══════════════════════════════════
   CARDS & CONTAINERS
═══════════════════════════════════ */
.profile-card {
    background: var(--surface-white);
    border: 1px solid var(--surface-border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    height: 100%;
}
.card-header-hero {
    background: linear-gradient(135deg, var(--ink-darkest) 0%, var(--ink-secondary) 100%);
    padding: 32px 24px;
    display: flex;
    align-items: center;
    gap: 20px;
    position: relative;
    overflow: hidden;
}
.card-header-hero::after {
    content: ''; position: absolute; right: -20%; top: -50%; width: 200px; height: 200px;
    background: rgba(255,255,255,0.05); border-radius: 50%;
}

.avatar-pro {
    width: 72px; height: 72px;
    border-radius: 20px;
    background: rgba(255,255,255,0.15);
    border: 2px solid rgba(255,255,255,0.3);
    backdrop-filter: blur(10px);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; font-weight: 800; color: #FFF;
    flex-shrink: 0; z-relative: 1;
}
.hero-info { z-index: 1; position: relative; }
.hero-name { font-size: 18px; font-weight: 700; color: #FFF; margin: 0 0 4px; letter-spacing: -0.02em; }
.hero-role { font-size: 13px; font-weight: 500; color: rgba(255,255,255,0.7); margin: 0; }

.section-label {
    padding: 16px 24px;
    border-bottom: 1px solid var(--surface-border);
    background: var(--surface-light);
    display: flex;
    align-items: center;
    gap: 10px;
}
.s-chip {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 11px; font-weight: 700; color: var(--ink-secondary);
    text-transform: uppercase; letter-spacing: 0.08em;
}
.s-chip i { font-size: 14px; color: var(--ink-muted); }

.card-body-wrap { padding: 24px; }

/* ═══════════════════════════════════
   INFO GRID (READ-ONLY DATA)
═══════════════════════════════════ */
.info-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;
}
.i-item { display: flex; flex-direction: column; gap: 4px; }
.i-item small { font-size: 10.5px; font-weight: 700; color: var(--ink-muted); text-transform: uppercase; letter-spacing: 0.05em; }
.i-item .i-val { font-size: 14px; font-weight: 600; color: var(--ink-primary); display: flex; align-items: center; gap: 8px; }

.badge-outline {
    padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase;
    background: var(--surface-light); border: 1px solid var(--surface-border); color: var(--ink-secondary);
}

.divider-line { height: 1px; background: var(--surface-border); margin: 0 0 24px; border: none; }

/* ═══════════════════════════════════
   FORMS & INPUTS
═══════════════════════════════════ */
.f-label {
    font-size: 11.5px; font-weight: 700; color: var(--ink-secondary);
    margin-bottom: 8px; display: block; letter-spacing: 0.02em;
}
.f-ctrl {
    width: 100%; border: 1.5px solid var(--surface-border); border-radius: 10px;
    font-size: 13.5px; background: var(--surface-light); padding: 12px 16px;
    color: var(--ink-primary); transition: all 0.2s ease;
}
.f-ctrl:focus {
    border-color: var(--accent-gold); box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
    background: white; outline: none;
}
select.f-ctrl {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%2394A3B8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; cursor: pointer;
}

/* Input Group Icon */
.input-with-icon { position: relative; }
.input-with-icon i {
    position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
    color: var(--ink-muted); font-size: 16px; pointer-events: none;
}
.input-with-icon .f-ctrl { padding-left: 44px; }
.input-with-icon:focus-within i { color: var(--accent-gold); }

/* ═══════════════════════════════════
   BUTTONS & ALERTS
═══════════════════════════════════ */
.btn-primary-custom {
    background: var(--accent-main); color: white; padding: 12px 24px;
    border-radius: 10px; font-weight: 600; font-size: 13.5px; border: none;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    transition: all 0.2s; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15); width: 100%;
}
.btn-primary-custom:hover { background: #1E293B; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(15, 23, 42, 0.25); color: white; }

.btn-gold-custom {
    background: var(--accent-gold); color: white; padding: 12px 24px;
    border-radius: 10px; font-weight: 700; font-size: 13.5px; border: none;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    transition: all 0.2s; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2); width: 100%;
}
.btn-gold-custom:hover { background: #D97706; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3); color: white; }

.info-alert-soft {
    background: #F0F9FF; border: 1px solid #BAE6FD; border-radius: 10px;
    padding: 12px 16px; display: flex; align-items: flex-start; gap: 10px;
    font-size: 12px; color: #0369A1; line-height: 1.5; font-weight: 500;
}

/* ═══════════════════════════════════
   RESPONSIVE
═══════════════════════════════════ */
@media (max-width: 768px) {
    .page-header-wrap { margin-bottom: 24px; }
    .header-title-box h2 { font-size: 1.5rem; }
    .card-header-hero { padding: 24px 20px; gap: 16px; }
    .avatar-pro { width: 56px; height: 56px; font-size: 1.5rem; border-radius: 16px; }
    .hero-name { font-size: 16px; }
    .info-grid { grid-template-columns: 1fr; gap: 16px; }
    .card-body-wrap { padding: 20px; }
}
</style>

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="page-header-wrap">
        <div class="header-title-box">
            <h2>Profil Saya</h2>
            <p>Kelola data diri, rekening gaji, dan keamanan akun Anda.</p>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert" style="background: var(--status-success-bg); color: var(--status-success); border-radius: 12px; border: none; font-size: 13.5px; padding: 16px; margin-bottom: 24px; font-weight: 600; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert" style="background: var(--status-error-bg); color: var(--status-error); border-radius: 12px; border: none; font-size: 13.5px; padding: 16px; margin-bottom: 24px; font-weight: 600; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert" style="background: var(--status-error-bg); color: var(--status-error); border-radius: 12px; border: none; font-size: 13px; padding: 16px; margin-bottom: 24px;">
            <div style="font-weight: 700; margin-bottom: 6px; display:flex; align-items:center; gap:6px;"><i class="bi bi-exclamation-octagon-fill"></i> Terdapat Kesalahan:</div>
            <ul style="margin: 0; padding-left: 24px;">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4 mb-5">

        {{-- ── Kolom Kiri: Data Profil & Rekening ── --}}
        <div class="col-lg-7">
            <div class="profile-card">

                {{-- Hero Header --}}
                <div class="card-header-hero">
                    <div class="avatar-pro">{{ substr($user->name, 0, 1) }}</div>
                    <div class="hero-info">
                        <h3 class="hero-name">{{ $user->name }}</h3>
                        <p class="hero-role">{{ $user->role->name }}</p>
                    </div>
                </div>

                {{-- Kepegawaian (Read-only) --}}
                <div class="section-label">
                    <div class="s-chip"><i class="bi bi-person-vcard"></i> Informasi Kepegawaian</div>
                </div>

                <div class="card-body-wrap">
                    <div class="info-grid">
                        <div class="i-item">
                            <small>Kontak WhatsApp</small>
                            <div class="i-val"><i class="bi bi-whatsapp" style="color:#10B981;"></i> {{ $user->phone }}</div>
                        </div>
                        
                        <div class="i-item">
                            <small>Kategori Pegawai</small>
                            <div class="i-val"><span class="badge-outline">{{ str_replace('_', ' ', $user->kategori_pegawai) }}</span></div>
                        </div>
                        <div class="i-item">
                            <small>Jabatan / Golongan</small>
                            <div class="i-val">{{ $user->jabatan_struktural ?? $user->golongan ?? '-' }}</div>
                        </div>
                        <div class="i-item">
                            <small>Masa Kerja</small>
                            <div class="i-val">{{ $user->masa_kerja_tahun }} Tahun</div>
                        </div>
                        <div class="i-item">
                            <small>Status BPJS</small>
                            <div class="i-val">
                                @if($user->potong_bpjs)
                                    <span style="color:var(--status-success);"><i class="bi bi-shield-check me-1"></i> Aktif Dipotong</span>
                                @else
                                    <span style="color:var(--ink-muted);"><i class="bi bi-shield-x me-1"></i> Tidak Aktif</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="info-alert-soft mb-4">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>Data kepegawaian di atas bersifat <strong>Read-Only</strong>. Jika terdapat kesalahan data (seperti masa kerja atau jabatan), silakan hubungi tim HRD USINDO untuk perbaikan.</span>
                    </div>

                    <hr class="divider-line">

                    {{-- Form Data Pribadi & Rekening --}}
                    <div style="margin-bottom: 20px;">
                        <h6 style="font-size: 14px; font-weight: 800; color: var(--ink-darkest); margin-bottom: 4px;">Informasi Pribadi & Rekening</h6>
                        <p style="font-size: 12px; color: var(--ink-secondary); margin: 0;">Pastikan alamat email dan rekening Anda valid.</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="f-label">Alamat Email Pribadi</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" name="email" class="f-ctrl" value="{{ Auth::user()->email }}" placeholder="Masukkan email aktif..." required>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-sm-6">
                                <label class="f-label">Nama Bank Pilihan</label>
                                <select name="nama_bank" class="f-ctrl" required>
                                    <option value="">-- Pilih Bank --</option>
                                    @foreach(['BCA','Mandiri'=>'Bank Mandiri','BNI','BRI','BSI','BJB','CIMB Niaga','Permata'=>'Permata Bank'] as $val => $label)
                                        @php $v = is_string($val) ? $val : $label; $l = $label; @endphp
                                        <option value="{{ $v }}" {{ Auth::user()->nama_bank == $v ? 'selected' : '' }}>{{ $l }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="f-label">Nomor Rekening</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-credit-card-2-front"></i>
                                    <input type="text" name="no_rekening" class="f-ctrl" value="{{ Auth::user()->no_rekening }}" placeholder="Contoh: 1234567890" required>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-gold-custom">
                            <i class="bi bi-save2"></i> Simpan Pembaruan Data
                        </button>
                    </form>

                </div>
            </div>
        </div>

        {{-- ── Kolom Kanan: Ganti Password ── --}}
        <div class="col-lg-5">
            <div class="profile-card">
                
                <div class="section-label" style="background: white;">
                    <div class="s-chip" style="color: var(--ink-darkest);"><i class="bi bi-shield-lock" style="color: var(--ink-darkest);"></i> Keamanan Akun</div>
                </div>

                <div class="card-body-wrap">
                    <p style="font-size: 13px; color: var(--ink-secondary); line-height: 1.5; margin-bottom: 24px;">
                        Lindungi akun Anda dengan tidak membagikan password kepada siapa pun. Disarankan mengganti kata sandi secara berkala.
                    </p>

                    <form action="{{ route('profile.password.request') }}" method="POST">
                        @csrf

                        <div class="row g-4 mb-4">
                            <div class="col-12">
                                <label class="f-label">Password Saat Ini</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-key"></i>
                                    <input type="password" name="current_password" class="f-ctrl" placeholder="Masukkan password lama..." required>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="divider-line" style="margin: 0;"></div>
                            </div>

                            <div class="col-12">
                                <label class="f-label">Password Baru</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" name="password" class="f-ctrl" placeholder="Minimal 6 karakter..." required>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="f-label">Konfirmasi Password Baru</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-check2-circle"></i>
                                    <input type="password" name="password_confirmation" class="f-ctrl" placeholder="Ketik ulang password baru..." required>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary-custom mb-3">
                            <i class="bi bi-shield-check"></i> Update Password
                        </button>

                        <div style="text-align: center; font-size: 11.5px; color: var(--ink-muted); font-weight: 500;">
                            <i class="bi bi-whatsapp text-success me-1"></i> Kode OTP akan dikirim via WhatsApp
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection