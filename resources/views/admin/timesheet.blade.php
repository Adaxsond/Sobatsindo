@extends('layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    .page-title { font-family: 'Poppins', sans-serif; font-size: 1.4rem; font-weight: 800; color: #111; margin-bottom: 4px; }
    .page-sub   { font-family: 'Poppins', sans-serif; font-size: 0.85rem; color: #6B7280; margin: 0 0 24px; }
    
    .emp-card { background: #fff; border: 1px solid #EAEBE6; border-radius: 16px; padding: 24px; display: flex; gap: 20px; align-items: center; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); }
    .emp-avatar { width: 64px; height: 64px; border-radius: 14px; background: #111; color: #F5C400; font-size: 24px; font-weight: 800; display: flex; align-items: center; justify-content: center; }
    .emp-info h4 { font-family: 'Poppins', sans-serif; margin: 0 0 4px; font-weight: 800; font-size: 18px; color: #111; }
    .emp-info p { margin: 0; font-size: 13px; color: #6B7280; font-weight: 500; }
    
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .st-card { background: #fff; border: 1px solid #EAEBE6; padding: 16px 20px; border-radius: 14px; }
    .st-label { font-size: 11px; font-weight: 800; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
    .st-val { font-size: 24px; font-weight: 800; color: #111; }
    
    .filter-bar { display: flex; gap: 12px; margin-bottom: 24px; align-items: center; }
    .f-select { border: 1.5px solid #E5E7EB; border-radius: 8px; padding: 8px 14px; font-size: 13px; font-family: 'Poppins', sans-serif; font-weight: 600; outline: none; }
    .btn-filter { background: #111; color: #fff; border: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; }
    .btn-back { background: #F3F4F6; color: #111; text-decoration: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; }

    .t-card { background: #fff; border: 1px solid #EAEBE6; border-radius: 16px; overflow: hidden; }
    .table-rekap { width: 100%; border-collapse: collapse; font-family: 'Poppins', sans-serif; }
    .table-rekap th { background: #FAFAF8; padding: 14px 20px; font-size: 11px; font-weight: 800; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #EAEBE6; text-align: left; }
    .table-rekap td { padding: 14px 20px; font-size: 13px; font-weight: 600; color: #111; border-bottom: 1px dashed #F3F4F6; }
    .status-pill { padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 800; display: inline-block; }
</style>

<div class="page-title">Rekapitulasi Absensi Detail</div>
<p class="page-sub">Laporan absensi harian (Timesheet) per pegawai.</p>

<div class="filter-bar">
    <a href="{{ route('admin.employees') }}" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali</a>
    <form action="{{ route('admin.employees.timesheet', $employee->id) }}" method="GET" style="display:flex; gap:8px;">
        <select name="bulan" class="f-select">
            @for($i=1; $i<=12; $i++) <option value="{{ $i }}" {{ $bulan==$i ? 'selected':'' }}>Bulan {{ $i }}</option> @endfor
        </select>
        <select name="tahun" class="f-select">
            @for($t=date('Y')-1; $t<=date('Y')+1; $t++) <option value="{{ $t }}" {{ $tahun==$t ? 'selected':'' }}>{{ $t }}</option> @endfor
        </select>
        <button type="submit" class="btn-filter">Tampilkan</button>
    </form>
</div>

<div class="emp-card">
    <div class="emp-avatar">{{ substr($employee->name, 0, 1) }}</div>
    <div class="emp-info">
        <h4>{{ $employee->name }}</h4>
        <p><i class="bi bi-person-badge text-primary"></i> {{ str_replace('_', ' ', $employee->kategori_pegawai) }} | {{ $employee->jabatan->nama ?? 'Staff' }}</p>
    </div>
</div>

<div class="stats-grid">
    <div class="st-card" style="border-bottom: 4px solid #16A34A;">
        <div class="st-label">Total Hadir</div>
        <div class="st-val">{{ $summary['hadir'] }} Hari</div>
    </div>
    <div class="st-card" style="border-bottom: 4px solid #F5C400;">
        <div class="st-label">Total Terlambat</div>
        <div class="st-val" style="color:#D97706;">{{ $summary['telat'] }} Kali</div>
    </div>
    <div class="st-card" style="border-bottom: 4px solid #3B82F6;">
        <div class="st-label">Cuti / WFH / Sakit</div>
        <div class="st-val" style="color:#1D4ED8;">{{ $summary['cuti_sakit'] }} Hari</div>
    </div>
    <div class="st-card" style="border-bottom: 4px solid #EF4444;">
        <div class="st-label">Alpha (Tanpa Kabar)</div>
        <div class="st-val" style="color:#DC2626;">{{ $summary['alpha'] }} Hari</div>
    </div>
</div>

<div class="t-card">
    <div style="overflow-x: auto;">
        <table class="table-rekap">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Status</th>
                    <th>Modul Absen</th>
                    <th style="text-align:center;">Jam Masuk</th>
                    <th style="text-align:center;">Jam Pulang</th>
                    <th style="text-align:center;">Keterlambatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($timesheet as $day)
                <tr style="background: {{ $day['bg'] }};">
                    <td>{{ $day['tanggal']->format('d M Y') }}</td>
                    <td>{{ $day['tanggal']->translatedFormat('l') }}</td>
                    <td><span class="status-pill" style="color:{{ $day['color'] }}; border: 1px solid {{ $day['color'] }}; background:transparent;">{{ $day['status'] }}</span></td>
                    <td style="color:#6B7280; font-size:12px;">{{ $day['jenis'] }}</td>
                    <td style="text-align:center; font-family:monospace; font-size:14px; font-weight:bold;">{{ $day['time_in'] }}</td>
                    <td style="text-align:center; font-family:monospace; font-size:14px; font-weight:bold;">{{ $day['time_out'] }}</td>
                    <td style="text-align:center; color:#DC2626; font-size:12px;">{{ $day['keterlambatan'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection