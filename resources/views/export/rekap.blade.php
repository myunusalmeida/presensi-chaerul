<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }

        .header h2 {
            margin: 4px 0;
            font-size: 13px;
            font-weight: normal;
        }

        .header p {
            margin: 2px 0;
            font-size: 11px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        .text-left {
            text-align: left;
        }

        tfoot tr td,
        tfoot tr th {
            font-weight: bold;
            background-color: #f0f0f0;
        }

        .footer {
            margin-top: 24px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>REKAP ABSENSI SISWA</h1>
        <h2>{{ $kelas->nama_kelas }} — Semester {{ $tahunAjaran->semester }} {{ $tahunAjaran->tahun_ajaran }}</h2>
        <p>
            Periode: {{ $tahunAjaran->tanggal_mulai?->translatedFormat('d F Y') }}
            s/d {{ $tahunAjaran->tanggal_selesai?->translatedFormat('d F Y') }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">NIS</th>
                <th width="28%">Nama Siswa</th>
                <th width="12%">Jenis Kelamin</th>
                <th width="10%">Hadir</th>
                <th width="10%">Sakit</th>
                <th width="10%">Izin</th>
                <th width="10%">Alfa</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($statsPerSiswa as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row['siswa']->nis }}</td>
                    <td class="text-left">{{ $row['siswa']->nama }}</td>
                    <td>{{ $row['siswa']->jenis_kelamin }}</td>
                    <td>{{ $row['hadir'] }}</td>
                    <td>{{ $row['sakit'] }}</td>
                    <td>{{ $row['izin'] }}</td>
                    <td>{{ $row['alfa'] }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Total</td>
                <td>{{ number_format($totalHadir) }}</td>
                <td>{{ number_format($totalSakit) }}</td>
                <td>{{ number_format($totalIzin) }}</td>
                <td>{{ number_format($totalAlpa) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>
</body>

</html>
