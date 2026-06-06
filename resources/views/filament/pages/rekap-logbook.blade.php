<x-filament-panels::page>
    <div>
        <style>
            /* Reuse Skydash/RP design system */
            .rl-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
            .rl-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
            .rl-grid-info { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
            @media (max-width: 1024px) { .rl-grid-4 { grid-template-columns: repeat(2, 1fr); } .rl-grid-info { grid-template-columns: repeat(2, 1fr); } }
            @media (max-width: 640px) { .rl-grid-4, .rl-grid-2, .rl-grid-info { grid-template-columns: 1fr; } }

            .rl-card { background: #fff; border-radius: 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.07); border: 1px solid #f0f0f0; }
            .rl-stat-card { border-radius: 14px; padding: 1.5rem; color: #fff; transition: all 0.25s ease; }
            .rl-stat-card:hover { opacity: 0.9; transform: translateY(-2px); }
            .rl-stat-tale { background: #7DA0FA; }
            .rl-stat-dark-blue { background: #4747A1; }
            .rl-stat-light-blue { background: #7978E9; }
            .rl-stat-light-danger { background: #F3797E; }
            .rl-stat-label { font-size: 0.85rem; font-weight: 500; margin-bottom: 0.75rem; opacity: 0.95; }
            .rl-stat-value { font-size: 1.75rem; font-weight: 800; line-height: 1; margin-bottom: 0.25rem; }
            .rl-stat-sub { font-size: 0.75rem; opacity: 0.75; }

            .rl-profile-wrap { margin-bottom: 1.5rem; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.07); border: 1px solid #f0f0f0; }
            .rl-profile-header { background: #4747A1; padding: 1.75rem 2rem; display: flex; align-items: center; gap: 1.25rem; }
            .rl-avatar { width: 60px; height: 60px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; color: #fff; flex-shrink: 0; }
            .rl-profile-name { font-size: 1.2rem; font-weight: 700; color: #fff; }
            .rl-profile-univ { font-size: 0.85rem; color: rgba(255,255,255,0.8); margin-top: 2px; }
            .rl-badge-aktif { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 100px; background: rgba(52,211,153,0.25); color: #A7F3D0; font-size: 0.7rem; font-weight: 600; margin-top: 6px; }
            .rl-badge-inactive { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 100px; background: rgba(239,68,68,0.25); color: #FCA5A5; font-size: 0.7rem; font-weight: 600; margin-top: 6px; }
            .rl-badge-dot { width: 6px; height: 6px; border-radius: 50%; }
            .rl-profile-body { background: #fff; padding: 1.5rem 2rem; }
            .rl-info-label { font-size: 0.7rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 3px; }
            .rl-info-value { font-size: 0.9rem; font-weight: 600; color: #1f2937; }

            .rl-chart-container { display: flex; align-items: flex-end; justify-content: space-between; gap: 2px; height: 180px; }
            .rl-chart-col { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; position: relative; }
            .rl-chart-bar { width: 100%; border-radius: 3px 3px 0 0; transition: all 0.3s ease; cursor: pointer; min-height: 2px; }
            .rl-chart-bar:hover { filter: brightness(1.15); }
            .rl-chart-tooltip { position: absolute; bottom: calc(100% + 8px); left: 50%; transform: translateX(-50%); background: #1f2937; color: #fff; font-size: 0.65rem; padding: 3px 8px; border-radius: 6px; white-space: nowrap; opacity: 0; pointer-events: none; transition: opacity 0.2s ease; z-index: 10; }
            .rl-chart-col:hover .rl-chart-tooltip { opacity: 1; }
            .rl-chart-date { font-size: 0.55rem; color: #9ca3af; margin-top: 4px; }
            .rl-chart-legend { display: flex; align-items: center; justify-content: center; gap: 1.5rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #f0f0f0; }
            .rl-chart-legend-item { display: flex; align-items: center; gap: 6px; }
            .rl-chart-legend-dot { width: 10px; height: 10px; border-radius: 3px; }
            .rl-chart-legend-text { font-size: 0.75rem; color: #9ca3af; }

            /* Kegiatan breakdown */
            .rl-kegiatan-item { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
            .rl-kegiatan-item:last-child { margin-bottom: 0; }
            .rl-kegiatan-icon { width: 36px; height: 36px; border-radius: 10px; background: #EDE9FE; color: #7978E9; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.75rem; font-weight: 800; }
            .rl-kegiatan-info { flex: 1; min-width: 0; }
            .rl-kegiatan-name { font-size: 0.82rem; font-weight: 600; color: #1f2937; margin: 0 0 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .rl-kegiatan-bar-bg { width: 100%; height: 8px; background: #f3f4f6; border-radius: 100px; overflow: hidden; }
            .rl-kegiatan-bar-fill { height: 100%; background: linear-gradient(90deg, #4B49AC, #7978E9); border-radius: 100px; transition: width 0.6s cubic-bezier(.25,.8,.25,1); min-width: 4px; }
            .rl-kegiatan-count { font-size: 0.78rem; font-weight: 700; color: #4B49AC; white-space: nowrap; flex-shrink: 0; }

            .rl-table { width: 100%; border-collapse: collapse; }
            .rl-table thead th { padding: 14px 20px; text-align: left; font-size: 0.7rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; background: #f9fafb; border-bottom: 1px solid #f0f0f0; }
            .rl-table tbody td { padding: 12px 20px; font-size: 0.85rem; color: #4b5563; border-bottom: 1px solid #f5f5f5; }
            .rl-table tbody tr:hover { background: rgba(125, 160, 250, 0.05); }
            .rl-table tbody tr:last-child td { border-bottom: none; }

            .rl-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 100px; font-size: 0.72rem; font-weight: 600; }
            .rl-badge-selesai { background: #D1FAE5; color: #065F46; }
            .rl-badge-belum { background: #FEF3C7; color: #92400E; }
            .rl-badge-dot-sm { width: 5px; height: 5px; border-radius: 50%; }

            .rl-filter-card { padding: 1.5rem 2rem; margin-bottom: 1.5rem; }
            .rl-filter-header { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; }
            .rl-filter-icon { width: 36px; height: 36px; border-radius: 10px; background: #EDE9FE; color: #7978E9; display: flex; align-items: center; justify-content: center; }
            .rl-filter-title { font-size: 1.05rem; font-weight: 700; color: #1f2937; }
            .rl-select {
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
                -webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;
                cursor: pointer !important;
            }
            .rl-select:focus { border-color: #7978E9 !important; box-shadow: 0 0 0 3px rgba(121,120,233,0.15) !important; }

            .rl-back-btn { display: inline-flex; align-items: center; gap: 8px; padding: 8px 18px; border-radius: 12px; background: #fff; border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05); color: #6b7280; font-size: 0.85rem; font-weight: 500; text-decoration: none; transition: all 0.2s ease; margin-bottom: 1.5rem; }
            .rl-back-btn:hover { color: #4747A1; border-color: #4747A1; box-shadow: 0 2px 8px rgba(71,71,161,0.15); }

            .rl-section-header { padding: 1.5rem 2rem; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; justify-content: space-between; }
            .rl-section-title { font-size: 1.1rem; font-weight: 700; color: #1f2937; }
            .rl-section-sub { font-size: 0.8rem; color: #9ca3af; margin-top: 3px; }
            .rl-count-badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 100px; background: #EDE9FE; color: #4747A1; font-size: 0.75rem; font-weight: 600; }

            .rl-panel-title { font-size: 1rem; font-weight: 700; color: #1f2937; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px; }
            .rl-panel-title svg { width: 20px; height: 20px; color: #4B49AC; }

            .rl-donut-wrap { display: flex; align-items: center; justify-content: center; margin: 1.5rem 0; position: relative; }
            .rl-donut-center { position: absolute; font-size: 1.5rem; font-weight: 800; color: #1f2937; }

            .rl-empty { text-align: center; padding: 4rem 2rem; }
            .rl-empty-icon { width: 80px; height: 80px; border-radius: 20px; background: #4747A1; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; }
            .rl-empty-title { font-size: 1.25rem; font-weight: 700; color: #1f2937; margin-bottom: 0.5rem; }
            .rl-empty-desc { font-size: 0.9rem; color: #9ca3af; max-width: 400px; margin: 0 auto; }
            .rl-no-data { padding: 3rem; text-align: center; }
            .rl-no-data-icon { color: #d1d5db; margin: 0 auto 1rem; }
            .rl-no-data-text { font-size: 1rem; font-weight: 600; color: #9ca3af; }
            .rl-no-data-sub { font-size: 0.85rem; color: #d1d5db; margin-top: 0.3rem; }

            /* Clickable kegiatan items */
            .rl-kegiatan-clickable { padding: 8px 12px; margin-left: -12px; margin-right: -12px; border-radius: 10px; transition: all 0.2s ease; }
            .rl-kegiatan-clickable:hover { background: #f5f3ff; }
            .rl-kegiatan-clickable:hover .rl-kegiatan-name { color: #4B49AC; }
            .rl-kegiatan-clickable:hover svg:last-child { color: #4B49AC; transform: translateX(2px); }
            .rl-kegiatan-active { background: #EDE9FE !important; border: 1px solid #c4b5fd; }
            .rl-kegiatan-active .rl-kegiatan-name { color: #4B49AC; }
            .rl-kegiatan-active .rl-kegiatan-icon { background: #4B49AC; color: #fff; }

            /* Detail panel */
            .rl-detail-panel { animation: rl-slide-in 0.3s ease; }
            @keyframes rl-slide-in { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
            .rl-detail-grid { display: grid; grid-template-columns: 1fr; gap: 1rem; }
            .rl-detail-card { background: #f9fafb; border-radius: 12px; padding: 1.25rem; border: 1px solid #f0f0f0; transition: all 0.2s; }
            .rl-detail-card:hover { border-color: #e0e0f0; box-shadow: 0 2px 8px rgba(75, 73, 172, 0.06); }
            .rl-detail-card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 8px; }
            .rl-detail-num { width: 28px; height: 28px; border-radius: 8px; background: #EDE9FE; color: #4B49AC; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.72rem; flex-shrink: 0; }
            .rl-detail-desc { background: #fff; border-radius: 8px; padding: 10px 14px; margin-bottom: 12px; border: 1px solid #e5e7eb; }
            .rl-detail-desc-label { font-size: 0.7rem; color: #9ca3af; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; display: flex; align-items: center; gap: 4px; }
            .rl-detail-desc-text { font-size: 0.85rem; color: #374151; line-height: 1.5; }
            .rl-detail-info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
            @media (max-width: 640px) { .rl-detail-info-grid { grid-template-columns: repeat(2, 1fr); } }
            .rl-detail-info-item { background: #fff; border-radius: 8px; padding: 8px 12px; border: 1px solid #e5e7eb; }
            .rl-detail-info-label { font-size: 0.65rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 2px; }
            .rl-detail-info-val { font-size: 0.82rem; font-weight: 600; color: #1f2937; }
            .rl-detail-link { display: inline-flex; align-items: center; gap: 6px; font-size: 0.82rem; font-weight: 600; color: #4B49AC; text-decoration: none; transition: all 0.2s; padding: 4px 0; }
            .rl-detail-link:hover { color: #3b3a8a; text-decoration: underline; }
            
            /* Print rules */
            @media print {
                body, html { background: #fff !important; }
                .fi-sidebar, .rl-back-btn, .rl-filter-card { display: none !important; }
                .fi-main { padding: 0 !important; margin: 0 !important; width: 100% !important; max-width: 100% !important; }
                .rl-card { box-shadow: none !important; border: 1px solid #ddd !important; }
                .rl-detail-panel { display: none !important; } /* Simplify print view */
            }
        </style>

        {{-- Top Bar with Print/Export --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
            <a href="{{ url('/admin') }}" class="rl-back-btn" style="margin-bottom: 0;">
                <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                Kembali ke Dashboard
            </a>
            <div style="display: flex; gap: 8px;">
                @if($selectedMahasiswa)
                <button wire:click="exportExcel" class="rl-back-btn" style="margin-bottom: 0; background: #10b981; color: #fff; border-color: #10b981;">
                    <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                    Ekspor Excel
                </button>
                @endif
                <button onclick="window.print()" class="rl-back-btn" style="margin-bottom: 0; background: #4747A1; color: #fff; border-color: #4747A1;">
                    <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.724.092m6.524-4.31a3 3 0 0 1-2.35 1.189 3 3 0 0 1-2.35-1.189M6.72 13.829A10.153 10.153 0 0 1 3 12c.0-4.97 4.03-9 9-9 4.97 0 9 4.03 9 9a10.153 10.153 0 0 1-3.72 1.829m-11.56 0c.343.052.682.107 1.022.166m10.538-.166a20.089 20.089 0 0 0-1.022.166m-10.538 0A19.924 19.924 0 0 0 12 14.125c1.69 0 3.32-.218 4.88-.622m-10.538 0A19.924 19.924 0 0 1 12 11.875A19.924 19.924 0 0 1 22.538 13.5z" /></svg>
                    Cetak PDF
                </button>
            </div>
        </div>

        {{-- Filter --}}
        <div class="rl-card rl-filter-card">
            <div class="rl-filter-header">
                <div class="rl-filter-icon">
                    <svg style="width:18px;height:18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" /></svg>
                </div>
                <div class="rl-filter-title">Filter Data</div>
            </div>
            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                <select wire:model.live="selectedMahasiswa" class="rl-select">
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach ($mahasiswaList as $mhs)
                        <option value="{{ $mhs['id'] }}">{{ $mhs['name'] }} — {{ $mhs['universitas'] }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterPeriode" class="rl-select" style="max-width:220px !important;">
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
            <div class="rl-profile-wrap">
                <div class="rl-profile-header">
                    <div class="rl-avatar">{{ strtoupper(substr($mahasiswaInfo['name'], 0, 1)) }}</div>
                    <div>
                        <div class="rl-profile-name">{{ $mahasiswaInfo['name'] }}</div>
                        <div class="rl-profile-univ">{{ $mahasiswaInfo['asal_universitas'] }}</div>
                        @if ($mahasiswaInfo['status'] === 'Aktif')
                            <div class="rl-badge-aktif"><span class="rl-badge-dot" style="background:#6EE7B7;"></span> Aktif</div>
                        @else
                            <div class="rl-badge-inactive"><span class="rl-badge-dot" style="background:#F87171;"></span> {{ $mahasiswaInfo['status'] }}</div>
                        @endif
                    </div>
                </div>
                <div class="rl-profile-body">
                    <div class="rl-grid-info">
                        <div><div class="rl-info-label">Username</div><div class="rl-info-value">{{ $mahasiswaInfo['username'] }}</div></div>
                        <div><div class="rl-info-label">Email</div><div class="rl-info-value" style="overflow:hidden;text-overflow:ellipsis;">{{ $mahasiswaInfo['email'] }}</div></div>
                        <div><div class="rl-info-label">Tim / Divisi</div><div class="rl-info-value">{{ $mahasiswaInfo['tim_divisi'] }}</div></div>
                        <div><div class="rl-info-label">Tanggal Masuk</div><div class="rl-info-value">{{ $mahasiswaInfo['tanggal_masuk'] }}</div></div>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="rl-grid-4" style="margin-bottom: 1.5rem;">
                <div class="rl-stat-card rl-stat-tale">
                    <div class="rl-stat-label">Total Logbook</div>
                    <div class="rl-stat-value">{{ $stats['total_logbook'] }}</div>
                    <div class="rl-stat-sub">{{ $periodeLabel }}</div>
                </div>
                <div class="rl-stat-card rl-stat-dark-blue">
                    <div class="rl-stat-label">Selesai</div>
                    <div class="rl-stat-value">{{ $stats['selesai'] }}</div>
                    <div class="rl-stat-sub">Logbook diselesaikan</div>
                </div>
                <div class="rl-stat-card rl-stat-light-danger">
                    <div class="rl-stat-label">Belum Selesai</div>
                    <div class="rl-stat-value">{{ $stats['belum_selesai'] }}</div>
                    <div class="rl-stat-sub">Masih dalam pengerjaan</div>
                </div>
                <div class="rl-stat-card rl-stat-light-blue">
                    <div class="rl-stat-label">% Penyelesaian</div>
                    <div class="rl-stat-value">{{ $stats['persentase_selesai'] }}%</div>
                    <div class="rl-stat-sub">Tingkat penyelesaian</div>
                </div>
            </div>

            {{-- Charts Row --}}
            <div class="rl-grid-2" style="margin-bottom: 1.5rem;">
                {{-- Progress Donut --}}
                <div class="rl-card" style="padding: 1.5rem 2rem;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.5rem;">
                        <div>
                            <div style="font-size:1.1rem;font-weight:700;color:#1f2937;">Tingkat Penyelesaian</div>
                            <div style="font-size:0.8rem;color:#9ca3af;margin-top:3px;">Logbook selesai vs belum</div>
                        </div>
                        <div style="font-size:1.75rem;font-weight:800;color:#4747A1;">{{ $stats['persentase_selesai'] }}%</div>
                    </div>
                    <div class="rl-donut-wrap">
                        <svg width="160" height="160" viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#E5E7EB" stroke-width="3" />
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#10b981" stroke-width="3" stroke-dasharray="{{ $stats['persentase_selesai'] }}, 100" stroke-linecap="round" />
                        </svg>
                        <div class="rl-donut-center">{{ $stats['persentase_selesai'] }}%</div>
                    </div>
                    <div style="border-top:1px solid #f0f0f0;padding-top:1rem;">
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 0;">
                            <div style="display:flex;align-items:center;gap:8px;"><div style="width:10px;height:10px;border-radius:50%;background:#10b981;"></div><span style="font-size:0.85rem;color:#6b7280;">Selesai</span></div>
                            <span style="font-size:0.85rem;font-weight:700;color:#1f2937;">{{ $stats['selesai'] }}</span>
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 0;">
                            <div style="display:flex;align-items:center;gap:8px;"><div style="width:10px;height:10px;border-radius:50%;background:#f59e0b;"></div><span style="font-size:0.85rem;color:#6b7280;">Belum Selesai</span></div>
                            <span style="font-size:0.85rem;font-weight:700;color:#1f2937;">{{ $stats['belum_selesai'] }}</span>
                        </div>
                    </div>
                </div>

                {{-- Bar Chart --}}
                <div class="rl-card" style="padding: 1.5rem 2rem;">
                    <div style="font-size:1.1rem;font-weight:700;color:#1f2937;margin-bottom:4px;">{{ $chartLabel }}</div>
                    <div style="font-size:0.8rem;color:#9ca3af;margin-bottom:1.5rem;">Grafik mingguan logbook berdasarkan periode</div>
                    @php $maxCount = max(array_column($dailyChart, 'count')) ?: 1; @endphp
                    <div style="display:flex;align-items:flex-end;gap:10px;height:260px;padding-bottom:32px;">
                        @foreach ($dailyChart as $week)
                            @php
                                $totalH = max(($week['count'] / $maxCount) * 210, 4);
                                $selesaiH = $week['count'] > 0 ? ($week['selesai'] / $week['count']) * $totalH : 0;
                                $belumH = $week['count'] > 0 ? ($week['belum'] / $week['count']) * $totalH : 0;
                            @endphp
                            <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;">
                                <div style="font-size:0.75rem;font-weight:800;color:#1f2937;margin-bottom:5px;">{{ $week['count'] }}</div>
                                <div style="width:100%;display:flex;flex-direction:column;border-radius:6px 6px 0 0;overflow:hidden;">
                                    @if($week['belum'] > 0)
                                    <div style="width:100%;height:{{ max($belumH, 18) }}px;background:#f59e0b;display:flex;align-items:center;justify-content:center;">
                                        <span style="font-size:0.65rem;font-weight:700;color:#fff;">{{ $week['belum'] }}</span>
                                    </div>
                                    @endif
                                    @if($week['selesai'] > 0)
                                    <div style="width:100%;height:{{ max($selesaiH, 18) }}px;background:#10b981;display:flex;align-items:center;justify-content:center;">
                                        <span style="font-size:0.65rem;font-weight:700;color:#fff;">{{ $week['selesai'] }}</span>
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
                    <div class="rl-chart-legend">
                        <div class="rl-chart-legend-item"><div class="rl-chart-legend-dot" style="background:#10b981;"></div><span class="rl-chart-legend-text">Selesai</span></div>
                        <div class="rl-chart-legend-item"><div class="rl-chart-legend-dot" style="background:#f59e0b;"></div><span class="rl-chart-legend-text">Belum Selesai</span></div>
                        <div class="rl-chart-legend-item"><div class="rl-chart-legend-dot" style="background:#E5E7EB;"></div><span class="rl-chart-legend-text">Tidak Ada</span></div>
                    </div>
                </div>
            </div>

            {{-- Jenis Kegiatan Breakdown --}}
            @if(count($jenisKegiatan) > 0)
            <div class="rl-card" style="padding: 1.5rem 2rem; margin-bottom: 1.5rem;">
                <h4 class="rl-panel-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                    Breakdown Tahapan GSBPM

                    <span style="font-size: 0.75rem; font-weight: 400; color: #9ca3af; margin-left: 4px;">— Klik untuk melihat detail</span>
                </h4>
                @php $maxKegiatan = collect($jenisKegiatan)->max('total') ?: 1; @endphp
                @foreach($jenisKegiatan as $idx => $kegiatan)
                    <div class="rl-kegiatan-item rl-kegiatan-clickable {{ $kegiatanDetail && $kegiatanDetail['nama'] === $kegiatan['nama'] ? 'rl-kegiatan-active' : '' }}"
                         wire:click="showKegiatanDetail('{{ $kegiatan['nama'] }}')"
                         style="cursor: pointer;">
                        <div class="rl-kegiatan-icon">{{ $idx + 1 }}</div>
                        <div class="rl-kegiatan-info">
                            <p class="rl-kegiatan-name">{{ $kegiatan['nama'] }}</p>
                            <div class="rl-kegiatan-bar-bg">
                                <div class="rl-kegiatan-bar-fill" style="width: {{ ($kegiatan['total'] / $maxKegiatan) * 100 }}%"></div>
                            </div>
                        </div>
                        <div class="rl-kegiatan-count">{{ $kegiatan['total'] }}x ({{ $kegiatan['selesai'] }} ✓)</div>
                        <svg style="width:16px;height:16px;color:#9ca3af;flex-shrink:0;transition:transform 0.2s;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </div>
                @endforeach
            </div>
            @endif

            {{-- Kegiatan Detail Panel --}}
            @if($kegiatanDetail)
            <div class="rl-card rl-detail-panel" style="margin-bottom: 1.5rem; overflow: hidden;">
                {{-- Detail Header --}}
                <div style="background: linear-gradient(135deg, #4B49AC 0%, #7978E9 100%); padding: 1.25rem 2rem; display: flex; align-items: center; justify-content: space-between;">
                    <div style="color: #fff;">
                        <div style="font-size: 0.75rem; font-weight: 500; opacity: 0.8; margin-bottom: 4px;">Detail GSBPM</div>
                        <div style="font-size: 1.15rem; font-weight: 700;">{{ $kegiatanDetail['nama'] }}</div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="display: flex; gap: 0.75rem;">
                            <div style="background: rgba(255,255,255,0.15); border-radius: 10px; padding: 8px 14px; text-align: center;">
                                <div style="font-size: 1.1rem; font-weight: 800; color: #fff;">{{ $kegiatanDetail['total'] }}</div>
                                <div style="font-size: 0.65rem; color: rgba(255,255,255,0.7);">Total</div>
                            </div>
                            <div style="background: rgba(16,185,129,0.25); border-radius: 10px; padding: 8px 14px; text-align: center;">
                                <div style="font-size: 1.1rem; font-weight: 800; color: #A7F3D0;">{{ $kegiatanDetail['selesai'] }}</div>
                                <div style="font-size: 0.65rem; color: rgba(255,255,255,0.7);">Selesai</div>
                            </div>
                            <div style="background: rgba(245,158,11,0.25); border-radius: 10px; padding: 8px 14px; text-align: center;">
                                <div style="font-size: 1.1rem; font-weight: 800; color: #FDE68A;">{{ $kegiatanDetail['belum'] }}</div>
                                <div style="font-size: 0.65rem; color: rgba(255,255,255,0.7);">Belum</div>
                            </div>
                        </div>
                        <button wire:click="closeKegiatanDetail" style="background: rgba(255,255,255,0.15); border: none; border-radius: 8px; padding: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                            <svg style="width:18px;height:18px;color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                </div>

                {{-- Detail Items --}}
                <div style="padding: 1.5rem 2rem;">
                    @if(count($kegiatanDetail['items']) > 0)
                        <div class="rl-detail-grid">
                            @foreach($kegiatanDetail['items'] as $idx => $item)
                                <div class="rl-detail-card" style="margin-left: {{ $item['level'] * 2 }}rem; position: relative;">
                                    @if($item['level'] > 0)
                                        <div style="position: absolute; left: -1.5rem; top: -0.5rem; width: 1.5rem; height: 2.5rem; border-left: 3px solid #c7d2fe; border-bottom: 3px solid #c7d2fe; border-bottom-left-radius: 8px;"></div>
                                        <span class="rl-badge" style="background:#e0e7ff; color:#4338ca; position: absolute; right: 1.25rem; top: -10px; font-size: 0.65rem; border: 1px solid #c7d2fe;">Lanjutan</span>
                                    @else
                                        <span class="rl-badge" style="background:#4B49AC; color:#fff; position: absolute; right: 1.25rem; top: -10px; font-size: 0.65rem;">Logbook Induk</span>
                                    @endif
                                    
                                    {{-- Card Header --}}
                                    <div class="rl-detail-card-header">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div class="rl-detail-num">{{ $idx + 1 }}</div>
                                            <div>
                                                <div style="font-size: 0.85rem; font-weight: 700; color: #1f2937;">{{ $item['hari'] }}, {{ $item['tanggal_pengerjaan'] }}</div>
                                                <div style="font-size: 0.72rem; color: #9ca3af;">ID: #{{ $item['id'] }} @if($item['parent_id']) | Lanjutan dari #{{ $item['parent_id'] }} @endif</div>
                                            </div>
                                        </div>
                                        @if ($item['status'] === 'Selesai')
                                            <span class="rl-badge rl-badge-selesai"><span class="rl-badge-dot-sm" style="background:#059669;"></span> Selesai</span>
                                        @else
                                            <span class="rl-badge rl-badge-belum"><span class="rl-badge-dot-sm" style="background:#D97706;"></span> Belum Selesai</span>
                                        @endif
                                    </div>

                                    {{-- Deskripsi --}}
                                    <div class="rl-detail-desc">
                                        <div class="rl-detail-desc-label">
                                            <svg style="width:14px;height:14px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                                            Deskripsi Kegiatan
                                        </div>
                                        <div class="rl-detail-desc-text">{{ $item['deskripsi_kegiatan'] }}</div>
                                    </div>

                                    {{-- Info Grid --}}
                                    <div class="rl-detail-info-grid">
                                        <div class="rl-detail-info-item">
                                            <div class="rl-detail-info-label">Jam Mulai</div>
                                            <div class="rl-detail-info-val"><span style="font-family:monospace;">{{ $item['jam_mulai'] }}</span></div>
                                        </div>
                                        <div class="rl-detail-info-item">
                                            <div class="rl-detail-info-label">Tgl Selesai</div>
                                            <div class="rl-detail-info-val">{{ $item['tanggal_selesai'] }}</div>
                                        </div>
                                    </div>

                                    {{-- Link Bukti --}}
                                    @if($item['link_bukti_dukung'])
                                        <div style="margin-top: 12px; border-top: 1px solid #f0f0f0; padding-top: 12px;">
                                            <a href="{{ $item['link_bukti_dukung'] }}" target="_blank" class="rl-detail-link">
                                                <svg style="width:14px;height:14px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" /></svg>
                                                Lihat Bukti Dukung
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rl-no-data">
                            <div class="rl-no-data-text">Tidak ada data logbook</div>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Table --}}
            <div class="rl-card" style="overflow:hidden;">
                <div class="rl-section-header">
                    <div>
                        <div class="rl-section-title">Riwayat Logbook</div>
                        <div class="rl-section-sub">Detail logbook harian mahasiswa</div>
                    </div>
                    <div class="rl-count-badge">{{ count($logbookData) }} data</div>
                </div>
                @if (count($logbookData) > 0)
                    <div style="overflow-x:auto;">
                        <table class="rl-table">
                            <thead><tr><th>No</th><th>Tanggal</th><th>Hari</th><th>Tahapan GSBPM</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach ($logbookData as $index => $data)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td style="font-weight:600;color:#1f2937;">{{ $data['tanggal'] }}</td>
                                        <td>{{ $data['hari'] }}</td>
                                        <td>{{ $data['gsbpm'] }}</td>
                                        <td><span style="font-family:monospace;">{{ $data['jam_mulai'] }}</span></td>
                                        <td><span style="font-family:monospace;">{{ $data['jam_selesai'] }}</span></td>
                                        <td>
                                            @if ($data['status'] === 'Selesai')
                                                <span class="rl-badge rl-badge-selesai"><span class="rl-badge-dot-sm" style="background:#059669;"></span> Selesai</span>
                                            @else
                                                <span class="rl-badge rl-badge-belum"><span class="rl-badge-dot-sm" style="background:#D97706;"></span> Belum Selesai</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="rl-no-data">
                        <svg style="width:60px;height:60px;" class="rl-no-data-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" /></svg>
                        <div class="rl-no-data-text">Belum ada data logbook</div>
                        <div class="rl-no-data-sub">Mahasiswa ini belum memiliki riwayat logbook</div>
                    </div>
                @endif
            </div>
        @else
            {{-- Empty State --}}
            <div class="rl-card rl-empty">
                <div class="rl-empty-icon">
                    <svg style="width:40px;height:40px;color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                </div>
                <div class="rl-empty-title">Pilih Mahasiswa</div>
                <p class="rl-empty-desc">Silakan pilih nama mahasiswa pada filter di atas untuk melihat rekap logbook dan visualisasi progres kegiatan.</p>
            </div>
        @endif
    </div>
</x-filament-panels::page>
