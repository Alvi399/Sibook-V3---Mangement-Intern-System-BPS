{{-- @dd($mahasiswa) --}}
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Magang - {{ $mahasiswa->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .user-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: bold;
            width: 150px;
            color: #333;
        }

        .info-value {
            color: #666;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>{{ $mahasiswa->name }}</h1>
        <p>Tanggal: {{ now() }}</p>
    </div>

    <div class="section">
        <div class="section-title">Informasi Dasar</div>
        <div class="user-info">
            <div class="info-row">
                <div class="info-label">Nama:</div>
                <div class="info-value">{{ $mahasiswa->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Asal Instansi:</div>
                <div class="info-value">{{ $mahasiswa->asal_universitas }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value">{{ $mahasiswa->email }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Team / Divisi:</div>
                <div class="info-value">{{ $mahasiswa->tim_divisi }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Masuk:</div>
                <div class="info-value">
                    {{ $mahasiswa->tanggal_masuk }}
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Keluar:</div>
                <div class="info-value">
                    {{ $mahasiswa->tanggal_keluar }}
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Hari Kerja (Aktif):</div>
                <div class="info-value">{{ $mahasiswa->total_hari_kerja }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Total Logbook:</div>
                <div class="info-value">{{ $logbookMhs->count() }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Total Presensi:</div>
                <div class="info-value">{{ $presensiMhs->count() }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Datang Ontime:</div>
                <div class="info-value">{{ $presensiDatangOntime->count() }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Datang Terlambat:</div>
                <div class="info-value">{{ $presensiDatangTerlambat->count() }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Pulang Ontime:</div>
                <div class="info-value">{{ $presensiPulangOntime->count() }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Pulang Awal:</div>
                <div class="info-value">{{ $presensiPulangAwal->count() }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Total Izin:</div>
                <div class="info-value">{{ $perizinans->count() }}</div>
            </div>
        </div>
    </div>

</body>

</html>
