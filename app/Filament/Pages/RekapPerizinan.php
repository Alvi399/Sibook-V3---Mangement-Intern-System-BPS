<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\Perizinan;
use Livewire\Attributes\Url;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapPerizinanExport;

class RekapPerizinan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Rekap Perizinan';
    protected static ?string $title = 'Rekap Perizinan Mahasiswa';
    protected static ?int $navigationSort = 6;
    protected static string $view = 'filament.pages.rekap-perizinan';
    protected static ?string $slug = 'rekap-perizinan';
    protected static bool $shouldRegisterNavigation = false;

    #[Url]
    public ?string $selectedMahasiswa = null;

    public string $filterPeriode = 'all';
    public string $periodeLabel = 'Semua Periode';
    public string $chartLabel = 'Tren Perizinan (6 Bulan Terakhir)';

    public array $mahasiswaList = [];
    public ?array $mahasiswaInfo = null;
    public array $perizinanData = [];
    public array $stats = [];
    public array $jenisIzinChart = [];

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
            $this->perizinanData = [];
            $this->stats = [];
            $this->jenisIzinChart = [];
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
            'bulan_ini' => 'Distribusi Jenis Izin (Bulan Ini)',
            '1_bulan' => 'Distribusi Jenis Izin (1 Bulan Terakhir)',
            '2_bulan' => 'Distribusi Jenis Izin (2 Bulan Terakhir)',
            '3_bulan' => 'Distribusi Jenis Izin (3 Bulan Terakhir)',
            default => 'Distribusi Jenis Izin (Semua Periode)',
        };
    }

    private function getChartMonths(): int
    {
        return match ($this->filterPeriode) {
            'bulan_ini' => 1,
            '1_bulan' => 1,
            '2_bulan' => 2,
            '3_bulan' => 3,
            default => 6,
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

        // Get all perizinan for this user
        $query = Perizinan::where('user_id', $user->id);
        [$startDate, $endDate] = $this->getDateRange();
        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_izin', [$startDate->toDateString(), $endDate->toDateString()]);
        }
        $perizinans = $query->orderBy('tanggal_izin', 'desc')->get();

        $totalIzin = $perizinans->count();
        $izinBulanIni = $perizinans->filter(fn ($p) =>
            \Carbon\Carbon::parse($p->tanggal_izin)->isCurrentMonth()
        )->count();

        // Calculate average per month
        $firstIzin = $perizinans->last();
        $months = 1;
        if ($firstIzin) {
            $months = max(1, \Carbon\Carbon::parse($firstIzin->tanggal_izin)->diffInMonths(now()) + 1);
        }
        $rataPerBulan = $totalIzin > 0 ? round($totalIzin / $months, 1) : 0;

        $this->stats = [
            'total_izin' => $totalIzin,
            'izin_bulan_ini' => $izinBulanIni,
            'rata_per_bulan' => $rataPerBulan,
        ];

        // Perizinan detail table
        $this->perizinanData = $perizinans->map(fn ($p) => [
            'tanggal' => \Carbon\Carbon::parse($p->tanggal_izin)->format('d M Y'),
            'hari' => \Carbon\Carbon::parse($p->tanggal_izin)->locale('id')->translatedFormat('l'),
            'keterangan' => $p->keterangan_izin,
            'bukti' => $p->bukti,
            'created_at' => \Carbon\Carbon::parse($p->created_at)->format('d M Y H:i'),
        ])->toArray();

        // Jenis Izin chart data
        $this->updateLabels();
        
        $jenisIzinData = $perizinans->groupBy('keterangan_izin')->map(function ($group, $key) {
            return [
                'keterangan' => $key ?: 'Tidak Ada Keterangan',
                'count' => $group->count(),
            ];
        })->sortByDesc('count')->values();

        $this->jenisIzinChart = $jenisIzinData->toArray();
    }

    public function exportExcel()
    {
        if (!$this->selectedMahasiswa) {
            return null;
        }

        $name = $this->mahasiswaInfo['name'] ?? 'Mahasiswa';
        return Excel::download(new RekapPerizinanExport($this->perizinanData, $name), 'Rekap_Perizinan_' . $name . '_' . now()->format('Ymd_His') . '.xlsx');
    }
}
