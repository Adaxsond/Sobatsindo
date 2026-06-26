@extends('layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    * { box-sizing: border-box; }
    body, input, select, textarea, button { font-family: 'Poppins', sans-serif; -webkit-font-smoothing: antialiased; }
    .page-title { font-size: 1.4rem; font-weight: 800; letter-spacing: -0.4px; color: #111; margin-bottom: 4px; }
    .page-sub   { font-size: 0.85rem; color: #6B7280; margin: 0; }
    .header-wrap { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .btn-add { display:inline-flex; align-items:center; gap:8px; padding:10px 18px; border-radius:10px; background:#111; color:#fff; font-size:13.5px; font-weight:700; border:none; cursor:pointer; text-decoration:none; transition:background .15s; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .btn-add:hover { background:#333; color:#fff; }
    .btn-add i { color: #F5C400; font-size: 15px; }

    .filter-card { background:#fff; border:1px solid #EAEBE6; border-radius:14px; padding:18px 20px; margin-bottom:24px; box-shadow:0 1px 4px rgba(0,0,0,0.02); }
    .filter-label-custom { font-size: 10px; font-weight: 800; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; display: block; }
    .f-ctrl { background: #fff; border: 1.5px solid #E5E7EB; border-radius: 9px; font-size: 13px; font-weight: 500; padding: 10px 14px; color: #111; width: 100%; transition: all 0.2s; }
    .f-ctrl:focus { border-color: #F5C400; box-shadow: 0 0 0 3px rgba(245,196,0,.12); outline: none; }
    .input-with-icon { position: relative; width: 100%; }
    .input-with-icon i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9CA3AF; font-size: 15px; pointer-events: none; }
    .input-with-icon .f-ctrl { padding-left: 38px; }
    .input-with-icon:focus-within i { color: #F5C400; }
    select.f-ctrl { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='3 5 7 10 11 5'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; cursor: pointer; }
    .btn-filter { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:10px 16px; border-radius:9px; background:#F5C400; color:#000; font-size:13.5px; font-weight:800; border:none; cursor:pointer; width:100%; transition:background .15s; }
    .btn-filter:hover { background:#E8B800; }
    .btn-reset { display:inline-flex; align-items:center; justify-content:center; padding:10px; border-radius:9px; background:#F3F4F6; color:#374151; border:1px solid #E5E7EB; width:100%; transition:background .15s; text-decoration:none; }
    .btn-reset:hover { background:#E5E7EB; color:#111; }

    .main-card { background:#fff; border:1px solid #EAEBE6; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.02); margin-bottom:32px; }
    .main-card-header { padding:16px 22px; border-bottom:1px solid #F0F0EC; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; background:#FAFAF8; }
    .section-chip { display:inline-flex; align-items:center; gap:8px; background:#F3F4F6; border-radius:8px; padding:6px 14px; font-size:11px; font-weight:800; color:#4B5563; letter-spacing:.05em; text-transform:uppercase; }
    .count-chip   { display:inline-flex; align-items:center; background:#EFF6FF; border:1px solid #BFDBFE; border-radius:8px; padding:6px 14px; font-size:12px; font-weight:700; color:#1D4ED8; }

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

    .pill { display:inline-flex; align-items:center; justify-content:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; text-transform:capitalize; }
    .pill-green-outline { background:#ECFDF5; color:#15803D; border:1px solid #A7F3D0; }
    .pill-muted { background:#F9FAFB; color:#9CA3AF; border:1px solid #E5E7EB; }
    .pill-red-outline { background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; }
    .pill-gray { background:#F3F4F6; color:#4B5563; border:1px solid #E5E7EB; }
    .type-badge { font-size: 10.5px; font-weight: 800; color: #111; background: #fff; padding: 4px 12px; border-radius: 6px; border: 1px solid #E5E7EB; text-transform: uppercase; letter-spacing: 0.05em; display: inline-block; margin-bottom: 4px;}
    .comp-item { font-size: 11.5px; color: #6B7280; font-weight: 500; margin-top: 4px; display: flex; align-items: center; gap: 6px; }

    .action-wrap { display:flex; flex-wrap:wrap; gap:8px; min-width:110px; justify-content: flex-end; }
    .btn-aksi { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:8px 14px; border-radius:8px; font-size:12px; font-weight:800; cursor:pointer; border:1.5px solid transparent; text-decoration:none; transition:all .15s; }
    .btn-rekap { background:#F0FDF4; color:#16A34A; border-color:#BBF7D0; }
    .btn-rekap:hover { background:#DCFCE7; }
    .btn-edit { background:#EFF6FF; color:#1D4ED8; border-color:#BFDBFE; }
    .btn-edit:hover { background:#DBEAFE; }
    .btn-nonaktif { background:#FFF0F0; color:#DC2626; border-color:#FECACA; }
    .btn-nonaktif:hover { background:#FEE2E2; }
    .btn-restore { background:#ECFDF5; color:#15803D; border-color:#A7F3D0; }
    .btn-restore:hover { background:#D1FAE5; }
    .btn-hapus { background:#111; color:#fff; border-color:#111; }
    .btn-hapus:hover { background:#333; }

    .alert-ok  { display:flex; align-items:center; gap:10px; background:#ECFDF5; border-radius:12px; padding:14px 18px; margin-bottom:20px; color:#065F46; font-size:13.5px; font-weight:600; border-left:4px solid #16A34A; }
    .alert-err { background:#FFF0F0; border-radius:12px; padding:14px 18px; margin-bottom:20px; color:#B91C1C; font-size:13.5px; font-weight:600; border-left:4px solid #EF4444; }
    .alert-err ul { margin:6px 0 0; padding-left:18px; font-size:12.5px; font-weight: 500;}
    .page-footer { padding:16px 22px; background:#FAFAF8; border-top:1px solid #EAEBE6; }

    .modal-content { border:none; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,.18); }
    .modal-header  { padding:20px 24px; border-radius:16px 16px 0 0; background:#fff; border-bottom:1px solid #F0F0EC; display: flex; align-items: center; justify-content: space-between; }
    .modal-body    { padding:24px; background: #fff;}
    .modal-footer  { padding:16px 24px; border-radius:0 0 16px 16px; border-top:1px solid #F0F0EC; background:#fff; display:flex; gap:10px; }
    .modal-title   { font-size:16px; font-weight:800; color: #111; display: flex; align-items: center; gap: 8px;}
    .m-label { display:block; font-size:10px; font-weight:800; color:#6B7280; letter-spacing:.05em; text-transform:uppercase; margin-bottom:8px; }
    .m-label .req { color: #DC2626; margin-left: 2px; }
    .m-ctrl  { width:100%; border:1px solid #E5E7EB; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13.5px; background:#fff; padding:11px 14px; color:#111; transition:border-color .2s, box-shadow .2s; }
    .m-ctrl:focus  { border-color:#F5C400; box-shadow:0 0 0 3px rgba(245,196,0,.12); outline:none; }
    .m-ctrl::placeholder { color: #9CA3AF; }
    .btn-cancel { padding:11px 18px; border-radius:9px; background:#F3F4F6; color:#374151; font-size:13.5px; font-weight:700; border:none; cursor:pointer; transition:background .15s; flex:1; }
    .btn-cancel:hover { background:#E5E7EB; }
    .btn-save   { padding:11px 22px; border-radius:9px; background:#111; color:#fff; font-size:13.5px; font-weight:700; border:none; cursor:pointer; transition:background .15s; flex:2; }
    .btn-save:hover { background:#333; }
    .comp-box { background: #F9FAFB; border: 1px solid #EAEBE6; border-radius: 12px; padding: 20px; margin-top: 4px; }

    .mobile-list { display: block; }
    @media (min-width: 769px) { .mobile-list { display: none; } }
    .m-card { background:#fff; border:1px solid #EAEBE6; border-radius:16px; padding:20px; margin: 0 12px 16px; box-shadow:0 2px 8px rgba(0,0,0,0.02); }
    .m-card.trashed { opacity:0.65; background:#FAFAF8; }
    .mc-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
    .mc-pill { font-size:10.5px; font-weight:800; color:#111; background:#fff; padding:5px 14px; border-radius:999px; border:1px solid #E5E7EB; text-transform:uppercase; letter-spacing:0.04em; }
    .mc-pill-role { font-size:10.5px; font-weight:700; color:#4B5563; background:#F9FAFB; padding:5px 14px; border-radius:999px; border:1px solid #E5E7EB; }
    .mc-label { font-size:10px; font-weight:800; color:#6B7280; text-transform:uppercase; letter-spacing:.07em; margin-bottom:6px; display: block; }
    .mc-name { font-size:16px; font-weight:800; color:#111; margin-bottom: 4px;}
    .mc-contact { font-size:12.5px; color:#6B7280; display: flex; align-items: center; gap: 6px; font-weight: 500;}
    .mc-divider { border: none; border-top: 1.5px dashed #E5E7EB; margin: 18px 0; }
    .mc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .mc-val { font-size:14px; font-weight:800; color:#111; }
    .mc-val-muted { font-size:13.5px; font-weight:600; color:#9CA3AF; display: flex; align-items: center; gap:6px;}
    .mc-aksi { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 22px;}
    .mc-btn-rekap { flex: 1; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #F0FDF4; color: #16A34A; border: 1.5px solid #BBF7D0; display: flex; justify-content: center; align-items: center; gap: 6px; text-decoration: none; transition: all .15s;}
    .mc-btn-edit { flex: 1; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #EFF6FF; color: #1D4ED8; border: 1.5px solid #BFDBFE; display: flex; justify-content: center; align-items: center; gap: 6px; text-decoration: none; transition: all .15s;}
    .mc-btn-danger { flex: 1; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #FFF0F0; color: #DC2626; border: 1.5px solid #FECACA; display: flex; justify-content: center; align-items: center; gap: 6px; transition: all .15s;}
    .mc-btn-success { flex: 1; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 800; background: #ECFDF5; color: #16A34A; border: 1.5px solid #A7F3D0; display: flex; justify-content: center; align-items: center; gap: 6px; text-decoration: none; transition: all .15s;}

    @media (max-width: 768px) {
        .header-wrap { flex-direction: column; align-items: stretch; gap: 16px; margin-bottom: 20px;}
        .btn-add { justify-content: center; padding: 14px; font-size: 14px;}
        .filter-card { padding:18px; margin-bottom: 24px; border-radius: 16px;}
        .main-card { border-radius:12px; box-shadow: none; border: none; background: transparent; margin-bottom: 16px;}
        .main-card-header { border-radius: 14px; background: white; border: 1px solid #EAEBE6; margin: 0 12px 16px; padding: 16px 20px;}
        .page-footer { background: transparent; border-top: none; padding: 0 12px; margin-top: 10px;}
        .mc-aksi > * { min-width: calc(50% - 5px); } /* Biar tombol responsif di HP */
    }
</style>

<div class="container-fluid py-3">

    <div class="header-wrap">
        <div>
            <div class="page-title">Manajemen Pegawai</div>
            <p class="page-sub">Kelola master data, jabatan, dan komponen gaji seluruh staf.</p>
        </div>
        @if(Auth::user()->role_id != 1)
        <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-person-plus-fill"></i> Tambah Pegawai
        </button>
        @endif
    </div>

    @if(session('success'))
    <div class="alert-ok"><i class="bi bi-check-circle-fill" style="font-size:18px; flex-shrink:0;"></i>{{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="alert-err">
        <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Gagal Menyimpan Data!</strong>
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="filter-card">
        <form action="{{ route('admin.employees') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label class="filter-label-custom">Pencarian</label>
                <div class="input-with-icon">
                    <input type="text" name="search" class="f-ctrl" placeholder="Cari nama atau No WA..." value="{{ request('search') }}">
                    <i class="bi bi-search"></i>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <label class="filter-label-custom">Kategori</label>
                <select name="kategori" class="f-ctrl">
                    <option value="">Semua Kategori</option>
                    <option value="struktural"  {{ request('kategori')=='struktural'  ?'selected':'' }}>Struktural</option>
                    <option value="dosen_dalam" {{ request('kategori')=='dosen_dalam' ?'selected':'' }}>Dosen Tetap</option>
                    <option value="dosen_luar"  {{ request('kategori')=='dosen_luar'  ?'selected':'' }}>Dosen Luar</option>
                    <option value="cs_satpam"   {{ request('kategori')=='cs_satpam'   ?'selected':'' }}>CS / Satpam</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="filter-label-custom">Hak Akses</label>
                <select name="role" class="f-ctrl">
                    <option value="">Semua Akses</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ request('role')==$role->id ?'selected':'' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-1">
                <button type="submit" class="btn-filter" style="height: 42px;"><i class="bi bi-search"></i> Cari</button>
            </div>
            <div class="col-6 col-md-1">
                <a href="{{ route('admin.employees') }}" class="btn-reset" title="Reset Filter" style="height: 42px;"><i class="bi bi-arrow-clockwise fs-5"></i></a>
            </div>
        </form>
    </div>

    <div class="main-card">
        <div class="main-card-header">
            <div class="section-chip"><i class="bi bi-people-fill" style="color:#111;"></i> Daftar Pegawai Aktif</div>
            <div class="count-chip">Total {{ $employees->count() }} Pegawai</div>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="padding-left: 22px;">Profil & Kontak</th>
                    <th>Kategori & Komponen</th>
                    <th class="th-c">Role Sistem</th>
                    <th class="th-c">Kehadiran</th>
                    <th class="th-c">Masa Kerja</th>
                    @if(Auth::user()->role_id != 1)
                    <th class="th-r" style="padding-right: 22px;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr style="{{ $emp->trashed() ? 'opacity:0.6; background:#FAFAF8;' : '' }}">
                    <td style="padding-left: 22px;">
                        <div style="font-weight:800; color:#111; font-size:14px;">{{ $emp->name }}</div>
                        <div style="font-size:11.5px; color:#6B7280; margin-top:4px; font-weight:500;"><i class="bi bi-whatsapp" style="color:#16A34A; font-size:13px; margin-right:2px;"></i> {{ $emp->phone }}</div>
                    </td>
                    <td>
                        <div style="margin-bottom:6px;"><span class="type-badge">{{ str_replace('_',' ',$emp->kategori_pegawai) }}</span></div>
                        @if($emp->jabatan) <div class="comp-item"><i class="bi bi-diagram-3-fill" style="color:#1D4ED8;"></i> {{ $emp->jabatan->nama }}</div> @endif
                        @if($emp->fungsional) <div class="comp-item"><i class="bi bi-award-fill" style="color:#D97706;"></i> {{ $emp->fungsional->nama }}</div> @endif
                        @if($emp->pendidikan) <div class="comp-item"><i class="bi bi-mortarboard-fill" style="color:#4B5563;"></i> {{ $emp->pendidikan->nama }}</div> @endif
                        @if($emp->tarifSks) <div class="comp-item"><i class="bi bi-book-half" style="color:#059669;"></i> Tarif SKS: Rp {{ number_format($emp->tarifSks->nominal, 0, ',', '.') }}</div> @endif
                    </td>
                    <td class="tc"><span class="pill pill-gray" style="font-size: 10.5px;">{{ $emp->role->name ?? 'Belum Ada Role' }}</span></td>
                    <td class="tc">
                        @if(($emp->hadir_count ?? 0) > 0)
                            <span class="pill pill-green-outline"><i class="bi bi-check-circle-fill"></i> {{ $emp->hadir_count }} Hari</span>
                        @else
                            <span class="pill pill-muted"><i class="bi bi-dash-circle"></i> 0 Hari</span>
                        @endif
                    </td>
                    <td class="tc" style="font-weight:800; font-size:14px;">{{ $emp->masa_kerja_tahun }} Thn</td>
                    
                    @if(Auth::user()->role_id != 1)
                    <td class="tr" style="padding-right: 22px;">
                        <div class="action-wrap">
                            @if($emp->trashed())
                                <span class="pill pill-red-outline mb-1" style="justify-content:center; width: 100%;">Nonaktif</span>
                                <a href="{{ route('admin.employees.restore', $emp->id) }}" class="btn-aksi btn-restore" onclick="return confirm('Aktifkan kembali akun ini?')"><i class="bi bi-arrow-counterclockwise"></i> Aktifkan</a>
                                <form action="{{ route('admin.employees.force_delete', $emp->id) }}" method="POST" style="margin:0;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-aksi btn-hapus" onclick="return confirm('HAPUS PERMANEN? Data tidak bisa dikembalikan!')"><i class="bi bi-trash3-fill"></i> Hapus</button>
                                </form>
                            @else
                                {{-- 👇 TOMBOL REKAP TIMESHEET BARU (DESKTOP) --}}
                                <a href="{{ route('admin.employees.timesheet', $emp->id) }}" class="btn-aksi btn-rekap"><i class="bi bi-calendar-check"></i> Rekap</a>
                                
                                <button class="btn-aksi btn-edit" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $emp->id }}"><i class="bi bi-pencil-square"></i> Edit</button>
                                
                                <form action="{{ route('admin.employees.destroy', $emp->id) }}" method="POST" style="margin:0;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-aksi btn-nonaktif" onclick="return confirm('Nonaktifkan akun ini?')"><i class="bi bi-power"></i> Nonaktif</button>
                                </form>
                            @endif
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr class="empty-row"><td colspan="6"><i class="bi bi-inbox"></i> Belum ada pegawai sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mobile-list">
            @forelse($employees as $emp)
            <div class="m-card" style="{{ $emp->trashed() ? 'opacity:0.65; background:#FAFAF8;' : '' }}">
                <div class="mc-header">
                    <span class="mc-pill">{{ str_replace('_', ' ', $emp->kategori_pegawai) }}</span>
                    <span class="mc-pill-role">{{ $emp->role->name ?? '-' }}</span>
                </div>
                <div>
                    <span class="mc-label">NAMA PEGAWAI</span>
                    <div class="mc-name">{{ $emp->name }} <span style="font-weight:600; font-size:14px; color:#6B7280;">({{ $emp->role->name ?? '-' }})</span></div>
                    <div class="mc-contact"><i class="bi bi-whatsapp" style="color:#16A34A; font-size:14px;"></i> {{ $emp->phone }}</div>
                </div>
                <hr class="mc-divider">
                <div class="mc-grid">
                    <div>
                        <span class="mc-label">MASA KERJA</span>
                        <div class="mc-val">{{ $emp->masa_kerja_tahun }} Tahun</div>
                    </div>
                    <div>
                        <span class="mc-label">KEHADIRAN (BLN INI)</span>
                        <div class="mc-val-muted">
                            @if(($emp->hadir_count ?? 0) > 0)
                                <span style="color:#16A34A; font-weight:700;"><i class="bi bi-check-circle"></i> {{ $emp->hadir_count }} Hari</span>
                            @else
                                - 0 Hari
                            @endif
                        </div>
                    </div>
                </div>
                <hr class="mc-divider">
                <div>
                    <span class="mc-label">KOMPONEN GAJI</span>
                    <div style="font-size:13px; font-weight:600; color:#111;">
                        @if($emp->jabatan) <div class="mb-1"><i class="bi bi-diagram-3-fill text-primary me-2"></i>{{ $emp->jabatan->nama }}</div> @endif
                        @if($emp->fungsional) <div class="mb-1"><i class="bi bi-award-fill text-warning me-2"></i>{{ $emp->fungsional->nama }}</div> @endif
                        @if($emp->pendidikan) <div><i class="bi bi-mortarboard-fill text-secondary me-2"></i>{{ $emp->pendidikan->nama }}</div> @endif
                        @if($emp->tarifSks) <div class="mt-1"><i class="bi bi-book-half text-success me-2"></i>SKS: Rp {{ number_format($emp->tarifSks->nominal, 0, ',', '.') }}</div> @endif
                        @if(!$emp->jabatan && !$emp->fungsional && !$emp->pendidikan && !$emp->tarifSks) <span style="color:#9CA3AF; font-weight:500;">-</span> @endif
                    </div>
                </div>

                @if(Auth::user()->role_id != 1)
                <div class="mc-aksi">
                    @if($emp->trashed())
                        <a href="{{ route('admin.employees.restore', $emp->id) }}" class="mc-btn-success" onclick="return confirm('Aktifkan kembali?')"><i class="bi bi-arrow-counterclockwise"></i> Aktifkan</a>
                        <form action="{{ route('admin.employees.force_delete', $emp->id) }}" method="POST" style="flex:1; margin:0;">
                            @csrf @method('DELETE')
                            <button type="submit" class="mc-btn-danger" style="width:100%; border:1.5px solid #FECACA;" onclick="return confirm('HAPUS PERMANEN?')"><i class="bi bi-trash3-fill"></i> Hapus</button>
                        </form>
                    @else
                        {{-- 👇 TOMBOL REKAP TIMESHEET BARU (MOBILE) --}}
                        <a href="{{ route('admin.employees.timesheet', $emp->id) }}" class="mc-btn-rekap"><i class="bi bi-calendar-check"></i> Rekap</a>
                        
                        <button class="mc-btn-edit" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $emp->id }}"><i class="bi bi-pencil-square"></i> Edit</button>
                        
                        <form action="{{ route('admin.employees.destroy', $emp->id) }}" method="POST" style="flex:1; margin:0;">
                            @csrf @method('DELETE')
                            <button type="submit" class="mc-btn-danger" style="width:100%; border:1.5px solid #FECACA;" onclick="return confirm('Nonaktifkan?')"><i class="bi bi-power"></i> Nonaktifkan</button>
                        </form>
                    @endif
                </div>
                @endif
            </div>
            @empty
            <div class="text-center py-5" style="color: #9CA3AF; margin: 0 12px;"><i class="bi bi-inbox fs-2 d-block mb-2"></i> Belum ada pegawai sesuai filter.</div>
            @endforelse
        </div>

        <div class="page-footer">
            {{ $employees->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

@if(Auth::user()->role_id != 1)

    {{-- MODAL TAMBAH PEGAWAI --}}
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form action="{{ route('admin.employees.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <div class="modal-title"><i class="bi bi-person-plus-fill" style="color:#F5C400; font-size:18px;"></i> Tambah Pegawai Baru</div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="m-label">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" name="name" class="m-ctrl" required>
                        </div>
                        <div class="col-md-6">
                            <label class="m-label">No. WA (Untuk Login) <span class="req">*</span></label>
                            <input type="text" name="phone" class="m-ctrl" placeholder="08..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="m-label">Hak Akses Sistem <span class="req">*</span></label>
                            <select name="role_id" class="m-ctrl" required>
                                @foreach($roles as $role) <option value="{{ $role->id }}">{{ $role->name }}</option> @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="m-label">Kategori Gaji <span class="req">*</span></label>
                            <select name="kategori_pegawai" class="m-ctrl" required>
                                <option value="struktural">Struktural</option>
                                <option value="dosen_dalam">Dosen Tetap</option>
                                <option value="dosen_luar">Dosen Luar (Praktisi)</option>
                                <option value="cs_satpam">CS / Satpam</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="m-label">Masa Kerja Awal (Tahun)</label>
                            <input type="number" name="masa_kerja_tahun" class="m-ctrl" min="0" placeholder="Kosongkan jika < 1 tahun">
                        </div>
                        <div class="col-md-6">
                            <label class="m-label">Password Default <span class="req">*</span></label>
                            <input type="password" name="password" class="m-ctrl" value="Usindo2026" required>
                            <div style="font-size:10px; color:#9CA3AF; margin-top:6px; font-weight:500;">Default: Usindo2026</div>
                        </div>

                        {{-- UI BARU: SETTING HAK AKSES ABSEN --}}
                        <div class="col-12 mt-3">
                            <label class="m-label" style="color:#1D4ED8;"><i class="bi bi-ui-checks-grid me-1"></i> Modul Absensi yang Aktif di Dashboard Pegawai</label>
                            <div style="display:flex; flex-wrap:wrap; gap:16px; padding: 12px 16px; border:1.5px dashed #BFDBFE; border-radius:10px; background:#EFF6FF;">
                                <div style="display:flex; align-items:center; gap:6px;">
                                    <input type="checkbox" name="akses_wfo" id="wfo_new" value="1" checked style="width:16px;height:16px;accent-color:#1D4ED8;">
                                    <label for="wfo_new" style="font-size:12.5px; font-weight:700; margin:0; color:#1E3A8A; cursor:pointer;">Absen Harian WFO</label>
                                </div>
                                <div style="display:flex; align-items:center; gap:6px;">
                                    <input type="checkbox" name="akses_lembur" id="lbr_new" value="1" style="width:16px;height:16px;accent-color:#1D4ED8;">
                                    <label for="lbr_new" style="font-size:12.5px; font-weight:700; margin:0; color:#1E3A8A; cursor:pointer;">Absen Lembur</label>
                                </div>
                                <div style="display:flex; align-items:center; gap:6px;">
                                    <input type="checkbox" name="akses_sks" id="sks_new" value="1" style="width:16px;height:16px;accent-color:#1D4ED8;">
                                    <label for="sks_new" style="font-size:12.5px; font-weight:700; margin:0; color:#1E3A8A; cursor:pointer;">Absen Mengajar (SKS)</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="font-size:14px; font-weight:800; margin: 32px 0 16px; color:#111; display:flex; align-items:center; gap:8px;">
                        <i class="bi bi-folder-fill" style="color:#F5C400; font-size:18px;"></i> Komponen Gaji & Tunjangan
                    </div>
                    
                    <div class="comp-box">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="m-label">Jabatan Struktural</label>
                                <select name="jabatan_id" class="m-ctrl">
                                    <option value="">-- Tidak Ada --</option>
                                    @foreach($struktural as $s)<option value="{{ $s->id }}">{{ $s->nama }}</option>@endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="m-label">Jabatan Fungsional</label>
                                <select name="fungsional_id" class="m-ctrl">
                                    <option value="">-- Tidak Ada --</option>
                                    @foreach($fungsional as $f)<option value="{{ $f->id }}">{{ $f->nama }}</option>@endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="m-label">Pendidikan Terakhir</label>
                                <select name="pendidikan_id" class="m-ctrl">
                                    <option value="">-- Tidak Ada --</option>
                                    @foreach($pendidikan as $p)<option value="{{ $p->id }}">{{ $p->nama }}</option>@endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6 mt-3">
                                <label class="m-label">Tarif Mengajar (SKS)</label>
                                <select name="tarif_sks_id" class="m-ctrl">
                                    <option value="">-- Tidak Ada / Kosongkan --</option>
                                    @foreach($tarif_sks as $sks)
                                        <option value="{{ $sks->id }}">{{ $sks->nama }} (Rp {{ number_format($sks->nominal, 0, ',', '.') }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="m-label">Potongan Pajak PPh (%)</label>
                                <input type="number" step="0.01" name="pph_persen" class="m-ctrl" min="0" max="100" placeholder="Contoh: 2.5 atau 5">
                            </div>

                            <div class="col-12 mt-2">
                                <div style="display:flex; align-items:center; gap:8px; padding: 12px 14px; border:1px solid #E5E7EB; border-radius:8px; background:#fff;">
                                    <input type="checkbox" name="potong_bpjs" id="bpjs_new" style="width: 18px; height: 18px; accent-color: #111; cursor: pointer;">
                                    <label for="bpjs_new" style="font-size:13px; font-weight:600; color:#111; cursor:pointer; margin:0;">Aktifkan Potongan BPJS Ketenagakerjaan</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-save">Simpan Pegawai Baru</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT PEGAWAI --}}
    @foreach($employees as $emp)
        @if(!$emp->trashed())
        <div class="modal fade" id="modalEdit{{ $emp->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <form action="{{ route('admin.employees.update', $emp->id) }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <div class="modal-title"><i class="bi bi-pencil-square" style="color:#1D4ED8; font-size:18px;"></i> Edit Pegawai: {{ $emp->name }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    
                    <div class="modal-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="m-label">Nama Lengkap <span class="req">*</span></label>
                                <input type="text" name="name" class="m-ctrl" value="{{ $emp->name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="m-label">No. WA (Untuk Login) <span class="req">*</span></label>
                                <input type="text" name="phone" class="m-ctrl" value="{{ $emp->phone }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="m-label">Hak Akses Sistem <span class="req">*</span></label>
                                <select name="role_id" class="m-ctrl">
                                    @foreach($roles as $role) <option value="{{ $role->id }}" {{ $emp->role_id==$role->id?'selected':'' }}>{{ $role->name }}</option> @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="m-label">Kategori Gaji <span class="req">*</span></label>
                                <select name="kategori_pegawai" class="m-ctrl">
                                    <option value="struktural"  {{ $emp->kategori_pegawai=='struktural'  ?'selected':'' }}>Struktural</option>
                                    <option value="dosen_dalam" {{ $emp->kategori_pegawai=='dosen_dalam' ?'selected':'' }}>Dosen Tetap</option>
                                    <option value="dosen_luar"  {{ $emp->kategori_pegawai=='dosen_luar'  ?'selected':'' }}>Dosen Luar (Praktisi)</option>
                                    <option value="cs_satpam"   {{ $emp->kategori_pegawai=='cs_satpam'   ?'selected':'' }}>CS / Satpam</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="m-label">Masa Kerja (Tahun)</label>
                                <input type="number" name="masa_kerja_tahun" class="m-ctrl" value="{{ $emp->masa_kerja_tahun }}" min="0">
                            </div>
                            @if(Auth::user()->role_id == 8)
                            <div class="col-md-6">
                                <label class="m-label text-danger">Reset Password (Admin Only)</label>
                                <input type="password" name="password" class="m-ctrl danger" placeholder="Kosongkan jika tidak diubah">
                            </div>
                            @endif

                            {{-- UI BARU: SETTING HAK AKSES ABSEN (EDIT) --}}
                            <div class="col-12 mt-3">
                                <label class="m-label" style="color:#1D4ED8;"><i class="bi bi-ui-checks-grid me-1"></i> Modul Absensi yang Aktif di Dashboard Pegawai</label>
                                <div style="display:flex; flex-wrap:wrap; gap:16px; padding: 12px 16px; border:1.5px dashed #BFDBFE; border-radius:10px; background:#EFF6FF;">
                                    <div style="display:flex; align-items:center; gap:6px;">
                                        <input type="checkbox" name="akses_wfo" id="wfo_edit_{{ $emp->id }}" value="1" {{ $emp->akses_wfo ? 'checked' : '' }} style="width:16px;height:16px;accent-color:#1D4ED8;">
                                        <label for="wfo_edit_{{ $emp->id }}" style="font-size:12.5px; font-weight:700; margin:0; color:#1E3A8A; cursor:pointer;">Absen Harian WFO</label>
                                    </div>
                                    <div style="display:flex; align-items:center; gap:6px;">
                                        <input type="checkbox" name="akses_lembur" id="lbr_edit_{{ $emp->id }}" value="1" {{ $emp->akses_lembur ? 'checked' : '' }} style="width:16px;height:16px;accent-color:#1D4ED8;">
                                        <label for="lbr_edit_{{ $emp->id }}" style="font-size:12.5px; font-weight:700; margin:0; color:#1E3A8A; cursor:pointer;">Absen Lembur</label>
                                    </div>
                                    <div style="display:flex; align-items:center; gap:6px;">
                                        <input type="checkbox" name="akses_sks" id="sks_edit_{{ $emp->id }}" value="1" {{ $emp->akses_sks ? 'checked' : '' }} style="width:16px;height:16px;accent-color:#1D4ED8;">
                                        <label for="sks_edit_{{ $emp->id }}" style="font-size:12.5px; font-weight:700; margin:0; color:#1E3A8A; cursor:pointer;">Absen Mengajar (SKS)</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="font-size:14px; font-weight:800; margin: 32px 0 16px; color:#111; display:flex; align-items:center; gap:8px;">
                            <i class="bi bi-folder-fill" style="color:#F5C400; font-size:18px;"></i> Komponen Gaji & Tunjangan
                        </div>
                        <div class="comp-box">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <label class="m-label">Jabatan Struktural</label>
                                    <select name="jabatan_id" class="m-ctrl">
                                        <option value="">-- Tidak Ada --</option>
                                        @foreach($struktural as $s)<option value="{{ $s->id }}" {{ $emp->jabatan_id==$s->id?'selected':'' }}>{{ $s->nama }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="m-label">Jabatan Fungsional</label>
                                    <select name="fungsional_id" class="m-ctrl">
                                        <option value="">-- Tidak Ada --</option>
                                        @foreach($fungsional as $f)<option value="{{ $f->id }}" {{ $emp->fungsional_id==$f->id?'selected':'' }}>{{ $f->nama }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="m-label">Pendidikan Terakhir</label>
                                    <select name="pendidikan_id" class="m-ctrl">
                                        <option value="">-- Tidak Ada --</option>
                                        @foreach($pendidikan as $p)<option value="{{ $p->id }}" {{ $emp->pendidikan_id==$p->id?'selected':'' }}>{{ $p->nama }}</option>@endforeach
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mt-3">
                                    <label class="m-label">Tarif Mengajar (SKS)</label>
                                    <select name="tarif_sks_id" class="m-ctrl">
                                        <option value="">-- Tidak Ada / Kosongkan --</option>
                                        @foreach($tarif_sks as $sks)
                                            <option value="{{ $sks->id }}" {{ $emp->tarif_sks_id == $sks->id ? 'selected' : '' }}>
                                                {{ $sks->nama }} (Rp {{ number_format($sks->nominal, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mt-3">
                                    <label class="m-label">Potongan Pajak PPh (%)</label>
                                    <input type="number" step="0.01" name="pph_persen" class="m-ctrl" value="{{ $emp->pph_persen }}" min="0" max="100" placeholder="Contoh: 2.5">
                                </div>

                                <div class="col-12 mt-2">
                                    <div style="display:flex; align-items:center; gap:8px; padding: 12px 14px; border:1px solid #E5E7EB; border-radius:8px; background:#fff;">
                                        <input type="checkbox" name="potong_bpjs" id="bpjs_{{ $emp->id }}" {{ $emp->potong_bpjs?'checked':'' }} style="width: 18px; height: 18px; accent-color: #111; cursor: pointer;">
                                        <label for="bpjs_{{ $emp->id }}" style="font-size:13px; font-weight:600; color:#111; cursor:pointer; margin:0;">Aktifkan Potongan BPJS Ketenagakerjaan</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-save">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    @endforeach

@endif

<script>
    function cekKategoriFungsional(selectKategori, selectFungsional) {
        if (selectKategori.value === 'cs_satpam') {
            selectFungsional.value = '';
            selectFungsional.disabled = true;
        } else {
            selectFungsional.disabled = false;
        }
    }
    
    document.addEventListener('DOMContentLoaded', function () {
        var katTambah  = document.querySelector('#modalTambah select[name="kategori_pegawai"]');
        var fungTambah = document.querySelector('#modalTambah select[name="fungsional_id"]');
        if (katTambah && fungTambah) {
            katTambah.addEventListener('change', function () { cekKategoriFungsional(katTambah, fungTambah); });
            cekKategoriFungsional(katTambah, fungTambah);
        }
    
        document.querySelectorAll('form.modal-content').forEach(function (form) {
            var katEdit  = form.querySelector('select[name="kategori_pegawai"]');
            var fungEdit = form.querySelector('select[name="fungsional_id"]');
            if (katEdit && fungEdit) {
                katEdit.addEventListener('change', function () { cekKategoriFungsional(katEdit, fungEdit); });
                cekKategoriFungsional(katEdit, fungEdit);
            }
        });
    });
</script>

@endsection