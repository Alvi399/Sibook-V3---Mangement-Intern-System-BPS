<x-filament-panels::page>
    <div>
        <style>
            .rm-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
            .rm-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
            .rm-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
            @media (max-width: 1024px) { .rm-grid-4 { grid-template-columns: repeat(2, 1fr); } .rm-grid-3 { grid-template-columns: 1fr; } }
            @media (max-width: 640px) { .rm-grid-4, .rm-grid-2, .rm-grid-3 { grid-template-columns: 1fr; } }

            .rm-card { background: #fff; border-radius: 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.07); border: 1px solid #f0f0f0; }
            .rm-stat-card { border-radius: 14px; padding: 1.5rem; color: #fff; transition: all 0.25s ease; position: relative; overflow: hidden; }
            .rm-stat-card:hover { opacity: 0.9; transform: translateY(-2px); }
            .rm-stat-card::after { content: ''; position: absolute; top: -15px; right: -15px; width: 70px; height: 70px; border-radius: 50%; background: rgba(255,255,255,0.1); }
            .rm-stat-tale { background: #7DA0FA; }
            .rm-stat-dark-blue { background: #4747A1; }
            .rm-stat-light-blue { background: #7978E9; }
            .rm-stat-light-danger { background: #F3797E; }
            .rm-stat-success { background: #10b981; }
            .rm-stat-label { font-size: 0.85rem; font-weight: 500; margin-bottom: 0.75rem; opacity: 0.95; }
            .rm-stat-value { font-size: 1.75rem; font-weight: 800; line-height: 1; margin-bottom: 0.25rem; }
            .rm-stat-sub { font-size: 0.75rem; opacity: 0.75; }

            .rm-back-btn { display: inline-flex; align-items: center; gap: 8px; padding: 8px 18px; border-radius: 12px; background: #fff; border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05); color: #6b7280; font-size: 0.85rem; font-weight: 500; text-decoration: none; transition: all 0.2s ease; margin-bottom: 1.5rem; }
            .rm-back-btn:hover { color: #4747A1; border-color: #4747A1; box-shadow: 0 2px 8px rgba(71,71,161,0.15); }

            .rm-panel-title { font-size: 1rem; font-weight: 700; color: #1f2937; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px; }
            .rm-panel-title svg { width: 20px; height: 20px; color: #4B49AC; }

            /* Horizontal bar chart for universitas */
            .rm-hbar-item { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
            .rm-hbar-item:last-child { margin-bottom: 0; }
            .rm-hbar-pos { width: 28px; height: 28px; border-radius: 8px; background: #EDE9FE; color: #4B49AC; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.72rem; flex-shrink: 0; }
            .rm-hbar-info { flex: 1; min-width: 0; }
            .rm-hbar-name { font-size: 0.82rem; font-weight: 600; color: #1f2937; margin: 0 0 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .rm-hbar-bar-bg { width: 100%; height: 8px; background: #f3f4f6; border-radius: 100px; overflow: hidden; }
            .rm-hbar-bar-fill { height: 100%; background: linear-gradient(90deg, #7DA0FA, #4B49AC); border-radius: 100px; transition: width 0.6s cubic-bezier(.25,.8,.25,1); min-width: 4px; }
            .rm-hbar-count { font-size: 0.78rem; font-weight: 700; color: #4B49AC; white-space: nowrap; flex-shrink: 0; }

            /* Donut */
            .rm-donut-wrap { display: flex; align-items: center; justify-content: center; gap: 1.5rem; padding: 0.5rem 0; flex-wrap: wrap; }
            .rm-donut { width: 120px; height: 120px; border-radius: 50%; position: relative; flex-shrink: 0; }
            .rm-donut-center { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 78px; height: 78px; background: #fff; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: 0 0 8px rgba(0,0,0,0.06); }
            .rm-donut-center span { font-size: 1.2rem; font-weight: 800; color: #1f2937; line-height: 1; }
            .rm-donut-center small { font-size: 0.6rem; color: #9ca3af; margin-top: 2px; }
            .rm-donut-legend { display: flex; flex-direction: column; gap: 10px; }
            .rm-legend-item { display: flex; align-items: center; gap: 8px; font-size: 0.82rem; color: #4b5563; font-weight: 500; }
            .rm-legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

            /* Table */
            .rm-table { width: 100%; border-collapse: collapse; }
            .rm-table thead th { padding: 14px 16px; text-align: left; font-size: 0.7rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; background: #f9fafb; border-bottom: 1px solid #f0f0f0; }
            .rm-table tbody td { padding: 12px 16px; font-size: 0.85rem; color: #4b5563; border-bottom: 1px solid #f5f5f5; }
            .rm-table tbody tr { cursor: pointer; transition: background 0.15s; }
            .rm-table tbody tr:hover { background: rgba(75, 73, 172, 0.06); }
            .rm-table tbody tr:last-child td { border-bottom: none; }

            .rm-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 100px; font-size: 0.72rem; font-weight: 600; }
            .rm-badge-aktif { background: #D1FAE5; color: #065F46; }
            .rm-badge-selesai { background: #FEE2E2; color: #991B1B; }
            .rm-badge-warning { background: #FEF3C7; color: #92400E; }
            .rm-badge-dot-sm { width: 5px; height: 5px; border-radius: 50%; }

            .rm-section-header { padding: 1.5rem 2rem; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; justify-content: space-between; }
            .rm-section-title { font-size: 1.1rem; font-weight: 700; color: #1f2937; }
            .rm-section-sub { font-size: 0.8rem; color: #9ca3af; margin-top: 3px; }
            .rm-count-badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 100px; background: #EDE9FE; color: #4747A1; font-size: 0.75rem; font-weight: 600; }

            .rm-click-hint { font-size: 0.75rem; color: #9ca3af; font-style: italic; margin-top: 2px; }

            /* Detail Modal */
            .rm-modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 50; display: flex; align-items: center; justify-content: center; padding: 1rem; backdrop-filter: blur(4px); }
            .rm-modal { background: #fff; border-radius: 16px; max-width: 600px; width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
            .rm-modal-header { background: #4747A1; padding: 1.5rem 2rem; display: flex; align-items: center; justify-content: space-between; border-radius: 16px 16px 0 0; }
            .rm-modal-title { font-size: 1.1rem; font-weight: 700; color: #fff; }
            .rm-modal-close { width: 32px; height: 32px; border-radius: 8px; background: rgba(255,255,255,0.2); border: none; color: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.2s; }
            .rm-modal-close:hover { background: rgba(255,255,255,0.3); }
            .rm-modal-body { padding: 1.5rem 2rem; }
            .rm-modal-info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem; }
            .rm-modal-info-label { font-size: 0.7rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 2px; }
            .rm-modal-info-value { font-size: 0.9rem; font-weight: 600; color: #1f2937; }
            .rm-modal-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; }
            .rm-modal-stat-item { text-align: center; padding: 12px 8px; background: #f9fafb; border-radius: 10px; }
            .rm-modal-stat-val { font-size: 1.2rem; font-weight: 800; line-height: 1; margin-bottom: 4px; }
            .rm-modal-stat-label { font-size: 0.68rem; color: #6b7280; }
            .rm-modal-progress { margin-top: 1rem; }
            .rm-modal-progress-header { display: flex; justify-content: space-between; margin-bottom: 6px; }
            .rm-modal-progress-label { font-size: 0.78rem; font-weight: 600; color: #374151; }
            .rm-modal-progress-pct { font-size: 0.82rem; font-weight: 800; }
            .rm-modal-progress-bg { width: 100%; height: 10px; background: #f3f4f6; border-radius: 100px; overflow: hidden; }
            .rm-modal-progress-fill { height: 100%; border-radius: 100px; transition: width 0.6s cubic-bezier(.25,.8,.25,1); }

            .rm-filter-card { padding: 1.5rem 2rem; margin-bottom: 1.5rem; }
            .rm-filter-header { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; }
            .rm-filter-icon { width: 36px; height: 36px; border-radius: 10px; background: #EDE9FE; color: #7978E9; display: flex; align-items: center; justify-content: center; }
            .rm-filter-title { font-size: 1.05rem; font-weight: 700; color: #1f2937; }
            .rm-select {
                width: 100% !important; max-width: 250px !important;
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
            .rm-select:focus { border-color: #7978E9 !important; box-shadow: 0 0 0 3px rgba(121,120,233,0.15) !important; }

            /* Print rules */
            @media print {
                body, html { background: #fff !important; }
                .fi-sidebar, .rm-back-btn, .rm-filter-card { display: none !important; }
                .fi-main { padding: 0 !important; margin: 0 !important; width: 100% !important; max-width: 100% !important; }
                .rm-card { box-shadow: none !important; border: 1px solid #ddd !important; break-inside: avoid; }
            }
        </style>

        {{-- Top Bar with Print/Export --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
            <a href="{{ url('/admin') }}" class="rm-back-btn" style="margin-bottom: 0;">
                <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                Kembali ke Dashboard
            </a>
            <div style="display: flex; gap: 8px;">
                <button wire:click="exportExcel" class="rm-back-btn" style="margin-bottom: 0; background: #10b981; color: #fff; border-color: #10b981;">
                    <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                    Ekspor Excel
                </button>
                <button onclick="window.print()" class="rm-back-btn" style="margin-bottom: 0; background: #4747A1; color: #fff; border-color: #4747A1;">
                    <svg style="width:16px;height:16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.724.092m6.524-4.31a3 3 0 0 1-2.35 1.189 3 3 0 0 1-2.35-1.189M6.72 13.829A10.153 10.153 0 0 1 3 12c.0-4.97 4.03-9 9-9 4.97 0 9 4.03 9 9a10.153 10.153 0 0 1-3.72 1.829m-11.56 0c.343.052.682.107 1.022.166m10.538-.166a20.089 20.089 0 0 0-1.022.166m-10.538 0A19.924 19.924 0 0 0 12 14.125c1.69 0 3.32-.218 4.88-.622m-10.538 0A19.924 19.924 0 0 1 12 11.875A19.924 19.924 0 0 1 22.538 13.5z" /></svg>
                    Cetak PDF
                </button>
            </div>
        </div>

        {{-- Filter Periode --}}
        <div class="rm-card rm-filter-card">
            <div class="rm-filter-header">
                <div class="rm-filter-icon">
                    <svg style="width:18px;height:18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" /></svg>
                </div>
                <div class="rm-filter-title">Filter Periode</div>
            </div>
            <select wire:model.live="filterPeriode" class="rm-select">
                <option value="all">📅 Semua Periode</option>
                <option value="bulan_ini">🗓️ Bulan Ini</option>
                <option value="1_bulan">📆 1 Bulan Terakhir</option>
                <option value="2_bulan">📆 2 Bulan Terakhir</option>
                <option value="3_bulan">📆 3 Bulan Terakhir</option>
            </select>
        </div>

        <div class="rm-grid-4" style="margin-bottom: 1.5rem;">
            <div class="rm-stat-card rm-stat-tale">
                <div class="rm-stat-label">Total Mahasiswa</div>
                <div class="rm-stat-value">{{ $overviewStats['total'] }}</div>
                <div class="rm-stat-sub">Seluruh mahasiswa magang</div>
            </div>
            <div class="rm-stat-card rm-stat-dark-blue">
                <div class="rm-stat-label">Aktif</div>
                <div class="rm-stat-value">{{ $overviewStats['aktif'] }}</div>
                <div class="rm-stat-sub">Sedang menjalani magang</div>
            </div>
            <div class="rm-stat-card rm-stat-light-danger">
                <div class="rm-stat-label">Hampir Selesai</div>
                <div class="rm-stat-value">{{ $overviewStats['hampir_selesai'] }}</div>
                <div class="rm-stat-sub">Sisa ≤ 7 hari</div>
            </div>
            <div class="rm-stat-card rm-stat-success">
                <div class="rm-stat-label">Selesai</div>
                <div class="rm-stat-value">{{ $overviewStats['selesai'] }}</div>
                <div class="rm-stat-sub">Masa magang berakhir</div>
            </div>
        </div>

        {{-- Charts Row --}}
        <div class="rm-grid-3" style="margin-bottom: 1.5rem;">
            {{-- Distribusi Universitas --}}
            <div class="rm-card" style="padding: 1.5rem 2rem;">
                <h4 class="rm-panel-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" /></svg>
                    Distribusi Universitas
                </h4>
                @php $maxUniv = collect($distribusiUniversitas)->max('total') ?: 1; @endphp
                @forelse($distribusiUniversitas as $idx => $univ)
                    <div class="rm-hbar-item">
                        <div class="rm-hbar-pos">{{ $idx + 1 }}</div>
                        <div class="rm-hbar-info">
                            <p class="rm-hbar-name">{{ $univ['nama'] }}</p>
                            <div class="rm-hbar-bar-bg">
                                <div class="rm-hbar-bar-fill" style="width: {{ ($univ['total'] / $maxUniv) * 100 }}%"></div>
                            </div>
                        </div>
                        <div class="rm-hbar-count">{{ $univ['total'] }}</div>
                    </div>
                @empty
                    <div style="text-align:center;color:#9ca3af;padding:2rem 0;">Belum ada data</div>
                @endforelse
            </div>

            {{-- Distribusi Divisi --}}
            <div class="rm-card" style="padding: 1.5rem 2rem;">
                <h4 class="rm-panel-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                    Distribusi Divisi / Tim
                </h4>
                @php
                    $divisiColors = ['#4747A1', '#7978E9', '#7DA0FA', '#F3797E', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'];
                    $totalDivisi = collect($distribusiDivisi)->sum('total') ?: 1;
                    $degStart = 0;
                    $conicParts = [];
                    foreach ($distribusiDivisi as $i => $d) {
                        $deg = ($d['total'] / $totalDivisi) * 360;
                        $color = $divisiColors[$i % count($divisiColors)];
                        $conicParts[] = "$color {$degStart}deg " . ($degStart + $deg) . "deg";
                        $degStart += $deg;
                    }
                    $conicGradient = implode(', ', $conicParts);
                @endphp
                @if(count($distribusiDivisi) > 0)
                    <div class="rm-donut-wrap">
                        <div class="rm-donut" style="background: conic-gradient({{ $conicGradient }});">
                            <div class="rm-donut-center">
                                <span>{{ $totalDivisi }}</span>
                                <small>Total</small>
                            </div>
                        </div>
                        <div class="rm-donut-legend">
                            @foreach($distribusiDivisi as $i => $d)
                                <div class="rm-legend-item">
                                    <div class="rm-legend-dot" style="background: {{ $divisiColors[$i % count($divisiColors)] }};"></div>
                                    {{ $d['nama'] }} ({{ $d['total'] }})
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div style="text-align:center;color:#9ca3af;padding:2rem 0;">Belum ada data divisi</div>
                @endif
            </div>

            {{-- Distribusi Gender --}}
            <div class="rm-card" style="padding: 1.5rem 2rem;">
                <h4 class="rm-panel-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    Distribusi Jenis Kelamin
                </h4>
                @php
                    $totalGender = ($distribusiGender['laki'] ?? 0) + ($distribusiGender['perempuan'] ?? 0);
                    $lakiDeg = $totalGender > 0 ? (($distribusiGender['laki'] ?? 0) / $totalGender) * 360 : 0;
                @endphp
                @if($totalGender > 0)
                    <div class="rm-donut-wrap">
                        <div class="rm-donut" style="background: conic-gradient(#4747A1 0deg {{ $lakiDeg }}deg, #F3797E {{ $lakiDeg }}deg 360deg);">
                            <div class="rm-donut-center">
                                <span>{{ $totalGender }}</span>
                                <small>Total</small>
                            </div>
                        </div>
                        <div class="rm-donut-legend">
                            <div class="rm-legend-item"><div class="rm-legend-dot" style="background: #4747A1;"></div> Laki-laki ({{ $distribusiGender['laki'] ?? 0 }})</div>
                            <div class="rm-legend-item"><div class="rm-legend-dot" style="background: #F3797E;"></div> Perempuan ({{ $distribusiGender['perempuan'] ?? 0 }})</div>
                        </div>
                    </div>
                @else
                    <div style="text-align:center;color:#9ca3af;padding:2rem 0;">Belum ada data</div>
                @endif
            </div>
        </div>

        {{-- Mahasiswa Table --}}
        <div class="rm-card" style="overflow:hidden;">
            <div class="rm-section-header">
                <div>
                    <div class="rm-section-title">Daftar Mahasiswa Magang</div>
                    <div class="rm-section-sub">Klik baris untuk melihat detail ringkasan mahasiswa</div>
                </div>
                <div class="rm-count-badge">{{ count($mahasiswaList) }} mahasiswa</div>
            </div>
            @if (count($mahasiswaList) > 0)
                <div style="overflow-x:auto;">
                    <table class="rm-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Universitas</th>
                                <th>Divisi</th>
                                <th>Presensi</th>
                                <th>Logbook</th>
                                <th>Izin</th>
                                <th>Sisa Hari</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mahasiswaList as $index => $mhs)
                                <tr wire:click="showDetail({{ $mhs['id'] }})">
                                    <td>{{ $index + 1 }}</td>
                                    <td style="font-weight:600;color:#1f2937;">{{ $mhs['name'] }}</td>
                                    <td>{{ $mhs['universitas'] }}</td>
                                    <td>{{ $mhs['divisi'] }}</td>
                                    <td style="text-align:center;"><span style="font-weight:700;color:#4747A1;">{{ $mhs['total_presensi'] }}</span></td>
                                    <td style="text-align:center;"><span style="font-weight:700;color:#7978E9;">{{ $mhs['total_logbook'] }}</span></td>
                                    <td style="text-align:center;"><span style="font-weight:700;color:#F3797E;">{{ $mhs['total_izin'] }}</span></td>
                                    <td>
                                        @if($mhs['sisa_hari'] !== null)
                                            @if($mhs['sisa_hari'] <= 7 && $mhs['sisa_hari'] > 0)
                                                <span class="rm-badge rm-badge-warning"><span class="rm-badge-dot-sm" style="background:#D97706;"></span> {{ $mhs['sisa_hari'] }} hari</span>
                                            @elseif($mhs['sisa_hari'] === 0)
                                                <span class="rm-badge rm-badge-selesai"><span class="rm-badge-dot-sm" style="background:#DC2626;"></span> Selesai</span>
                                            @else
                                                <span style="font-size:0.82rem;font-weight:600;color:#6b7280;">{{ $mhs['sisa_hari'] }} hari</span>
                                            @endif
                                        @else
                                            <span style="color:#d1d5db;">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($mhs['status'] === 'Aktif')
                                            <span class="rm-badge rm-badge-aktif"><span class="rm-badge-dot-sm" style="background:#059669;"></span> Aktif</span>
                                        @else
                                            <span class="rm-badge rm-badge-selesai"><span class="rm-badge-dot-sm" style="background:#DC2626;"></span> {{ $mhs['status'] }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="padding:3rem;text-align:center;color:#9ca3af;">
                    <div style="font-size:1rem;font-weight:600;">Belum ada data mahasiswa</div>
                </div>
            @endif
        </div>

        {{-- Detail Modal --}}
        @if($selectedDetail)
            <div class="rm-modal-overlay" wire:click.self="closeDetail">
                <div class="rm-modal">
                    <div class="rm-modal-header">
                        <div class="rm-modal-title">Detail Mahasiswa</div>
                        <button class="rm-modal-close" wire:click="closeDetail">
                            <svg style="width:18px;height:18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    <div class="rm-modal-body">
                        {{-- Info --}}
                        <div class="rm-modal-info-grid">
                            <div><div class="rm-modal-info-label">Nama</div><div class="rm-modal-info-value">{{ $selectedDetail['name'] }}</div></div>
                            <div><div class="rm-modal-info-label">Username</div><div class="rm-modal-info-value">{{ $selectedDetail['username'] }}</div></div>
                            <div><div class="rm-modal-info-label">Email</div><div class="rm-modal-info-value" style="overflow:hidden;text-overflow:ellipsis;">{{ $selectedDetail['email'] }}</div></div>
                            <div><div class="rm-modal-info-label">No. WhatsApp</div><div class="rm-modal-info-value">{{ $selectedDetail['no_whatsapp'] }}</div></div>
                            <div><div class="rm-modal-info-label">Universitas</div><div class="rm-modal-info-value">{{ $selectedDetail['universitas'] }}</div></div>
                            <div><div class="rm-modal-info-label">Divisi / Tim</div><div class="rm-modal-info-value">{{ $selectedDetail['divisi'] }}</div></div>
                            <div><div class="rm-modal-info-label">Tanggal Masuk</div><div class="rm-modal-info-value">{{ $selectedDetail['tanggal_masuk'] }}</div></div>
                            <div><div class="rm-modal-info-label">Tanggal Keluar</div><div class="rm-modal-info-value">{{ $selectedDetail['tanggal_keluar'] }}</div></div>
                        </div>

                        {{-- Stats --}}
                        <div class="rm-modal-stats">
                            <div class="rm-modal-stat-item">
                                <div class="rm-modal-stat-val" style="color:#4747A1;">{{ $selectedDetail['total_presensi'] }}</div>
                                <div class="rm-modal-stat-label">Total Presensi</div>
                            </div>
                            <div class="rm-modal-stat-item">
                                <div class="rm-modal-stat-val" style="color:#7978E9;">{{ $selectedDetail['total_logbook'] }}</div>
                                <div class="rm-modal-stat-label">Total Logbook</div>
                            </div>
                            <div class="rm-modal-stat-item">
                                <div class="rm-modal-stat-val" style="color:#F3797E;">{{ $selectedDetail['total_izin'] }}</div>
                                <div class="rm-modal-stat-label">Total Izin</div>
                            </div>
                        </div>

                        {{-- Progress Bars --}}
                        @php
                            $ontimePct = $selectedDetail['persen_ontime'];
                            $ontimeColor = $ontimePct >= 75 ? '#10b981' : ($ontimePct >= 40 ? '#f59e0b' : '#ef4444');
                            $lbPct = $selectedDetail['persen_logbook'];
                            $lbColor = $lbPct >= 75 ? '#10b981' : ($lbPct >= 40 ? '#f59e0b' : '#ef4444');
                        @endphp
                        <div class="rm-modal-progress">
                            <div class="rm-modal-progress-header">
                                <span class="rm-modal-progress-label">Kehadiran Ontime</span>
                                <span class="rm-modal-progress-pct" style="color:{{ $ontimeColor }};">{{ $ontimePct }}%</span>
                            </div>
                            <div class="rm-modal-progress-bg">
                                <div class="rm-modal-progress-fill" style="width:{{ $ontimePct }}%;background:{{ $ontimeColor }};"></div>
                            </div>
                        </div>
                        <div class="rm-modal-progress">
                            <div class="rm-modal-progress-header">
                                <span class="rm-modal-progress-label">Logbook Selesai</span>
                                <span class="rm-modal-progress-pct" style="color:{{ $lbColor }};">{{ $lbPct }}%</span>
                            </div>
                            <div class="rm-modal-progress-bg">
                                <div class="rm-modal-progress-fill" style="width:{{ $lbPct }}%;background:{{ $lbColor }};"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
