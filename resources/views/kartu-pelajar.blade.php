<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Pelajar - {{ $siswa->nama }}</title>
    <style>
        @page {
            margin: 0;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 0;
            width: 242.64pt;
            height: 153.07pt;
            overflow: hidden;
        }
        .card {
            width: 242.64pt;
            height: 153.07pt;
            border-collapse: collapse;
        }
        /* HEADER */
        .header-td {
            background-color: #4564e5;
            color: white;
            padding: 3pt 6pt;
            height: 32pt;
            vertical-align: middle;
        }
        .header-inner {
            width: 100%;
            border-collapse: collapse;
        }
        .logo-td {
            width: 22pt;
            vertical-align: middle;
        }
        .logo-wrap {
            width: 20pt;
            height: 20pt;
            border-radius: 50%;
            background-color: white;
            overflow: hidden;
            text-align: center;
        }
        .logo-wrap img {
            width: 20pt;
            height: 20pt;
        }
        .school-td {
            vertical-align: middle;
            padding-left: 4pt;
        }
        .school-name {
            font-size: 7pt;
            font-weight: bold;
            color: white;
        }
        .school-address {
            font-size: 4.5pt;
            color: rgba(255,255,255,0.85);
            margin-top: 1pt;
        }
        .card-label-td {
            width: 56pt;
            vertical-align: middle;
            text-align: right;
        }
        .card-label {
            font-size: 5pt;
            font-weight: bold;
            letter-spacing: 0.5pt;
            background-color: rgba(0,0,0,0.2);
            color: white;
            padding: 2pt 4pt;
            border-radius: 3pt;
            display: inline-block;
        }
        /* BODY */
        .body-td {
            vertical-align: top;
            padding: 0;
            height: 97pt;
        }
        .body-inner {
            width: 100%;
            height: 97pt;
            border-collapse: collapse;
        }
        .foto-col {
            width: 46pt;
            vertical-align: top;
            padding: 5pt 2pt 4pt 5pt;
        }
        .foto-box {
            width: 32pt;
            height: 43pt;
            border: 1pt solid #ccc;
            overflow: hidden;
            background-color: #f5f5f5;
            text-align: center;
            vertical-align: middle;
        }
        .foto-box img {
            width: 32pt;
            height: 43pt;
            object-fit: cover;
        }
        .foto-placeholder {
            font-size: 4.5pt;
            color: #aaa;
            display: block;
            padding-top: 15pt;
            line-height: 1.6;
        }
        .qr-box {
            width: 32pt;
            height: 32pt;
            margin-top: 4pt;
        }
        .qr-box img {
            width: 32pt;
            height: 32pt;
        }
        .info-col {
            vertical-align: top;
            padding: 5pt 5pt 3pt 3pt;
        }
        .student-name {
            font-size: 7pt;
            font-weight: bold;
            color: #1a1a2e;
            margin-bottom: 4pt;
            border-bottom: 0.5pt solid #e5e7eb;
            padding-bottom: 3pt;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            font-size: 5.5pt;
            padding: 1pt 0;
            vertical-align: top;
            line-height: 1.3;
        }
        .info-label {
            color: #666;
            white-space: nowrap;
            width: 1pt;
            padding-right: 2pt;
        }
        .info-colon {
            width: 1pt;
            padding-right: 3pt;
            color: #666;
        }
        .info-value {
            font-weight: bold;
            color: #222;
        }
        /* FOOTER */
        .footer-td {
            border-top: 0.5pt solid #e5e7eb;
            padding: 3pt 6pt 3pt;
            height: 24pt;
            vertical-align: middle;
        }
        .footer-inner {
            width: 100%;
            border-collapse: collapse;
        }
        .berlaku-td {
            vertical-align: middle;
        }
        .berlaku-label {
            font-size: 4.5pt;
            color: #888;
        }
        .berlaku-date {
            font-size: 5.5pt;
            font-weight: bold;
            color: #333;
            margin-top: 1pt;
        }
        .ttd-td {
            text-align: center;
            vertical-align: middle;
        }
        .ttd-title {
            font-size: 4.5pt;
            font-style: italic;
            color: #888;
        }
        .ttd-space {
            height: 8pt;
        }
        .ttd-name {
            font-size: 5pt;
            font-weight: bold;
            color: #4564e5;
        }
    </style>
</head>
<body>
<table class="card" cellspacing="0" cellpadding="0">
    {{-- HEADER --}}
    <tr>
        <td class="header-td">
            <table class="header-inner" cellspacing="0" cellpadding="0">
                <tr>
                    <td class="logo-td">
                        <div class="logo-wrap">
                            @if ($logo)
                                <img src="data:image/png;base64,{{ $logo }}" alt="Logo">
                            @endif
                        </div>
                    </td>
                    <td class="school-td">
                        <div class="school-name">{{ $pengaturan->nama_sekolah }}</div>
                        <div class="school-address">{{ $pengaturan->alamat }}</div>
                    </td>
                    <td class="card-label-td">
                        <span class="card-label">KARTU PELAJAR</span>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    {{-- BODY --}}
    <tr>
        <td class="body-td">
            <table class="body-inner" cellspacing="0" cellpadding="0">
                <tr>
                    <td class="foto-col">
                        <div class="foto-box">
                            @if ($foto)
                                <img src="data:image/jpeg;base64,{{ $foto }}" alt="Foto">
                            @else
                                <span class="foto-placeholder">Foto<br>Siswa</span>
                            @endif
                        </div>
                        <div class="qr-box">
                            <img src="data:image/png;base64,{{ $qrCode }}" alt="QR">
                        </div>
                    </td>
                    <td class="info-col">
                        <div class="student-name">{{ $siswa->nama }}</div>
                        <table class="info-table" cellspacing="0" cellpadding="0">
                            <tr>
                                <td class="info-label">NIS</td>
                                <td class="info-colon">:</td>
                                <td class="info-value">{{ $siswa->nis }}</td>
                            </tr>
                            <tr>
                                <td class="info-label">Kelas</td>
                                <td class="info-colon">:</td>
                                <td class="info-value">{{ $siswa->kelas->nama_kelas }}</td>
                            </tr>
                            <tr>
                                <td class="info-label">TTL</td>
                                <td class="info-colon">:</td>
                                <td class="info-value">{{ $siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td class="info-label">Alamat</td>
                                <td class="info-colon">:</td>
                                <td class="info-value">{{ $siswa->alamat }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    {{-- FOOTER --}}
    <tr>
        <td class="footer-td">
            <table class="footer-inner" cellspacing="0" cellpadding="0">
                <tr>
                    <td class="berlaku-td">
                        <div class="berlaku-label">Berlaku s/d</div>
                        <div class="berlaku-date">{{ \Carbon\Carbon::now()->addYears(3)->format('d/m/Y') }}</div>
                    </td>
                    <td class="ttd-td">
                        <div class="ttd-title">Kepala Sekolah</div>
                        <div class="ttd-space"></div>
                        <div class="ttd-name">{{ $pengaturan->kepala_sekolah ?? 'Kepala Sekolah' }}</div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
