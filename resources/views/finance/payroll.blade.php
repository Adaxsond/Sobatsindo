@extends('layouts.app')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap');

*, *::before, *::after { box-sizing: border-box; }
body, input, select, textarea, button { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }

/* ── Page Layout ── */
.pp-wrap { padding: 20px 16px 40px; max-width: 1300px; margin: 0 auto; }

.pp-header { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 22px; flex-wrap: wrap; }
.pp-title { font-size: 20px; font-weight: 800; color: #111; letter-spacing: -0.4px; margin-bottom: 3px; }
.pp-sub   { font-size: 12.5px; color: #6B7280; margin: 0; }

/* ── Generate Control Bar ── */
.gen-box { background: #fff; border: 1px solid #E5E7EB; border-radius: 10px; padding: 5px; display: inline-flex; align-items: center; gap: 4px; box-shadow: 0 1px 4px rgba(0,0,0,.04); }
.gen-icon { padding: 0 6px 0 10px; color: #9CA3AF; font-size: 15px; display: flex; align-items: center; }
.gen-box select { border: none; background: transparent; font-size: 13px; font-weight: 600; color: #111; outline: none; font-family: 'Inter', sans-serif; padding: 4px 2px; cursor: pointer; min-width: 160px; }
.btn-gen { background: #111; color: #FBBF24; border: none; border-radius: 8px; padding: 9px 18px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-family: 'Inter', sans-serif; transition: background .15s, transform .15s; white-space: nowrap; }
.btn-gen:hover { background: #333; transform: translateY(-1px); }

/* ── Alerts ── */
.pp-alert { display: flex; align-items: flex-start; gap: 10px; border-radius: 10px; padding: 13px 16px; margin-bottom: 18px; font-size: 13px; font-weight: 600; }
.pp-alert-ok  { background: #ECFDF5; border-left: 3px solid #16A34A; color: #065F46; }
.pp-alert-err { background: #FFF0F0; border-left: 3px solid #EF4444; color: #B91C1C; }
.pp-alert i   { font-size: 16px; flex-shrink: 0; margin-top: 1px; }

/* ── Main Card ── */
.pp-card { background: #fff; border: 1px solid #E5E7EB; border-radius: 14px; overflow: hidden; }

/* ── Tabs ── */
.pp-tabs { background: #FAFAF8; border-bottom: 1px solid #EBEBEB; display: flex; gap: 0; overflow-x: auto; scrollbar-width: none; padding: 0 8px; }
.pp-tabs::-webkit-scrollbar { display: none; }
.pp-tab { padding: 13px 20px; font-size: 12.5px; font-weight: 600; color: #6B7280; background: transparent; border: none; cursor: pointer; border-bottom: 2.5px solid transparent; margin-bottom: -1px; white-space: nowrap; font-family: 'Inter', sans-serif; transition: color .15s; }
.pp-tab:hover { color: #111; }
.pp-tab.active { color: #111; font-weight: 800; border-bottom-color: #FBBF24; }

/* ── Desktop Table ── */
.pp-table-wrap { display: none; overflow-x: auto; }
@media (min-width: 768px) { .pp-table-wrap { display: block; } }
.pp-table { width: 100%; border-collapse: collapse; }
.pp-table thead th { background: #fff; border-bottom: 1px solid #E5E7EB; font-size: 10px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; letter-spacing: .08em; padding: 12px 16px; white-space: nowrap; }
.pp-table thead th.tr { text-align: right; }
.pp-table thead th.tc { text-align: center; }
.pp-table tbody tr { border-bottom: 1px dashed #E5E7EB; transition: background .1s; }
.pp-table tbody tr:last-child { border-bottom: none; }
.pp-table tbody tr:hover { background: #FAFAF8; }
.pp-table tbody td { padding: 15px 16px; font-size: 13px; color: #111; vertical-align: middle; }
.tr { text-align: right; }
.tc { text-align: center; }
.pp-table .empty-row td { padding: 52px 16px; text-align: center; color: #9CA3AF; font-size: 13px; }

.td-emp { font-weight: 700; font-size: 13.5px; color: #111; }
.amt     { font-weight: 700; white-space: nowrap; font-size: 13px; }
.amt-add { color: #059669; }
.amt-cut { color: #DC2626; }
.sub-d   { font-size: 10px; color: #9CA3AF; font-weight: 500; display: block; margin-top: 2px; }
.thp-box { background: #ECFDF5; color: #047857; border: 1px solid #10B981; border-radius: 8px; padding: 7px 14px; font-weight: 800; font-size: 13.5px; display: inline-block; white-space: nowrap; }

.pill-dark { display: inline-flex; align-items: center; justify-content: center; gap: 4px; padding: 4px 11px; border-radius: 20px; font-size: 11px; font-weight: 700; background: #F3F4F6; color: #111; border: 1px solid #E5E7EB; }

/* ── Mobile Cards ── */
.pp-mobile { display: block; padding: 14px 0 2px; }
@media (min-width: 768px) { .pp-mobile { display: none; } }
.pm-card { background: #fff; border: 1px solid #E5E7EB; border-radius: 14px; padding: 18px; margin: 0 0 12px; }
.pm-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; padding-bottom: 14px; margin-bottom: 12px; border-bottom: 1px dashed #E5E7EB; }
.pm-name { font-size: 14px; font-weight: 700; color: #111; }
.pm-row  { display: flex; justify-content: space-between; align-items: flex-start; padding: 7px 0; }
.pm-lbl  { font-size: 10.5px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; letter-spacing: .05em; padding-top: 2px; }
.pm-val  { text-align: right; }
.pm-val .amt { font-size: 13px; }
.pm-val .sub-d { text-align: right; }
.pm-thp  { display: flex; justify-content: space-between; align-items: center; padding-top: 14px; margin-top: 10px; border-top: 1px dashed #E5E7EB; }
.pm-thp-lbl { font-size: 11px; font-weight: 800; color: #111; text-transform: uppercase; letter-spacing: .04em; }
.pm-empty { text-align: center; padding: 44px 16px; color: #9CA3AF; font-size: 13px; background: #fff; border: 1px solid #E5E7EB; border-radius: 14px; }

/* ── Responsive ── */
@media (max-width: 767px) {
    .pp-wrap    { padding: 16px 12px 40px; }
    .pp-header  { flex-direction: column; align-items: stretch; gap: 12px; }
    .gen-box    { width: 100%; justify-content: space-between; }
    .gen-box select { flex: 1; }
    .pp-card    { border-radius: 12px; }
}
</style>

<div class="pp-wrap">

    {{-- Header --}}
    <div class="pp-header">
        <div>
            <div class="pp-title">Mesin Penggajian Otomatis</div>
            <p class="pp-sub">Hitung gaji berdasarkan 4 komponen utama (Pokok, Jabatan, Fungsional, Transport).</p>
        </div>

        <form action="{{ route('admin.payroll.calculate') }}" method="POST" style="margin:0;">
            @csrf
            <input type="hidden" name="bulan" value="{{ $bulan }}">
            <input type="hidden" name="tahun" value="{{ $tahun }}">
            <div class="gen-box">
                <span class="gen-icon"><i class="bi bi-cpu-fill"></i></span>
                <select name="kategori_pegawai" required>
                    <option value="" disabled selected>Pilih Kategori...</option>
                    <option value="struktural">Struktural</option>
                    <option value="dosen_dalam">Dosen Tetap</option>
                    <option value="dosen_luar">Dosen Luar (Praktisi)</option>
                    <option value="cs_satpam">CS / Satpam</option>
                </select>
                <button type="submit" class="btn-gen" onclick="return confirm('Kalkulasi ulang gaji untuk kategori ini? Data lama di bulan ini akan diperbarui.')">
                    <i class="bi bi-magic"></i> Generate
                </button>
            </div>
        </form>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
    <div class="pp-alert pp-alert-ok"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="pp-alert pp-alert-err"><i class="bi bi-exclamation-triangle-fill"></i>{{ session('error') }}</div>
    @endif

    {{-- Main Card --}}
    <div class="pp-card">
        {{-- Tabs --}}
        <div class="pp-tabs" id="ppTabs">
            <button class="pp-tab active" data-target="tab-struktural">Struktural</button>
            <button class="pp-tab" data-target="tab-dosen">Dosen Tetap</button>
            <button class="pp-tab" data-target="tab-luar">Dosen Luar</button>
            <button class="pp-tab" data-target="tab-cs">CS / Satpam</button>
        </div>

        @php
            $struktural  = $payrolls->where('kategori_pegawai', 'struktural');
            $dosen_dalam = $payrolls->where('kategori_pegawai', 'dosen_dalam');
            $dosen_luar  = $payrolls->where('kategori_pegawai', 'dosen_luar');
            $cs_satpam   = $payrolls->where('kategori_pegawai', 'cs_satpam');
        @endphp

        {{-- ═══ TAB STRUKTURAL ═══ --}}
        <div class="pp-tab-pane" id="tab-struktural">
            <div class="pp-table-wrap">
                <table class="pp-table">
                    <thead><tr>
                        <th style="padding-left:20px;">Nama Pegawai</th>
                        <th class="tr">Gaji Pokok <span class="sub-d" style="display:inline;">(Pend + Masa Kerja)</span></th>
                        <th class="tr">Tunj. Jabatan &amp; Fung</th>
                        <th class="tr">Transport &amp; Lembur</th>
                        <th class="tr">Potongan</th>
                        <th class="tr" style="padding-right:20px;">Take Home Pay</th>
                    </tr></thead>
                    <tbody>
                        @forelse($struktural as $pay)
                        <tr>
                            <td style="padding-left:20px;"><div class="td-emp">{{ $pay->user->name ?? 'Terhapus' }}</div></td>
                            <td class="tr"><span class="amt">Rp {{ number_format($pay->gaji_pokok,0,',','.') }}</span></td>
                            <td class="tr">
                                <span class="amt amt-add">+ Rp {{ number_format($pay->t_jabatan + $pay->t_fungsional,0,',','.') }}</span>
                                <span class="sub-d">Jab: {{ number_format($pay->t_jabatan/1000,0) }}k | Fung: {{ number_format($pay->t_fungsional/1000,0) }}k</span>
                            </td>
                            <td class="tr">
                                <span class="amt amt-add">+ Rp {{ number_format($pay->t_transport + $pay->t_lembur,0,',','.') }}</span>
                                <span class="sub-d">Hadir: {{ number_format($pay->t_transport/1000,0) }}k | Lembur: {{ number_format($pay->t_lembur/1000,0) }}k</span>
                            </td>
                            <td class="tr">
                                <span class="amt amt-cut">- Rp {{ number_format($pay->potongan_bpjs + $pay->potongan_denda,0,',','.') }}</span>
                                <span class="sub-d">BPJS: {{ number_format($pay->potongan_bpjs/1000,0) }}k | Denda: {{ number_format($pay->potongan_denda/1000,0) }}k</span>
                            </td>
                            <td class="tr" style="padding-right:20px;"><span class="thp-box">Rp {{ number_format($pay->total_take_home_pay,0,',','.') }}</span></td>
                        </tr>
                        @empty
                        <tr class="empty-row"><td colspan="6"><i class="bi bi-inbox d-block mb-2 fs-4"></i>Belum ada data gaji digenerate bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pp-mobile">
                @forelse($struktural as $pay)
                <div class="pm-card">
                    <div class="pm-head">
                        <div class="pm-name">{{ $pay->user->name ?? 'Terhapus' }}</div>
                        <span class="pill-dark">Struktural</span>
                    </div>
                    <div class="pm-row"><div class="pm-lbl">Gaji Pokok</div><div class="pm-val"><span class="amt">Rp {{ number_format($pay->gaji_pokok,0,',','.') }}</span></div></div>
                    <div class="pm-row">
                        <div class="pm-lbl">Tunjangan</div>
                        <div class="pm-val">
                            <span class="amt amt-add">+ Rp {{ number_format($pay->t_jabatan + $pay->t_fungsional,0,',','.') }}</span>
                            <span class="sub-d">Jab: {{ number_format($pay->t_jabatan/1000,0) }}k | Fung: {{ number_format($pay->t_fungsional/1000,0) }}k</span>
                        </div>
                    </div>
                    <div class="pm-row">
                        <div class="pm-lbl">Tambahan</div>
                        <div class="pm-val">
                            <span class="amt amt-add">+ Rp {{ number_format($pay->t_transport + $pay->t_lembur,0,',','.') }}</span>
                            <span class="sub-d">Hadir: {{ number_format($pay->t_transport/1000,0) }}k | Lbr: {{ number_format($pay->t_lembur/1000,0) }}k</span>
                        </div>
                    </div>
                    <div class="pm-row">
                        <div class="pm-lbl">Potongan</div>
                        <div class="pm-val">
                            <span class="amt amt-cut">- Rp {{ number_format($pay->potongan_bpjs + $pay->potongan_denda,0,',','.') }}</span>
                            <span class="sub-d">BPJS: {{ number_format($pay->potongan_bpjs/1000,0) }}k | Dnd: {{ number_format($pay->potongan_denda/1000,0) }}k</span>
                        </div>
                    </div>
                    <div class="pm-thp">
                        <div class="pm-thp-lbl">Take Home Pay</div>
                        <span class="thp-box">Rp {{ number_format($pay->total_take_home_pay,0,',','.') }}</span>
                    </div>
                </div>
                @empty
                <div class="pm-empty"><i class="bi bi-inbox d-block mb-2 fs-3"></i>Belum ada gaji digenerate.</div>
                @endforelse
            </div>
        </div>

        {{-- ═══ TAB DOSEN TETAP ═══ --}}
        <div class="pp-tab-pane" id="tab-dosen" style="display:none;">
            <div class="pp-table-wrap">
                <table class="pp-table">
                    <thead><tr>
                        <th style="padding-left:20px;">Nama Dosen</th>
                        <th class="tr">Gaji Pokok</th>
                        <th class="tr">Tunj. Jabatan &amp; Fung</th>
                        <th class="tr">Transport &amp; Lembur</th>
                        <th class="tr">Potongan</th>
                        <th class="tr" style="padding-right:20px;">Take Home Pay</th>
                    </tr></thead>
                    <tbody>
                        @forelse($dosen_dalam as $pay)
                        <tr>
                            <td style="padding-left:20px;"><div class="td-emp">{{ $pay->user->name ?? 'Terhapus' }}</div></td>
                            <td class="tr"><span class="amt">Rp {{ number_format($pay->gaji_pokok,0,',','.') }}</span></td>
                            <td class="tr">
                                <span class="amt amt-add">+ Rp {{ number_format($pay->t_jabatan + $pay->t_fungsional,0,',','.') }}</span>
                                <span class="sub-d">Jab: {{ number_format($pay->t_jabatan/1000,0) }}k | Fung: {{ number_format($pay->t_fungsional/1000,0) }}k</span>
                            </td>
                            <td class="tr">
                                <span class="amt amt-add">+ Rp {{ number_format($pay->t_transport + $pay->t_lembur,0,',','.') }}</span>
                                <span class="sub-d">Hadir: {{ number_format($pay->t_transport/1000,0) }}k | Lembur: {{ number_format($pay->t_lembur/1000,0) }}k</span>
                            </td>
                            <td class="tr">
                                <span class="amt amt-cut">- Rp {{ number_format($pay->potongan_bpjs + $pay->potongan_denda,0,',','.') }}</span>
                                <span class="sub-d">BPJS: {{ number_format($pay->potongan_bpjs/1000,0) }}k | Denda: {{ number_format($pay->potongan_denda/1000,0) }}k</span>
                            </td>
                            <td class="tr" style="padding-right:20px;"><span class="thp-box">Rp {{ number_format($pay->total_take_home_pay,0,',','.') }}</span></td>
                        </tr>
                        @empty
                        <tr class="empty-row"><td colspan="6"><i class="bi bi-inbox d-block mb-2 fs-4"></i>Belum ada data gaji digenerate bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pp-mobile">
                @forelse($dosen_dalam as $pay)
                <div class="pm-card">
                    <div class="pm-head">
                        <div class="pm-name">{{ $pay->user->name ?? 'Terhapus' }}</div>
                        <span class="pill-dark">Dsn Tetap</span>
                    </div>
                    <div class="pm-row"><div class="pm-lbl">Gaji Pokok</div><div class="pm-val"><span class="amt">Rp {{ number_format($pay->gaji_pokok,0,',','.') }}</span></div></div>
                    <div class="pm-row">
                        <div class="pm-lbl">Tunjangan</div>
                        <div class="pm-val">
                            <span class="amt amt-add">+ Rp {{ number_format($pay->t_jabatan + $pay->t_fungsional,0,',','.') }}</span>
                            <span class="sub-d">Jab: {{ number_format($pay->t_jabatan/1000,0) }}k | Fung: {{ number_format($pay->t_fungsional/1000,0) }}k</span>
                        </div>
                    </div>
                    <div class="pm-row">
                        <div class="pm-lbl">Tambahan</div>
                        <div class="pm-val">
                            <span class="amt amt-add">+ Rp {{ number_format($pay->t_transport + $pay->t_lembur,0,',','.') }}</span>
                            <span class="sub-d">Hadir: {{ number_format($pay->t_transport/1000,0) }}k | Lbr: {{ number_format($pay->t_lembur/1000,0) }}k</span>
                        </div>
                    </div>
                    <div class="pm-row">
                        <div class="pm-lbl">Potongan</div>
                        <div class="pm-val">
                            <span class="amt amt-cut">- Rp {{ number_format($pay->potongan_bpjs + $pay->potongan_denda,0,',','.') }}</span>
                            <span class="sub-d">BPJS: {{ number_format($pay->potongan_bpjs/1000,0) }}k | Dnd: {{ number_format($pay->potongan_denda/1000,0) }}k</span>
                        </div>
                    </div>
                    <div class="pm-thp">
                        <div class="pm-thp-lbl">Take Home Pay</div>
                        <span class="thp-box">Rp {{ number_format($pay->total_take_home_pay,0,',','.') }}</span>
                    </div>
                </div>
                @empty
                <div class="pm-empty"><i class="bi bi-inbox d-block mb-2 fs-3"></i>Belum ada gaji digenerate.</div>
                @endforelse
            </div>
        </div>

        {{-- ═══ TAB DOSEN LUAR ═══ --}}
        <div class="pp-tab-pane" id="tab-luar" style="display:none;">
            <div class="pp-table-wrap">
                <table class="pp-table">
                    <thead><tr>
                        <th style="padding-left:20px;">Nama Dosen Praktisi</th>
                        <th class="tc">Status Gaji Pokok</th>
                        <th class="tr">Honor Mengajar</th>
                        <th class="tr">Potongan</th>
                        <th class="tr" style="padding-right:20px;">Take Home Pay</th>
                    </tr></thead>
                    <tbody>
                        @forelse($dosen_luar as $pay)
                        <tr>
                            <td style="padding-left:20px;"><div class="td-emp">{{ $pay->user->name ?? 'Terhapus' }}</div></td>
                            <td class="tc"><span class="pill-dark">Rp 0 (Honor Based)</span></td>
                            <td class="tr"><span class="amt amt-add">+ Rp {{ number_format($pay->t_transport,0,',','.') }}</span></td>
                            <td class="tr">
                                <span class="amt amt-cut">- Rp {{ number_format($pay->potongan_bpjs + $pay->potongan_denda,0,',','.') }}</span>
                                <span class="sub-d">BPJS: {{ number_format($pay->potongan_bpjs/1000,0) }}k | Denda: {{ number_format($pay->potongan_denda/1000,0) }}k</span>
                            </td>
                            <td class="tr" style="padding-right:20px;"><span class="thp-box">Rp {{ number_format($pay->total_take_home_pay,0,',','.') }}</span></td>
                        </tr>
                        @empty
                        <tr class="empty-row"><td colspan="5"><i class="bi bi-inbox d-block mb-2 fs-4"></i>Belum ada data gaji digenerate bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pp-mobile">
                @forelse($dosen_luar as $pay)
                <div class="pm-card">
                    <div class="pm-head">
                        <div class="pm-name">{{ $pay->user->name ?? 'Terhapus' }}</div>
                        <span class="pill-dark">Dsn Praktisi</span>
                    </div>
                    <div class="pm-row">
                        <div class="pm-lbl">Status Pokok</div>
                        <div class="pm-val" style="color:#6B7280; font-size:12.5px; font-weight:600;">Rp 0 (Honor Based)</div>
                    </div>
                    <div class="pm-row">
                        <div class="pm-lbl">Honor Mengajar</div>
                        <div class="pm-val"><span class="amt amt-add">+ Rp {{ number_format($pay->t_transport,0,',','.') }}</span></div>
                    </div>
                    <div class="pm-row">
                        <div class="pm-lbl">Potongan</div>
                        <div class="pm-val">
                            <span class="amt amt-cut">- Rp {{ number_format($pay->potongan_bpjs + $pay->potongan_denda,0,',','.') }}</span>
                            <span class="sub-d">BPJS: {{ number_format($pay->potongan_bpjs/1000,0) }}k | Dnd: {{ number_format($pay->potongan_denda/1000,0) }}k</span>
                        </div>
                    </div>
                    <div class="pm-thp">
                        <div class="pm-thp-lbl">Take Home Pay</div>
                        <span class="thp-box">Rp {{ number_format($pay->total_take_home_pay,0,',','.') }}</span>
                    </div>
                </div>
                @empty
                <div class="pm-empty"><i class="bi bi-inbox d-block mb-2 fs-3"></i>Belum ada gaji digenerate.</div>
                @endforelse
            </div>
        </div>

        {{-- ═══ TAB CS / SATPAM ═══ --}}
        <div class="pp-tab-pane" id="tab-cs" style="display:none;">
            <div class="pp-table-wrap">
                <table class="pp-table">
                    <thead><tr>
                        <th style="padding-left:20px;">Nama Pegawai</th>
                        <th class="tr">Gaji Pokok Dasar</th>
                        <th class="tr">Transport &amp; Lembur</th>
                        <th class="tr">Potongan</th>
                        <th class="tr" style="padding-right:20px;">Take Home Pay</th>
                    </tr></thead>
                    <tbody>
                        @forelse($cs_satpam as $pay)
                        <tr>
                            <td style="padding-left:20px;"><div class="td-emp">{{ $pay->user->name ?? 'Terhapus' }}</div></td>
                            <td class="tr"><span class="amt">Rp {{ number_format($pay->gaji_pokok,0,',','.') }}</span></td>
                            <td class="tr">
                                <span class="amt amt-add">+ Rp {{ number_format($pay->t_transport + $pay->t_lembur,0,',','.') }}</span>
                                <span class="sub-d">Hadir: {{ number_format($pay->t_transport/1000,0) }}k | Lembur: {{ number_format($pay->t_lembur/1000,0) }}k</span>
                            </td>
                            <td class="tr">
                                <span class="amt amt-cut">- Rp {{ number_format($pay->potongan_bpjs + $pay->potongan_denda,0,',','.') }}</span>
                                <span class="sub-d">BPJS: {{ number_format($pay->potongan_bpjs/1000,0) }}k | Denda: {{ number_format($pay->potongan_denda/1000,0) }}k</span>
                            </td>
                            <td class="tr" style="padding-right:20px;"><span class="thp-box">Rp {{ number_format($pay->total_take_home_pay,0,',','.') }}</span></td>
                        </tr>
                        @empty
                        <tr class="empty-row"><td colspan="5"><i class="bi bi-inbox d-block mb-2 fs-4"></i>Belum ada data gaji digenerate bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pp-mobile">
                @forelse($cs_satpam as $pay)
                <div class="pm-card">
                    <div class="pm-head">
                        <div class="pm-name">{{ $pay->user->name ?? 'Terhapus' }}</div>
                        <span class="pill-dark">CS/Satpam</span>
                    </div>
                    <div class="pm-row"><div class="pm-lbl">Gaji Pokok</div><div class="pm-val"><span class="amt">Rp {{ number_format($pay->gaji_pokok,0,',','.') }}</span></div></div>
                    <div class="pm-row">
                        <div class="pm-lbl">Tambahan</div>
                        <div class="pm-val">
                            <span class="amt amt-add">+ Rp {{ number_format($pay->t_transport + $pay->t_lembur,0,',','.') }}</span>
                            <span class="sub-d">Hadir: {{ number_format($pay->t_transport/1000,0) }}k | Lbr: {{ number_format($pay->t_lembur/1000,0) }}k</span>
                        </div>
                    </div>
                    <div class="pm-row">
                        <div class="pm-lbl">Potongan</div>
                        <div class="pm-val">
                            <span class="amt amt-cut">- Rp {{ number_format($pay->potongan_bpjs + $pay->potongan_denda,0,',','.') }}</span>
                            <span class="sub-d">BPJS: {{ number_format($pay->potongan_bpjs/1000,0) }}k | Dnd: {{ number_format($pay->potongan_denda/1000,0) }}k</span>
                        </div>
                    </div>
                    <div class="pm-thp">
                        <div class="pm-thp-lbl">Take Home Pay</div>
                        <span class="thp-box">Rp {{ number_format($pay->total_take_home_pay,0,',','.') }}</span>
                    </div>
                </div>
                @empty
                <div class="pm-empty"><i class="bi bi-inbox d-block mb-2 fs-3"></i>Belum ada gaji digenerate.</div>
                @endforelse
            </div>
        </div>

    </div>{{-- end pp-card --}}
</div>

<script>
(function () {
    const tabs  = document.querySelectorAll('.pp-tab');
    const panes = document.querySelectorAll('.pp-tab-pane');
    tabs.forEach(btn => {
        btn.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            panes.forEach(p => p.style.display = 'none');
            btn.classList.add('active');
            document.getElementById(btn.dataset.target).style.display = 'block';
        });
    });
})();
</script>

@endsection