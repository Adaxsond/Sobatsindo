@extends('layouts.app')

@section('content')

<style>
    /* ── Shared page styles ── */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    
    * { box-sizing: border-box; }
    body, input, select, textarea, button { font-family: 'Poppins', sans-serif; -webkit-font-smoothing: antialiased; }

    .page-title { font-size: 1.4rem; font-weight: 800; letter-spacing: -0.4px; color: #111; margin-bottom: 4px; }
    .page-sub   { font-size: 0.85rem; color: #6B7280; margin: 0; }
    .header-wrap { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }

    /* Tombol Download */
    .btn-add { display:inline-flex; align-items:center; gap:8px; padding:10px 18px; border-radius:10px; background:#111; color:#fff; font-size:13.5px; font-weight:700; border:none; cursor:pointer; text-decoration:none; transition:background .15s; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .btn-add:hover { background:#333; color:#fff; }
    .btn-add i { color: #10B981; font-size: 15px; } /* Hijau Excel */

    /* ── Filter card ── */
    .filter-card { background:#fff; border:1px solid #EAEBE6; border-radius:14px; padding:18px 20px; margin-bottom:24px; box-shadow:0 1px 4px rgba(0,0,0,0.02); }
    .filter-label-custom { font-size: 10px; font-weight: 800; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; display: block; }
    .f-ctrl { background: #fff; border: 1.5px solid #E5E7EB; border-radius: 9px; font-size: 13px; font-weight: 500; padding: 10px 14px; color: #111; width: 100%; transition: all 0.2s; }
    .f-ctrl:focus { border-color: #F5C400; box-shadow: 0 0 0 3px rgba(245,196,0,.12); outline: none; }
    
    .input-with-icon { position: relative; width: 100%; }
    .input-with-icon i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9CA3AF; font-size: 15px; pointer-events: none; }
    .input-with-icon .f-ctrl { padding-left: 38px; }
    .input-with-icon:focus-within i { color: #F5C400; }
    
    .input-with-icon input[type="date"]::-webkit-calendar-picker-indicator { opacity: 0; cursor: pointer; width: 100%; position: absolute; right: 0; }

    select.f-ctrl, input[type="date"].f-ctrl { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='3 5 7 10 11 5'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; cursor: pointer; }

    .btn-filter { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:10px 16px; border-radius:9px; background:#F5C400; color:#000; font-size:13.5px; font-weight:800; border:none; cursor:pointer; width:100%; transition:background .15s; }
    .btn-filter:hover { background:#E8B800; }
    .btn-reset { display:inline-flex; align-items:center; justify-content:center; padding:10px; border-radius:9px; background:#F3F4F6; color:#374151; border:1px solid #E5E7EB; width:100%; transition:background .15s; text-decoration:none; }
    .btn-reset:hover { background:#E5E7EB; color:#111; }

    /* ── Stats cards ── */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .stat-card { border-radius: 14px; padding: 20px 22px; display: flex; align-items: center; gap: 16px; border: 1px solid #EAEBE6; background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,0.02); }
    .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .stat-label { font-size: 10px; font-weight: 800; color: #6B7280; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 4px; }
    .stat-value { font-size: 22px; font-weight: 800; color: #111; line-height: 1; display: flex; align-items: baseline; gap: 4px;}
    .stat-unit  { font-size: 12px; font-weight: 600; color: #9CA3AF; }

    /* ── Tabs & Main card ── */
    .main-card { background:#fff; border:1px solid #EAEBE6; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.02); margin-bottom:32px; }
    .main-card-header { background:#FAFAF8; border-bottom:1px solid #F0F0EC; padding: 0 12px; }
    
    .modern-tab { border-bottom: none; display: flex; gap: 8px; flex-wrap: nowrap; overflow-x: auto; scrollbar-width: none; }
    .modern-tab::-webkit-scrollbar { display: none; }
    .modern-tab .nav-link { color: #6B7280; border: none; border-bottom: 2.5px solid transparent; font-weight: 700; font-size: 13px; padding: 16px 14px; background: transparent; transition: all .2s; display: flex; align-items: center; gap: 8px; white-space: nowrap; }
    .modern-tab .nav-link:hover { color: #111; }
    .modern-tab #sudah-tab.active { color: #16A34A; border-bottom-color: #16A34A; }
    .modern-tab #belum-tab.active { color: #DC2626; border-bottom-color: #DC2626; }

    /* ── Table (Desktop only) ── */
    .data-table { width:100%; border-collapse:collapse; display: none; }
    @media (min-width: 769px) { .data-table { display: table; } }
    .data-table thead th { background:#fff; border-bottom:1px solid #EAEBE6; font-size:10.5px; font-weight:800; color:#6B7280; letter-spacing:.08em; text-transform:uppercase; padding:14px 18px; white-space:nowrap; }
    .data-table thead th.th-c { text-align:center; }
    .data-table thead th.th-r { text-align:right; padding-right:20px; }
    .data-table tbody tr { border-bottom:1px solid #F4F4F2; transition:background .1s; }
    .data-table tbody tr:hover { background:#FAFAF8; }
    .data-table tbody td { padding:16px 18px; vertical-align:middle; font-size:13px; color:#111; }
    .data-table tbody tr:last-child td { border-bottom:none; }
    .tc { text-align:center; }
    .tr { text-align:right; }

    .empty-row td { padding:52px 16px; text-align:center; color:#9CA3AF; font-size:13px; }
    .empty-row i  { font-size:2rem; display:block; margin-bottom:8px; opacity:.35; }

    /* ── Pills & Badges ── */
    .pill { display:inline-flex; align-items:center; justify-content:center; gap:5px; padding:4px 12px; border-radius:999px; font-size:11px; font-weight:700; text-transform:capitalize; }
    .pill-green { background:#ECFDF5; color:#065F46; border:1px solid #A7F3D0; }
    .pill-yellow { background:#FFFBEB; color:#92400E; border:1px solid #FDE68A; }
    .pill-red { background:#FFF0F0; color:#B91C1C; border:1px solid #FECACA; }
    .pill-dark { background:#F3F4F6; color:#374151; border:1px solid #E5E7EB; }

    /* ── Action buttons (Desktop) ── */
    .action-wrap { display:flex; gap:6px; justify-content: flex-end; flex-wrap: wrap; }
    .btn-aksi { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:8px 14px; border-radius:8px; font-size:12px; font-weight:800; cursor:pointer; border:1.5px solid transparent; text-decoration:none; transition:all .15s; }
    .btn-acc { background:#ECFDF5; color:#16A34A; border-color:#A7F3D0; }
    .btn-acc:hover { background:#D1FAE5; }
    .btn-tolak { background:#FFF0F0; color:#DC2626; border-color:#FECACA; }
    .btn-tolak:hover { background:#FEE2E2; }
    .btn-ralat { background:#F9FAFB; color:#6B7280; border-color:#E5E7EB; }
    .btn-ralat:hover { background:#F3F4F6; color:#111; }
    .btn-wa { background:#F0FDF4; color:#16A34A; border-color:#BBF7D0; }
    .btn-wa:hover { background:#DCFCE7; }

    .selfie-img { width: 44px; height: 44px; object-fit: cover; border-radius: 8px; border: 2px solid #E8EBF0; cursor: pointer; transition: transform .2s; display: inline-block; }
    .selfie-img:hover { transform: scale(1.15); position: relative; z-index: 10; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    .no-photo { width: 44px; height: 44px; border-radius: 8px; border: 1.5px dashed #D1D5DB; background: #F9FAFB; display: inline-flex; align-items: center; justify-content: center; color: #9CA3AF; font-size: 16px; }

    .alert-ok  { display:flex; align-items:center; gap:10px; background:#ECFDF5; border-radius:12px; padding:14px 18px; margin-bottom:20px; color:#065F46; font-size:13.5px; font-weight:600; border-left:4px solid #16A34A; }
    .alert-err { background:#FFF0F0; border-radius:12px; padding:14px 18px; margin-bottom:20px; color:#B91C1C; font-size:13.5px; font-weight:600; border-left:4px solid #EF4444; }

    .page-footer { padding:16px 22px; background:#fff; border-top:1px solid #EAEBE6; }

    /* ═══════════════════════════════════
       MOBILE CARDS (DESAIN PREMIUM KARTU)
    ═══════════════════════════════════ */
    .mobile-list { display: block; }
    @media (min-width: 769px) { .mobile-list { display: none; } }

    .m-card { background:#fff; border:1px solid #EAEBE6; border-radius:16px; padding:20px; margin: 0 12px 16px; box-shadow:0 2px 8px rgba(0,0,0,0.02); }
    .mc-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
    
    .mc-pill { font-size:10.5px; font-weight:800; color:#111; background:#fff; padding:5px 14px; border-radius:999px; border:1px solid #E5E7EB; text-transform:uppercase; letter-spacing:0.04em; }
    
    .mc-label { font-size:10px; font-weight:800; color:#6B7280; text-transform:uppercase; letter-spacing:.07em; margin-bottom:6px; display: block; }
    .mc-name { font-size:16px; font-weight:800; color:#111; margin-bottom: 2px;}
    .mc-contact { font-size:12.5px; color:#6B7280; font-weight: 500; display: flex; align-items: center; gap: 6px;}
    
    .mc-divider { border: none; border-top: 1.5px dashed #E5E7EB; margin: 18px 0; }
    
    .mc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .mc-val { font-size:14px; font-weight:800; color:#111; }
    
    .mc-aksi { display: flex; gap: 10px; margin-top: 22px;}
    .mc-btn-acc { flex: 1; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #ECFDF5; color: #16A34A; border: 1.5px solid #A7F3D0; display: flex; justify-content: center; align-items: center; gap: 6px; text-decoration: none; transition: all .15s;}
    .mc-btn-tolak { flex: 1; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #FFF0F0; color: #DC2626; border: 1.5px solid #FECACA; display: flex; justify-content: center; align-items: center; gap: 6px; text-decoration: none; transition: all .15s;}
    .mc-btn-ralat { flex: 1; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #F9FAFB; color: #6B7280; border: 1.5px solid #E5E7EB; display: flex; justify-content: center; align-items: center; gap: 6px; text-decoration: none; transition: all .15s;}
    .mc-btn-wa { width: 100%; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #F0FDF4; color: #16A34A; border: 1.5px solid #BBF7D0; display: flex; justify-content: center; align-items: center; gap: 6px; text-decoration: none; }

    @media (max-width: 768px) {
        .header-wrap { flex-direction: column; align-items: stretch; gap: 14px; margin-bottom: 20px;}
        .btn-add { justify-content: center; padding: 14px; font-size: 14px;}
        .filter-card { padding:18px; margin-bottom: 24px; border-radius: 16px;}
        .main-card { border-radius:12px; box-shadow: none; border: none; background: transparent; margin-bottom: 16px;}
        .main-card-header { border-radius: 14px; background: white; border: 1px solid #EAEBE6; margin: 0 12px 16px; padding: 6px 12px;}
        .page-footer { background: transparent; border-top: none; padding: 0 12px; margin-top: 10px;}
    }
</style>

<div class="container-fluid py-3">

    {{-- ── Header ── --}}
    <div class="header-wrap">
        <div>
            <div class="page-title">Validasi Absensi</div>
            <p class="page-sub">Verifikasi kehadiran harian dan unduh laporan keterlambatan.</p>
        </div>
        <a href="{{ route('admin.attendance.export', ['tanggal' => $tanggal, 'search' => request('search')]) }}" class="btn-add">
            <i class="bi bi-file-earmark-excel-fill"></i> Download Rekap
        </a>
    </div>

    {{-- ── Alerts ── --}}
    @if(session('success'))
    <div class="alert-ok">
        <i class="bi bi-check-circle-fill" style="font-size:18px; flex-shrink:0;"></i>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="alert-err">
        <i class="bi bi-exclamation-triangle-fill" style="font-size:18px; flex-shrink:0;"></i>
        {{ session('error') }}
    </div>
    @endif

    {{-- ── Stat Cards ── --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: #EFF6FF; color: #1D4ED8;"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="stat-label">Wajib Absen</div>
                <div class="stat-value">{{ $totalWajibAbsen }} <span class="stat-unit">Orang</span></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #ECFDF5; color: #10B981;"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="stat-label">Sudah Hadir</div>
                <div class="stat-value">{{ $totalSudahAbsen }} <span class="stat-unit">Orang</span></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #FEE2E2; color: #EF4444;"><i class="bi bi-exclamation-octagon-fill"></i></div>
            <div>
                <div class="stat-label">Belum Hadir</div>
                <div class="stat-value">{{ $totalBelum }} <span class="stat-unit">Orang</span></div>
            </div>
        </div>
    </div>

    {{-- ── Filter Card ── --}}
    <div class="filter-card">
        <form action="{{ route('admin.attendance') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="filter-label-custom">Pencarian Pegawai</label>
                <div class="input-with-icon">
                    <input type="text" name="search" class="f-ctrl" placeholder="Cari nama..." value="{{ request('search') }}">
                    <i class="bi bi-search"></i>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label class="filter-label-custom">Tanggal</label>
                <div class="input-with-icon">
                    <input type="date" name="tanggal" class="f-ctrl" value="{{ $tanggal }}">
                    <i class="bi bi-calendar3"></i>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label class="filter-label-custom">Jenis Absen</label>
                <select name="jenis_absen" class="f-ctrl">
                    <option value="">Semua Jenis</option>
                    <option value="reguler" {{ request('jenis_absen') == 'reguler' ? 'selected' : '' }}>Reguler</option>
                    <option value="lembur"  {{ request('jenis_absen') == 'lembur'  ? 'selected' : '' }}>Lembur</option>
                    <option value="mengajar"{{ request('jenis_absen') == 'mengajar'? 'selected' : '' }}>Mengajar</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="filter-label-custom">Status</label>
                <select name="status" class="f-ctrl">
                    <option value="">Semua Status</option>
                    <option value="pending"  {{ request('status') == 'pending'  ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Di-ACC</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-6 col-md-1">
                <button type="submit" class="btn-filter" style="height: 42px;"><i class="bi bi-search"></i>Cari</button>
            </div>
            <div class="col-12 col-md-1 d-none d-md-block">
                <a href="{{ route('admin.attendance') }}" class="btn-reset" title="Reset Filter" style="height: 42px;"><i class="bi bi-arrow-clockwise fs-5"></i></a>
            </div>
        </form>
    </div>

    {{-- ── Data Main & Tabs ── --}}
    <div class="main-card">
        <div class="main-card-header">
            <ul class="nav modern-tab" id="hrdTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="sudah-tab" data-bs-toggle="tab" data-bs-target="#sudah-absen" type="button" role="tab">
                        <i class="bi bi-check2-all"></i> Data Kehadiran
                        <span class="pill pill-green-outline ms-1">{{ $attendances->total() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="belum-tab" data-bs-toggle="tab" data-bs-target="#belum-absen" type="button" role="tab">
                        <i class="bi bi-exclamation-triangle-fill"></i> Belum Hadir
                        <span class="pill pill-red-outline ms-1">{{ $belumAbsen->total() }}</span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content">

            {{-- ════════════════════════════════════════
                 TAB 1: SUDAH ABSEN
            ════════════════════════════════════════ --}}
            <div class="tab-pane fade show active" id="sudah-absen" role="tabpanel">
                
                {{-- DESKTOP TABLE --}}
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="padding-left: 24px;">Profil Pegawai</th>
                            <th>Detail Absen</th>
                            <th class="th-c">Foto (In/Out)</th>
                            <th class="th-c">Waktu (In/Out)</th>
                            <th class="th-c">Status</th>
                            <th class="th-r" style="padding-right: 24px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $absen)
                        <tr>
                            <td style="padding-left: 24px;">
                                <div style="font-weight:800; color:#111; font-size:14px;">{{ $absen->user->name ?? 'Pegawai Terhapus' }}</div>
                                <div style="font-size:11.5px; color:#6B7280; margin-top:4px;"><span class="type-badge">{{ str_replace('_', ' ', $absen->user->kategori_pegawai ?? 'TIDAK DIKETAHUI') }}</span></div>
                            </td>
                            <td>
                                @if($absen->jenis_absen == 'lembur')
                                    <div class="mb-1"><span class="pill pill-dark">LEMBUR</span></div>
                                    <div style="font-size:12px; color:#6B7280;">{{ $absen->keterangan_lembur }}</div>
                                @elseif($absen->jenis_absen == 'mengajar')
                                    <div class="mb-1"><span class="pill pill-yellow">MENGAJAR</span></div>
                                    <div style="font-size:12.5px; font-weight:700; color:#111;">{{ $absen->matkul }} <span style="font-weight:500; color:#6B7280;">({{ $absen->jam_mengajar }} SKS)</span></div>
                                @else
                                    <div class="mb-1"><span class="pill pill-green-outline">REGULER</span></div>
                                    <div style="font-size:12px; color:#9CA3AF;">Absen Harian Standar</div>
                                @endif
                            </td>
                            <td class="tc">
                                <div style="display:flex; gap:8px; justify-content:center; align-items:center;">
                                    @if($absen->photo_in)
                                        <a href="{{ asset('storage/' . $absen->photo_in) }}" target="_blank" title="Foto Masuk">
                                            <img src="{{ asset('storage/' . $absen->photo_in) }}" alt="In" class="selfie-img" style="border-color:#10B981;">
                                        </a>
                                    @else
                                        <div class="no-photo" title="Belum Masuk"><i class="bi bi-person-x"></i></div>
                                    @endif

                                    @if($absen->time_out && $absen->photo_out)
                                        <a href="{{ asset('storage/' . $absen->photo_out) }}" target="_blank" title="Foto Pulang">
                                            <img src="{{ asset('storage/' . $absen->photo_out) }}" alt="Out" class="selfie-img" style="border-color:#EF4444;">
                                        </a>
                                    @elseif($absen->time_out)
                                        <div class="no-photo" title="Tanpa Foto Pulang" style="width:34px; height:34px; font-size:13px;"><i class="bi bi-person-dash"></i></div>
                                    @endif
                                </div>
                            </td>
                            <td class="tc" style="font-weight:700; font-size:13px;">
                                <div style="display:flex; flex-direction:column; gap:4px; align-items:center;">
                                    <div style="background:#ECFDF5; color:#065F46; padding:4px 10px; border-radius:6px; border:1px solid #A7F3D0;">IN: {{ substr($absen->time_in, 0, 5) }}</div>
                                    <div style="background:#FFF0F0; color:#B91C1C; padding:4px 10px; border-radius:6px; border:1px solid #FECACA;">OUT: {{ $absen->time_out ? substr($absen->time_out, 0, 5) : '--:--' }}</div>
                                </div>
                            </td>
                            <td class="tc">
                                @if($absen->status_approval == 'pending')
                                    <span class="pill pill-yellow"><i class="bi bi-hourglass-split"></i> Pending</span>
                                @elseif($absen->status_approval == 'approved')
                                    <span class="pill pill-green"><i class="bi bi-check-circle-fill"></i> Di-ACC</span>
                                @else
                                    <span class="pill pill-red"><i class="bi bi-x-circle-fill"></i> Ditolak</span>
                                @endif
                            </td>
                            <td class="tr" style="padding-right: 24px;">
                                @if($absen->status_approval == 'pending')
                                    <div class="action-wrap">
                                        <a href="{{ route('admin.attendance.validate', ['id' => $absen->id, 'status' => 'approved']) }}" class="btn-aksi btn-acc"><i class="bi bi-check-lg"></i> ACC</a>
                                        <a href="{{ route('admin.attendance.validate', ['id' => $absen->id, 'status' => 'rejected']) }}" class="btn-aksi btn-tolak"><i class="bi bi-x-lg"></i> Tolak</a>
                                    </div>
                                @elseif($absen->status_approval == 'rejected' && (Auth::user()->role_id == 8 || str_contains(strtolower(Auth::user()->role->name ?? ''), 'kepegawaian')))
                                    <div class="action-wrap">
                                        <a href="{{ route('admin.attendance.validate', ['id' => $absen->id, 'status' => 'pending']) }}" class="btn-aksi btn-ralat" onclick="return confirm('Batalkan penolakan?')">
                                            <i class="bi bi-arrow-counterclockwise"></i> Ralat
                                        </a>
                                    </div>
                                @else
                                    <span style="font-size:12px; color:#D1D5DB; display:flex; align-items:center; gap:4px; justify-content:flex-end;">
                                        <i class="bi bi-lock-fill"></i> Terkunci
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr class="empty-row"><td colspan="6"><i class="bi bi-inbox"></i> Belum ada data absensi sesuai filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- MOBILE CARDS: SUDAH ABSEN --}}
                <div class="mobile-list">
                    @forelse($attendances as $absen)
                    <div class="m-card">
                        <div class="mc-header">
                            <span class="mc-pill">{{ strtoupper($absen->jenis_absen) }}</span>
                            <div>
                                @if($absen->status_approval == 'pending')
                                    <span class="pill pill-yellow"><i class="bi bi-hourglass-split"></i></span>
                                @elseif($absen->status_approval == 'approved')
                                    <span class="pill pill-green"><i class="bi bi-check-circle-fill"></i></span>
                                @else
                                    <span class="pill pill-red"><i class="bi bi-x-circle-fill"></i></span>
                                @endif
                            </div>
                        </div>
                        
                        <div>
                            <span class="mc-label">NAMA PEGAWAI</span>
                            <div class="mc-name">{{ $absen->user->name ?? 'Pegawai Terhapus' }}</div>
                            <div class="mc-contact"><i class="bi bi-person-badge"></i> {{ str_replace('_', ' ', $absen->user->kategori_pegawai ?? 'Tidak Diketahui') }}</div>
                        </div>

                        <hr class="mc-divider">

                        <div class="mc-grid">
                            <div>
                                <span class="mc-label">WAKTU (IN / OUT)</span>
                                <div style="display:flex; flex-direction:column; gap:4px;">
                                    <div style="font-size:13px; font-weight:700; color:#16A34A;">IN: {{ substr($absen->time_in, 0, 5) }}</div>
                                    <div style="font-size:13px; font-weight:700; color:#DC2626;">OUT: {{ $absen->time_out ? substr($absen->time_out, 0, 5) : '--:--' }}</div>
                                </div>
                            </div>
                            <div>
                                <span class="mc-label">FOTO BUKTI</span>
                                <div style="display:flex; gap:6px;">
                                    @if($absen->photo_in)
                                        <a href="{{ asset('storage/' . $absen->photo_in) }}" target="_blank"><img src="{{ asset('storage/' . $absen->photo_in) }}" class="selfie-img" style="border-color:#10B981; width: 40px; height: 40px;"></a>
                                    @else
                                        <div class="no-photo" style="width: 40px; height: 40px;"><i class="bi bi-person-x"></i></div>
                                    @endif

                                    @if($absen->time_out && $absen->photo_out)
                                        <a href="{{ asset('storage/' . $absen->photo_out) }}" target="_blank"><img src="{{ asset('storage/' . $absen->photo_out) }}" class="selfie-img" style="border-color:#EF4444; width: 40px; height: 40px;"></a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($absen->jenis_absen != 'reguler')
                        <hr class="mc-divider">
                        <div>
                            <span class="mc-label">KETERANGAN {{ strtoupper($absen->jenis_absen) }}</span>
                            <div style="font-size:13px; font-weight:600; color:#111;">
                                {{ $absen->jenis_absen == 'lembur' ? $absen->keterangan_lembur : $absen->matkul . ' ('.$absen->jam_mengajar.' SKS)' }}
                            </div>
                        </div>
                        @endif
                        
                        <div class="mc-aksi">
                            @if($absen->status_approval == 'pending')
                                <a href="{{ route('admin.attendance.validate', ['id' => $absen->id, 'status' => 'approved']) }}" class="mc-btn-acc"><i class="bi bi-check-lg"></i> ACC</a>
                                <a href="{{ route('admin.attendance.validate', ['id' => $absen->id, 'status' => 'rejected']) }}" class="mc-btn-tolak"><i class="bi bi-x-lg"></i> Tolak</a>
                            @elseif($absen->status_approval == 'rejected' && (Auth::user()->role_id == 8 || str_contains(strtolower(Auth::user()->role->name ?? ''), 'kepegawaian')))
                                <a href="{{ route('admin.attendance.validate', ['id' => $absen->id, 'status' => 'pending']) }}" class="mc-btn-ralat" onclick="return confirm('Batalkan penolakan?')"><i class="bi bi-arrow-counterclockwise"></i> Ralat</a>
                            @else
                                <span style="font-size:12px; color:#D1D5DB; display:flex; align-items:center; gap:6px; margin-top: 10px;"><i class="bi bi-lock-fill"></i> Data Terkunci</span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5" style="color: #9CA3AF; margin: 0 12px;">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i> Belum ada data absensi.
                    </div>
                    @endforelse
                </div>

                <div class="page-footer">
                    {{ $attendances->appends(request()->except('page_absen'))->links('pagination::bootstrap-5') }}
                </div>
            </div>

            {{-- ════════════════════════════════════════
                 TAB 2: BELUM HADIR
            ════════════════════════════════════════ --}}
            <div class="tab-pane fade" id="belum-absen" role="tabpanel">
                
                {{-- DESKTOP TABLE --}}
                <table class="data-table">
                    <thead style="background:#FFF0F0;">
                        <tr>
                            <th style="color:#B91C1C; padding-left: 24px;">Nama Pegawai</th>
                            <th class="th-c" style="color:#B91C1C;">Kategori</th>
                            <th class="th-r" style="color:#B91C1C; padding-right: 24px;">Aksi HRD</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($belumAbsen as $user)
                        <tr>
                            <td style="font-weight:800; color:#111; font-size:14px; padding-left: 24px;">{{ $user->name }}</td>
                            <td class="tc">
                                <span class="type-badge">{{ str_replace('_', ' ', $user->kategori_pegawai) }}</span>
                            </td>
                            <td class="tr" style="padding-right: 24px;">
                                @if($user->phone)
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $user->phone) }}" target="_blank" class="btn-aksi btn-wa" style="width: auto;">
                                        <i class="bi bi-whatsapp"></i> Tegur via WA
                                    </a>
                                @else
                                    <span style="font-size:12px; color:#D1D5DB;">No WA Kosong</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr class="empty-row">
                            <td colspan="3" style="color:#16A34A;">
                                <i class="bi bi-check-circle-fill" style="color:#16A34A;"></i>
                                Hebat! Seluruh pegawai sudah melakukan absensi hari ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- MOBILE CARDS: BELUM ABSEN --}}
                <div class="mobile-list">
                    @forelse($belumAbsen as $user)
                    <div class="m-card">
                        <div class="mc-header">
                            <span class="mc-pill">{{ str_replace('_', ' ', $user->kategori_pegawai) }}</span>
                            <span class="pill pill-red-outline"><i class="bi bi-exclamation-triangle-fill"></i> BELUM HADIR</span>
                        </div>
                        <div>
                            <span class="mc-label">NAMA PEGAWAI</span>
                            <div class="mc-name">{{ $user->name }}</div>
                            <div class="mc-contact"><i class="bi bi-whatsapp" style="color:#16A34A;"></i> {{ $user->phone ?? 'Kosong' }}</div>
                        </div>
                        @if($user->phone)
                        <div class="mc-aksi">
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', $user->phone) }}" target="_blank" class="mc-btn-wa">
                                <i class="bi bi-whatsapp"></i> Tegur via WhatsApp
                            </a>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-5" style="color: #16A34A; margin: 0 12px; font-weight: 600;">
                        <i class="bi bi-check-circle-fill fs-1 d-block mb-2"></i> Semua pegawai sudah absen!
                    </div>
                    @endforelse
                </div>

                <div class="page-footer">
                    {{ $belumAbsen->appends(request()->except('page_belum'))->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('page_belum')) {
        var triggerEl = document.querySelector('#belum-tab');
        var tab = new bootstrap.Tab(triggerEl);
        tab.show();
    }
});
</script>
@endsection