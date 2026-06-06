<!DOCTYPE html>
<html>
<head>
    <title>Laporan Mahasiswa - {{ $mahasiswa->name }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 210mm;
            margin: auto;
            background: white;
            padding: 20mm;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #4B49AC;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #4B49AC;
            text-transform: uppercase;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 10px;
            padding-bottom: 5px;
            color: #374151;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 8px;
        }
        .label {
            font-weight: 600;
            color: #6b7280;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .stat-box {
            background: #f9fafb;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #f0f0f0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #f9fafb;
        }
        .no-print {
            margin-top: 30px;
            text-align: center;
        }
        button {
            background: #4B49AC;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        @media print {
            body { background: white; padding: 0; }
            .container { box-shadow: none; border: none; width: 100%; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="title">LAPORAN REKAPITULASI MAGANG</div>
        <div style="font-size: 14px; color: #6b7280; margin-top: 5px;">BPS Kota Surabaya</div>
    </div>

    <div class="section">
        <div class="section-title">Informasi Mahasiswa</div>
        <div class="info-grid">
            <div class="label">Nama:</div><div>{{ $mahasiswa->name }}</div>
            <div class="label">Username:</div><div>{{ $mahasiswa->username }}</div>
            <div class="label">Email:</div><div>{{ $mahasiswa->email }}</div>
            <div class="label">Universitas:</div><div>{{ $mahasiswa->asal_universitas }}</div>
            <div class="label">Tim/Divisi:</div><div>{{ $mahasiswa->tim_divisi ?? '-' }}</div>
            <div class="label">Masa Magang:</div><div>{{ $mahasiswa->tanggal_masuk }} s.d {{ $mahasiswa->tanggal_keluar ?? 'Sekarang' }}</div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Statistik Kehadiran</div>
        <div class="stats-grid">
            <div class="stat-box">
                <div class="label" style="font-size: 12px;">Kehadiran Datang</div>
                <div style="margin-top: 5px;">
                    Ontime: <strong>{{ $stats['datang_ontime'] }}</strong><br>
                    Terlambat: <strong>{{ $stats['datang_telat'] }}</strong>
                </div>
            </div>
            <div class="stat-box">
                <div class="label" style="font-size: 12px;">Kehadiran Pulang</div>
                <div style="margin-top: 5px;">
                    Ontime: <strong>{{ $stats['pulang_ontime'] }}</strong><br>
                    Pulang Awal: <strong>{{ $stats['pulang_awal'] }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Data Perizinan</div>
        @if($perizinans->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th width="30">No</th>
                        <th width="120">Tanggal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($perizinans as $index => $izin)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($izin->tanggal_izin)->format('d/m/Y') }}</td>
                            <td>{{ $izin->keterangan_izin }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="font-size: 14px; color: #9ca3af; font-style: italic;">Tidak ada data perizinan.</div>
        @endif
    </div>

    <div class="no-print">
        <button onclick="window.print()">🖨 Cetak Laporan / PDF</button>
    </div>
</div>

</body>
</html>
