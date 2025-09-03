<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Persetujuan Magang</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            color: #000;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
        }
        
        .header-text {
            text-align: center;
            margin-bottom: 5px;
        }
        
        .header-title {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
            color: #006db0;
        }
        
        .header-subtitle {
            font-size: 12px;
            margin: 2px 0;
            color: #666;
        }
        
        .header-address {
            font-size: 10px;
            margin: 5px 0;
            color: #666;
        }
        
        .divider {
            border-top: 2px solid #000;
            margin: 20px 0;
        }
        
        .document-info {
            margin-bottom: 25px;
        }
        
        .document-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .document-info td {
            padding: 2px 0;
            vertical-align: top;
        }
        
        .document-info .label {
            width: 120px;
            font-weight: normal;
        }
        
        .document-info .colon {
            width: 20px;
            text-align: center;
        }
        
        .content {
            margin: 25px 0;
            text-align: justify;
        }
        
        .content p {
            margin: 10px 0;
            text-indent: 0;
        }
        
        .participants-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .participants-table th,
        .participants-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }
        
        .participants-table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        
        .signature-section {
            margin-top: 40px;
            text-align: right;
        }
        
        .signature-box {
            display: inline-block;
            text-align: center;
            margin-top: 20px;
        }
        
        .signature-line {
            width: 200px;
            height: 80px;
            margin: 10px 0;
        }
        
        .signature-name {
            font-weight: bold;
            margin-top: 10px;
        }
        
        .signature-title {
            font-size: 11px;
            margin-top: 5px;
        }
        
        .footer {
            margin-top: 30px;
            font-size: 10px;
        }
        
        .footer-left {
            float: left;
        }
        
        .footer-right {
            float: right;
        }
        
        @page {
            margin: 2cm;
        }
    </style>
</head>
<body>
    <!-- Header with Logo and Institution Info -->
    <div class="header">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 100px; text-align: center; vertical-align: top;">
                    <img src="{{ public_path('image/logo.png') }}" alt="KOMDIGI Logo" style="width: 80px; height: 80px; margin: 0 auto;">
                </td>
                <td style="text-align: center; vertical-align: middle;">
                    <div class="header-text">
                        <p class="header-title">KEMENTERIAN KOMUNIKASI DAN DIGITAL RI</p>
                        <p class="header-title">SEKRETARIAT JENDERAL</p>
                        <p class="header-subtitle">BIRO SUMBER DAYA MANUSIA DAN ORGANISASI</p>
                        <p class="header-address">Jl. Medan Merdeka Barat No. 9, Jakarta 10110 Telp. (021) 3865189 www.kominfo.go.id</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    
    <div class="divider"></div>
    
    <!-- Document Information -->
    <div class="document-info">
        <table>
            <tr>
                <td class="label">Nomor</td>
                <td class="colon">:</td>
                <td>B-{{ str_pad($pengajuan->id, 3, '0', STR_PAD_LEFT) }}/SJ.2/KP.01.11/{{ date('m') }}/{{ date('Y') }}</td>
                <td rowspan="4" style="text-align: right; vertical-align: top; width: 200px;">
                    Jakarta, {{ now()->format('d F Y') }}
                </td>
            </tr>
            <tr>
                <td class="label">Klasifikasi</td>
                <td class="colon">:</td>
                <td>Biasa</td>
            </tr>
            <tr>
                <td class="label">Lampiran</td>
                <td class="colon">:</td>
                <td>1 (satu) berkas</td>
            </tr>
            <tr>
                <td class="label">Hal</td>
                <td class="colon">:</td>
                <td>Persetujuan Magang</td>
            </tr>
        </table>
    </div>
    
    <!-- Recipient -->
    <div style="margin: 25px 0;">
        <p>Yth.<br>
        Dekan Fakultas {{ $pengajuan->user->program_studi ?? 'xxx' }}<br>
        Universitas {{ explode(' ', $pengajuan->user->name)[count(explode(' ', $pengajuan->user->name)) - 1] ?? 'xxx' }}<br>
        di Tempat</p>
    </div>
    
    <!-- Content -->
    <div class="content">
        <p style="text-indent: 30px;">Sehubungan dengan surat Saudara Nomor : <strong>{{ 'B-' . str_pad($pengajuan->id + 100, 4, '0', STR_PAD_LEFT) . '/F9 / PP. 00.9 /' . date('m') . '/' . date('Y') }}</strong> tanggal {{ $pengajuan->created_at->format('d F Y') }} hal persetujuan magang.</p>
        
        <!-- Participants Table -->
        {{-- <table class="participants-table">
            <thead>
                <tr>
                    <th style="width: 10%;">No.</th>
                    <th style="width: 30%;">Nama</th>
                    <th style="width: 25%;">NIM/NPM</th>
                    <th style="width: 35%;">Program Studi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1.</td>
                    <td>{{ $pengajuan->nama_lengkap }}</td>
                    <td>{{ $pengajuan->user->nim_nip ?? 'xxx' }}</td>
                    <td>{{ $pengajuan->user->program_studi ?? 'xxx' }}</td>
                </tr>
            </tbody>
        </table> --}}
        
        <p style="text-indent: 30px;">Dengan ini kami informasikan bahwa mahasiswa tersebut dapat diterima untuk melaksanakan Praktek Kerja Lapangan (PKL) di Kementerian Komunikasi dan Digital dengan periode PKL sebagai berikut:</p>
        
        <!-- Period Table -->
        <table class="participants-table" style="margin: 15px 0;">
            <thead>
                <tr>
                    <th style="width: 10%;">No.</th>
                    <th style="width: 30%;">Nama</th>
                    <th style="width: 25%;">NIM/NPM</th>
                    <th style="width: 35%;">Periode PKL</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1.</td>
                    <td>{{ $pengajuan->nama_lengkap }}</td>
                    <td>{{ $pengajuan->user->nim_nip ?? 'xxx' }}</td>
                    <td>{{ now()->addDays(7)->format('d F Y') }} s.d<br>{{ now()->addDays(67)->format('d F Y') }}</td>
                </tr>
            </tbody>
        </table>
        
        <p style="text-indent: 30px;">Dimohon untuk peserta PKL diharapkan selalu mematuhi dan memperhatikan protokol kesehatan pada saat berada di lingkungan kantor.</p>
        
        <p>Atas perhatian dan kerja sama Saudara, kami ucapkan terima kasih.</p>
    </div>
    
    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-box">
            <p>Kepala Biro SDM dan Organisasi</p>
            <div class="signature-line"></div>
            <p class="signature-name">Imam Suwandi</p>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="footer">
        <div class="footer-left">
            <p>Tembusan:<br>
            Sekretaris Ditjen Komunikasi Publik Dan Media</p>
        </div>
        <div style="clear: both;"></div>
    </div>
</body>
</html> 