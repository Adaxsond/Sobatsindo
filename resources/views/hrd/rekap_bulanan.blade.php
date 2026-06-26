@extends('layouts.app')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Rekapitulasi Kehadiran Bulanan</h4>
        <p class="text-muted small">Periode: {{ \Carbon\Carbon::create(null, $bulan)->translatedFormat('F') }} {{ $tahun }}</p>
    </div>
    <a href="{{ route('admin.attendance') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali ke Validasi
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                    <th class="ps-4">Nama Pegawai</th>
                    <th class="text-center">WFO</th>
                    <th class="text-center">WFH/WFA</th>
                    <th class="text-center">Lembur</th>
                    <th class="text-center">Izin/Sakit</th>
                    <th class="text-center">Cuti</th>
                    <th class="text-center bg-dark text-white">Total Hadir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekapData as $data)
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold text-dark">{{ $data['nama'] }}</div>
                        <div class="small text-muted">{{ strtoupper(str_replace('_', ' ', $data['kategori'])) }}</div>
                    </td>
                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $data['wfo'] }} Hari</span></td>
                    <td class="text-center"><span class="badge bg-info-subtle text-info border border-info-subtle">{{ $data['remote'] }} Hari</span></td>
                    <td class="text-center"><span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">{{ $data['lembur'] }}x</span></td>
                    <td class="text-center text-danger fw-medium">{{ $data['izin_sakit'] }}</td>
                    <td class="text-center text-primary fw-medium">{{ $data['cuti'] }}</td>
                    <td class="text-center bg-light-subtle fw-bold fs-6 text-dark">{{ $data['total_kerja'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection