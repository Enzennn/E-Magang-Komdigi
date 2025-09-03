<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengajuan Magang Disetujui</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #006db0;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 8px 8px;
        }
        .success-icon {
            color: #28a745;
            font-size: 2em;
            text-align: center;
            margin-bottom: 20px;
        }
        .info-box {
            background-color: white;
            padding: 20px;
            border-left: 4px solid #006db0;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 0.9em;
        }
        .btn {
            display: inline-block;
            background-color: #006db0;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 4px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Selamat!</h1>
        <h2>Pengajuan Magang Anda Disetujui</h2>
    </div>
    
    <div class="content">
        <div class="success-icon">
            ✅
        </div>
        
        <p>Halo <strong>{{ $pengajuan->nama_lengkap }}</strong>,</p>
        
        <p>Kami dengan senang hati memberitahukan bahwa pengajuan magang Anda telah <strong>DISETUJUI</strong>!</p>
        
        <div class="info-box">
            <h3>Detail Pengajuan:</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Nomor Pengajuan:</td>
                    <td style="padding: 8px 0;">{{ $pengajuan->nomor_pengajuan }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Nama Lengkap:</td>
                    <td style="padding: 8px 0;">{{ $pengajuan->nama_lengkap }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Email:</td>
                    <td style="padding: 8px 0;">{{ $pengajuan->email_aktif }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Tanggal Pengajuan:</td>
                    <td style="padding: 8px 0;">{{ $pengajuan->created_at->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-weight: bold;">Tanggal Disetujui:</td>
                    <td style="padding: 8px 0;">{{ $pengajuan->tanggal_disetujui->format('d F Y, H:i') }}</td>
                </tr>
            </table>
        </div>
        
        @if($pengajuan->catatan_admin)
        <div class="info-box">
            <h3>Catatan dari Admin:</h3>
            <p style="font-style: italic;">{{ $pengajuan->catatan_admin }}</p>
        </div>
        @endif
        
        <h3>Langkah Selanjutnya:</h3>
        <ul>
            <li>Kami akan menghubungi Anda dalam 1-2 hari kerja untuk informasi lebih lanjut</li>
            <li>Siapkan dokumen-dokumen yang diperlukan</li>
            <li>Pastikan kontak Anda selalu aktif</li>
        </ul>
        
        <p>Jika ada pertanyaan, silakan hubungi kami melalui email ini atau telepon ke <strong>(021) 1234-5678</strong>.</p>
        
        <p>Terima kasih atas minat Anda untuk magang di Kementerian Komunikasi dan Digital.</p>
        
        <p>Hormat kami,<br>
        <strong>Tim Rekrutmen KOMDIGI</strong></p>
    </div>
    
    <div class="footer">
        <p>Email ini dikirim secara otomatis. Mohon jangan membalas email ini.</p>
        <p>&copy; {{ date('Y') }} Kementerian Komunikasi dan Digital. All rights reserved.</p>
    </div>
</body>
</html> 