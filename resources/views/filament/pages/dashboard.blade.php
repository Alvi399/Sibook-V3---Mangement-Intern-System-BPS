<x-filament-panels::page>
    <style>
        /* ===== Skydash Dashboard ===== */

        /* Header wrap with filter */
        .sky-header-wrap { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem; }
        .sky-welcome { margin-bottom: 0; }
        .sky-welcome h3 { font-size: 1.5rem; font-weight: 700; color: #1f2937; margin: 0 0 4px 0; }
        .sky-welcome p { font-size: 0.9rem; color: #6b7280; margin: 0; }
        .sky-welcome p span { color: #4B49AC; font-weight: 600; }

        /* Filter select */
        .sky-filter-select {
            padding: 10px 36px 10px 16px;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%236b7280' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E") no-repeat right 12px center;
            background-size: 12px;
            color: #374151;
            font-size: 0.9rem;
            font-weight: 600;
            outline: none;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            transition: border-color 0.2s;
        }
        .sky-filter-select:focus { border-color: #7978E9; }

        /* Top section */
        .sky-top-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }
        @media (max-width: 768px) { .sky-top-row { grid-template-columns: 1fr; } }

        /* Feature Card */
        .sky-feature-card { background: linear-gradient(135deg, #d9e4ff 0%, #c3d4ff 50%, #e0d4f7 100%); border-radius: 16px; padding: 2.5rem 2rem; display: flex; align-items: center; justify-content: center; min-height: 220px; position: relative; overflow: hidden; }
        .sky-feature-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: radial-gradient(circle, rgba(75, 73, 172, 0.08) 1.5px, transparent 1.5px); background-size: 20px 20px; z-index: 0; }
        .sky-motif-circle1 { position: absolute; top: -40px; right: -40px; width: 160px; height: 160px; border-radius: 50%; border: 3px solid rgba(75, 73, 172, 0.12); z-index: 0; }
        .sky-motif-circle2 { position: absolute; bottom: -30px; left: -30px; width: 120px; height: 120px; border-radius: 50%; background: rgba(75, 73, 172, 0.06); z-index: 0; }
        .sky-motif-circle3 { position: absolute; top: 20px; left: 20px; width: 12px; height: 12px; border-radius: 50%; background: rgba(75, 73, 172, 0.15); z-index: 0; }
        .sky-motif-diamond { position: absolute; top: 30px; right: 60px; width: 16px; height: 16px; background: rgba(75, 73, 172, 0.1); transform: rotate(45deg); border-radius: 3px; z-index: 0; }
        .sky-motif-lines { position: absolute; bottom: 25px; right: 25px; display: flex; flex-direction: column; gap: 4px; z-index: 0; }
        .sky-motif-lines span { display: block; height: 2px; border-radius: 100px; background: rgba(75, 73, 172, 0.12); }
        .sky-feature-content { text-align: center; position: relative; z-index: 1; }
        .sky-feature-icon { width: 80px; height: 80px; background: rgba(75, 73, 172, 0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: #4B49AC; backdrop-filter: blur(4px); }
        .sky-feature-card h4 { font-size: 1.1rem; font-weight: 700; color: #1f2937; margin: 0 0 0.25rem; }
        .sky-feature-card p { font-size: 0.85rem; color: #6b7280; margin: 0; }

        /* Stat Cards (Clickable) */
        .sky-stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media (max-width: 480px) { .sky-stats-grid { grid-template-columns: 1fr; } }
        .sky-card { display: block; text-decoration: none; border-radius: 14px; padding: 1.5rem; color: #ffffff; position: relative; overflow: hidden; transition: all 0.25s ease; cursor: pointer; }
        .sky-card:hover { transform: translateY(-3px); box-shadow: 0 12px 20px -4px rgba(0,0,0,0.15); }
        .sky-card::after { content: ''; position: absolute; top: -15px; right: -15px; width: 70px; height: 70px; border-radius: 50%; background: rgba(255,255,255,0.1); }
        .sky-card-tale { background: #7DA0FA; } .sky-card-tale:hover { background: #6b93f9; }
        .sky-card-dark-blue { background: #4747A1; } .sky-card-dark-blue:hover { background: #3e3e94; }
        .sky-card-light-blue { background: #7978E9; } .sky-card-light-blue:hover { background: #6a69e0; }
        .sky-card-light-danger { background: #F3797E; } .sky-card-light-danger:hover { background: #ef6268; }
        .sky-card-amber { background: #D97706; } .sky-card-amber:hover { background: #b45309; }
        .sky-card-badge { display: inline-block; background: rgba(255,255,255,0.25); border-radius: 999px; padding: 1px 8px; font-size: 0.65rem; font-weight: 700; margin-left: 6px; vertical-align: middle; }
        .sky-card-label { font-size: 0.85rem; font-weight: 500; margin-bottom: 0.75rem; opacity: 0.95; }
        .sky-card-value { font-size: 1.75rem; font-weight: 800; line-height: 1; margin-bottom: 0.5rem; }
        .sky-card-sub { font-size: 0.75rem; opacity: 0.8; display: flex; align-items: center; justify-content: space-between; }
        .sky-card-arrow { width: 16px; height: 16px; opacity: 0.6; transition: transform 0.2s; }
        .sky-card:hover .sky-card-arrow { transform: translateX(3px); opacity: 1; }

        /* Mid Row (2/3 + 1/3 grid) */
        .sky-mid-row { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem; }
        @media (max-width: 1024px) { .sky-mid-row { grid-template-columns: 1fr; } }

        .sky-panel { background: #fff; border-radius: 14px; padding: 1.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.06); border: 1px solid #f0f0f5; }
        .sky-panel-title { font-size: 1rem; font-weight: 700; color: #1f2937; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px; }
        .sky-panel-title svg { width: 20px; height: 20px; color: #4B49AC; }

        /* ===== Enhanced Stacked Bar Chart ===== */
        .sky-trend-chart-container { position: relative; }
        .sky-trend-legend { display: flex; gap: 1.25rem; margin-bottom: 1rem; }
        .sky-trend-legend-item { display: flex; align-items: center; gap: 6px; font-size: 0.78rem; color: #6b7280; font-weight: 500; }
        .sky-trend-legend-dot { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; }

        .sky-trend-chart { position: relative; height: 220px; display: flex; align-items: flex-end; }
        .sky-trend-y-axis { display: flex; flex-direction: column; justify-content: space-between; height: 100%; padding-right: 10px; padding-bottom: 28px; width: 30px; flex-shrink: 0; }
        .sky-trend-y-label { font-size: 0.65rem; color: #9ca3af; text-align: right; line-height: 1; }
        .sky-trend-grid-area { flex: 1; position: relative; height: 100%; padding-bottom: 28px; }
        .sky-trend-grid-line { position: absolute; left: 0; right: 0; height: 1px; background: #f3f4f6; }
        .sky-trend-bars { display: flex; align-items: flex-end; justify-content: space-around; height: calc(100% - 28px); gap: 6px; position: relative; z-index: 1; }
        .sky-trend-bar-group { flex: 1; display: flex; flex-direction: column; align-items: center; position: relative; height: 100%; justify-content: flex-end; }
        .sky-trend-bar-stack { width: 100%; max-width: 44px; display: flex; flex-direction: column; justify-content: flex-end; border-radius: 6px 6px 0 0; overflow: hidden; position: relative; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; min-height: 2px; }
        .sky-trend-bar-stack:hover { transform: scaleY(1.03); box-shadow: 0 4px 12px rgba(75, 73, 172, 0.2); }
        .sky-trend-bar-ontime { background: linear-gradient(to top, #4B49AC, #7978E9); transition: height 0.6s cubic-bezier(.25,.8,.25,1); }
        .sky-trend-bar-telat { background: linear-gradient(to top, #ef4444, #f87171); transition: height 0.6s cubic-bezier(.25,.8,.25,1); }
        .sky-trend-bar-total { position: absolute; top: -20px; left: 50%; transform: translateX(-50%); font-size: 0.72rem; font-weight: 700; color: #4B49AC; white-space: nowrap; }
        .sky-trend-bar-x-label { font-size: 0.62rem; color: #9ca3af; text-align: center; margin-top: 6px; white-space: nowrap; line-height: 1.2; }

        /* Tooltip */
        .sky-trend-tooltip { display: none; position: absolute; bottom: calc(100% + 28px); left: 50%; transform: translateX(-50%); background: #1f2937; color: #fff; padding: 8px 12px; border-radius: 8px; font-size: 0.72rem; white-space: nowrap; z-index: 10; box-shadow: 0 4px 12px rgba(0,0,0,0.15); pointer-events: none; }
        .sky-trend-tooltip::after { content: ''; position: absolute; top: 100%; left: 50%; transform: translateX(-50%); border: 5px solid transparent; border-top-color: #1f2937; }
        .sky-trend-bar-group:hover .sky-trend-tooltip { display: block; }
        .sky-trend-tooltip-row { display: flex; align-items: center; gap: 6px; margin-bottom: 2px; }
        .sky-trend-tooltip-row:last-child { margin-bottom: 0; }
        .sky-trend-tooltip-dot { width: 8px; height: 8px; border-radius: 2px; flex-shrink: 0; }

        /* Ranking Kehadiran (Horizontal Bars) */
        .sky-rank-item { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
        .sky-rank-item:last-child { margin-bottom: 0; }
        .sky-rank-pos { width: 24px; height: 24px; border-radius: 6px; background: #EDE9FE; color: #4B49AC; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.72rem; flex-shrink: 0; }
        .sky-rank-pos.gold { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #fff; }
        .sky-rank-pos.silver { background: linear-gradient(135deg, #9ca3af, #6b7280); color: #fff; }
        .sky-rank-pos.bronze { background: linear-gradient(135deg, #d97706, #b45309); color: #fff; }
        .sky-rank-info { flex: 1; min-width: 0; }
        .sky-rank-name { font-size: 0.82rem; font-weight: 600; color: #1f2937; margin: 0 0 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sky-rank-bar-bg { width: 100%; height: 8px; background: #f3f4f6; border-radius: 100px; overflow: hidden; }
        .sky-rank-bar-fill { height: 100%; background: linear-gradient(90deg, #4B49AC, #7978E9); border-radius: 100px; transition: width 0.6s cubic-bezier(.25,.8,.25,1); min-width: 4px; }
        .sky-rank-count { font-size: 0.78rem; font-weight: 700; color: #4B49AC; white-space: nowrap; flex-shrink: 0; }

        /* Donut Chart */
        .sky-donut-wrap { display: flex; align-items: center; justify-content: center; gap: 1.5rem; padding: 0.5rem 0; flex-wrap: wrap; }
        .sky-donut { width: 110px; height: 110px; border-radius: 50%; position: relative; flex-shrink: 0; }
        .sky-donut-center { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 72px; height: 72px; background: #fff; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: 0 0 8px rgba(0,0,0,0.06); }
        .sky-donut-center span { font-size: 1.2rem; font-weight: 800; color: #1f2937; line-height: 1; }
        .sky-donut-center small { font-size: 0.6rem; color: #9ca3af; margin-top: 2px; }
        .sky-donut-legend { display: flex; flex-direction: column; gap: 8px; }

        /* Clickable legend items */
        .sky-legend-item { display: flex; align-items: center; gap: 8px; font-size: 0.78rem; color: #4b5563; font-weight: 500; text-decoration: none; transition: all 0.2s; }
        a.sky-legend-item { cursor: pointer; padding: 4px 8px; border-radius: 6px; margin: -4px -8px; }
        a.sky-legend-item:hover { background: #f3f4f6; color: #4B49AC; transform: translateX(2px); }
        .sky-legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

        /* Status Logbook */
        .sky-lb-stats { display: flex; gap: 1rem; margin-bottom: 1.25rem; }
        .sky-lb-stat { flex: 1; text-align: center; padding: 12px 8px; background: #f9fafb; border-radius: 10px; transition: all 0.2s; }
        .sky-lb-stat-clickable { cursor: pointer; text-decoration: none; display: block; }
        .sky-lb-stat-clickable:hover { background: #eef2ff; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(75, 73, 172, 0.1); }
        .sky-lb-stat-val { font-size: 1.4rem; font-weight: 800; color: #1f2937; line-height: 1; margin-bottom: 4px; }
        .sky-lb-stat-label { font-size: 0.7rem; color: #6b7280; }
        .sky-lb-progress-wrap { margin-top: 8px; }
        .sky-lb-progress-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
        .sky-lb-progress-label { font-size: 0.78rem; font-weight: 600; color: #374151; }
        .sky-lb-progress-pct { font-size: 0.82rem; font-weight: 800; color: #4B49AC; }
        .sky-lb-progress-bg { width: 100%; height: 12px; background: #f3f4f6; border-radius: 100px; overflow: hidden; }
        .sky-lb-progress-fill { height: 100%; border-radius: 100px; transition: width 0.6s cubic-bezier(.25,.8,.25,1); }
        .sky-lb-progress-fill.green { background: linear-gradient(90deg, #10b981, #34d399); }
        .sky-lb-progress-fill.yellow { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
        .sky-lb-progress-fill.red { background: linear-gradient(90deg, #ef4444, #f87171); }
        .sky-lb-breakdown { display: flex; gap: 1.5rem; margin-top: 14px; justify-content: center; }
        .sky-lb-breakdown-item { display: flex; align-items: center; gap: 6px; font-size: 0.78rem; color: #4b5563; font-weight: 500; text-decoration: none; transition: all 0.2s; padding: 4px 8px; border-radius: 6px; }
        a.sky-lb-breakdown-item:hover { background: #f3f4f6; color: #4B49AC; transform: translateX(2px); }
        .sky-lb-breakdown-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

        /* Empty state */
        .sky-empty { padding: 2rem 1rem; text-align: center; color: #9ca3af; font-size: 0.88rem; }

        /* Menu Section */
        .sky-menu-section { margin-top: 0.5rem; }
        .sky-menu-header { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; }
        .sky-menu-bar { width: 5px; height: 30px; border-radius: 100px; background: #4B49AC; }
        .sky-menu-title { font-size: 1.15rem; font-weight: 700; color: #1f2937; }
        .sky-menu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        @media (max-width: 1024px) { .sky-menu-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .sky-menu-grid { grid-template-columns: 1fr; } }

        .sky-menu-card { display: block; text-decoration: none; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15); transition: all 0.3s ease; position: relative; }
        .sky-menu-card:hover { box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25); transform: translateY(-4px); }
        .sky-menu-card-inner { padding: 2rem; position: relative; overflow: hidden; }
        .sky-menu-card-inner.sky-menu-presensi { background: linear-gradient(135deg, #4B49AC 0%, #7978E9 100%); }
        .sky-menu-card-inner.sky-menu-logbook { background: linear-gradient(135deg, #059669 0%, #34d399 100%); }
        .sky-menu-card-inner.sky-menu-perizinan { background: linear-gradient(135deg, #e11d48 0%, #fb7185 100%); }
        .sky-menu-card-inner.sky-menu-mahasiswa { background: linear-gradient(135deg, #2563eb 0%, #60a5fa 100%); }
        .sky-menu-card-inner.sky-menu-permohonan { background: linear-gradient(135deg, #d97706 0%, #fb923c 100%); }
        .sky-menu-card-inner::before { content: ''; position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .sky-menu-card-inner::after { content: ''; position: absolute; bottom: -30px; left: -30px; width: 130px; height: 130px; background: rgba(255,255,255,0.05); border-radius: 50%; }
        .sky-menu-card-dots { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: radial-gradient(circle, rgba(255,255,255,0.06) 1px, transparent 1px); background-size: 16px 16px; z-index: 0; }
        .sky-menu-icon-wrap { width: 48px; height: 48px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; position: relative; z-index: 1; }
        .sky-menu-card-title { font-size: 1.1rem; font-weight: 700; color: #fff; margin-bottom: 0.4rem; position: relative; z-index: 1; }
        .sky-menu-card-desc { font-size: 0.82rem; color: rgba(255,255,255,0.8); line-height: 1.5; margin: 0; position: relative; z-index: 1; }
        .sky-menu-card-footer { margin-top: 1.25rem; display: flex; align-items: center; gap: 0.5rem; color: rgba(255,255,255,0.6); position: relative; z-index: 1; }
        .sky-menu-card-footer-bar { width: 30px; height: 2px; background: rgba(255,255,255,0.4); border-radius: 100px; transition: width 0.3s ease; }
        .sky-menu-card:hover .sky-menu-card-footer-bar { width: 50px; }
        .sky-menu-card-footer span { font-size: 0.72rem; font-weight: 600; }
        .sky-menu-card-arrow { position: absolute; top: 2rem; right: 2rem; color: #fff; opacity: 0; transform: translateX(-8px); transition: all 0.3s ease; z-index: 2; }
        .sky-menu-card:hover .sky-menu-card-arrow { opacity: 1; transform: translateX(0); }
    </style>

    {{-- ===== Header with Date Filter ===== --}}
    <div class="sky-header-wrap">
        <div class="sky-welcome">
            <h3>Selamat Datang, {{ auth()->user()->name ?? 'Admin' }} 👋</h3>
            <p>Semua sistem berjalan lancar. Dashboard Magang <span>SiBook</span></p>
        </div>
        <div>
            <select wire:model.live="filterDate" class="sky-filter-select">
                <option value="today">📅 Hari Ini</option>
                <option value="week">📆 Minggu Ini</option>
                <option value="month">🗓️ Bulan Ini</option>
            </select>
        </div>
    </div>

    {{-- ===== Top Row: Feature Card + Clickable Stats ===== --}}
    <div class="sky-top-row">
        {{-- Feature Card --}}
        <div class="sky-feature-card">
            <div class="sky-motif-circle1"></div>
            <div class="sky-motif-circle2"></div>
            <div class="sky-motif-circle3"></div>
            <div class="sky-motif-diamond"></div>
            <div class="sky-motif-lines">
                <span style="width:30px;"></span>
                <span style="width:22px;"></span>
                <span style="width:16px;"></span>
            </div>
            <div class="sky-feature-content">
                <div class="sky-feature-icon">
                    <x-heroicon-o-academic-cap style="width:40px;height:40px;" />
                </div>
                <h4>Dashboard Magang SiBook</h4>
                <p>Kelola dan pantau aktivitas magang dengan mudah</p>
            </div>
        </div>

        {{-- Clickable Stat Cards --}}
        <div class="sky-stats-grid">
            <a href="/admin/mahasiswas" class="sky-card sky-card-tale">
                <div class="sky-card-label">Total Mahasiswa</div>
                <div class="sky-card-value">{{ $totalMahasiswa }}</div>
                <div class="sky-card-sub">
                    <span>Mahasiswa aktif</span>
                    <svg class="sky-card-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </div>
            </a>
            <a href="{{ $presensiUrl }}" class="sky-card sky-card-dark-blue">
                <div class="sky-card-label">Data Presensi</div>
                <div class="sky-card-value">{{ $totalPresensi }}</div>
                <div class="sky-card-sub">
                    <span>{{ $filterDate === 'today' ? 'Hari ini' : ($filterDate === 'week' ? 'Minggu ini' : 'Bulan ini') }}</span>
                    <svg class="sky-card-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </div>
            </a>
            <a href="{{ $logbookUrl }}" class="sky-card sky-card-light-blue">
                <div class="sky-card-label">Data Logbook</div>
                <div class="sky-card-value">{{ $totalLogbook }}</div>
                <div class="sky-card-sub">
                    <span>{{ $filterDate === 'today' ? 'Hari ini' : ($filterDate === 'week' ? 'Minggu ini' : 'Bulan ini') }}</span>
                    <svg class="sky-card-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </div>
            </a>
            <a href="{{ $perizinanUrl }}" class="sky-card sky-card-light-danger">
                <div class="sky-card-label">Data Perizinan</div>
                <div class="sky-card-value">{{ $totalPerizinan }}</div>
                <div class="sky-card-sub">
                    <span>{{ $filterDate === 'today' ? 'Hari ini' : ($filterDate === 'week' ? 'Minggu ini' : 'Bulan ini') }}</span>
                    <svg class="sky-card-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </div>
            </a>
        </div>

        {{-- Permohonan Magang Stat Bar (always global) --}}
        @if($totalPermohonan > 0 || $permohonanPending > 0)
        <a href="{{ $permohonanUrl }}" class="sky-card sky-card-amber" style="grid-column: 1 / -1; display: flex; flex-wrap: wrap; align-items: center; gap: 1.5rem; justify-content: space-between;">
            <div>
                <div class="sky-card-label">📋 Permohonan Magang Masuk</div>
                <div class="sky-card-value" style="font-size:1.4rem;">{{ $totalPermohonan }} Total</div>
            </div>
            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                <div style="text-align:center;">
                    <div style="font-size:1.5rem;font-weight:800;">{{ $permohonanPending }}</div>
                    <div style="font-size:0.7rem;opacity:0.85;">Pending</div>
                </div>
                <div style="text-align:center;">
                    <div style="font-size:1.5rem;font-weight:800;color:#bbf7d0;">{{ $permohonanApproved }}</div>
                    <div style="font-size:0.7rem;opacity:0.85;">Approved</div>
                </div>
                <div style="text-align:center;">
                    <div style="font-size:1.5rem;font-weight:800;color:#fca5a5;">{{ $permohonanRejected }}</div>
                    <div style="font-size:0.7rem;opacity:0.85;">Rejected</div>
                </div>
            </div>
            <svg class="sky-card-arrow" style="width:20px;height:20px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
        </a>
        @endif
    </div>

    {{-- ===== Charts Row 1: Trend + Composition ===== --}}
    <div class="sky-mid-row">
        {{-- Trend Kehadiran (Enhanced Stacked Bar Chart) --}}
        <div class="sky-panel">
            <h4 class="sky-panel-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                Tren Kehadiran (7 Hari Terakhir)
            </h4>

            {{-- Legend --}}
            <div class="sky-trend-legend">
                <div class="sky-trend-legend-item">
                    <div class="sky-trend-legend-dot" style="background: linear-gradient(135deg, #4B49AC, #7978E9);"></div>
                    Ontime
                </div>
                <div class="sky-trend-legend-item">
                    <div class="sky-trend-legend-dot" style="background: linear-gradient(135deg, #ef4444, #f87171);"></div>
                    Telat
                </div>
            </div>

            @php
                $labels = $trendKehadiran['labels'] ?? [];
                $data = $trendKehadiran['data'] ?? [];
                $ontimeArr = $trendKehadiran['ontime'] ?? [];
                $telatArr = $trendKehadiran['telat'] ?? [];
                $maxTrend = count($data) > 0 ? max(max($data), 1) : 1;
                // Y-axis grid: 5 evenly spaced values
                $ySteps = 4;
                $yMax = $maxTrend;
            @endphp

            <div class="sky-trend-chart-container">
                <div class="sky-trend-chart">
                    {{-- Y-Axis Labels --}}
                    <div class="sky-trend-y-axis">
                        @for($y = $ySteps; $y >= 0; $y--)
                            <span class="sky-trend-y-label">{{ round(($yMax / $ySteps) * $y) }}</span>
                        @endfor
                    </div>

                    {{-- Grid + Bars --}}
                    <div class="sky-trend-grid-area">
                        {{-- Horizontal Grid Lines --}}
                        @for($y = 0; $y <= $ySteps; $y++)
                            <div class="sky-trend-grid-line" style="bottom: calc({{ ($y / $ySteps) * 100 }}% + 28px);"></div>
                        @endfor

                        {{-- Bars --}}
                        <div class="sky-trend-bars">
                            @foreach ($labels as $index => $label)
                                @php
                                    $val = $data[$index] ?? 0;
                                    $ontimeVal = $ontimeArr[$index] ?? 0;
                                    $telatVal = $telatArr[$index] ?? 0;
                                    $ontimeH = $maxTrend > 0 ? ($ontimeVal / $maxTrend) * 100 : 0;
                                    $telatH = $maxTrend > 0 ? ($telatVal / $maxTrend) * 100 : 0;
                                    $totalH = $ontimeH + $telatH;
                                @endphp
                                <div class="sky-trend-bar-group">
                                    {{-- Tooltip --}}
                                    <div class="sky-trend-tooltip">
                                        <div style="font-weight: 700; margin-bottom: 4px;">{{ $label }}</div>
                                        <div class="sky-trend-tooltip-row">
                                            <div class="sky-trend-tooltip-dot" style="background: #7978E9;"></div>
                                            Ontime: {{ $ontimeVal }}
                                        </div>
                                        <div class="sky-trend-tooltip-row">
                                            <div class="sky-trend-tooltip-dot" style="background: #f87171;"></div>
                                            Telat: {{ $telatVal }}
                                        </div>
                                        <div style="border-top: 1px solid rgba(255,255,255,0.2); margin-top: 4px; padding-top: 4px; font-weight: 600;">
                                            Total: {{ $val }}
                                        </div>
                                    </div>

                                    {{-- Total value above bar --}}
                                    @if($val > 0)
                                        <span class="sky-trend-bar-total">{{ $val }}</span>
                                    @endif

                                    {{-- Stacked Bar --}}
                                    <div class="sky-trend-bar-stack" style="height: {{ max($totalH, 2) }}%;">
                                        @if($telatVal > 0)
                                            <div class="sky-trend-bar-telat" style="height: {{ $totalH > 0 ? ($telatH / $totalH) * 100 : 0 }}%;"></div>
                                        @endif
                                        @if($ontimeVal > 0)
                                            <div class="sky-trend-bar-ontime" style="height: {{ $totalH > 0 ? ($ontimeH / $totalH) * 100 : 0 }}%;"></div>
                                        @endif
                                    </div>

                                    {{-- X-axis label --}}
                                    <span class="sky-trend-bar-x-label">{{ $label }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Komposisi Kehadiran (Donut Chart) — Clickable --}}
        <div class="sky-panel">
            <h4 class="sky-panel-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" /></svg>
                Komposisi Presensi
            </h4>
            @php
                $o = $komposisiKehadiran['ontime'] ?? 0;
                $t = $komposisiKehadiran['telat'] ?? 0;
                $iz = $komposisiKehadiran['izin'] ?? 0;
                $total = $o + $t + $iz;
                $deg1 = $total > 0 ? ($o / $total) * 360 : 0;
                $deg2 = $total > 0 ? $deg1 + ($t / $total) * 360 : 0;
            @endphp
            @if($total > 0)
                <div class="sky-donut-wrap">
                    <div class="sky-donut" style="background: conic-gradient(#4747A1 0deg {{ $deg1 }}deg, #F3797E {{ $deg1 }}deg {{ $deg2 }}deg, #7DA0FA {{ $deg2 }}deg 360deg);">
                        <div class="sky-donut-center">
                            <span>{{ $total }}</span>
                            <small>Total</small>
                        </div>
                    </div>
                    <div class="sky-donut-legend">
                        <a href="{{ $presensiOntimeUrl }}" class="sky-legend-item">
                            <div class="sky-legend-dot" style="background: #4747A1;"></div>
                            Ontime ({{ $o }}) →
                        </a>
                        <a href="{{ $presensiTelatUrl }}" class="sky-legend-item">
                            <div class="sky-legend-dot" style="background: #F3797E;"></div>
                            Telat ({{ $t }}) →
                        </a>
                        <a href="{{ $perizinanIzinUrl }}" class="sky-legend-item">
                            <div class="sky-legend-dot" style="background: #7DA0FA;"></div>
                            Izin ({{ $iz }}) →
                        </a>
                    </div>
                </div>
            @else
                <div class="sky-empty">Belum ada data presensi pada rentang waktu ini</div>
            @endif
        </div>
    </div>

    {{-- ===== Charts Row 2: Ranking + Logbook Status ===== --}}
    <div class="sky-mid-row">
        {{-- Ranking Kehadiran Mahasiswa --}}
        <div class="sky-panel">
            <h4 class="sky-panel-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-4.5A3.375 3.375 0 0 0 13.125 10.875h-2.25A3.375 3.375 0 0 0 7.5 14.25v4.5m9 0H7.5m4.5-12a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" /></svg>
                Ranking Kehadiran Mahasiswa
            </h4>
            @php
                $maxRank = collect($rankingKehadiran)->max('total') ?: 1;
            @endphp
            @forelse($rankingKehadiran as $idx => $rank)
                <div class="sky-rank-item">
                    <div class="sky-rank-pos {{ $idx === 0 ? 'gold' : ($idx === 1 ? 'silver' : ($idx === 2 ? 'bronze' : '')) }}">
                        {{ $idx + 1 }}
                    </div>
                    <div class="sky-rank-info">
                        <p class="sky-rank-name">{{ $rank['name'] }}</p>
                        <div class="sky-rank-bar-bg">
                            <div class="sky-rank-bar-fill" style="width: {{ ($rank['total'] / $maxRank) * 100 }}%"></div>
                        </div>
                    </div>
                    <div class="sky-rank-count">{{ $rank['total'] }}x</div>
                </div>
            @empty
                <div class="sky-empty">Belum ada data kehadiran</div>
            @endforelse
        </div>

        {{-- Status Logbook — Clickable --}}
        <div class="sky-panel">
            <h4 class="sky-panel-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15a2.25 2.25 0 0 1 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" /></svg>
                Status Logbook
            </h4>

            @php
                $lbSelesai = $statusLogbook['selesai'] ?? 0;
                $lbBelum = $statusLogbook['belum_selesai'] ?? 0;
                $lbTotal = $statusLogbook['total'] ?? 0;
                $lbPersen = $statusLogbook['persen'] ?? 0;
                $progressColor = $lbPersen >= 75 ? 'green' : ($lbPersen >= 40 ? 'yellow' : 'red');
            @endphp

            <div class="sky-lb-stats">
                <a href="{{ $logbookUrl }}" class="sky-lb-stat sky-lb-stat-clickable">
                    <div class="sky-lb-stat-val">{{ $lbTotal }}</div>
                    <div class="sky-lb-stat-label">Total</div>
                </a>
                <a href="{{ $logbookSelesaiUrl }}" class="sky-lb-stat sky-lb-stat-clickable">
                    <div class="sky-lb-stat-val" style="color: #10b981;">{{ $lbSelesai }}</div>
                    <div class="sky-lb-stat-label">Selesai</div>
                </a>
                <a href="{{ $logbookBelumUrl }}" class="sky-lb-stat sky-lb-stat-clickable">
                    <div class="sky-lb-stat-val" style="color: #f59e0b;">{{ $lbBelum }}</div>
                    <div class="sky-lb-stat-label">Belum</div>
                </a>
            </div>

            <div class="sky-lb-progress-wrap">
                <div class="sky-lb-progress-header">
                    <span class="sky-lb-progress-label">Tingkat Penyelesaian</span>
                    <span class="sky-lb-progress-pct">{{ $lbPersen }}%</span>
                </div>
                <div class="sky-lb-progress-bg">
                    <div class="sky-lb-progress-fill {{ $progressColor }}" style="width: {{ $lbPersen }}%"></div>
                </div>
            </div>

            <div class="sky-lb-breakdown">
                <a href="{{ $logbookSelesaiUrl }}" class="sky-lb-breakdown-item">
                    <div class="sky-lb-breakdown-dot" style="background: #10b981;"></div>
                    Selesai →
                </a>
                <a href="{{ $logbookBelumUrl }}" class="sky-lb-breakdown-item">
                    <div class="sky-lb-breakdown-dot" style="background: #f59e0b;"></div>
                    Belum Selesai →
                </a>
            </div>
        </div>
    </div>

    {{-- ===== Menu Section ===== --}}
    <div class="sky-menu-section">
        <div class="sky-menu-header">
            <div class="sky-menu-bar"></div>
            <div class="sky-menu-title">Menu Dashboard</div>
        </div>
        <div class="sky-menu-grid">
            @foreach ($menuItems as $menu)
                <a href="{{ $menu['url'] }}" class="sky-menu-card">
                    @php
                        $menuClass = match($menu['title']) {
                            'Rekap Presensi' => 'sky-menu-presensi',
                            'Rekap Logbook' => 'sky-menu-logbook',
                            'Rekap Perizinan' => 'sky-menu-perizinan',
                            'Rekap Mahasiswa'    => 'sky-menu-mahasiswa',
                            'Permohonan Magang'  => 'sky-menu-permohonan',
                            default              => 'sky-menu-presensi',
                        };
                    @endphp
                    <div class="sky-menu-card-inner {{ $menuClass }}">
                        <div class="sky-menu-card-dots"></div>
                        <div class="sky-menu-card-arrow">
                            <svg style="width:22px;height:22px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </div>
                        <div class="sky-menu-icon-wrap">
                            @if($menu['title'] === 'Rekap Presensi')
                                <svg style="width:26px;height:26px;color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z" /></svg>
                            @elseif($menu['title'] === 'Rekap Logbook')
                                <svg style="width:26px;height:26px;color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                            @elseif($menu['title'] === 'Rekap Perizinan')
                                <svg style="width:26px;height:26px;color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                            @elseif($menu['title'] === 'Rekap Mahasiswa')
                                <svg style="width:26px;height:26px;color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                            @elseif($menu['title'] === 'Permohonan Magang')
                                <svg style="width:26px;height:26px;color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15a2.25 2.25 0 0 1 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" /></svg>
                            @else
                                <svg style="width:26px;height:26px;color:#fff;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z" /></svg>
                            @endif
                        </div>
                        <div class="sky-menu-card-title">{{ $menu['title'] }}</div>
                        <p class="sky-menu-card-desc">{{ $menu['description'] }}</p>
                        <div class="sky-menu-card-footer">
                            <div class="sky-menu-card-footer-bar"></div>
                            <span>Klik untuk membuka</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
