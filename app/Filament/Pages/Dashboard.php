<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\Presensi;
use App\Models\Logbook;
use App\Models\Perizinan;
use App\Models\PermohonanMagang;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Dashboard';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.pages.dashboard';
    protected static ?string $slug = '/';

    public string $filterDate = 'today';

    public int $totalMahasiswa = 0;
    public int $totalPresensi = 0;
    public int $totalLogbook = 0;
    public int $totalPerizinan = 0;

    // PermohonanMagang stats
    public int $totalPermohonan = 0;
    public int $permohonanPending = 0;
    public int $permohonanApproved = 0;
    public int $permohonanRejected = 0;

    // Dynamic URLs for clickable cards/sections
    public string $presensiUrl = '/admin/presensis';
    public string $logbookUrl = '/admin/logbooks';
    public string $perizinanUrl = '/admin/perizinans';
    public string $presensiOntimeUrl = '/admin/presensis';
    public string $presensiTelatUrl = '/admin/presensis';
    public string $perizinanIzinUrl = '/admin/perizinans';
    public string $logbookSelesaiUrl = '/admin/logbooks';
    public string $logbookBelumUrl = '/admin/logbooks';
    public string $permohonanUrl = '/admin/permohonan-magangs';

    // Menu dashboard items
    public array $menuItems = [];

    // Chart Data
    public array $trendKehadiran = [];
    public array $rankingKehadiran = [];
    public array $komposisiKehadiran = [];
    public array $statusLogbook = [];

    public function mount(): void
    {
        $this->menuItems = [
            [
                'title'       => 'Rekap Presensi',
                'description' => 'Lihat visualisasi dan rekap data presensi mahasiswa magang',
                'icon'        => 'heroicon-o-chart-bar-square',
                'url'         => route('filament.admin.pages.rekap-presensi'),
                'gradient'    => 'from-indigo-500 to-purple-600',
                'iconBg'      => 'bg-white/20',
            ],
            [
                'title'       => 'Rekap Logbook',
                'description' => 'Pantau progres dan status penyelesaian logbook mahasiswa',
                'icon'        => 'heroicon-o-bookmark-square',
                'url'         => route('filament.admin.pages.rekap-logbook'),
                'gradient'    => 'from-emerald-500 to-teal-600',
                'iconBg'      => 'bg-white/20',
            ],
            [
                'title'       => 'Rekap Perizinan',
                'description' => 'Lihat riwayat dan statistik perizinan mahasiswa magang',
                'icon'        => 'heroicon-o-envelope',
                'url'         => route('filament.admin.pages.rekap-perizinan'),
                'gradient'    => 'from-rose-500 to-pink-600',
                'iconBg'      => 'bg-white/20',
            ],
            [
                'title'       => 'Rekap Mahasiswa',
                'description' => 'Overview data demografi dan status mahasiswa magang',
                'icon'        => 'heroicon-o-user-group',
                'url'         => route('filament.admin.pages.rekap-mahasiswa'),
                'gradient'    => 'from-blue-500 to-cyan-600',
                'iconBg'      => 'bg-white/20',
            ],
            [
                'title'       => 'Permohonan Magang',
                'description' => 'Kelola dan tinjau permohonan magang baru yang masuk',
                'icon'        => 'heroicon-o-clipboard-document-list',
                'url'         => '/admin/permohonan-magangs',
                'gradient'    => 'from-amber-500 to-orange-600',
                'iconBg'      => 'bg-white/20',
            ],
        ];

        $this->loadData();
    }

    public function updatedFilterDate(): void
    {
        $this->loadData();
    }

    private function getDateRange(): array
    {
        $startDate = today()->copy();
        $endDate   = today()->copy();

        if ($this->filterDate === 'week') {
            $startDate = now()->startOfWeek()->copy();
            $endDate   = now()->endOfWeek()->copy();
        } elseif ($this->filterDate === 'month') {
            $startDate = now()->startOfMonth()->copy();
            $endDate   = now()->endOfMonth()->copy();
        }

        return [$startDate, $endDate];
    }

    private function buildFilteredUrl(string $basePath, array $params = []): string
    {
        [$startDate, $endDate] = $this->getDateRange();
        $query = array_merge([
            'date_from' => $startDate->toDateString(),
            'date_to'   => $endDate->toDateString(),
        ], $params);

        return $basePath . '?' . http_build_query($query);
    }

    public function loadData(): void
    {
        [$startDate, $endDate] = $this->getDateRange();

        // Stats
        $this->totalMahasiswa = User::where('role', 'magang')->where('is_approved', true)->count();
        $this->totalPresensi  = Presensi::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])->count();

        // BUG6 FIX: Logbook is filtered by tanggal_pengerjaan (canonical V3 date column), not created_at
        $this->totalLogbook = Logbook::whereBetween('tanggal_pengerjaan', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ])->count();

        $this->totalPerizinan = Perizinan::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])->count();

        // PermohonanMagang stats — always global (not date-filtered, totals are more meaningful)
        $this->totalPermohonan    = PermohonanMagang::count();
        $this->permohonanPending  = PermohonanMagang::where('status', 'Pending')->count();
        $this->permohonanApproved = PermohonanMagang::where('status', 'Approved')->count();
        $this->permohonanRejected = PermohonanMagang::where('status', 'Rejected')->count();

        // Generate dynamic URLs for stat cards
        $this->presensiUrl  = $this->buildFilteredUrl('/admin/presensis');
        $this->logbookUrl   = $this->buildFilteredUrl('/admin/logbooks');
        $this->perizinanUrl = $this->buildFilteredUrl('/admin/perizinans');

        // URLs for komposisi presensi — match actual stored values
        $this->presensiOntimeUrl = $this->buildFilteredUrl('/admin/presensis', ['status_datang' => 'Tepat Waktu']);
        $this->presensiTelatUrl  = $this->buildFilteredUrl('/admin/presensis', ['status_datang' => 'Terlambat']);
        $this->perizinanIzinUrl  = $this->buildFilteredUrl('/admin/perizinans');

        // URLs for status logbook
        $this->logbookSelesaiUrl = $this->buildFilteredUrl('/admin/logbooks', ['status' => 'Selesai']);
        $this->logbookBelumUrl   = $this->buildFilteredUrl('/admin/logbooks', ['status' => 'Belum Selesai']);
        $this->permohonanUrl     = '/admin/permohonan-magangs';

        // 1. Trend Kehadiran (Last 7 Days)
        $trendLabels = [];
        $trendData   = [];
        $trendOntime = [];
        $trendTelat  = [];

        for ($i = 6; $i >= 0; $i--) {
            $date          = today()->subDays($i);
            $trendLabels[] = $date->translatedFormat('D, d M');
            $total         = Presensi::whereDate('created_at', $date)->count();
            $presensiHariIni = Presensi::whereDate('created_at', $date)->get();
            $ontime = $presensiHariIni->filter(fn($p) => in_array(strtolower($p->status_datang), ['tepat waktu', 'ontime']))->count();
            $telat  = $presensiHariIni->filter(fn($p) => in_array(strtolower($p->status_datang), ['terlambat', 'telat']))->count();
            $trendData[]   = $total;
            $trendOntime[] = $ontime;
            $trendTelat[]  = $telat;
        }

        $this->trendKehadiran = [
            'labels' => $trendLabels,
            'data'   => $trendData,
            'ontime' => $trendOntime,
            'telat'  => $trendTelat,
        ];

        // 2. Ranking Kehadiran
        [$startDate, $endDate] = $this->getDateRange();

        $this->rankingKehadiran = Presensi::selectRaw('user_id, COUNT(*) as total')
            ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->take(5)
            ->get()
            ->map(function ($row) {
                $user = User::find($row->user_id);
                return [
                    'name'  => $user->name ?? 'Unknown',
                    'total' => $row->total,
                ];
            })->toArray();

        if (empty($this->rankingKehadiran)) {
            $this->rankingKehadiran = User::where('role', 'magang')
                ->where('is_approved', true)
                ->take(5)
                ->get()
                ->map(fn ($u) => ['name' => $u->name, 'total' => 0])
                ->toArray();
        }

        // 3. Komposisi Kehadiran — use actual stored values
        [$startDate, $endDate] = $this->getDateRange();
        $allDatang = Presensi::whereBetween('created_at', [
            $startDate->copy()->startOfDay(),
            $endDate->copy()->endOfDay()
        ])->get();

        $ontime = $allDatang->filter(fn($p) => in_array(strtolower($p->status_datang), ['tepat waktu', 'ontime']))->count();
        $telat  = $allDatang->filter(fn($p) => in_array(strtolower($p->status_datang), ['terlambat', 'telat']))->count();
        $izin   = Perizinan::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])->count();

        $this->komposisiKehadiran = [
            'ontime' => $ontime,
            'telat'  => $telat,
            'izin'   => $izin,
        ];

        // 4. Status Logbook — BUG6 FIX: use tanggal_pengerjaan
        [$startDate, $endDate] = $this->getDateRange();
        $selesai      = Logbook::whereBetween('tanggal_pengerjaan', [$startDate->toDateString(), $endDate->toDateString()])
            ->where('status', 'Selesai')->count();
        $belumSelesai = Logbook::whereBetween('tanggal_pengerjaan', [$startDate->toDateString(), $endDate->toDateString()])
            ->where('status', 'Belum Selesai')->count();
        $totalLb      = $selesai + $belumSelesai;

        $this->statusLogbook = [
            'selesai'      => $selesai,
            'belum_selesai'=> $belumSelesai,
            'total'        => $totalLb,
            'persen'       => $totalLb > 0 ? round(($selesai / $totalLb) * 100) : 0,
        ];
    }
}
