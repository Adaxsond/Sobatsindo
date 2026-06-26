@extends('layouts.app')

@section('content')

{{-- ── Page header ── --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bolder mb-1" style="font-family:'Poppins',sans-serif; letter-spacing:-0.5px; font-size:1.55rem; color:#111;">Dashboard Utama</h2>
        <p class="mb-0" style="color:#6B7280; font-size:0.875rem;">Selamat datang kembali, <strong style="color:#111; font-weight:600;">{{ Auth::user()->name }}</strong>.</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 border" style="background:#fff; border-color:#E8E8E4 !important; font-size:0.8rem; font-weight:500; color:#4B5563;">
            <i class="bi bi-calendar3" style="color:#9CA3AF;"></i>
            {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y') }}
        </div>
        <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background:#111; font-size:0.9rem; font-weight:700; color:#F5C400; letter-spacing:0.05em; min-width:130px;">
            <i class="bi bi-clock" style="font-size:14px;"></i>
            <span id="live-clock">00:00:00</span>
            <span style="font-size:0.7rem; color:rgba(245,196,0,0.55); font-weight:500;">WIB</span>
        </div>
    </div>
</div>

{{-- ── Alerts ── --}}
@if(session('success'))
    <div class="alert border-0 mb-4 d-flex align-items-center gap-2 rounded-3" style="background:#ECFDF5; color:#065F46; font-weight:500; font-size:0.875rem;">
        <i class="bi bi-check-circle-fill" style="font-size:1rem;"></i>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert border-0 mb-4 d-flex align-items-center gap-2 rounded-3" style="background:#FFF0F0; color:#B91C1C; font-weight:500; font-size:0.875rem; border-left:3px solid #EF4444 !important;">
        <i class="bi bi-exclamation-triangle-fill" style="font-size:1rem;"></i>
        {{ session('error') }}
    </div>
@endif
@if(session('warning'))
    <div class="alert border-0 mb-4 d-flex align-items-center gap-2 rounded-3" style="background:#FEF3C7; color:#92400E; font-weight:500; font-size:0.875rem; border-left:4px solid #F59E0B !important;">
        <i class="bi bi-exclamation-triangle-fill" style="font-size:1rem;"></i>
        <div>{{ session('warning') }}</div>
    </div>
@endif

{{-- ── LOGIKA PENGECEKAN STATUS KERJA & WI-FI ── --}}
@php
    $campus_ip = \App\Models\Setting::where('key', 'campus_ip')->first()->value ?? '';
    $user_ip = request()->ip();
    $isValidWifi = ($user_ip === $campus_ip);
    
    $hariIni = \Carbon\Carbon::today('Asia/Jakarta');
    $remoteLeave = \App\Models\Leave::where('user_id', Auth::id())
                ->whereIn('type', ['wfh', 'wfa'])
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $hariIni)
                ->whereDate('end_date', '>=', $hariIni)
                ->first();

    // =========================================================================
    // 🧠 LOGIKA THE MASTERMIND DINAMIS (FULL BY HRD SETTINGS)
    // =========================================================================
    $punyaWfo = Auth::user()->akses_wfo == 1;
    $punyaLembur = Auth::user()->akses_lembur == 1;
    $punyaSks = Auth::user()->akses_sks == 1;
    // =========================================================================

    $absenReguler = \App\Models\Attendance::where('user_id', Auth::id())->whereDate('date', $hariIni)->where(function($q){$q->where('jenis_absen', 'reguler')->orWhereNull('jenis_absen');})->first();
    $absenLembur = \App\Models\Attendance::where('user_id', Auth::id())->whereDate('date', $hariIni)->where('jenis_absen', 'lembur')->first();
    
    $tanggalRiwayat = request('tanggal_riwayat') ?? $hariIni->format('Y-m-d');
    $riwayatMengajar = \App\Models\Attendance::where('user_id', Auth::id())->whereDate('date', $tanggalRiwayat)->where('jenis_absen', 'mengajar')->orderBy('time_in', 'desc')->paginate(5, ['*'], 'page_mengajar');
@endphp

@if($remoteLeave)
    <div class="alert border-0 mb-4 d-flex align-items-center gap-3 rounded-3 shadow-sm" style="background:#EFF6FF; color:#1D4ED8; border-left:4px solid #3B82F6 !important;">
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
            <i class="bi {{ $remoteLeave->type == 'wfh' ? 'bi-house-laptop' : 'bi-globe' }} fs-5"></i>
        </div>
        <div>
            <h6 class="mb-1 fw-bold">Akses {{ strtoupper($remoteLeave->type) }} Aktif Hari Ini</h6>
            <small style="font-size:12.5px;">Pengajuan {{ strtoupper($remoteLeave->type) }} Anda telah disetujui. Anda bebas melakukan presensi dari lokasi saat ini.</small>
        </div>
    </div>
@else
    @if(!$isValidWifi)
        <div class="alert border-0 mb-4 d-flex align-items-center gap-3 rounded-3 shadow-sm" style="background:#FFF0F0; color:#B91C1C; border-left:4px solid #EF4444 !important;">
            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                <i class="bi bi-building-x fs-5"></i>
            </div>
            <div>
                <h6 class="mb-1 fw-bold">Status: Luar Jaringan (IP Anda: {{ $user_ip }})</h6>
                <small style="font-size:12.5px;">Anda terdeteksi berada di luar jaringan kampus. Harap hubungkan ke Wi-Fi Kampus (IP Target: {{ $campus_ip }}) agar bisa absen WFO.</small>
            </div>
        </div>
    @else
        <div class="alert border-0 mb-4 d-flex align-items-center gap-3 rounded-3 shadow-sm" style="background:#ECFDF5; color:#065F46; border-left:4px solid #10B981 !important;">
            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                <i class="bi bi-building-check fs-5"></i>
            </div>
            <div>
                <h6 class="mb-1 fw-bold">Status: WFO - Terhubung Jaringan Kampus</h6>
                <small style="font-size:12.5px;">Sistem siap menerima data. Absensi Anda akan langsung disetujui secara otomatis (Auto-ACC).</small>
            </div>
        </div>
    @endif
@endif

<style>
    .cam-card { height: 320px; width: 100%; background: #111; border-radius: 14px; overflow: hidden; position: relative; border: 3px solid #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.15); }
    .info-panel { background: #fff; border: 1px solid #EAEBE6; border-radius: 14px; padding: 24px; height: 100%; }
    .loc-status { display: flex; align-items: center; gap: 8px; border-radius: 10px; padding: 10px 14px; font-size: 0.8rem; font-weight: 600; border: none; margin-bottom: 14px; }
    .loc-status.alert-warning { background:#FFFBEB; color:#92400E; }
    .loc-status.alert-success { background:#ECFDF5; color:#065F46; }
    .loc-status.alert-danger  { background:#FFF0F0; color:#B91C1C; }
    .btn-absen { width: 100%; padding: 13px 20px; border-radius: 10px; font-weight: 700; font-size: 0.8rem; letter-spacing: 0.1em; text-transform: uppercase; border: none; font-family: 'Poppins', sans-serif; display: flex; align-items: center; justify-content: center; gap: 8px; transition: transform 0.15s, box-shadow 0.15s; cursor: pointer; }
    .btn-absen:not(:disabled):hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(0,0,0,0.18); }
    .btn-absen:disabled { opacity: 0.5; cursor: not-allowed; }
    .btn-absen.btn-dark { background:#111 !important; color:#fff; }
    .btn-absen.btn-success { background:#16A34A !important; color:#fff; }
    .btn-absen.btn-warning { background:#F5C400 !important; color:#000; }
    .btn-absen.btn-danger { background:#DC2626 !important; color:#fff; }
    .instruction-list { padding-left: 16px; margin: 0; }
    .instruction-list li { font-size: 0.8rem; color: #6B7280; line-height: 1.9; margin-bottom: 2px; }
    .done-card { background: #fff; border: 1px solid #EAEBE6; border-radius: 14px; padding: 48px 24px; text-align: center; }
    .done-icon { font-size: 3.5rem; line-height: 1; }
    
    .main-card { background: #fff; border: 1px solid #EAEBE6; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
    .main-card-header { padding: 18px 24px 0; background: #fff; border-bottom: 1px solid #F0F0EC; }
    .main-card-body { padding: 24px; background: #F9FAFB; }
    
    .modern-tab .nav-link { color: #9CA3AF; border: none; border-bottom: 2.5px solid transparent; font-weight: 600; font-size: 0.875rem; padding: 14px 22px; background: transparent; transition: color 0.2s, border-color 0.2s; font-family: 'Poppins', sans-serif; cursor: pointer; }
    .modern-tab .nav-link:hover { color: #374151; border-bottom-color: #E5E7EB; }
    .modern-tab .nav-link.active { color: #111; border-bottom-color: #111; }
    
    .form-control { border: 1.5px solid #E8EBF0; border-radius: 10px; padding: 11px 14px; font-size: 0.875rem; font-family: 'Poppins', sans-serif; background: #F9FAFB; color: #111; transition: border-color 0.2s, box-shadow 0.2s; }
    .form-control:focus { border-color: #F5C400; box-shadow: 0 0 0 4px rgba(245,196,0,0.12); background: #fff; outline: none; }
    .form-label { font-size: 0.75rem; font-weight: 600; color: #6B7280; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 6px; display: block; }
    .pagination-wrapper { margin-top: 16px; display: flex; justify-content: center; }

    @media (max-width: 768px) {
        .cam-card { height: 230px; }
        .info-panel { padding: 16px; height: auto; border-radius: 12px; }
        .main-card-body { padding: 14px; }
        .modern-tab .nav-link { padding: 11px 14px; font-size: 0.8rem; }
        .absen-cam-col { order: 1; }
        .absen-info-col { order: 2; }
    }
</style>

<div class="row g-4">
    <div class="col-12 col-lg-10">
        <div class="main-card">
            
            <div class="main-card-header">
                <ul class="nav modern-tab border-bottom mb-0" id="attendanceTabs" role="tablist">
                    
                    @if($punyaWfo)
                        <li class="nav-item">
                            <button class="nav-link active" id="reguler-tab" data-bs-toggle="tab" data-bs-target="#reguler" type="button">
                                <i class="bi bi-building-check me-1"></i> Absen Harian
                            </button>
                        </li>
                    @endif
                    
                    @if($punyaSks)
                        <li class="nav-item">
                            <button class="nav-link {{ !$punyaWfo ? 'active' : '' }}" id="mengajar-tab" data-bs-toggle="tab" data-bs-target="#mengajar" type="button">
                                <i class="bi bi-easel2 me-1"></i> Absen Mengajar (SKS)
                            </button>
                        </li>
                    @endif
                    
                    @if($punyaLembur)
                        <li class="nav-item">
                            <button class="nav-link" id="lembur-tab" data-bs-toggle="tab" data-bs-target="#lembur" type="button">
                                <i class="bi bi-moon-stars me-1"></i> Absen Lembur
                            </button>
                        </li>
                    @endif

                </ul>
            </div>

            <div class="main-card-body tab-content" id="attendanceTabsContent">
                
                {{-- TAB REGULER --}}
                @if($punyaWfo)
                <div class="tab-pane fade show active" id="reguler" role="tabpanel">
                    @if($absenReguler && $absenReguler->time_out)
                        <div class="done-card">
                            <div class="done-icon mb-3"><i class="bi bi-check-circle-fill" style="color:#16A34A;"></i></div>
                            <h5 class="fw-bold mb-1" style="color:#111;">Absensi Harian Selesai</h5>
                            <p class="mb-3" style="font-size:0.875rem; color:#6B7280;">
                                Masuk: <strong style="color:#111;">{{ substr($absenReguler->time_in, 0, 5) }} WIB</strong> <br>
                                Pulang: <strong style="color:#111;">{{ substr($absenReguler->time_out, 0, 5) }} WIB</strong>
                            </p>
                            <span class="badge rounded-pill px-4 py-2" style="background:#ECFDF5; color:#065F46;">Terima kasih! Selamat beristirahat.</span>
                        </div>
                    @else
                        <form action="{{ $absenReguler ? route('attendance.checkout') : route('attendance.checkin') }}" method="POST" id="form-reguler">
                            @csrf
                            <input type="hidden" name="latitude" id="lat-reguler">
                            <input type="hidden" name="longitude" id="long-reguler">
                            <input type="hidden" name="photo" id="photo-reguler">

                            <div class="row g-3 g-md-4 align-items-stretch">
                                <div class="col-12 col-md-5 absen-cam-col">
                                    <div class="cam-card">
                                        <video id="webcam-reguler" autoplay playsinline class="w-100 h-100 webcam-stream" style="object-fit:cover; transform:scaleX(-1);"></video>
                                        <canvas id="canvas-reguler" class="d-none"></canvas>
                                    </div>
                                </div>
                                <div class="col-12 col-md-7 absen-info-col">
                                    <div class="info-panel">
                                        <ul class="instruction-list mb-3">
                                            <li>Posisikan wajah tepat di tengah bingkai.</li>
                                            <li>Izinkan akses <strong>Lokasi (GPS)</strong>.</li>
                                        </ul>
                                        
                                        @if($absenReguler)
                                            <div class="alert alert-info py-2 px-3 mb-3" style="font-size:12.5px;">
                                                <i class="bi bi-info-circle me-1"></i> Anda sudah absen masuk pukul <strong>{{ substr($absenReguler->time_in, 0, 5) }} WIB</strong>. Silakan absen pulang jika pekerjaan sudah selesai.
                                            </div>
                                        @endif

                                        <div class="loc-status alert-warning">Mencari koordinat satelit...</div>
                                        
                                        <button type="button" id="btn-reguler" onclick="prosesAbsen('reguler')" class="btn-absen btn-dark" data-color="{{ $absenReguler ? 'btn-danger' : 'btn-success' }}" disabled>
                                            <i class="bi bi-fingerprint"></i> {{ $absenReguler ? 'REKAM ABSEN PULANG' : 'REKAM ABSEN MASUK' }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
                @endif


                {{-- TAB MENGAJAR SKS --}}
                @if($punyaSks)
                <div class="tab-pane fade {{ !$punyaWfo ? 'show active' : '' }}" id="mengajar" role="tabpanel">
                    <form action="{{ route('attendance.mengajar') }}" method="POST" id="form-mengajar">
                        @csrf
                        <input type="hidden" name="latitude" id="lat-mengajar">
                        <input type="hidden" name="longitude" id="long-mengajar">
                        <input type="hidden" name="photo" id="photo-mengajar">
                        
                        <div class="row g-3 g-md-4 align-items-stretch">
                            <div class="col-12 col-md-5 absen-cam-col">
                                <div class="cam-card">
                                    <video id="webcam-mengajar" autoplay playsinline class="w-100 h-100 webcam-stream" style="object-fit:cover; transform:scaleX(-1);"></video>
                                    <canvas id="canvas-mengajar" class="d-none"></canvas>
                                </div>
                            </div>
                            <div class="col-12 col-md-7 absen-info-col">
                                <div class="info-panel">
                                    @php $daftarMatkul = \App\Models\MataKuliah::orderBy('nama_matkul', 'asc')->get(); @endphp
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Mata Kuliah *</label>
                                        <select name="matkul" id="pilih-matkul" class="form-control" required style="cursor:pointer;">
                                            <option value="">-- Pilih Mata Kuliah --</option>
                                            @foreach($daftarMatkul as $mk)
                                                <option value="{{ $mk->nama_matkul }}" data-sks="{{ $mk->sks }}">{{ $mk->nama_matkul }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Jumlah Jam (SKS) *</label>
                                        <input type="number" name="jam_mengajar" id="sks-matkul" class="form-control" placeholder="Terisi otomatis" readonly required style="background:#F3F4F6;">
                                    </div>
                                    <div class="loc-status alert-warning">Mencari koordinat satelit...</div>
                                    <button type="button" id="btn-mengajar" onclick="prosesAbsen('mengajar')" class="btn-absen btn-dark" data-color="btn-warning" disabled>
                                        <i class="bi bi-fingerprint" style="font-size:1rem;"></i> Rekam Mengajar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    {{-- RIWAYAT STATUS MENGAJAR --}}
                    <div class="mt-4 pt-4" style="border-top: 1.5px dashed #E5E7EB;">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
                            <h6 class="fw-bold mb-0 d-flex align-items-center gap-2" style="color:#111; font-size:14px;">
                                <i class="bi bi-clock-history text-primary"></i> Riwayat Absensi & Status ACC
                            </h6>
                            <form action="{{ url()->current() }}" method="GET" class="d-flex align-items-center gap-2">
                                <label for="tanggal_riwayat" class="text-muted" style="font-size:12px; font-weight:600;">Pilih Tanggal:</label>
                                <input type="date" name="tanggal_riwayat" id="tanggal_riwayat" class="form-control form-control-sm" style="width: 140px; font-size:12px; cursor:pointer;" value="{{ $tanggalRiwayat }}" onchange="this.form.submit()">
                            </form>
                        </div>

                        @if($riwayatMengajar->count() > 0)
                            <div class="d-flex flex-column gap-2">
                                @foreach($riwayatMengajar as $rm)
                                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background:#fff; border:1px solid #EAEBE6; box-shadow:0 1px 2px rgba(0,0,0,0.02);">
                                        <div>
                                            <div style="font-weight:800; font-size:13.5px; color:#111;">{{ $rm->matkul }}</div>
                                            <div style="font-size:12px; color:#6B7280; font-weight:500; margin-top:2px;">
                                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk: {{ substr($rm->time_in, 0, 5) }} WIB <span class="mx-1">•</span> {{ $rm->jam_mengajar }} SKS
                                            </div>
                                        </div>
                                        <div>
                                            @if($rm->status_approval == 'pending')
                                                <span class="badge rounded-pill" style="background:#FFFBEB; color:#92400E; border:1px solid #FDE68A; padding:6px 12px; font-weight:600;"><i class="bi bi-hourglass-split me-1"></i> Menunggu ACC</span>
                                            @elseif($rm->status_approval == 'approved')
                                                <span class="badge rounded-pill" style="background:#ECFDF5; color:#065F46; border:1px solid #A7F3D0; padding:6px 12px; font-weight:600;"><i class="bi bi-check-circle-fill me-1"></i> Disetujui</span>
                                            @elseif($rm->status_approval == 'rejected')
                                                <span class="badge rounded-pill" style="background:#FFF0F0; color:#B91C1C; border:1px solid #FECACA; padding:6px 12px; font-weight:600;"><i class="bi bi-x-circle-fill me-1"></i> Ditolak</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="pagination-wrapper">{{ $riwayatMengajar->appends(request()->query())->links('pagination::bootstrap-5') }}</div>
                        @else
                            <div class="text-center py-4" style="background:#F9FAFB; border: 1px dashed #E5E7EB; border-radius: 12px;">
                                <i class="bi bi-inbox fs-3 d-block mb-2 text-muted opacity-50"></i>
                                <span style="font-size:13px; color:#6B7280; font-weight:500;">Belum ada data mengajar pada tanggal ini.</span>
                            </div>
                        @endif
                        <div class="mt-3 text-muted" style="font-size:11px; font-weight:500;">* Honor mengajar hanya dihitung jika status "Disetujui".</div>
                    </div>
                </div>
                @endif


                {{-- TAB LEMBUR --}}
                @if($punyaLembur)
                <div class="tab-pane fade" id="lembur" role="tabpanel">
                    @if($absenLembur && $absenLembur->time_out)
                        <div class="done-card">
                            <div class="done-icon mb-3"><i class="bi bi-check-circle-fill" style="color:#F5C400;"></i></div>
                            <h5 class="fw-bold mb-1" style="color:#111;">Absensi Lembur Selesai</h5>
                            <p class="mb-3" style="font-size:0.875rem; color:#6B7280;">
                                Mulai: <strong style="color:#111;">{{ substr($absenLembur->time_in, 0, 5) }} WIB</strong> <br>
                                Selesai: <strong style="color:#111;">{{ substr($absenLembur->time_out, 0, 5) }} WIB</strong>
                            </p>
                            <span class="badge rounded-pill px-4 py-2" style="background:#FFFBEB; color:#92400E;">Kerja keras Anda telah tercatat.</span>
                        </div>
                    @else
                        <form action="{{ $absenLembur ? route('attendance.lembur.checkout') : route('attendance.lembur') }}" method="POST" id="form-lembur">
                            @csrf
                            <input type="hidden" name="latitude" id="lat-lembur">
                            <input type="hidden" name="longitude" id="long-lembur">
                            <input type="hidden" name="photo" id="photo-lembur">

                            <div class="row g-3 g-md-4 align-items-stretch">
                                <div class="col-12 col-md-5 absen-cam-col">
                                    <div class="cam-card">
                                        <video id="webcam-lembur" autoplay playsinline class="w-100 h-100 webcam-stream" style="object-fit:cover; transform:scaleX(-1);"></video>
                                        <canvas id="canvas-lembur" class="d-none"></canvas>
                                    </div>
                                </div>
                                <div class="col-12 col-md-7 absen-info-col">
                                    <div class="info-panel">
                                        @if(!$absenLembur)
                                            <div class="mb-3">
                                                <label class="form-label">Aktivitas / Alasan Lembur *</label>
                                                <textarea name="keterangan_lembur" class="form-control" rows="3" required></textarea>
                                            </div>
                                        @else
                                            <div class="alert alert-warning py-2 px-3 mb-3" style="font-size:12.5px;">
                                                <i class="bi bi-info-circle me-1"></i> Anda mulai lembur pukul <strong>{{ substr($absenLembur->time_in, 0, 5) }} WIB</strong>.
                                            </div>
                                        @endif
                                        <div class="loc-status alert-warning">Mencari koordinat satelit...</div>
                                        <button type="button" id="btn-lembur" onclick="prosesAbsen('lembur')" class="btn-absen btn-dark" data-color="{{ $absenLembur ? 'btn-danger' : 'btn-dark' }}" disabled>
                                            <i class="bi bi-fingerprint"></i> {{ $absenLembur ? 'SELESAI LEMBUR' : 'REKAM MULAI LEMBUR' }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    function updateClock() { document.getElementById('live-clock').innerText = new Date().toLocaleTimeString('id-ID', { hour12: false }); }
    setInterval(updateClock, 1000); updateClock();

    let isLocationReady = false, globalLat = '', globalLong = '';

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                globalLat = position.coords.latitude; globalLong = position.coords.longitude; isLocationReady = true;
                document.querySelectorAll('.loc-status').forEach(el => { el.classList.replace('alert-warning', 'alert-success'); el.innerHTML = 'Koordinat satelit terkunci.'; });
                document.querySelectorAll('.btn-absen').forEach(btn => { btn.removeAttribute('disabled'); btn.classList.replace('btn-dark', btn.getAttribute('data-color')); });
            },
            function(error) {
                document.querySelectorAll('.loc-status').forEach(el => { el.classList.replace('alert-warning', 'alert-danger'); el.innerHTML = 'Akses GPS ditolak/gagal.'; });
            }, { enableHighAccuracy: true }
        );
    }

    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
        .then(stream => { document.querySelectorAll('.webcam-stream').forEach(v => v.srcObject = stream); });
    }

    window.prosesAbsen = function(type) {
        const form = document.getElementById('form-' + type);
        if (!form.checkValidity()) { form.reportValidity(); return; }
        if (!isLocationReady) { alert("Mencari koordinat GPS Anda. Mohon tunggu sebentar."); return; }

        const video = document.getElementById('webcam-' + type);
        const canvas = document.getElementById('canvas-' + type);
        const btn = document.getElementById('btn-' + type);

        btn.innerHTML = 'Mengenkripsi...'; btn.classList.add('disabled');
        document.getElementById('lat-' + type).value = globalLat;
        document.getElementById('long-' + type).value = globalLong;

        canvas.width = video.videoWidth; canvas.height = video.videoHeight;
        let ctx = canvas.getContext('2d');
        ctx.translate(canvas.width, 0); ctx.scale(-1, 1);
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        document.getElementById('photo-' + type).value = canvas.toDataURL('image/png');
        form.submit();
    }
});

// Script Auto-Fill SKS
const pilihMatkul = document.getElementById('pilih-matkul');
const inputSks = document.getElementById('sks-matkul');

if (pilihMatkul) {
    pilihMatkul.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const sksValue = selectedOption.getAttribute('data-sks');
        inputSks.value = sksValue ? sksValue : '';
    });
}
</script>
@endsection