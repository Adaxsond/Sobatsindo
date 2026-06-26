@extends('layouts.app')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap');

*, *::before, *::after { box-sizing: border-box; }
body, input, select, textarea, button { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }

/* ── Page Layout ── */
.ep-wrap { padding: 20px 16px 40px; max-width: 1200px; margin: 0 auto; }

.ep-header { margin-bottom: 22px; }
.ep-title  { font-size: 20px; font-weight: 800; color: #111; letter-spacing: -0.4px; margin-bottom: 3px; }
.ep-sub    { font-size: 12.5px; color: #6B7280; margin: 0; }

/* ── Alerts ── */
.ep-alert { display: flex; align-items: center; gap: 10px; border-radius: 10px; padding: 13px 16px; margin-bottom: 18px; font-size: 13px; font-weight: 600; }
.ep-alert-ok  { background: #ECFDF5; border-left: 3px solid #16A34A; color: #065F46; }
.ep-alert-err { background: #FFF0F0; border-left: 3px solid #EF4444; color: #B91C1C; }
.ep-alert i   { font-size: 16px; flex-shrink: 0; }

/* ── Hero Banner ── */
.ep-hero { border-radius: 14px; background: #111827; overflow: hidden; margin-bottom: 20px; position: relative; }
.ep-hero-bar { height: 3px; background: linear-gradient(90deg, #FBBF24, #FDE68A, #FBBF24); }
.ep-hero-body { padding: 22px 24px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
.ep-hero-deco { position: absolute; right: 200px; top: 50%; transform: translateY(-50%); font-size: 90px; opacity: 0.04; pointer-events: none; line-height: 1; }
.ep-hero h4 { font-size: 15px; font-weight: 700; color: #fff; margin-bottom: 5px; }
.ep-hero p  { font-size: 12px; color: rgba(255,255,255,0.5); margin: 0; line-height: 1.6; max-width: 420px; }
.ep-hero-actions { flex-shrink: 0; display: flex; flex-direction: column; align-items: flex-end; gap: 6px; }

.btn-dl { display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; border-radius: 8px; background: #FBBF24; color: #000; font-size: 13px; font-weight: 700; border: none; cursor: pointer; font-family: 'Inter', sans-serif; transition: background .15s, transform .15s; white-space: nowrap; }
.btn-dl:hover { background: #F59E0B; transform: translateY(-1px); }
.btn-dl-locked { background: #374151; color: #6B7280; cursor: not-allowed; }
.ep-hero-note { font-size: 11px; color: rgba(255,255,255,0.45); }

/* ── Filter Card ── */
.ep-filter { background: #fff; border: 1px solid #E5E7EB; border-radius: 12px; padding: 16px 18px; margin-bottom: 20px; }
.fl-grid { display: grid; grid-template-columns: 1fr 1fr 130px 130px auto; gap: 10px; align-items: end; }
.fl-label { font-size: 10px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 5px; display: block; }
.fl-ctrl { width: 100%; background: #F9FAFB; border: 1.5px solid #E5E7EB; border-radius: 8px; padding: 9px 12px; font-size: 13px; font-weight: 500; color: #111; outline: none; font-family: 'Inter', sans-serif; transition: border-color .15s, box-shadow .15s; appearance: none; }
.fl-ctrl:focus { border-color: #FBBF24; box-shadow: 0 0 0 3px rgba(251,191,36,.12); background: #fff; }
select.fl-ctrl { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='2 4 6 9 10 4'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 34px; cursor: pointer; }
.fl-icon-wrap { position: relative; }
.fl-icon-wrap .fl-ctrl { padding-left: 36px; }
.fl-icon-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9CA3AF; font-size: 14px; pointer-events: none; }
.fl-icon-wrap:focus-within i { color: #FBBF24; }
.fl-btns { display: flex; gap: 6px; }
.btn-filter { flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 5px; padding: 9px 14px; border-radius: 8px; background: #111; color: #FBBF24; font-size: 12.5px; font-weight: 700; border: none; cursor: pointer; font-family: 'Inter', sans-serif; transition: background .15s; white-space: nowrap; }
.btn-filter:hover { background: #333; }
.btn-reset { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 8px; background: #F3F4F6; color: #374151; border: 1px solid #E5E7EB; text-decoration: none; transition: background .15s; flex-shrink: 0; }
.btn-reset:hover { background: #E5E7EB; color: #111; }

/* ── Main Data Card ── */
.ep-card { background: #fff; border: 1px solid #E5E7EB; border-radius: 14px; overflow: hidden; }
.ep-card-head { background: #FAFAF8; border-bottom: 1px solid #F0F0EC; padding: 13px 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
.ep-chip { display: inline-flex; align-items: center; gap: 6px; background: #F3F4F6; border: 1px solid #E5E7EB; border-radius: 7px; padding: 5px 12px; font-size: 10.5px; font-weight: 700; color: #4B5563; text-transform: uppercase; letter-spacing: 0.05em; }
.ep-count { background: #EFF6FF; color: #1D4ED8; border-radius: 20px; font-size: 11px; font-weight: 700; padding: 3px 10px; }

/* ── Desktop Table ── */
.ep-table-wrap { display: none; }
@media (min-width: 768px) { .ep-table-wrap { display: block; overflow-x: auto; } }
.ep-table { width: 100%; border-collapse: collapse; }
.ep-table thead th { background: #fff; border-bottom: 1px solid #E5E7EB; font-size: 10px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; letter-spacing: 0.08em; padding: 12px 18px; white-space: nowrap; }
.ep-table thead th.tc { text-align: center; }
.ep-table tbody tr { border-bottom: 1px dashed #E5E7EB; transition: background .1s; }
.ep-table tbody tr:last-child { border-bottom: none; }
.ep-table tbody tr:hover { background: #FAFAF8; }
.ep-table tbody td { padding: 15px 18px; vertical-align: middle; font-size: 13px; color: #111; }
.tc { text-align: center; }

.td-name { font-weight: 700; font-size: 13.5px; color: #111; }
.td-cat  { font-size: 10.5px; color: #9CA3AF; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; margin-top: 2px; }
.td-bank { font-weight: 600; font-size: 13px; color: #111; }
.td-rek  { font-family: monospace; font-size: 12.5px; color: #6B7280; margin-top: 2px; }
.td-amount { font-weight: 800; font-size: 14.5px; color: #1D4ED8; letter-spacing: 0.01em; }

.pill { display: inline-flex; align-items: center; justify-content: center; gap: 4px; padding: 4px 11px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.pill-green { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; }
.pill-blue  { background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; }
.pill-red   { background: #FFF0F0; color: #B91C1C; border: 1px solid #FECACA; font-style: italic; font-weight: 500; font-size: 11px; }
.btn-slip { display: inline-flex; align-items: center; gap: 5px; padding: 5px 11px; border-radius: 7px; background: #111; color: #fff; font-size: 11px; font-weight: 700; border: none; cursor: pointer; margin-top: 6px; font-family: 'Inter', sans-serif; text-decoration: none; }
.btn-slip:hover { background: #333; color: #fff; }

.ep-table .empty-row td { padding: 52px 16px; text-align: center; color: #9CA3AF; font-size: 13px; }

/* ── Mobile Cards ── */
.ep-mobile { display: block; padding: 14px 0 2px; }
@media (min-width: 768px) { .ep-mobile { display: none; } }
.em-card { background: #fff; border: 1px solid #E5E7EB; border-radius: 14px; padding: 18px; margin: 0 0 12px; }
.em-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; padding-bottom: 14px; margin-bottom: 14px; border-bottom: 1px dashed #E5E7EB; }
.em-name { font-size: 14px; font-weight: 700; color: #111; line-height: 1.3; }
.em-cat  { font-size: 10.5px; color: #9CA3AF; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; margin-top: 3px; }
.em-row  { display: flex; justify-content: space-between; align-items: center; padding: 7px 0; }
.em-lbl  { font-size: 10.5px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; letter-spacing: 0.05em; }
.em-val  { font-size: 13px; font-weight: 700; color: #111; text-align: right; }
.em-sub  { font-size: 10.5px; color: #9CA3AF; font-weight: 500; display: block; margin-top: 1px; text-align: right; }
.em-thp  { display: flex; justify-content: space-between; align-items: center; padding-top: 14px; margin-top: 10px; border-top: 1px dashed #E5E7EB; }
.em-thp-lbl { font-size: 11px; font-weight: 700; color: #111; text-transform: uppercase; letter-spacing: 0.04em; }
.em-thp-val { font-weight: 800; font-size: 16px; color: #1D4ED8; }
.em-actions { display: flex; gap: 8px; margin-top: 12px; }
.em-actions .btn-slip { flex: 1; justify-content: center; padding: 9px; font-size: 12px; border-radius: 9px; }
.ep-empty-mobile { text-align: center; padding: 44px 16px; color: #9CA3AF; font-size: 13px; background: #fff; border: 1px solid #E5E7EB; border-radius: 14px; }

/* ── Pagination ── */
.ep-foot { padding: 14px 18px; border-top: 1px solid #F0F0EC; background: #FAFAF8; }

/* ── Responsive Overrides ── */
@media (max-width: 767px) {
    .ep-wrap { padding: 16px 12px 40px; }
    .ep-hero-body { flex-direction: column; align-items: flex-start; gap: 16px; }
    .ep-hero-actions { align-items: stretch; width: 100%; }
    .btn-dl { justify-content: center; width: 100%; }
    .ep-hero-note { text-align: center; }
    .fl-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
    .fl-grid > *:nth-child(1) { grid-column: 1 / -1; }
    .fl-grid > *:nth-child(5) { grid-column: 1 / -1; }
    .fl-btns { justify-content: stretch; }
    .btn-filter { padding: 10px 18px; }
    .ep-card { border-radius: 12px; }
    .ep-card-head { padding: 12px 16px; }
}
</style>

<div class="ep-wrap">

    {{-- Header --}}
    <div class="ep-header">
        <div class="ep-title">Portal Export Data Gaji</div>
        <p class="ep-sub">Cetak dokumen CSV pencairan gaji untuk diteruskan kepada Bendahara Yayasan.</p>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
    <div class="ep-alert ep-alert-ok"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="ep-alert ep-alert-err"><i class="bi bi-exclamation-triangle-fill"></i>{{ session('error') }}</div>
    @endif

    {{-- Hero Banner --}}
    <div class="ep-hero">
        <div class="ep-hero-bar"></div>
        <i class="bi bi-bank2 ep-hero-deco"></i>
        <div class="ep-hero-body">
            <div>
                <h4>Siap Diteruskan ke Bendahara</h4>
                <p>Pastikan Anda telah melakukan pengecekan ulang. File akan terdownload berdasarkan filter yang aktif di layar Anda.</p>
            </div>
            <div class="ep-hero-actions">
                @if(isset($isApproved) && $isApproved)
                    <form action="{{ route('export.download') }}" method="POST" style="margin:0; width:100%;">
                        @csrf
                        <input type="hidden" name="bulan"     value="{{ request('bulan', date('m')) }}">
                        <input type="hidden" name="tahun"     value="{{ request('tahun', date('Y')) }}">
                        <input type="hidden" name="kategori"  value="{{ request('kategori', 'semua') }}">
                        <input type="hidden" name="search"    value="{{ request('search') }}">
                        <button type="submit" class="btn-dl" onclick="return confirm('Download Excel dan ubah status gaji menjadi Selesai?')">
                            <i class="bi bi-file-earmark-excel-fill fs-6"></i> Download Rekapan Gaji
                        </button>
                    </form>
                @else
                    <button type="button" class="btn-dl btn-dl-locked" disabled>
                        <i class="bi bi-lock-fill"></i> Menunggu Persetujuan Rektor
                    </button>
                    <span class="ep-hero-note">Tombol terbuka otomatis setelah Rektor ACC di Panel Pimpinan.</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="ep-filter">
        <form action="{{ url()->current() }}" method="GET">
            <div class="fl-grid">
                <div>
                    <label class="fl-label">Pencarian Nama</label>
                    <div class="fl-icon-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" class="fl-ctrl" placeholder="Cari pegawai..." value="{{ request('search') }}">
                    </div>
                </div>
                <div>
                    <label class="fl-label">Kategori Pegawai</label>
                    <select name="kategori" class="fl-ctrl">
                        <option value="semua"       {{ request('kategori','semua') == 'semua'       ? 'selected' : '' }}>Semua Kategori</option>
                        <option value="struktural"  {{ request('kategori') == 'struktural'          ? 'selected' : '' }}>Struktural</option>
                        <option value="dosen_dalam" {{ request('kategori') == 'dosen_dalam'         ? 'selected' : '' }}>Dosen Tetap</option>
                        <option value="dosen_luar"  {{ request('kategori') == 'dosen_luar'          ? 'selected' : '' }}>Dosen Praktisi</option>
                        <option value="cs_satpam"   {{ request('kategori') == 'cs_satpam'           ? 'selected' : '' }}>CS / Satpam</option>
                    </select>
                </div>
                <div>
                    <label class="fl-label">Bulan</label>
                    <select name="bulan" class="fl-ctrl">
                        @for($i = 1; $i <= 12; $i++)
                            @php $m = str_pad($i, 2, '0', STR_PAD_LEFT); @endphp
                            <option value="{{ $m }}" {{ ($bulan ?? date('m')) == $m ? 'selected' : '' }}>Bulan {{ $m }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="fl-label">Tahun</label>
                    <select name="tahun" class="fl-ctrl">
                        @for($t = date('Y')-1; $t <= date('Y')+1; $t++)
                            <option value="{{ $t }}" {{ ($tahun ?? date('Y')) == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="fl-label">&nbsp;</label>
                    <div class="fl-btns">
                        <button type="submit" class="btn-filter"><i class="bi bi-funnel-fill"></i> Filter</button>
                        <a href="{{ url()->current() }}" class="btn-reset" title="Reset Filter"><i class="bi bi-arrow-clockwise fs-5"></i></a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Data Card --}}
    <div class="ep-card">
        <div class="ep-card-head">
            <div class="ep-chip"><i class="bi bi-arrow-left-right"></i> Daftar Transfer Disetujui</div>
            <span class="ep-count">{{ $payrolls->total() }} pegawai</span>
        </div>

        {{-- DESKTOP TABLE --}}
        <div class="ep-table-wrap">
            <table class="ep-table">
                <thead>
                    <tr>
                        <th style="padding-left:20px;">Nama Pegawai</th>
                        <th class="tc">Kategori</th>
                        <th class="tc">No. Rekening</th>
                        <th class="tc">Nominal Transfer</th>
                        <th class="tc" style="padding-right:20px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $pay)
                    <tr>
                        <td style="padding-left:20px;">
                            <div class="td-name">{{ $pay->user->name ?? 'Pegawai Tidak Ditemukan' }}</div>
                            <div class="td-cat">{{ str_replace('_', ' ', $pay->user->kategori_pegawai ?? '-') }}</div>
                        </td>
                        <td class="tc" style="font-size:11px; color:#6B7280; font-weight:700; text-transform:uppercase; letter-spacing:.04em;">
                            {{ str_replace('_', ' ', $pay->user->kategori_pegawai ?? '-') }}
                        </td>
                        <td class="tc">
                            @if($pay->user && $pay->user->nama_bank && $pay->user->no_rekening)
                                <div class="td-bank">{{ $pay->user->nama_bank }}</div>
                                <div class="td-rek">{{ $pay->user->no_rekening }}</div>
                            @else
                                <span class="pill pill-red">Belum Disetting</span>
                            @endif
                        </td>
                        <td class="tc">
                            <span class="td-amount">Rp {{ number_format($pay->total_take_home_pay, 0, ',', '.') }}</span>
                        </td>
                        <td class="tc" style="padding-right:20px;">
                            @if(in_array(strtolower($pay->status_pencairan), ['selesai', 'paid', 'approved_rektor']))
                                <span class="pill pill-green"><i class="bi bi-check-circle-fill"></i> Disetujui</span><br>
                                <a href="{{ url('/admin/payroll/slip/' . $pay->id) }}" target="_blank" class="btn-slip">
                                    <i class="bi bi-printer"></i> Cetak Slip
                                </a>
                            @else
                                <span class="pill pill-blue"><i class="bi bi-hourglass-split"></i> Draft</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr class="empty-row"><td colspan="5"><i class="bi bi-inbox d-block mb-2 fs-4"></i>Belum ada data untuk filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- MOBILE CARDS --}}
        <div class="ep-mobile">
            @forelse($payrolls as $pay)
            <div class="em-card">
                <div class="em-top">
                    <div>
                        <div class="em-name">{{ $pay->user->name ?? 'Pegawai Terhapus' }}</div>
                        <div class="em-cat">{{ str_replace('_', ' ', $pay->user->kategori_pegawai ?? '-') }}</div>
                    </div>
                    @if(in_array(strtolower($pay->status_pencairan), ['selesai', 'paid', 'approved_rektor']))
                        <span class="pill pill-green"><i class="bi bi-check-circle-fill"></i> Disetujui</span>
                    @else
                        <span class="pill pill-blue"><i class="bi bi-hourglass-split"></i> Draft</span>
                    @endif
                </div>
                <div class="em-row">
                    <div class="em-lbl">Bank</div>
                    <div class="em-val">{{ $pay->user->nama_bank ?? '-' }}</div>
                </div>
                <div class="em-row">
                    <div class="em-lbl">No. Rekening</div>
                    <div class="em-val">
                        @if($pay->user && $pay->user->no_rekening)
                            <span style="font-family:monospace; font-size:13px;">{{ $pay->user->no_rekening }}</span>
                        @else
                            <span class="pill pill-red" style="font-size:10px; padding:2px 8px;">Belum Disetting</span>
                        @endif
                    </div>
                </div>
                <div class="em-thp">
                    <div class="em-thp-lbl">Total Transfer</div>
                    <div class="em-thp-val">Rp {{ number_format($pay->total_take_home_pay, 0, ',', '.') }}</div>
                </div>
                @if(in_array(strtolower($pay->status_pencairan), ['selesai', 'paid', 'approved_rektor']))
                <div class="em-actions">
                    <a href="{{ url('/admin/payroll/slip/' . $pay->id) }}" target="_blank" class="btn-slip">
                        <i class="bi bi-printer"></i> Cetak Slip
                    </a>
                </div>
                @endif
            </div>
            @empty
            <div class="ep-empty-mobile"><i class="bi bi-inbox d-block mb-2 fs-3"></i>Belum ada data transfer.</div>
            @endforelse
        </div>

        <div class="ep-foot">
            {{ $payrolls->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection