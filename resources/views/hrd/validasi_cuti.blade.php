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

    /* ── Stat cards ── */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .stat-card {
        border-radius: 14px; padding: 20px 22px; display: flex; align-items: center; gap: 16px;
        border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.06), 0 6px 24px rgba(0,0,0,0.05);
    }
    .stat-icon {
        width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-size: 22px; flex-shrink: 0; background: rgba(255,255,255,0.18);
    }
    .stat-label {
        font-size: 10px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;
        opacity: 0.8; margin-bottom: 4px; color: #fff;
    }
    .stat-value { font-size: 26px; font-weight: 800; line-height: 1; color: #fff; }

    /* ── Filter card ── */
    .filter-card { background:#fff; border:1px solid #EAEBE6; border-radius:14px; padding:18px 20px; margin-bottom:24px; box-shadow:0 1px 4px rgba(0,0,0,0.02); }
    .filter-label-custom { font-size: 10px; font-weight: 800; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; display: block; }
    .f-ctrl { background: #fff; border: 1.5px solid #E5E7EB; border-radius: 9px; font-size: 13px; font-weight: 500; padding: 10px 14px; color: #111; width: 100%; transition: all 0.2s; }
    .f-ctrl:focus { border-color: #F5C400; box-shadow: 0 0 0 3px rgba(245,196,0,.12); outline: none; }
    
    .input-with-icon { position: relative; width: 100%; }
    .input-with-icon i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9CA3AF; font-size: 15px; pointer-events: none; }
    .input-with-icon .f-ctrl { padding-left: 38px; }
    .input-with-icon:focus-within i { color: #F5C400; }
    
    /* Khusus untuk Date Picker agar Ikon ada di Kanan */
    .input-with-icon.icon-right i { left: auto; right: 14px; }
    .input-with-icon.icon-right .f-ctrl { padding-left: 14px; padding-right: 38px; }
    .input-with-icon.icon-right input[type="date"]::-webkit-calendar-picker-indicator { opacity: 0; cursor: pointer; width: 100%; position: absolute; right: 0; }
    
    select.f-ctrl { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='3 5 7 10 11 5'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; cursor: pointer; }

    .btn-filter { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:10px 16px; border-radius:9px; background:#F5C400; color:#000; font-size:13.5px; font-weight:800; border:none; cursor:pointer; width:100%; transition:background .15s; }
    .btn-filter:hover { background:#E8B800; }
    .btn-reset { display:inline-flex; align-items:center; justify-content:center; padding:10px; border-radius:9px; background:#F3F4F6; color:#374151; border:1px solid #E5E7EB; width:100%; transition:background .15s; text-decoration:none; }
    .btn-reset:hover { background:#E5E7EB; color:#111; }

    /* ── Main card (Desktop) ── */
    .main-card { background:#fff; border:1px solid #EAEBE6; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.02); margin-bottom:32px; }
    .main-card-header { padding:16px 22px; border-bottom:1px solid #F0F0EC; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; background:#FAFAF8; }
    .section-chip { display:inline-flex; align-items:center; gap:8px; background:#F3F4F6; border-radius:8px; padding:6px 14px; font-size:11px; font-weight:800; color:#4B5563; letter-spacing:.05em; text-transform:uppercase; }
    .count-chip   { display:inline-flex; align-items:center; background:#EFF6FF; border:1px solid #BFDBFE; border-radius:8px; padding:6px 14px; font-size:12px; font-weight:700; color:#1D4ED8; }

    /* ── Table (Desktop only) ── */
    .data-table { width:100%; border-collapse:collapse; display: none; }
    @media (min-width: 769px) { .data-table { display: table; } }
    .data-table thead th { background:#F9FAFB; border-bottom:1px solid #EAEBE6; font-size:10.5px; font-weight:800; color:#6B7280; letter-spacing:.08em; text-transform:uppercase; padding:14px 18px; white-space:nowrap; }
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
    .pill { display:inline-flex; align-items:center; justify-content:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; text-transform:capitalize; }
    .pill-green { background:#ECFDF5; color:#065F46; border:1px solid #A7F3D0; }
    .pill-yellow { background:#FFFBEB; color:#92400E; border:1px solid #FDE68A; }
    .pill-red { background:#FFF0F0; color:#B91C1C; border:1px solid #FECACA; }
    .pill-gray { background:#F3F4F6; color:#4B5563; border:1px solid #E5E7EB; }

    .type-badge { font-size: 10.5px; font-weight: 800; color: #111; background: #fff; padding: 4px 12px; border-radius: 6px; border: 1px solid #E5E7EB; text-transform: uppercase; letter-spacing: 0.05em; display: inline-block; margin-bottom: 4px;}
    
    .reason-text { color:#4B5563; line-height:1.5; font-size:12.5px; margin-bottom: 8px;}

    /* ── Action buttons (Desktop) ── */
    .action-wrap { display:flex; gap:6px; justify-content: flex-end; flex-wrap: wrap; }
    .btn-aksi { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:8px 14px; border-radius:8px; font-size:12px; font-weight:800; cursor:pointer; border:1.5px solid transparent; text-decoration:none; transition:all .15s; }
    .btn-acc { background:#ECFDF5; color:#16A34A; border-color:#A7F3D0; }
    .btn-acc:hover { background:#D1FAE5; }
    .btn-tolak { background:#FFF0F0; color:#DC2626; border-color:#FECACA; }
    .btn-tolak:hover { background:#FEE2E2; }
    .btn-ralat { background:#F9FAFB; color:#6B7280; border-color:#E5E7EB; }
    .btn-ralat:hover { background:#F3F4F6; color:#111; }
    
    .btn-doc { display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border-radius:8px; background:#EFF6FF; color:#1D4ED8; font-size:11.5px; font-weight:700; border:1.5px solid #BFDBFE; text-decoration:none; transition:background .15s; }
    .btn-doc:hover { background:#DBEAFE; }

    .alert-ok  { display:flex; align-items:center; gap:10px; background:#ECFDF5; border-radius:12px; padding:14px 18px; margin-bottom:20px; color:#065F46; font-size:13.5px; font-weight:600; border-left:4px solid #16A34A; }
    .alert-err { background:#FFF0F0; border-radius:12px; padding:14px 18px; margin-bottom:20px; color:#B91C1C; font-size:13.5px; font-weight:600; border-left:4px solid #EF4444; }

    .page-footer { padding:16px 22px; background:#FAFAF8; border-top:1px solid #EAEBE6; }

    /* ═══════════════════════════════════
       MOBILE CARDS (SESUAI SCREENSHOT)
    ═══════════════════════════════════ */
    .mobile-list { display: block; }
    @media (min-width: 769px) { .mobile-list { display: none; } }

    .m-card { background:#fff; border:1px solid #EAEBE6; border-radius:16px; padding:20px; margin: 0 12px 16px; box-shadow:0 2px 8px rgba(0,0,0,0.02); }
    .mc-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
    
    .mc-pill { font-size:10.5px; font-weight:800; color:#111; background:#F3F4F6; padding:5px 14px; border-radius:999px; border:1px solid #E5E7EB; text-transform:uppercase; letter-spacing:0.04em; }
    
    .mc-label { font-size:10px; font-weight:800; color:#6B7280; text-transform:uppercase; letter-spacing:.07em; margin-bottom:6px; display: block; }
    .mc-name { font-size:15px; font-weight:800; color:#111; margin-bottom: 4px;}
    
    .mc-divider { border: none; border-top: 1.5px dashed #E5E7EB; margin: 18px 0; }
    
    .mc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .mc-val { font-size:13.5px; font-weight:700; color:#111; }

    .mc-aksi { display: flex; gap: 10px; margin-top: 22px;}
    .mc-btn-acc { flex: 1; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #ECFDF5; color: #16A34A; border: 1.5px solid #A7F3D0; display: flex; justify-content: center; align-items: center; gap: 6px; text-decoration: none; transition: all .15s;}
    .mc-btn-tolak { flex: 1; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #FFF0F0; color: #DC2626; border: 1.5px solid #FECACA; display: flex; justify-content: center; align-items: center; gap: 6px; text-decoration: none; transition: all .15s;}
    .mc-btn-ralat { flex: 1; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #F9FAFB; color: #6B7280; border: 1.5px solid #E5E7EB; display: flex; justify-content: center; align-items: center; gap: 6px; text-decoration: none; transition: all .15s;}

    @media (max-width: 768px) {
        .header-wrap { flex-direction: column; align-items: stretch; gap: 14px; margin-bottom: 20px;}
        .filter-card { padding:18px; margin-bottom: 24px; border-radius: 16px;}
        .main-card { border-radius:12px; box-shadow: none; border: none; background: transparent; margin-bottom: 16px;}
        .main-card-header { border-radius: 14px; background: white; border: 1px solid #EAEBE6; margin: 0 12px 16px; padding: 16px 20px;}
        .page-footer { background: transparent; border-top: none; padding: 0 12px; margin-top: 10px;}
    }
</style>

<div class="container-fluid py-3">

    {{-- ── Header ── --}}
    <div class="header-wrap">
        <div>
            <div class="page-title">Validasi Cuti & Izin</div>
            <p class="page-sub">Kelola dan verifikasi pengajuan cuti, izin, dan sakit pegawai.</p>
        </div>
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

    {{-- ── Stat Cards (Khusus Data Cuti) ── --}}
    <div class="stats-grid">
        <div class="stat-card" style="background:linear-gradient(135deg,#F59E0B,#D97706);">
            <div class="stat-icon"><i class="bi bi-hourglass-split" style="color:#fff;"></i></div>
            <div>
                <div class="stat-label">Menunggu</div>
                <div class="stat-value">{{ $leaves->where('status','pending')->count() }}</div>
            </div>
        </div>
        <div class="stat-card" style="background:linear-gradient(135deg,#10B981,#059669);">
            <div class="stat-icon"><i class="bi bi-check-circle-fill" style="color:#fff;"></i></div>
            <div>
                <div class="stat-label">Di-ACC</div>
                <div class="stat-value">{{ $leaves->where('status','approved')->count() }}</div>
            </div>
        </div>
        <div class="stat-card" style="background:linear-gradient(135deg,#EF4444,#DC2626);">
            <div class="stat-icon"><i class="bi bi-x-circle-fill" style="color:#fff;"></i></div>
            <div>
                <div class="stat-label">Ditolak</div>
                <div class="stat-value">{{ $leaves->where('status','rejected')->count() }}</div>
            </div>
        </div>
    </div>

    {{-- ── Filter Card ── --}}
    <div class="filter-card">
        <form action="{{ route('admin.leave') ?? '#' }}" method="GET" class="row g-3 align-items-end">
            
            <div class="col-12 col-md-3">
                <label class="filter-label-custom">Pencarian</label>
                <div class="input-with-icon">
                    <input type="text" name="search" class="f-ctrl" placeholder="Cari nama pegawai..." value="{{ request('search') }}">
                    <i class="bi bi-search"></i>
                </div>
            </div>
            
            <div class="col-6 col-md-2">
                <label class="filter-label-custom">Tanggal Diajukan</label>
                <div class="input-with-icon icon-right">
                    <input type="date" name="filter_date" class="f-ctrl" value="{{ request('filter_date') }}">
                    <i class="bi bi-calendar3"></i>
                </div>
            </div>

            <div class="col-6 col-md-2">
                <label class="filter-label-custom">Jenis Pengajuan</label>
                <select name="type" class="f-ctrl">
                    <option value="">Semua Jenis</option>
                    <option value="cuti"  {{ request('type') == 'cuti'  ? 'selected' : '' }}>Cuti</option>
                    <option value="izin"  {{ request('type') == 'izin'  ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ request('type') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="wfh"   {{ request('type') == 'wfh'   ? 'selected' : '' }}>WFH</option>
                    <option value="wfa"   {{ request('type') == 'wfa'   ? 'selected' : '' }}>WFA</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="filter-label-custom">Status</label>
                <select name="status" class="f-ctrl">
                    <option value="">Semua Status</option>
                    <option value="pending"  {{ request('status') == 'pending'  ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Di-ACC</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div class="col-6 col-md-1">
                <label class="filter-label-custom">Urutan</label>
                <select name="sort" class="f-ctrl">
                    <option value="desc" {{ request('sort')=='desc' ? 'selected':'' }}>Terbaru</option>
                    <option value="asc" {{ request('sort')=='asc' ? 'selected':'' }}>Terlama</option>
                </select>
            </div>

            <div class="col-6 col-md-1">
                <button type="submit" class="btn-filter" style="height: 42px;"><i class="bi bi-funnel-fill"></i> Cari</button>
            </div>
            <div class="col-6 col-md-1">
                <a href="{{ route('admin.leave') ?? '#' }}" class="btn-reset" title="Reset Filter" style="height: 42px;"><i class="bi bi-arrow-clockwise fs-5"></i></a>
            </div>
        </form>
    </div>

    {{-- ── Data Main ── --}}
    <div class="main-card">
        <div class="main-card-header">
            <div class="section-chip"><i class="bi bi-envelope-paper-fill" style="color:#111;"></i> Daftar Pengajuan Cuti & Izin</div>
            <div class="count-chip">Total {{ $leaves->total() ?? $leaves->count() }} Pengajuan</div>
        </div>

        {{-- DESKTOP: TABLE --}}
        <table class="data-table">
            <thead>
                <tr>
                    <th style="padding-left: 22px;">Pegawai</th>
                    <th class="th-c">Jenis</th>
                    <th class="th-c">Tanggal & Durasi</th>
                    <th>Alasan & Bukti</th>
                    <th class="th-c">Status</th>
                    <th class="th-r" style="padding-right: 22px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $leave)
                <tr>
                    <td style="padding-left: 22px;">
                        <div style="font-weight:800; color:#111; font-size:14px;">{{ $leave->user->name ?? 'Pegawai Terhapus' }}</div>
                        <div style="font-size:11.5px; color:#6B7280; margin-top:4px;"><span class="type-badge">{{ str_replace('_', ' ', $leave->user->kategori_pegawai ?? '') }}</span></div>
                    </td>
                    <td class="tc">
                        <span class="pill pill-gray">{{ strtoupper(str_replace('_', ' ', $leave->type)) }}</span>
                    </td>
                    <td class="tc">
                        <div style="font-weight:700; color:#111; font-size:13px;">
                            {{ \Carbon\Carbon::parse($leave->start_date)->translatedFormat('d M y') }} - 
                            {{ \Carbon\Carbon::parse($leave->end_date)->translatedFormat('d M y') }}
                        </div>
                        <div style="font-size:11.5px; color:#6B7280; margin-top:3px; font-weight:600;">
                            {{ \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1 }} Hari
                        </div>
                    </td>
                    <td>
                        <div class="reason-text" title="{{ $leave->reason }}">{{ $leave->reason }}</div>
                        @if($leave->document_proof)
                            <a href="{{ asset('storage/' . $leave->document_proof) }}" target="_blank" class="btn-doc">
                                <i class="bi bi-file-earmark-text-fill"></i> Lihat Dokumen
                            </a>
                        @else
                            <span style="font-size:11.5px; color:#D1D5DB; font-style:italic;">Tidak ada dokumen</span>
                        @endif
                    </td>
                    <td class="tc">
                        @if($leave->status == 'pending')
                            <span class="pill pill-yellow"><i class="bi bi-hourglass-split"></i> Pending</span>
                        @elseif($leave->status == 'approved')
                            <span class="pill pill-green"><i class="bi bi-check-circle-fill"></i> Di-ACC</span>
                        @else
                            <span class="pill pill-red"><i class="bi bi-x-circle-fill"></i> Ditolak</span>
                        @endif
                    </td>
                    <td class="tr" style="padding-right: 22px;">
                        @if($leave->status == 'pending')
                            <div class="action-wrap">
                                <a href="{{ route('admin.leave.validate', ['id' => $leave->id, 'status' => 'approved']) }}" class="btn-aksi btn-acc"><i class="bi bi-check-lg"></i> ACC</a>
                                <a href="{{ route('admin.leave.validate', ['id' => $leave->id, 'status' => 'rejected']) }}" class="btn-aksi btn-tolak"><i class="bi bi-x-lg"></i> Tolak</a>
                            </div>
                        @elseif($leave->status == 'rejected' && (Auth::user()->role_id == 8 || str_contains(strtolower(Auth::user()->role->name ?? ''), 'kepegawaian')))
                            <div class="action-wrap">
                                <a href="{{ route('admin.leave.validate', ['id' => $leave->id, 'status' => 'pending']) }}" class="btn-aksi btn-ralat" onclick="return confirm('Batalkan penolakan dan kembalikan status ke Pending?')">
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
                <tr class="empty-row"><td colspan="6"><i class="bi bi-inbox"></i> Belum ada pengajuan cuti/izin sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{-- MOBILE: LIST CARDS (Sesuai Screenshot 100%) --}}
        <div class="mobile-list">
            @forelse($leaves as $leave)
            <div class="m-card">
                <div class="mc-header">
                    <span class="mc-pill">{{ strtoupper(str_replace('_', ' ', $leave->type)) }}</span>
                    <div>
                        @if($leave->status == 'pending')
                            <span class="pill pill-yellow"><i class="bi bi-hourglass-split"></i> Pending</span>
                        @elseif($leave->status == 'approved')
                            <span class="pill pill-green"><i class="bi bi-check-circle-fill"></i> Di-ACC</span>
                        @else
                            <span class="pill pill-red"><i class="bi bi-x-circle-fill"></i> Ditolak</span>
                        @endif
                    </div>
                </div>
                
                <div>
                    <span class="mc-label">NAMA PEGAWAI</span>
                    <div class="mc-name">{{ $leave->user->name ?? 'Pegawai Terhapus' }}</div>
                </div>

                <hr class="mc-divider">

                <div class="mc-grid">
                    <div>
                        <span class="mc-label">PERIODE</span>
                        <div class="mc-val">{{ \Carbon\Carbon::parse($leave->start_date)->format('d/m/y') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('d/m/y') }}</div>
                    </div>
                    <div>
                        <span class="mc-label">DURASI</span>
                        <div class="mc-val">{{ \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1 }} Hari</div>
                    </div>
                </div>
                
                <hr class="mc-divider">

                <div>
                    <span class="mc-label">ALASAN & BUKTI</span>
                    <div class="reason-text" style="color: #111; font-weight: 500;">{{ $leave->reason }}</div>
                    @if($leave->document_proof)
                        <a href="{{ asset('storage/' . $leave->document_proof) }}" target="_blank" class="btn-doc mt-2">
                            <i class="bi bi-file-earmark-text-fill"></i> Lihat Dokumen
                        </a>
                    @else
                        <div style="font-size:11.5px; color:#9CA3AF; font-style:italic; margin-top: 6px;">Tidak ada dokumen lampiran</div>
                    @endif
                </div>

                <div class="mc-aksi">
                    @if($leave->status == 'pending')
                        <a href="{{ route('admin.leave.validate', ['id' => $leave->id, 'status' => 'approved']) }}" class="mc-btn-acc"><i class="bi bi-check-lg"></i> ACC</a>
                        <a href="{{ route('admin.leave.validate', ['id' => $leave->id, 'status' => 'rejected']) }}" class="mc-btn-tolak"><i class="bi bi-x-lg"></i> Tolak</a>
                    @elseif($leave->status == 'rejected' && (Auth::user()->role_id == 8 || str_contains(strtolower(Auth::user()->role->name ?? ''), 'kepegawaian')))
                        <a href="{{ route('admin.leave.validate', ['id' => $leave->id, 'status' => 'pending']) }}" class="mc-btn-ralat" onclick="return confirm('Batalkan penolakan?')"><i class="bi bi-arrow-counterclockwise"></i> Ralat Status</a>
                    @else
                        <span style="font-size:12px; color:#D1D5DB; display:flex; align-items:center; gap:6px; margin-top: 10px; width: 100%; justify-content: center; padding: 10px; border: 1.5px solid #EAEBE6; border-radius: 8px;">
                            <i class="bi bi-lock-fill"></i> Pengajuan Telah Diproses
                        </span>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-5" style="color: #9CA3AF; margin: 0 12px;">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i> Belum ada pengajuan sesuai filter.
            </div>
            @endforelse
        </div>

        <div class="page-footer">
            {{ $leaves->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>

@endsection