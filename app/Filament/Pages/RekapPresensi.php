<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\Presensi;
use Livewire\Attributes\Url;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapPresensiExport;

class RekapPresensi extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';
    protected static ?string $navigationLabel = 'Rekap Presensi';
    protected static ?string $title = 'Rekap Presensi Mahasiswa';
    protected static ?int $navigationSort = 4;
    protected static string $view = 'filament.pages.rekap-presensi';
    protected static ?string $slug = 'rekap-presensi';
    protected static bool $shouldRegisterNavigation = false;

    #[Url]
    public ?string $selectedMahasiswa = null;

    public string $filterPeriode = 'all';
    public string $periodeLabel = 'Semua Periode';
    public string $chartLabel = 'Presensi 30 Hari Terakhir';

    public array $mahasiswaList = [];
    public ?array $mahasiswaInfo = null;
    public array $presensiData = [];
    public array $stats = [];
    public array $dailyChart = [];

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
            $this->presensiData = [];
            $this->stats = [];
            $this->dailyChart = [];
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
            'bulan_ini' => 'Presensi Bulan Ini',
            '1_bulan' => 'Presensi 1 Bulan Terakhir',
            '2_bulan' => 'Presensi 2 Bulan Terakhir',
            '3_bulan' => 'Presensi 3 Bulan Terakhir',
            default => 'Presensi 30 Hari Terakhir',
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
            'total_hari_kerja' => $user->total_hari_kerja ?? 0,
            'status' => $user->status,
        ];

        // Get all presensi for this user
        $query = Presensi::where('user_id', $user->id);
        [$startDate, $endDate] = $this->getDateRange();
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }
        $presensis = $query->orderBy('created_at', 'desc')->get();

        $totalPresensi = $presensis->count();
        $ontimeDatang = $presensis->filter(fn($p) => in_array(strtolower($p->status_datang ?? ''), ['tepat waktu', 'ontime']))->count();
        $telatDatang = $presensis->filter(fn($p) => in_array(strtolower($p->status_datang ?? ''), ['telat', 'terlambat']))->count();
        $ontimePulang = $presensis->filter(fn($p) => in_array(strtolower($p->status_pulang ?? ''), ['pulang', 'tepat waktu', 'ontime']))->count();
        $pulangAwal = $presensis->filter(fn($p) => in_array(strtolower($p->status_pulang ?? ''), ['pulang_awal', 'pulang awal']))->count();

        $this->stats = [
            'total_presensi' => $totalPresensi,
            'ontime_datang' => $ontimeDatang,
            'telat_datang' => $telatDatang,
            'ontime_pulang' => $ontimePulang,
            'pulang_awal' => $pulangAwal,
            'persentase_ontime' => $totalPresensi > 0 ? round(($ontimeDatang / $totalPresensi) * 100, 1) : 0,
        ];

        // Presensi detail table
        $this->presensiData = $presensis->map(fn ($p) => [
            'tanggal' => \Carbon\Carbon::parse($p->created_at)->format('d M Y'),
            'hari' => \Carbon\Carbon::parse($p->created_at)->locale('id')->translatedFormat('l'),
            'jam_datang' => $p->jam_datang ?? '-',
            'jam_pulang' => $p->jam_pulang ?? '-',
            'status_datang' => $p->status_datang ?? '-',
            'status_pulang' => $p->status_pulang ?? '-',
        ])->toArray();

        // Weekly chart data (dynamic based on period)
        $this->updateLabels();
        $chartDays = $this->getChartDays();
        $weeksCount = max(1, (int) ceil($chartDays / 7));
        $chartData = collect();

        for ($w = $weeksCount - 1; $w >= 0; $w--) {
            $weekStart = now()->subDays($w * 7 + 6)->startOfDay();
            $weekEnd = now()->subDays($w * 7)->endOfDay();
            // Clamp to chart range
            $rangeStart = now()->subDays($chartDays - 1)->startOfDay();
            if ($weekStart->lt($rangeStart)) $weekStart = $rangeStart->copy();

            $weekPresensis = $presensis->filter(function ($p) use ($weekStart, $weekEnd) {
                $d = \Carbon\Carbon::parse($p->created_at);
                return $d->gte($weekStart) && $d->lte($weekEnd);
            });

            $label = $weekStart->format('d') . '-' . $weekEnd->format('d/m');
            $chartData->push([
                'label' => $label,
                'count' => $weekPresensis->count(),
                'ontime' => $weekPresensis->filter(fn($p) => in_array(strtolower($p->status_datang ?? ''), ['ontime', 'tepat waktu']))->count(),
                'telat' => $weekPresensis->filter(fn($p) => in_array(strtolower($p->status_datang ?? ''), ['telat', 'terlambat']))->count(),
            ]);
        }
        $this->dailyChart = $chartData->toArray();
    }

    public function exportExcel()
    {
        if (!$this->selectedMahasiswa) {
            // Cannot export abstract presensi list easily if they haven't picked a mahasiswa.
            // Or we could export something else, but let's just abort for now
            return null;
        }
        
        $name = $this->mahasiswaInfo['name'] ?? 'Mahasiswa';
        return Excel::download(new RekapPresensiExport($this->presensiData, $name), 'Rekap_Presensi_' . $name . '_' . now()->format('Ymd_His') . '.xlsx');
    }
}
