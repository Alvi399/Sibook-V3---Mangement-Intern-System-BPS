<x-filament-panels::page>
    <div>
        <style>
            .rz-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
            .rz-grid-info { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
            @media (max-width: 1024px) { .rz-grid-3 { grid-template-columns: repeat(2, 1fr); } .rz-grid-info { grid-template-columns: repeat(2, 1fr); } }
            @media (max-width: 640px) { .rz-grid-3, .rz-grid-info { grid-template-columns: 1fr; } }

            .rz-card { background: #fff; border-radius: 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.07); border: 1px solid #f0f0f0; }
            .rz-stat-card { border-radius: 14px; padding: 1.5rem; color: #fff; transition: all 0.25s ease; }
            .rz-stat-card:hover { opacity: 0.9; transform: translateY(-2px); }
            .rz-stat-tale { background: #7DA0FA; }
            .rz-stat-dark-blue { background: #4747A1; }
            .rz-stat-light-danger { background: #F3797E; }
            .rz-stat-label { font-size: 0.85rem; font-weight: 500; margin-bottom: 0.75rem; opacity: 0.95; }
            .rz-stat-value { font-size: 1.75rem; font-weight: 800; line-height: 1; margin-bottom: 0.25rem; }
            .rz-stat-sub { font-size: 0.75rem; opacity: 0.75; }

            .rz-profile-wrap { margin-bottom: 1.5rem; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.07); border: 1px solid #f0f0f0; }
            .rz-profile-header { background: #4747A1; padding: 1.75rem 2rem; display: flex; align-items: center; gap: 1.25rem; }
            .rz-avatar { width: 60px; height: 60px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; color: #fff; flex-shrink: 0; }
            .rz-profile-name { font-size: 1.2rem; font-weight: 700; color: #fff; }
            .rz-profile-univ { font-size: 0.85rem; color: rgba(255,255,255,0.8); margin-top: 2px; }
            .rz-badge-aktif { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 100px; background: rgba(52,211,153,0.25); color: #A7F3D0; font-size: 0.7rem; font-weight: 600; margin-top: 6px; }
            .rz-badge-inactive { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 100px; background: rgba(239,68,68,0.25); color: #FCA5A5; font-size: 0.7rem; font-weight: 600; margin-top: 6px; }
            .rz-badge-dot { width: 6px; height: 6px; border-radius: 50%; }
            .rz-profile-body { background: #fff; padding: 1.5rem 2rem; }
            .rz-info-label { font-size: 0.7rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 3px; }
            .rz-info-value { font-size: 0.9rem; font-weight: 600; color: #1f2937; }

            /* Bar chart for monthly */
            .rz-bar-chart { display: flex; align-items: flex-end; justify-content: space-between; height: 200px; padding-top: 24px; gap: 16px; }
            .rz-bar-col { flex: 1; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; gap: 6px; position: relative; }
            .rz-bar-fill { width: 100%; max-width: 50px; background: linear-gradient(to top, #F3797E, #f59095); border-radius: 6px 6px 0 0; transition: height 0.6s cubic-bezier(.25,.8,.25,1); min-height: 4px; cursor: pointer; }
            .rz-bar-fill:hover { filter: brightness(1.15); }
            .rz-bar-label { font-size: 0.75rem; color: #9ca3af; text-align: center; white-space: nowrap; }
            .rz-bar-value { position: absolute; top: -18px; font-size: 0.78rem; font-weight: 700; color: #F3797E; }

            .rz-table { width: 100%; border-collapse: collapse; }
            .rz-table thead th { padding: 14px 20px; text-align: left; font-size: 0.7rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; background: #f9fafb; border-bottom: 1px solid #f0f0f0; }
            .rz-table tbody td { padding: 12px 20px; font-size: 0.85rem; color: #4b5563; border-bottom: 1px solid #f5f5f5; }
            .rz-table tbody tr:hover { background: rgba(243, 121, 126, 0.05); }
            .rz-table tbody tr:last-child td { border-bottom: none; }

            .rz-filter-card { padding: 1.5rem 2rem; margin-bottom: 1.5rem; }
            .rz-filter-header { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; }
            .rz-filter-icon { width: 36px; height: 36px; border-radius: 10px; background: #FEE2E2; color: #F3797E; display: flex; align-items: center; justify-content: center; }
            .rz-filter-title { font-size: 1.05rem; font-weight: 700; color: #1f2937; }
            .rz-select {
                width: 100% !important; max-width: 450px !important;
                padding: 12px 40px 12px 16px !important;
                font-size: 0.9rem !important;
                border: 2px solid #E5E7EB !important;
                border-radius: 12px !important;
                background-color: #fff !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 20 20' fill='%236b7280'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E%3C/svg%3E") !important;
                background-repeat: no-repeat !important;
                background-position: right 12px center !important;
                background-size: 20px !important;
                color: #374151 !important;
                outline: none !important;
                -webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;
                cursor: pointer !important;
            }
            .rz-select:focus { border-color: #F3797E !important; box-shadow: 0 0 0 3px rgba(243,121,126,0.15) !important; }

            .rz-back-btn { display: inline-flex; align-items: center; gap: 8px; padding: 8px 18px; border-radius: 12px; background: #fff; border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05); color: #6b7280; font-size: 0.85rem; font-weight: 500; text-decoration: none; transition: all 0.2s ease; margin-bottom: 1.5rem; }
            .rz-back-btn:hover { color: #4747A1; border-color: #4747A1; box-shadow: 0 2px 8px rgba(71,71,161,0.15); }

            .rz-section-header { padding: 1.5rem 2rem; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; justify-content: space-between; }
            .rz-section-title { font-size: 1.1rem; font-weight: 700; color: #1f2937; }
            .rz-section-sub { font-size: 0.8rem; color: #9ca3af; margin-top: 3px; }
            .rz-count-badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 100px; background: #FEE2E2; color: #991B1B; font-size: 0.75rem; font-weight: 600; }

            .rz-panel-title { font-size: 1rem; font-weight: 700; color: #1f2937; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px; }
            .rz-panel-title svg { width: 20px; height: 20px; color: #F3797E; }

            .rz-empty { text-align: center; padding: 4rem 2rem; }
            .rz-empty-icon { width: 80px; height: 80px; border-radius: 20px; background: #F3797E; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; }
            .rz-empty-title { font-size: 1.25rem; font-weight: 700; color: #1f2937; margin-bottom: 0.5rem; }
            .rz-empty-desc { font-size: 0.9rem; color: #9ca3af; max-width: 400px; margin: 0 auto; }
            .rz-no-data { padding: 3rem; text-align: center; }
            .rz-no-data-icon { color: #d1d5db; margin: 0 auto 1rem; }
            .rz-no-data-text { font-size: 1rem; font-weight: 600; color: #9ca3af; }
            .rz-no-data-sub { font-size: 0.85rem; color: #d1d5db; margin-top: 0.3rem; }

            .rz-bukti-link { display: inline-flex; align-items: center; gap: 4px; padding: 4px 12px; border-radius: 8px; background: #EDE9FE; color: #4747A1; font-size: 0.75rem; font-weight: 600; text-decoration: none; transition: all 0.2s; }
            .rz-bukti-link:hover { background: #4747A1; color: #fff; }

            /* Print rules */
            @media print {
                body, html { background: #fff !important; }
                .fi-sidebar, .rz-back-btn, .rz-filter-card { display: none !important; }
                .fi-main { padding: 0 !important; margin: 0 !important; width: 100% !important; max-width: 100% !important; }
                .rz-card { box-shadow: none !important; border: 1px solid #ddd !important; break-inside: avoid; }
            }
        </style>

        {{-- Top Bar with Print/Export --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
            <a href="{{ url('/admin') }}" class="rz-back-btn" style="margin-bottom: 0;">
                <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                Kembali ke Dashboard
            </a>
            <div style="display: flex; gap: 8px;">
                @if($selectedMahasiswa)
                <button wire:click="exportExcel" class="rz-back-btn" style="margin-bottom: 0; background: #10b981; color: #fff; border-color: #10b981;">
                    <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                    Ekspor Excel
                </button>
                @endif
                <button onclick="window.print()" class="rz-back-btn" style="margin-bottom: 0; background: #4747A1; color: #fff; border-color: #4747A1;">
                    <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.724.092m6.524-4.31a3 3 0 0 1-2.35 1.189 3 3 0 0 1-2.35-1.189M6.72 13.829A10.153 10.153 0 0 1 3 12c.0-4.97 4.03-9 9-9 4.97 0 9 4.03 9 9a10.153 10.153 0 0 1-3.72 1.829m-11.56 0c.343.052.682.107 1.022.166m10.538-.166a20.089 20.089 0 0 0-1.022.166m-10.538 0A19.924 19.924 0 0 0 12 14.125c1.69 0 3.32-.218 4.88-.622m-10.538 0A19.924 19.924 0 0 1 12 11.875A19.924 19.924 0 0 1 22.538 13.5z" /></svg>
                    Cetak PDF
                </button>
            </div>
        </div>

        {{-- Filter --}}
        <div class="rz-card rz-filter-card">
            <div class="rz-filter-header">
                <div class="rz-filter-icon">
                    <svg style="width:18px;height:18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" /></svg>
                </div>
                <div class="rz-filter-title">Filter Data</div>
            </div>
            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                <select wire:model.live="selectedMahasiswa" class="rz-select">
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach ($mahasiswaList as $mhs)
                        <option value="{{ $mhs['id'] }}">{{ $mhs['name'] }} — {{ $mhs['universitas'] }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterPeriode" class="rz-select" style="max-width:220px !important;">
                    <option value="all">📅 Semua Periode</option>
                    <option value="bulan_ini">🗓️ Bulan Ini</option>
                    <option value="1_bulan">📆 1 Bulan Terakhir</option>
                    <option value="2_bulan">📆 2 Bulan Terakhir</option>
                    <option value="3_bulan">📆 3 Bulan Terakhir</option>
                </select>
            </div>
        </div>

        @if ($mahasiswaInfo)
            {{-- Student Info Card --}}
            <div class="rz-profile-wrap">
                <div class="rz-profile-header">
                    <div class="rz-avatar">{{ strtoupper(substr($mahasiswaInfo['name'], 0, 1)) }}</div>
                    <div>
                        <div class="rz-profile-name">{{ $mahasiswaInfo['name'] }}</div>
                        <div class="rz-profile-univ">{{ $mahasiswaInfo['asal_universitas'] }}</div>
                        @if ($mahasiswaInfo['status'] === 'Aktif')
                            <div class="rz-badge-aktif"><span class="rz-badge-dot" style="background:#6EE7B7;"></span> Aktif</div>
                        @else
                            <div class="rz-badge-inactive"><span class="rz-badge-dot" style="background:#F87171;"></span> {{ $mahasiswaInfo['status'] }}</div>
                        @endif
                    </div>
                </div>
                <div class="rz-profile-body">
                    <div class="rz-grid-info">
                        <div><div class="rz-info-label">Username</div><div class="rz-info-value">{{ $mahasiswaInfo['username'] }}</div></div>
                        <div><div class="rz-info-label">Email</div><div class="rz-info-value" style="overflow:hidden;text-overflow:ellipsis;">{{ $mahasiswaInfo['email'] }}</div></div>
                        <div><div class="rz-info-label">Tim / Divisi</div><div class="rz-info-value">{{ $mahasiswaInfo['tim_divisi'] }}</div></div>
                        <div><div class="rz-info-label">Tanggal Masuk</div><div class="rz-info-value">{{ $mahasiswaInfo['tanggal_masuk'] }}</div></div>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="rz-grid-3" style="margin-bottom: 1.5rem;">
                <div class="rz-stat-card rz-stat-tale">
                    <div class="rz-stat-label">Total Izin</div>
                    <div class="rz-stat-value">{{ $stats['total_izin'] }}</div>
                    <div class="rz-stat-sub">{{ $periodeLabel }}</div>
                </div>
                <div class="rz-stat-card rz-stat-light-danger">
                    <div class="rz-stat-label">Izin Bulan Ini</div>
                    <div class="rz-stat-value">{{ $stats['izin_bulan_ini'] }}</div>
                    <div class="rz-stat-sub">Periode bulan berjalan</div>
                </div>
                <div class="rz-stat-card rz-stat-dark-blue">
                    <div class="rz-stat-label">Rata-rata / Bulan</div>
                    <div class="rz-stat-value">{{ $stats['rata_per_bulan'] }}</div>
                    <div class="rz-stat-sub">Frekuensi perizinan</div>
                </div>
            </div>

            {{-- Jenis Izin Breakdown --}}
            @if(count($jenisIzinChart) > 0)
            <div class="rz-card" style="padding: 1.5rem 2rem; margin-bottom: 1.5rem;">
                <h4 class="rz-panel-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                    {{ $chartLabel }}
                </h4>
                @php $maxIzin = collect($jenisIzinChart)->max('count') ?: 1; @endphp
                @foreach($jenisIzinChart as $idx => $izin)
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: #FEE2E2; color: #F3797E; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.75rem; font-weight: 800;">
                            {{ $idx + 1 }}
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <p style="font-size: 0.82rem; font-weight: 600; color: #1f2937; margin: 0 0 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $izin['keterangan'] }}
                            </p>
                            <div style="width: 100%; height: 8px; background: #f3f4f6; border-radius: 100px; overflow: hidden;">
                                <div style="height: 100%; background: linear-gradient(90deg, #F3797E, #f59095); border-radius: 100px; transition: width 0.6s cubic-bezier(.25,.8,.25,1); width: {{ ($izin['count'] / $maxIzin) * 100 }}%"></div>
                            </div>
                        </div>
                        <div style="font-size: 0.78rem; font-weight: 700; color: #F3797E; white-space: nowrap; flex-shrink: 0;">
                            {{ $izin['count'] }}x
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

            {{-- Table --}}
            <div class="rz-card" style="overflow:hidden;">
                <div class="rz-section-header">
                    <div>
                        <div class="rz-section-title">Riwayat Perizinan</div>
                        <div class="rz-section-sub">Detail semua pengajuan izin mahasiswa</div>
                    </div>
                    <div class="rz-count-badge">{{ count($perizinanData) }} data</div>
                </div>
                @if (count($perizinanData) > 0)
                    <div style="overflow-x:auto;">
                        <table class="rz-table">
                            <thead><tr><th>No</th><th>Tanggal Izin</th><th>Hari</th><th>Keterangan</th><th>Bukti</th><th>Diajukan</th></tr></thead>
                            <tbody>
                                @foreach ($perizinanData as $index => $data)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td style="font-weight:600;color:#1f2937;">{{ $data['tanggal'] }}</td>
                                        <td>{{ $data['hari'] }}</td>
                                        <td>{{ $data['keterangan'] }}</td>
                                        <td>
                                            @if($data['bukti'])
                                                <a href="{{ asset('storage/' . $data['bukti']) }}" target="_blank" class="rz-bukti-link">
                                                    <svg style="width:12px;height:12px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" /></svg>
                                                    Lihat
                                                </a>
                                            @else
                                                <span style="color:#d1d5db;">-</span>
                                            @endif
                                        </td>
                                        <td style="font-size:0.8rem;color:#9ca3af;">{{ $data['created_at'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="rz-no-data">
                        <svg style="width:60px;height:60px;" class="rz-no-data-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 0 1-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 0 0 1.183 1.981l6.478 3.488m8.839 2.51-4.66-2.51m0 0-1.023-.55a2.25 2.25 0 0 0-2.134 0l-1.022.55m0 0-4.661 2.51m16.5 1.615a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V8.844a2.25 2.25 0 0 1 1.183-1.981l7.5-4.039a2.25 2.25 0 0 1 2.134 0l7.5 4.039a2.25 2.25 0 0 1 1.183 1.98V19.5Z" /></svg>
                        <div class="rz-no-data-text">Belum ada data perizinan</div>
                        <div class="rz-no-data-sub">Mahasiswa ini belum pernah mengajukan izin</div>
                    </div>
                @endif
            </div>
        @else
            {{-- Empty State --}}
            <div class="rz-card rz-empty">
                <div class="rz-empty-icon">
                    <svg style="width:40px;height:40px;color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                </div>
                <div class="rz-empty-title">Pilih Mahasiswa</div>
                <p class="rz-empty-desc">Silakan pilih nama mahasiswa pada filter di atas untuk melihat rekap perizinan dan statistik izin.</p>
            </div>
        @endif
    </div>
</x-filament-panels::page>
