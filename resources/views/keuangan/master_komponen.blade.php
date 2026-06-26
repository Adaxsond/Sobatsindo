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

    /* ── Section Titles ── */
    .section-chip { display:inline-flex; align-items:center; gap:8px; background:#F3F4F6; border-radius:8px; padding:8px 16px; font-size:11.5px; font-weight:800; color:#4B5563; letter-spacing:.05em; text-transform:uppercase; margin-bottom: 16px; border: 1px solid #E5E7EB;}

    /* ── Global Settings Card ── */
    .setting-card { background: #fff; border: 1px solid #EAEBE6; border-radius: 16px; padding: 20px; height: 100%; transition: all 0.2s; box-shadow: 0 2px 8px rgba(0,0,0,0.02); display: flex; flex-direction: column; justify-content: space-between; }
    .setting-card:hover { border-color: #D1D5DB; box-shadow: 0 8px 24px rgba(0,0,0,0.06); transform: translateY(-2px); }
    .setting-icon { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 16px; }
    .setting-title { font-size: 14px; font-weight: 800; color: #111; margin-bottom: 6px; letter-spacing: -0.01em;}
    .setting-desc { font-size: 11.5px; color: #6B7280; line-height: 1.5; margin-bottom: 20px; min-height: 36px; font-weight: 500;}
    
    /* ── Custom Inputs & Buttons ── */
    .input-grp-custom { background: #F9FAFB; border: 1.5px solid #E5E7EB; border-radius: 10px; overflow: hidden; display: flex; transition: all 0.2s;}
    .input-grp-custom:focus-within { border-color: #F5C400; box-shadow: 0 0 0 3px rgba(245,196,0,.12); background: #fff; }
    .input-grp-custom .input-group-text { background: transparent; border: none; color: #4B5563; font-weight: 700; font-size: 13px; padding: 10px 14px; }
    .input-grp-custom .form-control { border: none; background: transparent; font-weight: 800; font-size: 14px; color: #111; text-align: right; padding: 10px 14px; outline: none; box-shadow: none;}
    
    .btn-update { background: #111; color: #F5C400; border: none; font-size: 12px; font-weight: 800; padding: 12px; border-radius: 10px; width: 100%; transition: 0.2s; letter-spacing: 0.03em;}
    .btn-update:hover { background: #333; transform: translateY(-1px); }

    /* ── Category Card (Tabel Tunjangan) ── */
    .cat-card { background: #fff; border: 1px solid #EAEBE6; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.02); height: 100%; display: flex; flex-direction: column;}
    .cat-header { background: #FAFAF8; padding: 16px 20px; border-bottom: 1px solid #EAEBE6; display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 14px; color: #111; letter-spacing: -0.01em;}
    .cat-add-form { background: #fff; padding: 16px 20px; border-bottom: 1.5px dashed #E5E7EB; }
    .cat-table-wrap { max-height: 350px; overflow-y: auto; flex: 1; }
    .cat-table-wrap::-webkit-scrollbar { width: 5px; }
    .cat-table-wrap::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 10px; }
    
    .cat-table { width: 100%; font-size: 12.5px; border-collapse: collapse; }
    .cat-table td { padding: 14px 20px; vertical-align: middle; border-bottom: 1px solid #F4F4F2; }
    .cat-table tr:hover td { background: #FAFAF8; }
    
    .action-btn { width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; border: none; font-size: 13.5px; transition: 0.2s; cursor: pointer;}
    .btn-edit-sm { background: #EFF6FF; color: #1D4ED8; }
    .btn-edit-sm:hover { background: #DBEAFE; transform: translateY(-1px);}
    .btn-del-sm { background: #FEF2F2; color: #DC2626; }
    .btn-del-sm:hover { background: #FEE2E2; transform: translateY(-1px);}

    .f-ctrl-sm { background: #F9FAFB; border: 1.5px solid #E5E7EB; border-radius: 8px; font-size: 12.5px; font-weight: 500; padding: 8px 12px; color: #111; width: 100%; transition: all 0.2s; outline: none;}
    .f-ctrl-sm:focus { border-color: #F5C400; background: #fff;}
</style>

<div class="container-fluid py-3">

    {{-- ── Header ── --}}
    <div class="header-wrap">
        <div>
            <div class="page-title">Tarif & Tunjangan</div>
            <p class="page-sub">Kelola parameter tarif penggajian, tunjangan jabatan, dan standar pendidikan bagi pegawai USINDO.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-ok">
            <i class="bi bi-check-circle-fill" style="font-size:18px;"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── BAGIAN 1: ATURAN NOMINAL GLOBAL ── --}}
    <div class="section-chip"><i class="bi bi-globe2" style="color:#2563EB;"></i> Aturan Nominal Global & Pemotongan</div>
    
    <div class="row g-4 mb-5">
        @foreach($aturan_global as $global)
            @php
                $icon = 'bi-gear'; $color = '#6B7280'; $bg = '#F3F4F6'; $desc = '';
                
                if($global->kode == 'HADIR') {
                    $icon = 'bi-calendar-check-fill'; $color = '#059669'; $bg = '#D1FAE5';
                    $desc = 'Dikalikan dengan total hari kehadiran (Reguler/Lembur).';
                } elseif($global->kode == 'TELAT') {
                    $icon = 'bi-clock-history'; $color = '#DC2626'; $bg = '#FEE2E2';
                    $desc = 'Pemotongan (Denda) per 1x pelanggaran jam masuk / pulang.';
                } elseif($global->kode == 'BPJS') {
                    $icon = 'bi-shield-fill-plus'; $color = '#2563EB'; $bg = '#DBEAFE';
                    $desc = 'Persentase (%) potongan otomatis dari total Gaji Bruto pegawai.';
                } elseif($global->kode == 'SKS') {
                    $icon = 'bi-book-fill'; $color = '#D97706'; $bg = '#FEF3C7';
                    $desc = 'Dikalikan total jam mengajar di kelas (Khusus Dosen Luar).';
                } elseif($global->kode == 'LEMBUR') {
                    $icon = 'bi-moon-stars-fill'; $color = '#7C3AED'; $bg = '#EDE9FE';
                    $desc = 'Tarif upah lembur per 1 JAM (dihitung otomatis dari selisih menit).';
                } elseif($global->kode == 'MASA_KERJA') {
                    $icon = 'bi-award-fill'; $color = '#0D9488'; $bg = '#CCFBF1';
                    $desc = 'Tunjangan loyalitas dikalikan dengan lama masa kerja (Tahun).';
                }
            @endphp

            <div class="col-12 col-md-6 col-xl-4">
                <div class="setting-card">
                    <div>
                        <div class="setting-icon" style="background: {{ $bg }}; color: {{ $color }};"><i class="bi {{ $icon }}"></i></div>
                        <div class="setting-title">{{ $global->nama }}</div>
                        <div class="setting-desc">{{ $desc }}</div>
                    </div>
                    
                    {{-- Form dengan fungsi onsubmit agar titik dibuang saat disave --}}
                    <form action="{{ route('admin.komponen.update', $global->id) }}" method="POST" onsubmit="cleanRupiah(this)">
                        @csrf @method('PUT')
                        <div class="input-grp-custom mb-3 mt-2">
                            @if($global->kode == 'BPJS')
                                <input type="number" step="0.01" name="nominal" class="form-control" value="{{ $global->nominal + 0 }}" required style="text-align: left; padding-left: 16px;">
                                <span class="input-group-text">%</span>
                            @else
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="nominal" class="form-control format-rupiah" value="{{ number_format($global->nominal, 0, ',', '.') }}" oninput="formatTitik(this)" required>
                            @endif
                        </div>
                        <button type="submit" class="btn-update"><i class="bi bi-floppy-fill me-1"></i> Simpan Nominal</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ── BAGIAN 2: MASTER KATEGORI (Struktural, Fungsional, Pendidikan) ── --}}
    <div class="section-chip mt-2"><i class="bi bi-diagram-3-fill" style="color:#D97706;"></i> Standar Indeks Tunjangan (Dropdown Pegawai)</div>

    @php
        $kategori_list = [
            ['id' => 'struktural', 'title' => 'Jabatan Struktural', 'data' => $struktural, 'icon' => 'bi-building', 'color' => '#2563EB'],
            ['id' => 'fungsional', 'title' => 'Jabatan Fungsional', 'data' => $fungsional, 'icon' => 'bi-award-fill', 'color' => '#059669'],
            ['id' => 'pendidikan', 'title' => 'Pendidikan Terakhir', 'data' => $pendidikan, 'icon' => 'bi-mortarboard-fill', 'color' => '#D97706'],
            ['id' => 'TARIF_SKS', 'title' => 'Tarif Mengajar SKS', 'data' => $tarif_sks, 'icon' => 'bi-book-half', 'color' => '#10B981'] // <-- INI DIA!
        ];
    @endphp

    <div class="row g-4">
        @foreach($kategori_list as $kat)
        <div class="col-md-4">
            <div class="cat-card">
                <div class="cat-header">
                    <i class="bi {{ $kat['icon'] }}" style="color: {{ $kat['color'] }}; font-size:18px;"></i> {{ $kat['title'] }}
                </div>
                
                {{-- Form Tambah --}}
                <div class="cat-add-form bg-light">
                    <form action="{{ route('admin.komponen.store') }}" method="POST" class="row g-2 align-items-center">
                        @csrf
                        <input type="hidden" name="kategori" value="{{ $kat['id'] }}">
                        <div class="col-5"><input type="text" name="nama" class="f-ctrl-sm" placeholder="Nama..." required></div>
                        <div class="col-5"><input type="number" name="nominal" class="f-ctrl-sm" placeholder="Nominal Rp" required></div>
                        <div class="col-2"><button type="submit" class="btn btn-dark w-100" style="height: 35px; border-radius: 8px; font-weight:800; color:#F5C400;" title="Tambah Baru"><i class="bi bi-plus-lg"></i></button></div>
                    </form>
                </div>

                {{-- Tabel Data --}}
                <div class="cat-table-wrap">
                    <table class="cat-table">
                        <tbody>
                            @forelse($kat['data'] as $item)
                            <tr>
                                <td class="fw-bold text-dark">{{ $item->nama }}</td>
                                <td class="text-end text-success fw-bold" style="white-space:nowrap; font-size:13.5px;">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                <td class="text-end" style="width: 85px; white-space:nowrap; padding-left:0;">
                                    <div class="d-flex gap-1 justify-content-end">
                                        {{-- Tombol Edit Modal --}}
                                        <button type="button" class="action-btn btn-edit-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        
                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('admin.komponen.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus komponen ini? Pegawai yang memakai komponen ini nominalnya akan menjadi 0.');" style="margin:0;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="action-btn btn-del-sm" title="Hapus"><i class="bi bi-trash3-fill"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- Modal Edit untuk tiap Item --}}
                            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content border-0 rounded-4 shadow-lg">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="modal-title fw-bold" style="color:#111;">Edit Komponen</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.komponen.update', $item->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted text-uppercase mb-2" style="font-size:10px; letter-spacing:0.05em;">Nama Komponen</label>
                                                    <input type="text" name="nama" class="f-ctrl-sm" value="{{ $item->nama }}" required style="font-size:14px;">
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small fw-bold text-muted text-uppercase mb-2" style="font-size:10px; letter-spacing:0.05em;">Nominal (Rp)</label>
                                                    <input type="number" name="nominal" class="f-ctrl-sm" value="{{ $item->nominal }}" required style="font-size:14px; font-weight:700;">
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pt-0">
                                                <button type="button" class="btn btn-light btn-sm fw-bold" data-bs-dismiss="modal" style="border-radius:8px;">Batal</button>
                                                <button type="submit" class="btn btn-dark btn-sm px-3 fw-bold" style="border-radius:8px; color:#F5C400;">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted"><i class="bi bi-inbox d-block fs-3 mb-2 opacity-50"></i>Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

<script>
    // Fungsi untuk otomatis memberikan titik ribuan saat Bu Wiwin mengetik angka
    function formatTitik(input) {
        let value = input.value.replace(/[^,\d]/g, ''); // Buang huruf, sisakan angka
        let split = value.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        input.value = rupiah;
    }

    // Fungsi untuk menghapus titik sebelum dikirim ke Database Laravel
    function cleanRupiah(form) {
        let input = form.querySelector('.format-rupiah');
        if (input) {
            // Ubah "50.000" menjadi "50000" sebelum disubmit
            input.value = input.value.replace(/\./g, '');
        }
    }
</script>
@endsection