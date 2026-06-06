<x-filament-panels::page>
    {{-- Single wrapper to avoid Filament's gap-y-8 breaking internal layout --}}
    <div>
        <style>
            /* ===== Skydash Colors: #7DA0FA tale, #4747A1 dark-blue, #7978E9 light-blue, #F3797E danger ===== */

            /* Layout */
            .rp-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
            .rp-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
            .rp-grid-info { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
            @media (max-width: 1024px) { .rp-grid-4 { grid-template-columns: repeat(2, 1fr); } .rp-grid-info { grid-template-columns: repeat(2, 1fr); } }
            @media (max-width: 640px) { .rp-grid-4, .rp-grid-2, .rp-grid-info { grid-template-columns: 1fr; } }

            /* Cards */
            .rp-card { background: #fff; border-radius: 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.07); border: 1px solid #f0f0f0; }

            /* Stat Cards */
            .rp-stat-card { border-radius: 14px; padding: 1.5rem; color: #fff; transition: all 0.25s ease; }
            .rp-stat-card:hover { opacity: 0.9; transform: translateY(-2px); }
            .rp-stat-tale { background: #7DA0FA; } .rp-stat-tale:hover { background: #96b2fb; }
            .rp-stat-dark-blue { background: #4747A1; } .rp-stat-dark-blue:hover { background: #5050b2; }
            .rp-stat-light-blue { background: #7978E9; } .rp-stat-light-blue:hover { background: #8f8eed; }
            .rp-stat-light-danger { background: #F3797E; } .rp-stat-light-danger:hover { background: #f59095; }
            .rp-stat-label { font-size: 0.85rem; font-weight: 500; margin-bottom: 0.75rem; opacity: 0.95; }
            .rp-stat-value { font-size: 1.75rem; font-weight: 800; line-height: 1; margin-bottom: 0.25rem; }
            .rp-stat-sub { font-size: 0.75rem; opacity: 0.75; }

            /* Profile */
            .rp-profile-wrap { margin-bottom: 1.5rem; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.07); border: 1px solid #f0f0f0; }
            .rp-profile-header { background: #4747A1; padding: 1.75rem 2rem; display: flex; align-items: center; gap: 1.25rem; }
            .rp-avatar { width: 60px; height: 60px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; color: #fff; flex-shrink: 0; }
            .rp-profile-name { font-size: 1.2rem; font-weight: 700; color: #fff; }
            .rp-profile-univ { font-size: 0.85rem; color: rgba(255,255,255,0.8); margin-top: 2px; }
            .rp-badge-aktif { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 100px; background: rgba(52,211,153,0.25); color: #A7F3D0; font-size: 0.7rem; font-weight: 600; margin-top: 6px; }
            .rp-badge-inactive { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 100px; background: rgba(239,68,68,0.25); color: #FCA5A5; font-size: 0.7rem; font-weight: 600; margin-top: 6px; }
            .rp-badge-dot { width: 6px; height: 6px; border-radius: 50%; }
            .rp-profile-body { background: #fff; padding: 1.5rem 2rem; }

            /* Info */
            .rp-info-label { font-size: 0.7rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 3px; }
            .rp-info-value { font-size: 0.9rem; font-weight: 600; color: #1f2937; }

            /* Donut */
            .rp-donut-wrap { display: flex; align-items: center; justify-content: center; margin: 1.5rem 0; position: relative; }
            .rp-donut-center { position: absolute; font-size: 1.5rem; font-weight: 800; color: #1f2937; }

            /* Legend */
            .rp-legend-row { display: flex; align-items: center; justify-content: space-between; padding: 8px 0; }
            .rp-legend-left { display: flex; align-items: center; gap: 8px; }
            .rp-legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
            .rp-legend-label { font-size: 0.85rem; color: #6b7280; }
            .rp-legend-val { font-size: 0.85rem; font-weight: 700; color: #1f2937; }

            /* Chart */
            .rp-chart-container { display: flex; align-items: flex-end; justify-content: space-between; gap: 2px; height: 180px; }
            .rp-chart-col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; position: relative; }
            .rp-chart-bar { width: 100%; border-radius: 3px 3px 0 0; transition: all 0.3s ease; cursor: pointer; min-height: 2px; }
            .rp-chart-bar:hover { filter: brightness(1.15); }
            .rp-chart-tooltip { position: absolute; bottom: calc(100% + 8px); left: 50%; transform: translateX(-50%); background: #1f2937; color: #fff; font-size: 0.65rem; padding: 3px 8px; border-radius: 6px; white-space: nowrap; opacity: 0; pointer-events: none; transition: opacity 0.2s ease; z-index: 10; }
            .rp-chart-col:hover .rp-chart-tooltip { opacity: 1; }
            .rp-chart-date { font-size: 0.55rem; color: #9ca3af; margin-top: 4px; }
            .rp-chart-legend { display: flex; align-items: center; justify-content: center; gap: 1.5rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #f0f0f0; }
            .rp-chart-legend-item { display: flex; align-items: center; gap: 6px; }
            .rp-chart-legend-dot { width: 10px; height: 10px; border-radius: 3px; }
            .rp-chart-legend-text { font-size: 0.75rem; color: #9ca3af; }

            /* Table */
            .rp-table { width: 100%; border-collapse: collapse; }
            .rp-table thead th { padding: 14px 20px; text-align: left; font-size: 0.7rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; background: #f9fafb; border-bottom: 1px solid #f0f0f0; }
            .rp-table tbody td { padding: 12px 20px; font-size: 0.85rem; color: #4b5563; border-bottom: 1px solid #f5f5f5; }
            .rp-table tbody tr:hover { background: rgba(125, 160, 250, 0.05); }
            .rp-table tbody tr:last-child td { border-bottom: none; }

            /* Badges */
            .rp-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 100px; font-size: 0.72rem; font-weight: 600; }
            .rp-badge-ontime { background: #D1FAE5; color: #065F46; }
            .rp-badge-telat { background: #FEE2E2; color: #991B1B; }
            .rp-badge-pulang { background: #FEF3C7; color: #92400E; }
            .rp-badge-grey { background: #F3F4F6; color: #6B7280; }
            .rp-badge-dot-sm { width: 5px; height: 5px; border-radius: 50%; }

            /* Filter */
            .rp-filter-card { padding: 1.5rem 2rem; margin-bottom: 1.5rem; }
            .rp-filter-header { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; }
            .rp-filter-icon { width: 36px; height: 36px; border-radius: 10px; background: #EDE9FE; color: #7978E9; display: flex; align-items: center; justify-content: center; }
            .rp-filter-title { font-size: 1.05rem; font-weight: 700; color: #1f2937; }
            .rp-select {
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
                transition: border-color 0.2s ease !important;
                outline: none !important;
                -webkit-appearance: none !important;
                -moz-appearance: none !important;
                appearance: none !important;
                cursor: pointer !important;
                text-decoration: none !important;
                line-height: 1.5 !important;
                box-shadow: none !important;
            }
            .rp-select:focus { border-color: #7978E9 !important; box-shadow: 0 0 0 3px rgba(121,120,233,0.15) !important; }
            .rp-select option { text-decoration: none !important; background: #fff !important; color: #374151 !important; padding: 8px !important; }
            .rp-select::-ms-expand { display: none !important; }

            /* Back */
            .rp-back-btn { display: inline-flex; align-items: center; gap: 8px; padding: 8px 18px; border-radius: 12px; background: #fff; border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05); color: #6b7280; font-size: 0.85rem; font-weight: 500; text-decoration: none; transition: all 0.2s ease; margin-bottom: 1.5rem; }
            .rp-back-btn:hover { color: #4747A1; border-color: #4747A1; box-shadow: 0 2px 8px rgba(71,71,161,0.15); }

            /* Section */
            .rp-section-header { padding: 1.5rem 2rem; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; justify-content: space-between; }
            .rp-section-title { font-size: 1.1rem; font-weight: 700; color: #1f2937; }
            .rp-section-sub { font-size: 0.8rem; color: #9ca3af; margin-top: 3px; }
            .rp-count-badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 100px; background: #EDE9FE; color: #4747A1; font-size: 0.75rem; font-weight: 600; }

            /* Empty */
            .rp-empty { text-align: center; padding: 4rem 2rem; }
            .rp-empty-icon { width: 80px; height: 80px; border-radius: 20px; background: #4747A1; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; }
            .rp-empty-title { font-size: 1.25rem; font-weight: 700; color: #1f2937; margin-bottom: 0.5rem; }
            .rp-empty-desc { font-size: 0.9rem; color: #9ca3af; max-width: 400px; margin: 0 auto; }
            .rp-no-data { padding: 3rem; text-align: center; }
            .rp-no-data-icon { color: #d1d5db; margin: 0 auto 1rem; }
            .rp-no-data-text { font-size: 1rem; font-weight: 600; color: #9ca3af; }
            .rp-no-data-sub { font-size: 0.85rem; color: #d1d5db; margin-top: 0.3rem; }
            .rp-detail-link:hover { color: #3b3a8a; text-decoration: underline; }
            
            /* Print rules */
            @media print {
                body, html { background: #fff !important; }
                .fi-sidebar, .rp-back-btn, .rp-filter-card { display: none !important; }
                .fi-main { padding: 0 !important; margin: 0 !important; width: 100% !important; max-width: 100% !important; }
                .rp-card { box-shadow: none !important; border: 1px solid #ddd !important; break-inside: avoid; }
            }
        </style>

        {{-- Top Bar with Print/Export --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
            <a href="{{ url('/admin') }}" class="rp-back-btn" style="margin-bottom: 0;">
                <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                Kembali ke Dashboard
            </a>
            <div style="display: flex; gap: 8px;">
                @if($selectedMahasiswa)
                <button wire:click="exportExcel" class="rp-back-btn" style="margin-bottom: 0; background: #10b981; color: #fff; border-color: #10b981;">
                    <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                    Ekspor Excel
                </button>
                @endif
                <button onclick="window.print()" class="rp-back-btn" style="margin-bottom: 0; background: #4747A1; color: #fff; border-color: #4747A1;">
                    <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.724.092m6.524-4.31a3 3 0 0 1-2.35 1.189 3 3 0 0 1-2.35-1.189M6.72 13.829A10.153 10.153 0 0 1 3 12c.0-4.97 4.03-9 9-9 4.97 0 9 4.03 9 9a10.153 10.153 0 0 1-3.72 1.829m-11.56 0c.343.052.682.107 1.022.166m10.538-.166a20.089 20.089 0 0 0-1.022.166m-10.538 0A19.924 19.924 0 0 0 12 14.125c1.69 0 3.32-.218 4.88-.622m-10.538 0A19.924 19.924 0 0 1 12 11.875A19.924 19.924 0 0 1 22.538 13.5z" /></svg>
                    Cetak PDF
                </button>
            </div>
        </div>

        {{-- Filter --}}
        <div class="rp-card rp-filter-card">
            <div class="rp-filter-header">
                <div class="rp-filter-icon">
                    <svg style="width:18px;height:18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" /></svg>
                </div>
                <div class="rp-filter-title">Filter Data</div>
            </div>
            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                <select wire:model.live="selectedMahasiswa" class="rp-select">
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach ($mahasiswaList as $mhs)
                        <option value="{{ $mhs['id'] }}">{{ $mhs['name'] }} — {{ $mhs['universitas'] }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterPeriode" class="rp-select" style="max-width:220px !important;">
                    <option value="all">📅 Semua Periode</option>
                    <option value="bulan_ini">🗓️ Bulan Ini</option>
                    <option value="1_bulan">📆 1 Bulan Terakhir</option>
                    <option value="2_bulan">📆 2 Bulan Terakhir</option>
                    <option value="3_bulan">📆 3 Bulan Terakhir</option>
                </select>
            </div>
        </div>

        @if ($mahasiswaInfo)
            {{-- Student Info Card (single wrapper, no gap issues) --}}
            <div class="rp-profile-wrap">
                <div class="rp-profile-header">
                    <div class="rp-avatar">{{ strtoupper(substr($mahasiswaInfo['name'], 0, 1)) }}</div>
                    <div>
                        <div class="rp-profile-name">{{ $mahasiswaInfo['name'] }}</div>
                        <div class="rp-profile-univ">{{ $mahasiswaInfo['asal_universitas'] }}</div>
                        @if ($mahasiswaInfo['status'] === 'Aktif')
                            <div class="rp-badge-aktif"><span class="rp-badge-dot" style="background:#6EE7B7;"></span> Aktif</div>
                        @else
                            <div class="rp-badge-inactive"><span class="rp-badge-dot" style="background:#F87171;"></span> {{ $mahasiswaInfo['status'] }}</div>
                        @endif
                    </div>
                </div>
                <div class="rp-profile-body">
                    <div class="rp-grid-info">
                        <div><div class="rp-info-label">Username</div><div class="rp-info-value">{{ $mahasiswaInfo['username'] }}</div></div>
                        <div><div class="rp-info-label">Email</div><div class="rp-info-value" style="overflow:hidden;text-overflow:ellipsis;">{{ $mahasiswaInfo['email'] }}</div></div>
                        <div><div class="rp-info-label">No. WhatsApp</div><div class="rp-info-value">{{ $mahasiswaInfo['no_whatsapp'] }}</div></div>
                        <div><div class="rp-info-label">Jenis Kelamin</div><div class="rp-info-value">{{ $mahasiswaInfo['jenis_kelamin'] }}</div></div>
                        <div><div class="rp-info-label">Tim / Divisi</div><div class="rp-info-value">{{ $mahasiswaInfo['tim_divisi'] }}</div></div>
                        <div><div class="rp-info-label">Tanggal Masuk</div><div class="rp-info-value">{{ $mahasiswaInfo['tanggal_masuk'] }}</div></div>
                        <div><div class="rp-info-label">Tanggal Keluar</div><div class="rp-info-value">{{ $mahasiswaInfo['tanggal_keluar'] }}</div></div>
                        <div><div class="rp-info-label">Total Hari Kerja</div><div class="rp-info-value">{{ $mahasiswaInfo['total_hari_kerja'] }} hari</div></div>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="rp-grid-4" style="margin-bottom: 1.5rem;">
                <div class="rp-stat-card rp-stat-tale">
                    <div class="rp-stat-label">Total Presensi</div>
                    <div class="rp-stat-value">{{ $stats['total_presensi'] }}</div>
                    <div class="rp-stat-sub">{{ $periodeLabel }}</div>
                </div>
                <div class="rp-stat-card rp-stat-dark-blue">
                    <div class="rp-stat-label">Hadir Ontime</div>
                    <div class="rp-stat-value">{{ $stats['ontime_datang'] }}</div>
                    <div class="rp-stat-sub">Datang tepat waktu</div>
                </div>
                <div class="rp-stat-card rp-stat-light-danger">
                    <div class="rp-stat-label">Telat Datang</div>
                    <div class="rp-stat-value">{{ $stats['telat_datang'] }}</div>
                    <div class="rp-stat-sub">Terlambat hadir</div>
                </div>
                <div class="rp-stat-card rp-stat-light-blue">
                    <div class="rp-stat-label">Pulang Awal</div>
                    <div class="rp-stat-value">{{ $stats['pulang_awal'] }}</div>
                    <div class="rp-stat-sub">Pulang sebelum waktu</div>
                </div>
            </div>

            {{-- Charts --}}
            <div class="rp-grid-2" style="margin-bottom: 1.5rem;">
                {{-- Donut --}}
                <div class="rp-card" style="padding: 1.5rem 2rem;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.5rem;">
                        <div>
                            <div style="font-size:1.1rem;font-weight:700;color:#1f2937;">Persentase Ontime</div>
                            <div style="font-size:0.8rem;color:#9ca3af;margin-top:3px;">Berdasarkan status datang</div>
                        </div>
                        <div style="font-size:1.75rem;font-weight:800;color:#4747A1;">{{ $stats['persentase_ontime'] }}%</div>
                    </div>
                    <div class="rp-donut-wrap">
                        <svg width="160" height="160" viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#E5E7EB" stroke-width="3" />
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#7978E9" stroke-width="3" stroke-dasharray="{{ $stats['persentase_ontime'] }}, 100" stroke-linecap="round" />
                        </svg>
                        <div class="rp-donut-center">{{ $stats['persentase_ontime'] }}%</div>
                    </div>
                    <div style="border-top:1px solid #f0f0f0;padding-top:1rem;">
                        <div class="rp-legend-row"><div class="rp-legend-left"><div class="rp-legend-dot" style="background:#4747A1;"></div><span class="rp-legend-label">Ontime Datang</span></div><span class="rp-legend-val">{{ $stats['ontime_datang'] }}</span></div>
                        <div class="rp-legend-row"><div class="rp-legend-left"><div class="rp-legend-dot" style="background:#F3797E;"></div><span class="rp-legend-label">Telat Datang</span></div><span class="rp-legend-val">{{ $stats['telat_datang'] }}</span></div>
                        <div class="rp-legend-row"><div class="rp-legend-left"><div class="rp-legend-dot" style="background:#7978E9;"></div><span class="rp-legend-label">Ontime Pulang</span></div><span class="rp-legend-val">{{ $stats['ontime_pulang'] }}</span></div>
                        <div class="rp-legend-row"><div class="rp-legend-left"><div class="rp-legend-dot" style="background:#7DA0FA;"></div><span class="rp-legend-label">Pulang Awal</span></div><span class="rp-legend-val">{{ $stats['pulang_awal'] }}</span></div>
                    </div>
                </div>

                {{-- Bar Chart --}}
                <div class="rp-card" style="padding: 1.5rem 2rem;">
                    <div style="font-size:1.1rem;font-weight:700;color:#1f2937;margin-bottom:4px;">{{ $chartLabel }}</div>
                    <div style="font-size:0.8rem;color:#9ca3af;margin-bottom:1.5rem;">Grafik mingguan presensi berdasarkan periode</div>
                    @php $maxCount = max(array_column($dailyChart, 'count')) ?: 1; @endphp
                    <div style="display:flex;align-items:flex-end;gap:10px;height:260px;padding-bottom:32px;">
                        @foreach ($dailyChart as $week)
                            @php
                                $totalH = max(($week['count'] / $maxCount) * 210, 4);
                                $ontimeH = $week['count'] > 0 ? ($week['ontime'] / $week['count']) * $totalH : 0;
                                $telatH = $week['count'] > 0 ? ($week['telat'] / $week['count']) * $totalH : 0;
                            @endphp
                            <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;">
                                <div style="font-size:0.75rem;font-weight:800;color:#1f2937;margin-bottom:5px;">{{ $week['count'] }}</div>
                                <div style="width:100%;display:flex;flex-direction:column;border-radius:6px 6px 0 0;overflow:hidden;">
                                    @if($week['telat'] > 0)
                                    <div style="width:100%;height:{{ max($telatH, 18) }}px;background:#F3797E;display:flex;align-items:center;justify-content:center;">
                                        <span style="font-size:0.65rem;font-weight:700;color:#fff;">{{ $week['telat'] }}</span>
                                    </div>
                                    @endif
                                    @if($week['ontime'] > 0)
                                    <div style="width:100%;height:{{ max($ontimeH, 18) }}px;background:#7978E9;display:flex;align-items:center;justify-content:center;">
                                        <span style="font-size:0.65rem;font-weight:700;color:#fff;">{{ $week['ontime'] }}</span>
                                    </div>
                                    @endif
                                    @if($week['count'] == 0)
                                    <div style="width:100%;height:4px;background:#E5E7EB;border-radius:4px;"></div>
                                    @endif
                                </div>
                                <div style="font-size:0.6rem;color:#9ca3af;margin-top:6px;text-align:center;line-height:1.2;white-space:nowrap;">{{ $week['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="rp-chart-legend">
                        <div class="rp-chart-legend-item"><div class="rp-chart-legend-dot" style="background:#7978E9;"></div><span class="rp-chart-legend-text">Ontime</span></div>
                        <div class="rp-chart-legend-item"><div class="rp-chart-legend-dot" style="background:#F3797E;"></div><span class="rp-chart-legend-text">Telat</span></div>
                        <div class="rp-chart-legend-item"><div class="rp-chart-legend-dot" style="background:#E5E7EB;"></div><span class="rp-chart-legend-text">Tidak Hadir</span></div>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="rp-card" style="overflow:hidden;">
                <div class="rp-section-header">
                    <div>
                        <div class="rp-section-title">Riwayat Presensi</div>
                        <div class="rp-section-sub">Detail presensi harian mahasiswa</div>
                    </div>
                    <div class="rp-count-badge">{{ count($presensiData) }} data</div>
                </div>
                @if (count($presensiData) > 0)
                    <div style="overflow-x:auto;">
                        <table class="rp-table">
                            <thead><tr><th>No</th><th>Tanggal</th><th>Hari</th><th>Jam Datang</th><th>Jam Pulang</th><th>Status Datang</th><th>Status Pulang</th></tr></thead>
                            <tbody>
                                @foreach ($presensiData as $index => $data)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td style="font-weight:600;color:#1f2937;">{{ $data['tanggal'] }}</td>
                                        <td>{{ $data['hari'] }}</td>
                                        <td><span style="font-family:monospace;">{{ $data['jam_datang'] }}</span></td>
                                        <td><span style="font-family:monospace;">{{ $data['jam_pulang'] }}</span></td>
                                        <td>
                                            @if ($data['status_datang'] === 'ontime')
                                                <span class="rp-badge rp-badge-ontime"><span class="rp-badge-dot-sm" style="background:#059669;"></span> Ontime</span>
                                            @elseif ($data['status_datang'] === 'telat')
                                                <span class="rp-badge rp-badge-telat"><span class="rp-badge-dot-sm" style="background:#DC2626;"></span> Telat</span>
                                            @else
                                                <span class="rp-badge rp-badge-grey">{{ $data['status_datang'] }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($data['status_pulang'] === 'ontime')
                                                <span class="rp-badge rp-badge-ontime"><span class="rp-badge-dot-sm" style="background:#059669;"></span> Ontime</span>
                                            @elseif ($data['status_pulang'] === 'pulang_awal')
                                                <span class="rp-badge rp-badge-pulang"><span class="rp-badge-dot-sm" style="background:#D97706;"></span> Pulang Awal</span>
                                            @else
                                                <span class="rp-badge rp-badge-grey">{{ $data['status_pulang'] }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="rp-no-data">
                        <svg style="width:60px;height:60px;" class="rp-no-data-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" /></svg>
                        <div class="rp-no-data-text">Belum ada data presensi</div>
                        <div class="rp-no-data-sub">Mahasiswa ini belum memiliki riwayat presensi</div>
                    </div>
                @endif
            </div>
        @else
            {{-- Empty State --}}
            <div class="rp-card rp-empty">
                <div class="rp-empty-icon">
                    <svg style="width:40px;height:40px;color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                </div>
                <div class="rp-empty-title">Pilih Mahasiswa</div>
                <p class="rp-empty-desc">Silakan pilih nama mahasiswa pada filter di atas untuk melihat rekap presensi dan visualisasi data kehadiran.</p>
            </div>
        @endif
    </div>
</x-filament-panels::page>
