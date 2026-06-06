<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\Presensi;
use App\Models\Logbook;
use App\Models\Perizinan;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapMahasiswaExport;

class RekapMahasiswa extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Rekap Mahasiswa';
    protected static ?string $title = 'Rekap Data Mahasiswa Magang';
    protected static ?int $navigationSort = 7;
    protected static string $view = 'filament.pages.rekap-mahasiswa';
    protected static ?string $slug = 'rekap-mahasiswa';
    protected static bool $shouldRegisterNavigation = false;

    public string $filterPeriode = 'all';
    public array $overviewStats = [];
    public array $distribusiUniversitas = [];
    public array $distribusiDivisi = [];
    public array $distribusiGender = [];
    public array $mahasiswaList = [];
    public ?array $selectedDetail = null;

    public function mount(): void
    {
        $this->loadData();
    }

    public function updatedFilterPeriode(): void
    {
        $this->loadData();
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

    public function loadData(): void
    {
        $allMahasiswa = User::where('role', 'magang')
            ->where('is_approved', true)
            ->get();

        $totalMahasiswa = $allMahasiswa->count();
        $aktif = $allMahasiswa->where('status', 'Aktif')->count();

        // Hampir selesai: tanggal_keluar within 7 days from now
        $hampirSelesai = $allMahasiswa->filter(function ($u) {
            if (!$u->tanggal_keluar) return false;
            $keluar = \Carbon\Carbon::parse($u->tanggal_keluar);
            return $keluar->isFuture() && $keluar->diffInDays(now()) <= 7;
        })->count();

        $selesai = $allMahasiswa->filter(function ($u) {
            return $u->status !== 'Aktif' || ($u->tanggal_keluar && \Carbon\Carbon::parse($u->tanggal_keluar)->isPast());
        })->count();

        $this->overviewStats = [
            'total' => $totalMahasiswa,
            'aktif' => $aktif,
            'hampir_selesai' => $hampirSelesai,
            'selesai' => $selesai,
        ];

        // Distribusi per Universitas
        $this->distribusiUniversitas = $allMahasiswa->groupBy('asal_universitas')
            ->map(fn ($group, $key) => [
                'nama' => $key ?: 'Tidak Diketahui',
                'total' => $group->count(),
            ])
            ->sortByDesc('total')
            ->values()
            ->take(8)
            ->toArray();

        // Distribusi per Divisi
        $this->distribusiDivisi = $allMahasiswa->groupBy('tim_divisi')
            ->map(fn ($group, $key) => [
                'nama' => $key ?: 'Belum Ditentukan',
                'total' => $group->count(),
            ])
            ->sortByDesc('total')
            ->values()
            ->toArray();

        // Distribusi Gender
        $this->distribusiGender = [
            'laki' => $allMahasiswa->where('jenis_kelamin', 'Laki-laki')->count(),
            'perempuan' => $allMahasiswa->where('jenis_kelamin', 'Perempuan')->count(),
        ];

        // Mahasiswa list with summary stats
        [$startDate, $endDate] = $this->getDateRange();
        $this->mahasiswaList = $allMahasiswa->map(function ($u) use ($startDate, $endDate) {
            $presensiQuery = Presensi::where('user_id', $u->id);
            $logbookQuery = Logbook::where('user_id', $u->id);
            $izinQuery = Perizinan::where('user_id', $u->id);
            if ($startDate && $endDate) {
                $presensiQuery->whereBetween('created_at', [$startDate, $endDate]);
                $logbookQuery->whereBetween('tanggal_pengerjaan', [$startDate->toDateString(), $endDate->toDateString()]);
                $izinQuery->whereBetween('tanggal_izin', [$startDate->toDateString(), $endDate->toDateString()]);
            }
            $totalPresensi = $presensiQuery->count();
            $totalLogbook = $logbookQuery->count();
            $totalIzin = $izinQuery->count();
            $sisaHari = null;
            if ($u->tanggal_keluar) {
                $keluar = \Carbon\Carbon::parse($u->tanggal_keluar);
                $sisaHari = $keluar->isFuture() ? (int) round($keluar->diffInDays(now())) : 0;
            }

            return [
                'id' => $u->id,
                'name' => $u->name,
                'universitas' => $u->asal_universitas,
                'divisi' => $u->tim_divisi ?? '-',
                'jenis_kelamin' => $u->jenis_kelamin,
                'tanggal_masuk' => $u->tanggal_masuk ? \Carbon\Carbon::parse($u->tanggal_masuk)->format('d M Y') : '-',
                'tanggal_keluar' => $u->tanggal_keluar ? \Carbon\Carbon::parse($u->tanggal_keluar)->format('d M Y') : '-',
                'sisa_hari' => $sisaHari,
                'status' => $u->status,
                'total_presensi' => $totalPresensi,
                'total_logbook' => $totalLogbook,
                'total_izin' => $totalIzin,
            ];
        })->sortBy('name')->values()->toArray();
    }

    public function showDetail(int $userId): void
    {
        $user = User::find($userId);
        if (!$user) return;

        [$startDate, $endDate] = $this->getDateRange();
        $pQuery = Presensi::where('user_id', $userId);
        $pOntimeQuery = Presensi::where('user_id', $userId)->whereIn(DB::raw('LOWER(status_datang)'), ['ontime', 'tepat waktu']);
        $pTelatQuery = Presensi::where('user_id', $userId)->whereIn(DB::raw('LOWER(status_datang)'), ['telat', 'terlambat']);
        $lQuery = Logbook::where('user_id', $userId);
        $lSelesaiQuery = Logbook::where('user_id', $userId)->where('status', 'Selesai');
        $iQuery = Perizinan::where('user_id', $userId);
        if ($startDate && $endDate) {
            $pQuery->whereBetween('created_at', [$startDate, $endDate]);
            $pOntimeQuery->whereBetween('created_at', [$startDate, $endDate]);
            $pTelatQuery->whereBetween('created_at', [$startDate, $endDate]);
            $lQuery->whereBetween('tanggal_pengerjaan', [$startDate->toDateString(), $endDate->toDateString()]);
            $lSelesaiQuery->whereBetween('tanggal_pengerjaan', [$startDate->toDateString(), $endDate->toDateString()]);
            $iQuery->whereBetween('tanggal_izin', [$startDate->toDateString(), $endDate->toDateString()]);
        }
        $totalPresensi = $pQuery->count();
        $ontimeDatang = $pOntimeQuery->count();
        $telatDatang = $pTelatQuery->count();
        $totalLogbook = $lQuery->count();
        $logbookSelesai = $lSelesaiQuery->count();
        $totalIzin = $iQuery->count();

        $this->selectedDetail = [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'no_whatsapp' => $user->no_whatsapp,
            'universitas' => $user->asal_universitas,
            'divisi' => $user->tim_divisi ?? '-',
            'jenis_kelamin' => $user->jenis_kelamin,
            'tanggal_masuk' => $user->tanggal_masuk ? \Carbon\Carbon::parse($user->tanggal_masuk)->format('d M Y') : '-',
            'tanggal_keluar' => $user->tanggal_keluar ? \Carbon\Carbon::parse($user->tanggal_keluar)->format('d M Y') : '-',
            'status' => $user->status,
            'total_presensi' => $totalPresensi,
            'ontime_datang' => $ontimeDatang,
            'telat_datang' => $telatDatang,
            'persen_ontime' => $totalPresensi > 0 ? round(($ontimeDatang / $totalPresensi) * 100, 1) : 0,
            'total_logbook' => $totalLogbook,
            'logbook_selesai' => $logbookSelesai,
            'persen_logbook' => $totalLogbook > 0 ? round(($logbookSelesai / $totalLogbook) * 100, 1) : 0,
            'total_izin' => $totalIzin,
        ];
    }

    public function closeDetail(): void
    {
        $this->selectedDetail = null;
    }

    public function exportExcel()
    {
        // Use the loaded data in $this->mahasiswaList
        return Excel::download(new RekapMahasiswaExport($this->mahasiswaList), 'Rekap_Mahasiswa_' . now()->format('Ymd_His') . '.xlsx');
    }
}
