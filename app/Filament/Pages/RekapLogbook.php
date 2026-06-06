<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\Logbook;
use App\Models\Pegawai;
use Livewire\Attributes\Url;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapLogbookExport;

class RekapLogbook extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-bookmark-square';
    protected static ?string $navigationLabel = 'Rekap Logbook';
    protected static ?string $title = 'Rekap Logbook Mahasiswa';
    protected static ?int $navigationSort = 5;
    protected static string $view = 'filament.pages.rekap-logbook';
    protected static ?string $slug = 'rekap-logbook';
    protected static bool $shouldRegisterNavigation = false;

    #[Url]
    public ?string $selectedMahasiswa = null;

    public string $filterPeriode = 'all';
    public string $periodeLabel = 'Semua Periode';
    public string $chartLabel = 'Logbook 30 Hari Terakhir';

    public array $mahasiswaList = [];
    public ?array $mahasiswaInfo = null;
    public array $logbookData = [];
    public array $stats = [];
    public array $dailyChart = [];
    public array $jenisKegiatan = []; 
    public ?array $kegiatanDetail = null;

    public function mount(): void
    {
        $this->mahasiswaList = User::where('role', 'magang')
            ->where('is_approved', true)
            ->orderBy('name')
            ->get(['id', 'name', 'asal_universitas'])
            ->map(fn ($user) => [
                'id' => (string) $user->id,
                'name' => $user->name,
                'universitas' => $user->asal_universitas,
            ])
            ->toArray();

        if ($this->selectedMahasiswa) {
            $this->loadMahasiswaData();
        }
    }

    public function updatedSelectedMahasiswa(): void
    {
        if ($this->selectedMahasiswa) {
            $this->loadMahasiswaData();
        } else {
            $this->mahasiswaInfo = null;
            $this->logbookData = [];
            $this->stats = [];
            $this->dailyChart = [];
            $this->jenisKegiatan = [];
            $this->kegiatanDetail = null;
        }
    }

    public function updatedFilterPeriode(): void
    {
        $this->updateLabels();
        if ($this->selectedMahasiswa) {
            $this->loadMahasiswaData();
        }
    }

    private function updateLabels(): void
    {
        $this->periodeLabel = match ($this->filterPeriode) {
            'bulan_ini' => 'Bulan Ini',
            '1_bulan' => '1 Bulan Terakhir',
            '2_bulan' => '2 Bulan Terakhir',
            '3_bulan' => '3 Bulan Terakhir',
            default => 'Semua Periode',
        };
        $this->chartLabel = match ($this->filterPeriode) {
            'bulan_ini' => 'Logbook Bulan Ini',
            '1_bulan' => 'Logbook 1 Bulan Terakhir',
            '2_bulan' => 'Logbook 2 Bulan Terakhir',
            '3_bulan' => 'Logbook 3 Bulan Terakhir',
            default => 'Logbook 30 Hari Terakhir',
        };
    }

    private function getChartDays(): int
    {
        return match ($this->filterPeriode) {
            'bulan_ini' => (int) now()->day,
            '1_bulan' => 30,
            '2_bulan' => 60,
            '3_bulan' => 90,
            default => 30,
        };
    }

    private function getDateRange(): array
    {
        return match ($this->filterPeriode) {
            'bulan_ini' => [now()->startOfMonth(), now()->endOfMonth()],
            '1_bulan' => [now()->subMonth()->startOfDay(), now()->endOfDay()],
            '2_bulan' => [now()->subMonths(2)->startOfDay(), now()->endOfDay()],
            '3_bulan' => [now()->subMonths(3)->startOfDay(), now()->endOfDay()],
            default => [null, null],
        };
    }

    public function loadMahasiswaData(): void
    {
        $user = User::find($this->selectedMahasiswa);

        if (!$user) {
            $this->mahasiswaInfo = null;
            return;
        }

        // Student info
        $this->mahasiswaInfo = [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'no_whatsapp' => $user->no_whatsapp,
            'asal_universitas' => $user->asal_universitas,
            'tim_divisi' => $user->tim_divisi ?? '-',
            'jenis_kelamin' => $user->jenis_kelamin,
            'tanggal_masuk' => $user->tanggal_masuk ? \Carbon\Carbon::parse($user->tanggal_masuk)->format('d M Y') : '-',
            'tanggal_keluar' => $user->tanggal_keluar ? \Carbon\Carbon::parse($user->tanggal_keluar)->format('d M Y') : '-',
            'status' => $user->status,
        ];

        // Get all logbooks for this user
        $query = Logbook::where('user_id', $user->id);
        [$startDate, $endDate] = $this->getDateRange();
        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_pengerjaan', [$startDate->toDateString(), $endDate->toDateString()]);
        }
        $logbooks = $query->orderBy('tanggal_pengerjaan', 'desc')->get();

        $totalLogbook = $logbooks->count();
        $selesai = $logbooks->where('status', 'Selesai')->count();
        $belumSelesai = $logbooks->where('status', 'Belum Selesai')->count();

        $this->stats = [
            'total_logbook' => $totalLogbook,
            'selesai' => $selesai,
            'belum_selesai' => $belumSelesai,
            'persentase_selesai' => $totalLogbook > 0 ? round(($selesai / $totalLogbook) * 100, 1) : 0,
        ];

        // Logbook detail table
        $this->logbookData = $logbooks->map(fn ($l) => [
            'tanggal' => \Carbon\Carbon::parse($l->tanggal_pengerjaan)->format('d M Y'),
            'hari' => \Carbon\Carbon::parse($l->tanggal_pengerjaan)->locale('id')->translatedFormat('l'),
            'gsbpm' => $l->gsbpm ?? '-',
            'deskripsi' => $l->deskripsi_kegiatan ?? '-',
            'jam_mulai' => $l->jam_mulai ?? '-',
            'jam_selesai' => $l->jam_selesai ?? '-',
            'status' => $l->status,
        ])->toArray();

        // Weekly chart data (dynamic based on period)
        $this->updateLabels();
        $chartDays = $this->getChartDays();
        $weeksCount = max(1, (int) ceil($chartDays / 7));
        $chartData = collect();

        for ($w = $weeksCount - 1; $w >= 0; $w--) {
            $weekStart = now()->subDays($w * 7 + 6)->startOfDay();
            $weekEnd = now()->subDays($w * 7)->endOfDay();
            $rangeStart = now()->subDays($chartDays - 1)->startOfDay();
            if ($weekStart->lt($rangeStart)) $weekStart = $rangeStart->copy();

            $weekLogbooks = $logbooks->filter(function ($l) use ($weekStart, $weekEnd) {
                $d = \Carbon\Carbon::parse($l->tanggal_pengerjaan);
                return $d->gte($weekStart) && $d->lte($weekEnd);
            });

            $label = $weekStart->format('d') . '-' . $weekEnd->format('d/m');
            $chartData->push([
                'label' => $label,
                'count' => $weekLogbooks->count(),
                'selesai' => $weekLogbooks->where('status', 'Selesai')->count(),
                'belum' => $weekLogbooks->where('status', 'Belum Selesai')->count(),
            ]);
        }
        $this->dailyChart = $chartData->toArray();

        // GSBPM breakdown
        $this->jenisKegiatan = $logbooks->groupBy('gsbpm')
            ->map(fn ($group, $key) => [
                'nama' => $key ?: 'Belum Diisi',
                'total' => $group->count(),
                'selesai' => $group->where('status', 'Selesai')->count(),
            ])
            ->sortByDesc('total')
            ->values()
            ->take(8)
            ->toArray();
    }

    public function showKegiatanDetail(string $namaKegiatan): void
    {
        if (!$this->selectedMahasiswa) return;

        $query = Logbook::where('user_id', $this->selectedMahasiswa);
        
        if ($namaKegiatan === 'Belum Diisi') {
            $query->whereNull('gsbpm');
        } else {
            $query->where('gsbpm', $namaKegiatan);
        }

        [$startDate, $endDate] = $this->getDateRange();
        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_pengerjaan', [$startDate->toDateString(), $endDate->toDateString()]);
        }

        $logbooks = $query->orderBy('tanggal_pengerjaan', 'desc')->get();

        $elements = $logbooks->map(function ($l) {
            $pembina = $l->pembina_id ? Pegawai::find($l->pembina_id) : null;
            $petugas = $l->petugas_id ? Pegawai::find($l->petugas_id) : null;

            return [
                'id' => $l->id,
                'parent_id' => $l->parent_logbook_id,
                'tanggal_pengerjaan' => $l->tanggal_pengerjaan ? \Carbon\Carbon::parse($l->tanggal_pengerjaan)->format('d M Y') : '-',
                'hari' => $l->tanggal_pengerjaan ? \Carbon\Carbon::parse($l->tanggal_pengerjaan)->locale('id')->translatedFormat('l') : '-',
                'jam_mulai' => $l->jam_mulai ? \Carbon\Carbon::parse($l->jam_mulai)->format('H:i') : '-',
                'tanggal_selesai' => $l->tanggal_selesai ? \Carbon\Carbon::parse($l->tanggal_selesai)->format('d M Y') : '-',
                'jam_selesai' => $l->jam_selesai ? \Carbon\Carbon::parse($l->jam_selesai)->format('H:i') : '-',
                'deskripsi_kegiatan' => $l->deskripsi_kegiatan ?? '-',
                'status' => $l->status ?? '-',
                'link_bukti_dukung' => $l->link_bukti_dukung ?? null,
                'pembina' => $pembina ? $pembina->nama : '-',
                'petugas' => $petugas ? $petugas->nama : '-',
                'children' => []
            ];
        })->toArray();

        $ids = array_column($elements, 'id');
        $tree = [];
        $childrenMap = [];

        foreach ($elements as $element) {
            $childrenMap[$element['parent_id']][] = $element;
        }

        foreach ($elements as $element) {
            if ($element['parent_id'] === null || !in_array($element['parent_id'], $ids)) {
                $tree[] = $this->attachChildren($element, $childrenMap);
            }
        }

        $items = $this->flattenTree($tree);

        $totalSelesai = collect($items)->where('status', 'Selesai')->count();
        $totalBelum = collect($items)->where('status', 'Belum Selesai')->count();

        $this->kegiatanDetail = [
            'nama' => $namaKegiatan,
            'total' => count($items),
            'selesai' => $totalSelesai,
            'belum' => $totalBelum,
            'items' => $items,
        ];
    }

    private function attachChildren(array $element, array $childrenMap): array {
        if (isset($childrenMap[$element['id']])) {
            foreach ($childrenMap[$element['id']] as $child) {
                $element['children'][] = $this->attachChildren($child, $childrenMap);
            }
        }
        return $element;
    }

    private function flattenTree(array $tree, int $level = 0): array {
        $flat = [];
        foreach ($tree as $node) {
            $node['level'] = $level;
            $children = $node['children'];
            unset($node['children']);
            $flat[] = $node;
            if (!empty($children)) {
                $flat = array_merge($flat, $this->flattenTree($children, $level + 1));
            }
        }
        return $flat;
    }

    public function closeKegiatanDetail(): void
    {
        $this->kegiatanDetail = null;
    }

    public function exportExcel()
    {
        if (!$this->selectedMahasiswa) {
            return null;
        }

        $name = $this->mahasiswaInfo['name'] ?? 'Mahasiswa';
        return Excel::download(new RekapLogbookExport($this->logbookData, $name), 'Rekap_Logbook_' . $name . '_' . now()->format('Ymd_His') . '.xlsx');
    }
}
