@extends('layouts.app')

@section('content')

<style>
    /* ── Shared page styles ── */
    * { box-sizing: border-box; }

    .page-title { font-size: 1.35rem; font-weight: 800; letter-spacing: -0.4px; color: #111; margin-bottom: 3px; }
    .page-sub   { font-size: 0.83rem; color: #6B7280; margin: 0; }
    .header-wrap { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }

    .btn-add { display:inline-flex; align-items:center; gap:8px; padding:10px 20px; border-radius:10px; background:#111; color:#fff; font-size:13px; font-weight:700; border:none; cursor:pointer; text-decoration:none; font-family:'Poppins',sans-serif; white-space:nowrap; transition:background .15s; }
    .btn-add:hover { background:#333; color:#fff; }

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
    .filter-card { background:#fff; border:1px solid #EAEBE6; border-radius:14px; padding:18px 20px; margin-bottom:24px; box-shadow:0 1px 4px rgba(0,0,0,0.04); }
    .f-ctrl {
        background: #F9FAFB; border: 1.5px solid #E8EBF0; border-radius: 9px;
        font-family: 'Poppins', sans-serif; font-size: 12.5px; padding: 9px 12px; color: #111; width: 100%; transition: all 0.2s;
    }
    .f-ctrl:focus { border-color: #F5C400; box-shadow: 0 0 0 3px rgba(245,196,0,.12); outline: none; background: #fff; }
    
    .input-with-icon { position: relative; width: 100%; }
    .input-with-icon i { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #9CA3AF; font-size: 14px; pointer-events: none; }
    .input-with-icon input[type="date"]::-webkit-calendar-picker-indicator { opacity: 0; cursor: pointer; width: 100%; position: absolute; right: 0; }
    .input-with-icon:focus-within i { color: #F5C400; }
    select.f-ctrl { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='3 5 7 10 11 5'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; cursor: pointer; }

    .btn-filter { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:9px 16px; border-radius:9px; background:#F5C400; color:#000; font-size:13px; font-weight:700; border:none; cursor:pointer; width:100%; font-family:'Poppins',sans-serif; transition:background .15s; }
    .btn-filter:hover { background:#E8B800; }
    .btn-reset { display:inline-flex; align-items:center; justify-content:center; padding:9px; border-radius:9px; background:#F3F4F6; color:#374151; border:1px solid #E5E7EB; width:100%; transition:background .15s; text-decoration:none; }
    .btn-reset:hover { background:#E5E7EB; color:#111; }

    /* ── Main card ── */
    .main-card { background:#fff; border:1px solid #EAEBE6; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.04); margin-bottom:32px; }
    .main-card-header { padding:14px 20px; border-bottom:1px solid #F0F0EC; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; background:#FAFAF8; }
    .section-chip { display:inline-flex; align-items:center; gap:6px; background:#F3F4F6; border-radius:8px; padding:5px 12px; font-size:10.5px; font-weight:700; color:#6B7280; letter-spacing:.1em; text-transform:uppercase; }
    .count-chip   { display:inline-flex; align-items:center; background:#EFF6FF; border:1px solid #BFDBFE; border-radius:8px; padding:5px 14px; font-size:12px; font-weight:600; color:#1D4ED8; }

    /* ── Table (Desktop only) ── */
    .data-table { width:100%; border-collapse:collapse; display: none; } /* Tersembunyi secara default */
    @media (min-width: 769px) {
        .data-table { display: table; } /* Muncul di layar besar */
    }
    .data-table thead th { background:#F9FAFB; border-bottom:1px solid #EAEBE6; font-size:10.5px; font-weight:700; color:#9CA3AF; letter-spacing:.08em; text-transform:uppercase; padding:11px 16px; white-space:nowrap; }
    .data-table thead th.th-c { text-align:center; }
    .data-table thead th.th-r { text-align:right; padding-right:20px; }
    .data-table tbody tr { border-bottom:1px solid #F4F4F2; transition:background .1s; }
    .data-table tbody tr:hover { background:#FAFAF8; }
    .data-table tbody td { padding:13px 16px; vertical-align:middle; font-size:13px; color:#111; }
    .data-table tbody tr:last-child td { border-bottom:none; }
    .tc { text-align:center; }
    .tr { text-align:right; }

    .empty-row td { padding:52px 16px; text-align:center; color:#9CA3AF; font-size:13px; }
    .empty-row i  { font-size:2rem; display:block; margin-bottom:8px; opacity:.35; }

    /* ── Pills & Badges ── */
    .pill { display:inline-flex; align-items:center; justify-content:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:600; text-transform:capitalize; }
    .pill-green  { background:#ECFDF5; color:#065F46; border:1px solid #A7F3D0; }
    .pill-yellow { background:#FFFBEB; color:#92400E; border:1px solid #FDE68A; }
    .pill-red    { background:#FFF0F0; color:#B91C1C; border:1px solid #FECACA; }
    .pill-dark   { background:#F3F4F6; color:#374151; border:1px solid #E5E7EB; }

    .reason-text { color:#4B5563; line-height:1.5; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }

    .btn-hapus { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:7px 12px; border-radius:8px; font-size:11.5px; font-weight:700; cursor:pointer; border:1.5px solid transparent; background:#111; color:#fff; border-color:#111; font-family:'Poppins',sans-serif; text-decoration:none; transition:filter .15s; width: 100%; }
    .btn-hapus:hover { filter:brightness(1.4); color: white; }

    .alert-ok  { display:flex; align-items:center; gap:10px; background:#ECFDF5; border-radius:12px; padding:13px 16px; margin-bottom:18px; color:#065F46; font-size:13px; font-weight:500; border-left:3.5px solid #16A34A; }
    .alert-err { background:#FFF0F0; border-radius:12px; padding:13px 16px; margin-bottom:18px; color:#B91C1C; font-size:13px; border-left:3.5px solid #EF4444; }
    .alert-err ul { margin:6px 0 0; padding-left:18px; font-size:12.5px; }

    .page-footer { padding:13px 20px; background:#FAFAF8; border-top:1px solid #EAEBE6; }

    /* ── Modal ── */
    .modal-content { border:none; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,.18); }
    .modal-header  { padding:17px 22px; border-radius:16px 16px 0 0; background:#FAFAF8; border-bottom:1px solid #F0F0EC; }
    .modal-body    { padding:20px 22px; }
    .modal-footer  { padding:13px 22px; border-radius:0 0 16px 16px; border-top:1px solid #F0F0EC; background:#FAFAF8; display:flex; gap:10px; }
    .modal-title   { font-size:15px; font-weight:700; color: #111; }
    
    .m-label { display:block; font-size:10.5px; font-weight:700; color:#6B7280; letter-spacing:.07em; text-transform:uppercase; margin-bottom:6px; }
    .m-label .req { color: #DC2626; margin-left: 2px; }
    .m-ctrl  { width:100%; border:1.5px solid #E8EBF0; border-radius:9px; font-family:'Poppins',sans-serif; font-size:13px; background:#F9FAFB; padding:10px 13px; color:#111; transition:border-color .2s, box-shadow .2s; }
    .m-ctrl:focus  { border-color:#F5C400; box-shadow:0 0 0 3px rgba(245,196,0,.12); outline:none; background:#fff; }
    
    .btn-cancel { padding:9px 18px; border-radius:9px; background:#F3F4F6; color:#374151; font-size:13px; font-weight:600; border:none; cursor:pointer; transition:background .15s; flex:1; }
    .btn-cancel:hover { background:#E5E7EB; }
    .btn-save   { padding:9px 22px; border-radius:9px; background:#111; color:#fff; font-size:13px; font-weight:700; border:none; cursor:pointer; transition:background .15s; flex:2; }
    .btn-save:hover { background:#333; }

    .file-box { border: 1.5px dashed #D1D5DB; border-radius: 9px; padding: 16px; text-align: center; background: #F9FAFB; }

    /* ═══════════════════════════════════
       MOBILE CARDS (BUKAN TABEL!)
    ═══════════════════════════════════ */
    .mobile-list { display: block; } /* Default di mobile */
    @media (min-width: 769px) {
        .mobile-list { display: none; } /* Tersembunyi di desktop */
    }

    .m-card { background:#fff; border:1px solid #EAEBE6; border-radius:14px; padding:18px; margin: 0 12px 14px; box-shadow:0 1px 4px rgba(0,0,0,0.02); }
    .mc-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px; }
    .mc-type { font-size: 11px; font-weight: 700; color: #111; text-transform: uppercase; background: #F3F4F6; padding: 4px 10px; border-radius: 6px; border: 1px solid #E5E7EB; }
    .mc-status { align-self: flex-end; }
    .m-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; padding: 12px 0; border-top: 1px dashed #EAEBE6; border-bottom: 1px dashed #EAEBE6; margin: 12px 0; }
    .mc-label { font-size:10px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:.05em; margin-bottom:2px; display: block; }
    .mc-value { font-size:13px; font-weight:600; color:#111; }
    .mc-reason { font-size: 12.5px; color: #4B5563; line-height: 1.5; margin-bottom: 14px;}
    .mc-aksi { display: flex; justify-content: flex-end; margin-top: 14px;}

    /* Perbaikan minor di header desktop */
    @media (max-width: 768px) {
        .header-wrap { flex-direction: column; align-items: stretch; gap: 14px; }
        .btn-add { justify-content: center; }
        .filter-card { padding:14px; }
        .main-card { border-radius:12px; box-shadow: none; border: none; background: transparent; }
        .main-card-header { border-radius: 12px 12px 0 0; background: white; border: 1px solid #EAEBE6; margin: 0 12px;}
    }
</style>

<div class="container-fluid py-4">

    {{-- ── Header ── --}}
    <div class="header-wrap">
        <div>
            <div class="page-title">Riwayat Pengajuan</div>
            <p class="page-sub">Kelola riwayat pengajuan cuti, WFH, WFA, dan izin Anda.</p>
        </div>
        <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalPengajuan">
            <i class="" style="color:#F5C400;"></i> +  Buat Pengajuan Baru
        </button>
    </div>

    {{-- ── Alerts ── --}}
    @if(session('success'))
    <div class="alert-ok">
        <i class="bi bi-check-circle-fill" style="font-size:16px; flex-shrink:0;"></i>
        {{ session('success') }}
    </div>
    @endif
    @if($errors->any())
    <div class="alert-err">
        <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Pengajuan Gagal!</strong>
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    {{-- ── Stat Cards ── --}}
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
        <div class="stat-card" style="background:linear-gradient(135deg,#3B82F6,#1D4ED8);">
            <div class="stat-icon"><i class="bi bi-card-list" style="color:#fff;"></i></div>
            <div>
                <div class="stat-label">Total Data</div>
                <div class="stat-value">{{ $leaves->total() }}</div>
            </div>
        </div>
    </div>

    {{-- ── Filter ── --}}
    <div class="filter-card">
        <form action="{{ route('employee.history') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                    <input type="date" name="filter_date" class="form-control" value="{{ request('filter_date') }}">
                </div>
            </div>
            <div class="col-6 col-sm-6 col-md-3">
                <select name="type" class="form-select">
                    <option value="">Semua Tipe</option>
                    <option value="cuti" {{ request('type')=='cuti' ? 'selected':'' }}>Cuti Tahunan</option>
                    <option value="izin" {{ request('type')=='izin' ? 'selected':'' }}>Izin Kepentingan</option>
                    <option value="sakit" {{ request('type')=='sakit' ? 'selected':'' }}>Sakit</option>
                    <option value="wfh" {{ request('type')=='wfh' ? 'selected':'' }}>Work From Home</option>
                    <option value="wfa" {{ request('type')=='wfa' ? 'selected':'' }}>Dinas Luar</option>
                </select>
            </div>
            <div class="col-6 col-sm-6 col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status')=='pending' ? 'selected':'' }}>Menunggu</option>
                    <option value="approved" {{ request('status')=='approved' ? 'selected':'' }}>Di-ACC</option>
                    <option value="rejected" {{ request('status')=='rejected' ? 'selected':'' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-6 col-sm-6 col-md-2">
                <select name="sort" class="form-select">
                    <option value="desc" {{ request('sort')=='desc' ? 'selected':'' }}>Terbaru</option>
                    <option value="asc" {{ request('sort')=='asc' ? 'selected':'' }}>Terlama</option>
                </select>
            </div>
            <div class="col-8 col-md-1">
                <button type="submit" class="btn-filter"><i class="bi bi-search"></i> Cari</button>
            </div>
            <div class="col-4 col-md-1">
                <a href="{{ route('employee.history') }}" class="btn-reset" title="Reset Filter"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>
    </div>

    {{-- ── Data Main ── --}}
    <div class="main-card">
        <div class="main-card-header">
            <div class="section-chip"><i class="bi bi-card-list" style="color:#111;"></i> Daftar Pengajuan</div>
            <div class="count-chip">Total {{ $leaves->count() }} Data</div>
        </div>

        {{-- DESKTOP: TABLE aslimu --}}
        <table class="data-table">
            <thead>
                <tr>
                    <th style="padding-left: 20px;">Tgl Diajukan th-c</th>
                    <th class="th-c">Periode & Durasi</th>
                    <th>Alasan</th>
                    <th class="th-c">Status</th>
                    <th class="th-r">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $leave)
                <tr>
                    <td data-label="Diajukan Pada" style="padding-left: 20px;">
                        <div style="font-weight:700; color:#111;">{{ $leave->created_at->format('d M Y') }}</div>
                        <div style="font-size:11px; color:#9CA3AF; margin-top:2px;">{{ $leave->created_at->format('H:i') }} WIB</div>
                        <div style="margin-top:6px;"><span class="pill pill-dark">{{ str_replace('_', ' ', $leave->type) }}</span></div>
                    </td>
                    <td data-label="Periode" class="tc">
                        <div style="font-weight:600; color:#111;">
                            {{ \Carbon\Carbon::parse($leave->start_date)->format('d M y') }} - 
                            {{ \Carbon\Carbon::parse($leave->end_date)->format('d M y') }}
                        </div>
                        <div style="font-size:11px; color:#6B7280; margin-top:3px;">
                            {{ \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1 }} Hari
                        </div>
                    </td>
                    <td data-label="Alasan">
                        <div class="reason-text" title="{{ $leave->reason }}">{{ $leave->reason }}</div>
                    </td>
                    <td data-label="Status" class="tc">
                        @if($leave->status == 'pending')
                            <span class="pill pill-yellow"><i class="bi bi-hourglass-split"></i> Pending</span>
                        @elseif($leave->status == 'approved')
                            <span class="pill pill-green"><i class="bi bi-check-circle-fill"></i> Di-ACC</span>
                        @else
                            <span class="pill pill-red"><i class="bi bi-x-circle-fill"></i> Ditolak</span>
                        @endif
                    </td>
                    <td data-label="Aksi" class="tr" style="padding-right: 20px;">
                        @if($leave->status == 'pending')
                            <div class="d-flex justify-content-end action-wrap" style="width: auto;">
                                <form action="{{ route('employee.leave.destroy', $leave->id) }}" method="POST" style="margin:0;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-hapus" onclick="return confirm('Batalkan pengajuan ini?')">
                                        <i class="bi bi-trash3-fill"></i> Batalkan
                                    </button>
                                </form>
                            </div>
                        @else
                            <span style="font-size:12px; color:#D1D5DB; display:flex; align-items:center; gap:4px; justify-content:flex-end;">
                                <i class="bi bi-lock-fill"></i> Terkunci
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="5"><i class="bi bi-inbox"></i> Belum ada riwayat pengajuan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- MOBILE: LIST CARDS (Baru & Rapi) --}}
        <div class="mobile-list">
            @forelse($leaves as $leave)
            <div class="m-card">
                <div class="mc-header">
                    <div class="mc-type">{{ str_replace('_', ' ', $leave->type) }}</div>
                    <div class="mc-status">
                        @if($leave->status == 'pending')
                            <span class="pill pill-yellow"><i class="bi bi-hourglass-split"></i></span>
                        @elseif($leave->status == 'approved')
                            <span class="pill pill-green"><i class="bi bi-check-circle-fill"></i></span>
                        @else
                            <span class="pill pill-red"><i class="bi bi-x-circle-fill"></i></span>
                        @endif
                    </div>
                </div>
                
                <div>
                    <span class="mc-label">Diajukan Pada</span>
                    <div class="mc-value" style="font-weight:700;">{{ $leave->created_at->format('d M Y') }} - {{ $leave->created_at->format('H:i') }}</div>
                </div>

                <div class="m-grid">
                    <div>
                        <span class="mc-label">Durasi</span>
                        <div class="mc-value">{{ \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1 }} Hari</div>
                    </div>
                    <div>
                        <span class="mc-label">Periode</span>
                        <div class="mc-value">{{ \Carbon\Carbon::parse($leave->start_date)->format('d/m/y') }} - {{ \Carbon\Carbon::parse($leave->end_date)->format('d/m/y') }}</div>
                    </div>
                </div>
                
                <div>
                    <span class="mc-label">Keterangan Alasan</span>
                    <div class="mc-reason">{{ $leave->reason }}</div>
                </div>

                <div class="mc-aksi">
                    @if($leave->status == 'pending')
                        <form action="{{ route('employee.leave.destroy', $leave->id) }}" method="POST" style="margin:0;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-hapus" style="width: auto; padding: 8px 16px;" onclick="return confirm('Batalkan pengajuan ini?')">
                                <i class="bi bi-trash3-fill"></i> Batalkan
                            </button>
                        </form>
                    @else
                        <span style="font-size:12px; color:#D1D5DB; display:flex; align-items:center; gap:4px;">
                            <i class="bi bi-lock-fill"></i> Terkunci
                        </span>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-5" style="color: #9CA3AF; margin: 0 12px;">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i> Belum ada riwayat pengajuan.
            </div>
            @endforelse
        </div>

        <div class="page-footer">
            {{ $leaves->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>

{{-- ─── Modal Buat Pengajuan ─── --}}
<div class="modal fade" id="modalPengajuan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">
                    <i class="bi bi-send-plus-fill" style="color:#F5C400; margin-right:8px;"></i>
                    Formulir Pengajuan Baru
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('employee.leave.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        
                        <div class="col-12" id="info-banner" style="display:none;">
                            <div id="info-banner-content" style="padding: 12px 14px; border-radius: 9px; font-size: 12px; font-weight: 500; display: flex; align-items: flex-start; gap: 8px; border: 1px solid;"></div>
                        </div>

                        <div class="col-12">
                            <label class="m-label">Jenis Izin / Cuti <span class="req">*</span></label>
                            <select name="type" id="leave_type" class="m-ctrl" required>
                                <option value="cuti">Cuti Tahunan</option>
                                <option value="izin">Izin Kepentingan</option>
                                <option value="sakit">Sakit</option>
                                <option value="wfh">Work From Home (WFH)</option>
                                <option value="wfa">Work From Anywhere (WFA)</option>
                            </select>
                        </div>

                        <div class="col-6" id="start-date-wrapper">
                            <label class="m-label" id="start-date-label">Tgl Mulai <span class="req">*</span></label>
                            <input type="date" name="start_date" id="start_date" class="m-ctrl" required>
                        </div>
                        <div class="col-6" id="end-date-wrapper">
                            <label class="m-label">Tgl Selesai <span class="req">*</span></label>
                            <input type="date" name="end_date" id="end_date" class="m-ctrl" required>
                        </div>

                        <div class="col-12">
                            <label class="m-label" id="reason-label">Alasan Lengkap <span class="req">*</span></label>
                            <textarea name="reason" id="reason-textarea" class="m-ctrl" rows="3" placeholder="Tulis rincian..." required style="height: auto; resize: none;"></textarea>
                        </div>

                        <div class="col-12" id="doc-wrapper">
                            <label class="m-label" id="doc-label">Lampiran Bukti</label>
                            <div class="file-box">
                                <input type="file" name="document_proof" id="document_proof" class="m-ctrl" style="padding: 6px; background: white;" accept=".pdf,.jpg,.jpeg,.png">
                                <div style="font-size:10.5px; color:#9CA3AF; margin-top:6px;">Format PDF, JPG, PNG. Maksimal 2MB.</div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-save"><i class="bi bi-send-fill" style="margin-right:4px;"></i> Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const typeSelect      = document.getElementById('leave_type');
    const docWrapper      = document.getElementById('doc-wrapper');
    const docInput        = document.getElementById('document_proof');
    const docLabel        = document.getElementById('doc-label');
    const startDateInput  = document.getElementById('start_date');
    const endDateInput    = document.getElementById('end_date');
    const endDateWrapper  = document.getElementById('end-date-wrapper');
    const startDateLabel  = document.getElementById('start-date-label');
    const reasonLabel     = document.getElementById('reason-label');
    const infoBanner      = document.getElementById('info-banner');
    const infoBannerContent = document.getElementById('info-banner-content');

    const typeConfig = {
        cuti: { showDoc: false, docRequired: false, singleDay: false, startLabel: 'Tgl Mulai', reasonLabelText: 'Alasan Cuti', banner: null },
        izin: { showDoc: true, docRequired: false, singleDay: false, startLabel: 'Tgl Mulai', reasonLabelText: 'Alasan Izin', docLabelText: 'Dokumen Pendukung (Opsional)', banner: null },
        sakit: { 
            showDoc: true, docRequired: true, singleDay: false, startLabel: 'Sakit Mulai', reasonLabelText: 'Keterangan Sakit', docLabelText: 'Surat Keterangan Dokter <span class="req">*</span>',
            banner: { bg: '#FFF0F0', color: '#B91C1C', border: '#FECACA', text: '<i class="bi bi-exclamation-triangle-fill" style="margin-top:2px;"></i> <div>Wajib melampirkan Surat Keterangan Dokter.</div>' }
        },
        wfh: { 
            showDoc: true, docRequired: false, singleDay: true, startLabel: 'Tanggal WFH', reasonLabelText: 'Rencana Kegiatan', docLabelText: 'Dokumen Pendukung (Opsional)',
            banner: { bg: '#EFF6FF', color: '#1D4ED8', border: '#BFDBFE', text: '<i class="bi bi-info-circle-fill" style="margin-top:2px;"></i> <div>WFH hanya berlaku untuk 1 hari.</div>' }
        },
        wfa: { 
            showDoc: true, docRequired: false, singleDay: true, startLabel: 'Tanggal Dinas', reasonLabelText: 'Tujuan Dinas', docLabelText: 'Surat Tugas (Opsional)',
            banner: { bg: '#FFFBEB', color: '#92400E', border: '#FDE68A', text: '<i class="bi bi-info-circle-fill" style="margin-top:2px;"></i> <div>WFA/Dinas Luar berlaku untuk 1 hari.</div>' }
        }
    };

    function updateFormUI() {
        const val = typeSelect.value;
        const cfg = typeConfig[val];

        if (cfg.banner) {
            infoBanner.style.display = 'block';
            infoBannerContent.style.background = cfg.banner.bg;
            infoBannerContent.style.color = cfg.banner.color;
            infoBannerContent.style.borderColor = cfg.banner.border;
            infoBannerContent.innerHTML = cfg.banner.text;
        } else {
            infoBanner.style.display = 'none';
        }

        if (cfg.showDoc) {
            docWrapper.style.display = 'block';
            docLabel.innerHTML = cfg.docLabelText;
            if (cfg.docRequired) docInput.setAttribute('required', 'required');
            else docInput.removeAttribute('required');
        } else {
            docWrapper.style.display = 'none';
            docInput.removeAttribute('required');
            docInput.value = '';
        }

        if (cfg.singleDay) {
            endDateWrapper.style.display = 'none';
            endDateInput.removeAttribute('required');
            startDateLabel.innerHTML = cfg.startLabel + ' <span class="req">*</span>';
            endDateInput.value = startDateInput.value;
        } else {
            endDateWrapper.style.display = 'block';
            endDateInput.setAttribute('required', 'required');
            startDateLabel.innerHTML = cfg.startLabel + ' <span class="req">*</span>';
            if (startDateInput.value) endDateInput.min = startDateInput.value;
        }

        reasonLabel.innerHTML = cfg.reasonLabelText + ' <span class="req">*</span>';
    }

    typeSelect.addEventListener('change', updateFormUI);

    startDateInput.addEventListener('change', function () {
        const val = typeSelect.value;
        if (val === 'wfh' || val === 'wfa') {
            endDateInput.value = this.value;
        } else {
            endDateInput.min = this.value;
            if (endDateInput.value && endDateInput.value < this.value) {
                endDateInput.value = this.value;
            }
        }
    });

    document.querySelector('form').addEventListener('submit', function () {
        const val = typeSelect.value;
        if (val === 'wfh' || val === 'wfa') {
            endDateInput.value = startDateInput.value;
        }
    });

    updateFormUI();
});
</script>

@endsection