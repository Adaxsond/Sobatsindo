@extends('layouts.app')

@section('content')

<style>
    /* ── Shared page styles ── */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    
    * { box-sizing: border-box; }
    body, input, select, textarea, button { font-family: 'Poppins', sans-serif; -webkit-font-smoothing: antialiased; }

    .page-title { font-size: 1.4rem; font-weight: 800; letter-spacing: -0.4px; color: #111; margin-bottom: 4px; }
    .page-sub   { font-size: 0.85rem; color: #6B7280; margin: 0; }
    .header-wrap { margin-bottom: 24px; }

    /* ── Alerts ── */
    .alert-ok  { display:flex; align-items:center; gap:10px; background:#ECFDF5; border-radius:12px; padding:14px 18px; margin-bottom:24px; color:#065F46; font-size:13.5px; font-weight:600; border-left:4px solid #16A34A; }
    .alert-err { background:#FFF0F0; border-radius:12px; padding:14px 18px; margin-bottom:24px; color:#B91C1C; font-size:13.5px; font-weight:600; border-left:4px solid #EF4444; }
    .alert-err ul { margin:6px 0 0; padding-left:18px; font-size:12.5px; font-weight: 500;}

    /* ── Main card (Form & Table Container) ── */
    .main-card { background:#fff; border:1px solid #EAEBE6; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.02); margin-bottom:24px; height: 100%; }
    .main-card-header { padding:16px 20px; border-bottom:1px solid #F0F0EC; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; background:#FAFAF8; }
    .section-chip { display:inline-flex; align-items:center; gap:8px; background:#F3F4F6; border-radius:8px; padding:6px 14px; font-size:11px; font-weight:800; color:#4B5563; letter-spacing:.05em; text-transform:uppercase; }
    .count-chip   { display:inline-flex; align-items:center; background:#EFF6FF; border:1px solid #BFDBFE; border-radius:8px; padding:6px 14px; font-size:11.5px; font-weight:700; color:#1D4ED8; }

    /* ── Form Controls & Search ── */
    .f-label { font-size: 10.5px; font-weight: 800; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; display: block; }
    .f-ctrl { background: #F9FAFB; border: 1.5px solid #E5E7EB; border-radius: 9px; font-size: 13px; font-weight: 500; padding: 11px 14px; color: #111; width: 100%; transition: all 0.2s; }
    .f-ctrl:focus { border-color: #F5C400; box-shadow: 0 0 0 3px rgba(245,196,0,.12); outline: none; background: #fff;}
    
    .input-with-icon { position: relative; width: 100%; }
    .input-with-icon i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9CA3AF; font-size: 15px; pointer-events: none; }
    .input-with-icon .f-ctrl { padding-left: 38px; }
    .input-with-icon:focus-within i { color: #F5C400; }

    .btn-save { padding:11px 22px; border-radius:9px; background:#111; color:#fff; font-size:13.5px; font-weight:700; border:none; cursor:pointer; transition:background .15s; width: 100%; display: flex; justify-content: center; align-items: center; gap: 8px;}
    .btn-save:hover { background:#333; }
    
    .btn-filter { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:11px 16px; border-radius:9px; background:#F5C400; color:#000; font-size:13px; font-weight:700; border:none; cursor:pointer; font-family:'Poppins',sans-serif; transition:background .15s; }
    .btn-filter:hover { background:#E8B800; }
    .btn-reset { display:inline-flex; align-items:center; justify-content:center; padding:11px 14px; border-radius:9px; background:#F3F4F6; color:#374151; border:1px solid #E5E7EB; transition:background .15s; text-decoration:none; }
    .btn-reset:hover { background:#E5E7EB; color:#111; }

    /* ── Table (Desktop only) ── */
    .data-table { width:100%; border-collapse:collapse; display: none; }
    @media (min-width: 769px) { .data-table { display: table; } }
    .data-table thead { position: sticky; top: 0; z-index: 2; }
    .data-table thead th { background:#FAFAF8; border-bottom:1px solid #EAEBE6; font-size:10.5px; font-weight:800; color:#6B7280; letter-spacing:.08em; text-transform:uppercase; padding:14px 20px; white-space:nowrap; }
    .data-table thead th.th-c { text-align:center; }
    .data-table thead th.th-r { text-align:right; padding-right:20px; }
    .data-table tbody tr { border-bottom:1px dashed #E5E7EB; transition:background .1s; }
    .data-table tbody tr:hover { background:#FAFAF8; }
    .data-table tbody td { padding:16px 20px; vertical-align:middle; font-size:13.5px; color:#111; }
    .data-table tbody tr:last-child td { border-bottom:none; }
    .tc { text-align:center; }
    .tr { text-align:right; }

    .empty-row td { padding:52px 16px; text-align:center; color:#9CA3AF; font-size:13px; }

    /* ── Pills & Buttons ── */
    .pill-sks { display:inline-flex; align-items:center; justify-content:center; gap:5px; background:#FEF3C7; color:#D97706; border:1px solid #FDE68A; padding:5px 12px; border-radius:8px; font-size:11.5px; font-weight:800; text-transform:uppercase; letter-spacing: 0.05em;}
    
    .btn-hapus { display:inline-flex; align-items:center; justify-content:center; padding:8px 12px; border-radius:8px; font-size:13px; font-weight:800; cursor:pointer; background:#FFF0F0; color:#DC2626; border:1.5px solid #FECACA; text-decoration:none; transition:all .15s; }
    .btn-hapus:hover { background:#FEE2E2; }

    /* ═══════════════════════════════════
       MOBILE CARDS (Responsive)
    ═══════════════════════════════════ */
    .mobile-list { display: block; padding: 12px 16px; }
    @media (min-width: 769px) { .mobile-list { display: none; } }

    .m-card { background:#fff; border:1px solid #EAEBE6; border-radius:14px; padding:18px; margin-bottom:16px; box-shadow:0 2px 6px rgba(0,0,0,0.02); display: flex; justify-content: space-between; align-items: center; gap: 12px;}
    
    .mc-info { flex: 1; }
    .mc-name { font-size:15px; font-weight:800; color:#111; margin-bottom: 6px; line-height: 1.3;}
    .mc-aksi { display: flex; align-items: center; gap: 10px; }

    @media (max-width: 768px) {
        .main-card { border-radius:12px; box-shadow: none; border: none; background: transparent; margin-bottom: 16px; height: auto;}
        .main-card-header { border-radius: 14px 14px 0 0; background: white; border: 1px solid #EAEBE6; border-bottom: none; margin: 0; padding: 16px;}
        .search-mobile-wrapper { border-radius: 0 0 14px 14px; border: 1px solid #EAEBE6; border-top: none; background: white; margin-bottom: 16px;}
        .col-left-form { margin-bottom: 24px; }
        .mobile-list { padding: 0; } 
    }
</style>

<div class="container-fluid py-3">

    {{-- ── Header ── --}}
    <div class="header-wrap">
        <div>
            <div class="page-title">Master Data Mata Kuliah</div>
            <p class="page-sub">Kelola senarai mata kuliah dan SKS untuk keperluan absensi Dosen Luar (Praktisi).</p>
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
        <div>
            <ul style="margin: 0; padding-left: 0; list-style: none;">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    </div>
    @endif

    <div class="row g-4">
        
        {{-- ══════════════════════════════════════
             KOLOM KIRI: FORM TAMBAH MATKUL
        ══════════════════════════════════════ --}}
        <div class="col-lg-4 col-md-5 col-left-form">
            <div class="main-card">
                <div class="main-card-header">
                    <div class="section-chip"><i class="bi bi-plus-circle-fill" style="color:#111;"></i> Tambah Matkul</div>
                </div>
                <div style="padding: 24px;">
                    <form action="{{ route('admin.matkul.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="f-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                            <input type="text" name="nama_matkul" class="f-ctrl" placeholder="Contoh: Sistem Basis Data" required>
                        </div>
                        <div class="mb-4">
                            <label class="f-label">Jumlah SKS <span class="text-danger">*</span></label>
                            <input type="number" name="sks" class="f-ctrl" placeholder="Contoh: 3" required min="1">
                        </div>
                        <button type="submit" class="btn-save">
                            <i class="bi bi-save2-fill" style="color:#F5C400;"></i> Simpan Mata Kuliah
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════
             KOLOM KANAN: DAFTAR DATA & PENCARIAN
        ══════════════════════════════════════ --}}
        <div class="col-lg-8 col-md-7">
            <div class="main-card">
                
                {{-- Header Card Kanan --}}
                <div class="main-card-header">
                    <div class="section-chip"><i class="bi bi-journal-bookmark-fill" style="color:#111;"></i> Daftar Mata Kuliah</div>
                    <div class="count-chip">Total: {{ count($matkuls) }} Data</div>
                </div>

                {{-- FORM PENCARIAN (Menyatu di bawah header) --}}
                <div class="search-mobile-wrapper" style="padding: 16px 20px; border-bottom: 1px solid #EAEBE6; background: #FAFAF8;">
                    <form action="{{ url()->current() }}" method="GET" class="d-flex gap-2">
                        <div class="input-with-icon" style="flex: 1;">
                            <input type="text" name="search" class="f-ctrl" placeholder="Cari nama mata kuliah..." value="{{ request('search') }}">
                            <i class="bi bi-search"></i>
                        </div>
                        <button type="submit" class="btn-filter" style="width: auto;">Cari</button>
                        @if(request('search'))
                            <a href="{{ url()->current() }}" class="btn-reset" style="width: auto;" title="Reset Pencarian"><i class="bi bi-arrow-clockwise"></i></a>
                        @endif
                    </form>
                </div>

                {{-- DESKTOP: TABLE (Scrollable) --}}
                <div style="max-height: 480px; overflow-y: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="padding-left: 24px;">Nama Mata Kuliah</th>
                                <th class="th-c">Jumlah SKS</th>
                                <th class="th-r" style="padding-right: 24px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($matkuls as $mk)
                            <tr>
                                <td style="font-weight:700; color:#111; font-size:14px; padding-left: 24px;">
                                    {{ $mk->nama_matkul }}
                                </td>
                                <td class="tc">
                                    <span class="pill-sks">{{ $mk->sks }} SKS</span>
                                </td>
                                <td class="tr" style="padding-right: 24px;">
                                    <form action="{{ route('admin.matkul.destroy', $mk->id) }}" method="POST" onsubmit="return confirm('Hapus mata kuliah ini?');" style="margin:0; display:inline-block;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-hapus" title="Hapus"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row">
                                <td colspan="3">
                                    <i class="bi bi-search d-block fs-1 mb-3 opacity-25"></i>
                                    Mata kuliah tidak ditemukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE: LIST CARDS --}}
                <div class="mobile-list">
                    @forelse($matkuls as $mk)
                    <div class="m-card">
                        <div class="mc-info">
                            <div class="mc-name">{{ $mk->nama_matkul }}</div>
                            <span class="pill-sks">{{ $mk->sks }} SKS</span>
                        </div>
                        <div class="mc-aksi">
                            <form action="{{ route('admin.matkul.destroy', $mk->id) }}" method="POST" onsubmit="return confirm('Hapus mata kuliah ini?');" style="margin:0;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-hapus" style="padding: 10px 14px;"><i class="bi bi-trash3-fill"></i></button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5" style="color: #9CA3AF; background: white; border-radius: 14px; border: 1px solid #EAEBE6;">
                        <i class="bi bi-search fs-1 d-block mb-3 opacity-25"></i>
                        Mata kuliah tidak ditemukan.
                    </div>
                    @endforelse
                </div>

            </div>
        </div>

    </div>

</div>

@endsection