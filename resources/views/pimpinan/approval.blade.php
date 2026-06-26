@extends('layouts.app')

@section('content')

<style>
    .filter-card {
        background: #fff; border: 1px solid #EAEBE6; border-radius: 14px;
        padding: 18px 20px; margin-bottom: 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .filter-card .form-control {
        border: 1.5px solid #E8EBF0; border-radius: 9px;
        font-family: 'Poppins', sans-serif; font-size: 13px;
        background: #F9FAFB; padding: 9px 12px; color: #111;
        transition: border-color .2s, box-shadow .2s;
    }
    
    .filter-card .form-select {
        border: 1.5px solid #E8EBF0; border-radius: 9px;
        font-family: 'Poppins', sans-serif; font-size: 13px;
        background-color: #F9FAFB; padding: 9px 12px; color: #111;
        transition: border-color .2s, box-shadow .2s;
        /* 👇 Ini yang bikin panah ke bawahnya muncul lagi */
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='3 5 7 10 11 5'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 36px;
        cursor: pointer;
    }
    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #F5C400; box-shadow: 0 0 0 3px rgba(245,196,0,0.12);
        outline: none; background-color: #fff;
    
    }
    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #F5C400; box-shadow: 0 0 0 3px rgba(245,196,0,0.12);
        outline: none; background: #fff;
    }
    .btn-filter {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 9px 20px; border-radius: 9px;
        background: #F5C400; color: #000;
        font-size: 13px; font-weight: 700; border: none;
        cursor: pointer; width: 100%; justify-content: center;
        transition: background .15s; font-family: 'Poppins', sans-serif;
    }
    .btn-filter:hover { background: #E8B800; }

    /* ── Hero anggaran card ── */
    .anggaran-card {
        background: #111;
        border-radius: 16px;
        padding: 32px;
        position: relative; overflow: hidden;
        color: #fff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.18);
    }
    .anggaran-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #F5C400, #FFD84D, #F5C400);
    }
    .anggaran-card .deco-icon {
        position: absolute; right: 24px; top: 50%;
        transform: translateY(-50%);
        font-size: 80px; opacity: 0.06; pointer-events: none;
    }
    .anggaran-label {
        font-size: 10px; font-weight: 700; letter-spacing: 0.12em;
        text-transform: uppercase; color: #F5C400; margin-bottom: 10px;
    }
    .anggaran-amount {
        font-size: clamp(22px, 5vw, 36px);
        font-weight: 800; letter-spacing: -1px;
        line-height: 1; margin-bottom: 8px;
    }
    .anggaran-period {
        font-size: 12px; color: rgba(255,255,255,0.45); margin: 0;
    }

    /* ── Action card ── */
    .action-card {
        background: #fff; border: 1px solid #EAEBE6;
        border-radius: 16px; padding: 28px;
        text-align: center; height: 100%;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center; gap: 10px;
    }
    .action-card-icon { font-size: 44px; line-height: 1; }
    .action-card h5 { font-weight: 700; color: #111; font-size: 15px; margin: 0; }
    .action-card p  { font-size: 12px; color: #9CA3AF; margin: 0; }

    .btn-approve-all {
        width: 100%; padding: 13px 20px;
        border-radius: 10px; font-weight: 700;
        font-size: 13px; letter-spacing: 0.06em;
        font-family: 'Poppins', sans-serif;
        background: #DC2626; color: #fff; border: none;
        cursor: pointer; transition: background .15s, transform .15s, box-shadow .15s;
        display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-approve-all:hover {
        background: #B91C1C; transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(220,38,38,0.3);
    }

    /* ── Success alert ── */
    .success-alert {
        display: flex; align-items: center; gap: 14px;
        background: #ECFDF5; border-radius: 14px;
        padding: 20px 24px; margin-bottom: 24px;
        border-left: 4px solid #16A34A;
    }
    .success-alert .alert-ico { font-size: 2rem; color: #16A34A; flex-shrink: 0; }
    .success-alert h5 { font-weight: 700; color: #065F46; margin-bottom: 2px; font-size: 15px; }
    .success-alert p  { margin: 0; font-size: 13px; color: #047857; }

    /* ── Table card ── */
    .main-card {
        background: #fff; border: 1px solid #EAEBE6; border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04), 0 8px 28px rgba(0,0,0,0.04);
        margin-bottom: 32px;
    }
    .main-card-header {
        padding: 16px 22px; border-bottom: 1px solid #F0F0EC;
    }
    .section-chip {
        display: inline-flex; align-items: center; gap: 6px;
        background: #F3F4F6; border-radius: 8px; padding: 5px 12px;
        font-size: 10.5px; font-weight: 700; color: #6B7280;
        letter-spacing: 0.1em; text-transform: uppercase;
    }

    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead th {
        background: #F9FAFB; border-bottom: 1px solid #EAEBE6;
        font-size: 10.5px; font-weight: 700; color: #9CA3AF;
        letter-spacing: 0.08em; text-transform: uppercase;
        padding: 12px 18px; text-align: center; white-space: nowrap;
    }
    .data-table tbody tr { border-bottom: 1px solid #F4F4F2; transition: background .15s; }
    .data-table tbody tr:hover { background: #FAFAF8; }
    .data-table tbody td { padding: 14px 18px; vertical-align: middle; }
    .data-table tbody tr:last-child { border-bottom: none; }

    .pill {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 600;
    }
    .pill-green  { background: #ECFDF5; color: #065F46; }
    .pill-yellow { background: #FFFBEB; color: #92400E; }

    .page-footer { padding: 16px 22px; background: #FAFAF8; border-top: 1px solid #EAEBE6; }
    .page-title  { font-size: 1.4rem; font-weight: 800; letter-spacing: -0.4px; color: #111; margin-bottom: 4px; }
    .page-sub    { font-size: 0.85rem; color: #6B7280; margin: 0; }
    .empty-row td { padding: 48px 16px; text-align: center; color: #9CA3AF; font-size: 13.5px; }
    .empty-row i  { font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4; }

    /* ── RESPONSIVE ── */
    @media (max-width: 768px) {
        .anggaran-card { padding: 22px 20px; }
        .anggaran-card .deco-icon { font-size: 50px; opacity: 0.05; right: 12px; }
        .action-card { padding: 20px; }

        .data-table thead { display: none; }
        .data-table tbody tr {
            display: block; background: #fff;
            border: 1px solid #EAEBE6; border-radius: 12px;
            margin: 10px 12px; padding: 14px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .data-table tbody td {
            display: flex; align-items: flex-start;
            gap: 10px; padding: 7px 0; border: none; font-size: 13px;
        }
        .data-table tbody td::before {
            content: attr(data-label);
            font-size: 10px; font-weight: 700; color: #9CA3AF;
            letter-spacing: 0.07em; text-transform: uppercase;
            min-width: 80px; padding-top: 2px; flex-shrink: 0;
        }
        .filter-card { padding: 14px; }
        .main-card { border-radius: 12px; }
    }
</style>

{{-- ── Page header ── --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <div class="page-title">Panel Persetujuan</div>
        <p class="page-sub">Review dan otorisasi anggaran gaji sebelum diteruskan ke Bank.</p>
    </div>
</div>

{{-- ── Success alert ── --}}
@if(session('success'))
    <div class="success-alert">
        <div class="alert-ico"><i class="bi bi-patch-check-fill"></i></div>
        <div>
            <h5>Otorisasi Berhasil!</h5>
            <p>{{ session('success') }}</p>
        </div>
    </div>
@endif

{{-- ── Filter ── --}}
<div class="filter-card">
    <form action="{{ route('pimpinan.approval') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-12 col-sm-6 col-md-3">
            <input type="text" name="search" class="form-control" placeholder="Cari nama pegawai..." value="{{ request('search') }}">
        </div>
        <div class="col-6 col-sm-6 col-md-3">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                <option value="struktural"   {{ request('kategori') == 'struktural'   ? 'selected' : '' }}>Struktural</option>
                <option value="dosen_dalam"  {{ request('kategori') == 'dosen_dalam'  ? 'selected' : '' }}>Dosen Tetap</option>
                <option value="dosen_luar"   {{ request('kategori') == 'dosen_luar'   ? 'selected' : '' }}>Dosen Luar</option>
                <option value="cs_satpam"    {{ request('kategori') == 'cs_satpam'    ? 'selected' : '' }}>CS / Satpam</option>
            </select>
        </div>
        <div class="col-6 col-sm-6 col-md-2">
            <select name="bulan" class="form-select">
                @for($i=1; $i<=12; $i++)
                    <option value="{{ $i }}" {{ ($bulan ?? date('m')) == $i ? 'selected' : '' }}>Bulan {{ $i }}</option>
                @endfor
            </select>
        </div>
        <div class="col-6 col-sm-6 col-md-2">
            <select name="tahun" class="form-select">
                @for($t = date('Y')-1; $t <= date('Y')+1; $t++)
                    <option value="{{ $t }}" {{ ($tahun ?? date('Y')) == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endfor
            </select>
        </div>
        <div class="col-6 col-md-2">
            <button type="submit" class="btn-filter">
                <i class="bi bi-search"></i> Cari
            </button>
        </div>

{{-- ── Anggaran + Action cards ── --}}
<div class="row g-4 mb-4">
    <div class="col-12 col-md-8">
        <div class="anggaran-card">
            <i class="bi bi-safe2 deco-icon"></i>
            <div class="anggaran-label">Total Anggaran Gaji (Hasil Filter)</div>
            <div class="anggaran-amount">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</div>
            <p class="anggaran-period">Untuk periode pencairan Bulan {{ $bulan }} / {{ $tahun }}</p>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="action-card">
            @if($totalDraft > 0)
                @php $formatAnggaran = number_format($totalAnggaran, 0, ',', '.'); @endphp
                <div class="action-card-icon" style="color:#DC2626;">
                    <i class="bi bi-file-earmark-lock"></i>
                </div>
                <h5>{{ $totalDraft }} Pegawai Menunggu ACC</h5>
                <p>Klik tombol di bawah untuk menyetujui semua pencairan</p>
                <form action="{{ route('pimpinan.approve.all') }}" method="POST" style="width:100%;">
                    @csrf
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <button type="submit" class="btn-approve-all"
                        onclick="return confirm('Apakah Anda yakin menyetujui pencairan Rp {{ $formatAnggaran }}?')">
                        <i class="bi bi-pen-fill"></i> Setujui &amp; Cairkan Semua
                    </button>
                </form>
            @else
                <div class="action-card-icon" style="color:#16A34A;">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <h5>Semua Telah Disetujui</h5>
                <p>Menunggu Admin Keuangan memproses ke Bank.</p>
            @endif
        </div>
    </div>
</div>

{{-- ── Payroll table ── --}}
<div class="main-card">
    <div class="main-card-header">
        <div class="section-chip"><i class="bi bi-receipt" style="font-size:12px;"></i> Rincian Gaji Pegawai</div>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Pegawai</th>
                    <th>Kategori</th>
                    <th>Total Take Home Pay</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $pay)
                <tr>
                    <td data-label="Nama" style="font-weight:600; color:#111; font-size:13px;">
                        {{ $pay->user->name }}
                    </td>
                    <td data-label="Kategori" style="text-align:center;">
                        <span style="font-size:11px; font-weight:600; color:#9CA3AF; text-transform:uppercase; letter-spacing:0.06em;">
                            {{ str_replace('_', ' ', $pay->kategori_pegawai) }}
                        </span>
                    </td>
                    <td data-label="Take Home Pay" style="text-align:center; font-weight:700; color:#111; font-size:14px; white-space:nowrap;">
                        Rp {{ number_format($pay->total_take_home_pay, 0, ',', '.') }}
                    </td>
                    <td data-label="Status" style="text-align:center;">
                        @if(in_array($pay->status_pencairan, ['draft_keuangan', 'pending_warek']))
                            <span style="color:#D97706; font-weight:700; font-size:13px; display:inline-flex; align-items:center; gap:6px;">
                                <i class="bi bi-clock-history" style="font-size:15px;"></i> Menunggu
                            </span>
                        @else
                            <span style="color:#16A34A; font-weight:700; font-size:13px; display:inline-flex; align-items:center; gap:6px;">
                                <i class="bi bi-check2-all" style="font-size:16px;"></i> Disetujui
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="4"><i class="bi bi-inbox"></i> Belum ada data gaji sesuai filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="page-footer">
        {{ $payrolls->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection