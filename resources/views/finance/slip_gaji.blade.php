<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $payroll->user->name }}</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; color: #000; margin: 0; padding: 20px; background: #fff; }
        
        /* 👇 KOP SURAT BARU: LOGO DI TENGAH ATAS */
        .kop-surat { text-align: center; border-bottom: 2.5px solid #000; padding-bottom: 15px; margin-bottom: 20px; }
        .logo-center { width: 90px; height: auto; margin-bottom: 12px; }
        .kop-title { font-size: 16px; font-weight: bold; margin: 0 0 4px 0; letter-spacing: 1px; }
        .kop-sub { font-size: 14px; font-weight: bold; margin: 0 0 2px 0; }
        /* --------------------------- */

        .info-karyawan { margin-bottom: 20px; }
        .info-karyawan table { width: 100%; font-size: 12px; }
        .info-karyawan td { padding: 2px 0; }

        .table-rincian { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table-rincian th, .table-rincian td { border: none; padding: 6px 0; }
        .table-rincian .col-left { width: 48%; padding-right: 10px; }
        .table-rincian .col-right { width: 48%; padding-left: 10px; border-left: 1px solid #fff; }
        .table-rincian .val-currency { text-align: right; }
        
        .border-top-thick { border-top: 2px solid #000 !important; }
        .border-bottom-thick { border-bottom: 2px solid #000 !important; }
        .fw-bold { font-weight: bold; }

        .sign-area { width: 100%; text-align: right; margin-top: 40px; padding-bottom: 30px; }
        .sign-box { display: inline-block; text-align: left; width: 230px; }
        
        @media print {
            @page { margin: 1cm; }
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 24px; background: #111; color: #F5C400; cursor: pointer; border: none; font-weight: bold; border-radius: 8px;">🖨️ Cetak Dokumen</button>
    </div>

    {{-- KOP SURAT BARU --}}
    <div class="kop-surat">
        <img src="{{ asset('assets/img/logo_usindo.webp') }}" class="logo-center" alt="Logo USINDO">
        <h1 class="kop-title">SLIP GAJI KARYAWAN</h1>
        <h2 class="kop-sub">UNIVERSITAS SEHATI INDONESIA (USINDO)</h2>
        <h2 class="kop-sub">TAHUN AKADEMIK {{ $payroll->tahun }}/{{ $payroll->tahun + 1 }}</h2>
        <h2 class="kop-sub">BULAN {{ strtoupper(\Carbon\Carbon::create()->month($payroll->bulan)->translatedFormat('F')) }} {{ $payroll->tahun }}</h2>
    </div>

    <div class="info-karyawan">
        <table>
            <tr>
                <td style="width: 80px;">NAMA</td>
                <td style="width: 10px;">:</td>
                <td class="fw-bold">{{ $payroll->user->name }}</td>
            </tr>
            <tr>
                <td>JABATAN</td>
                <td>:</td>
                <td class="fw-bold">{{ $payroll->user->jabatan->nama ?? 'Staf / Dosen' }}</td>
            </tr>
        </table>
    </div>

    <table class="table-rincian">
        <tr>
            <td class="col-left" style="vertical-align: top;">
                <table style="width: 100%;">
                    <tr><td>GAJI POKOK</td><td>: Rp</td><td class="val-currency">{{ number_format($payroll->gaji_pokok, 0, ',', '.') }}</td></tr>
                    <tr><td>TUNJANGAN JABATAN STRUKTURAL</td><td>: Rp</td><td class="val-currency">{{ number_format($payroll->t_jabatan, 0, ',', '.') }}</td></tr>
                    <tr><td>TUNJANGAN FUNGSIONAL</td><td>: Rp</td><td class="val-currency">{{ number_format($payroll->t_fungsional, 0, ',', '.') }}</td></tr>
                    <tr><td>TUNJANGAN TRANSPORT / SKS</td><td>: Rp</td><td class="val-currency">{{ number_format($payroll->t_transport, 0, ',', '.') }}</td></tr>
                    @if($payroll->t_lembur > 0)
                    <tr><td>UANG LEMBUR</td><td>: Rp</td><td class="val-currency">{{ number_format($payroll->t_lembur, 0, ',', '.') }}</td></tr>
                    @endif
                    <tr><td colspan="3">&nbsp;</td></tr>
                    <tr class="border-top-thick border-bottom-thick">
                        <td class="fw-bold">JUMLAH ( A )</td>
                        <td class="fw-bold">: Rp</td>
                        <td class="val-currency fw-bold">
                            {{ number_format($payroll->gaji_pokok + $payroll->t_jabatan + $payroll->t_fungsional + $payroll->t_transport + $payroll->t_lembur, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr><td colspan="3">&nbsp;</td></tr>
                    <tr>
                        <td class="fw-bold">PROSENTASE KEHADIRAN</td>
                        <td class="fw-bold">:</td>
                        <td class="fw-bold">100%</td>
                    </tr>
                </table>
            </td>
            
            <td class="col-right" style="vertical-align: top;">
                <table style="width: 100%;">
                    <tr><td class="fw-bold">POTONGAN :</td><td></td><td></td></tr>
                    <tr>
                        <td>PPH GAJI / LAINNYA (BPJS)</td>
                        <td>: Rp</td>
                        <td class="val-currency">{{ number_format($payroll->potongan_bpjs, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>TRANSPORT (KETIDAKHADIRAN) / PPh</td>
                        <td>: Rp</td>
                        <td class="val-currency">{{ number_format($payroll->potongan_denda, 0, ',', '.') }}</td>
                    </tr>
                    <tr><td colspan="3">&nbsp;</td></tr>
                    <tr><td colspan="3">&nbsp;</td></tr>
                    @if($payroll->t_lembur > 0) <tr><td colspan="3">&nbsp;</td></tr> @endif
                    <tr class="border-top-thick border-bottom-thick">
                        <td class="fw-bold">JUMLAH POTONGAN ( B )</td>
                        <td class="fw-bold">: Rp</td>
                        <td class="val-currency fw-bold">{{ number_format($payroll->potongan_bpjs + $payroll->potongan_denda, 0, ',', '.') }}</td>
                    </tr>
                    <tr><td colspan="3">&nbsp;</td></tr>
                    <tr>
                        <td class="fw-bold">TOTAL YANG DITERIMA ( A - B )</td>
                        <td class="fw-bold">: Rp</td>
                        <td class="val-currency fw-bold">{{ number_format($payroll->total_take_home_pay, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="sign-area">
        <div class="sign-box">
            {{-- 👇 TANGGAL OTOMATIS REAL-TIME --}}
            <p style="margin:0;">Karawang, {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }}</p>
            <p style="margin:0; font-weight:bold;">Ka. Biro Keuangan</p>
            <p style="margin: 50px 0;">TTD</p>
            <p style="margin:0; font-weight:bold; text-decoration: underline;">Wiwin Widianingsih, SE</p>
        </div>
    </div>

</body>
</html>