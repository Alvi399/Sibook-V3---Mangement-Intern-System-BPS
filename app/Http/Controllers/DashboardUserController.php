<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengumuman;
use App\Models\Logbook;
use App\Models\Presensi;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Http;

class DashboardUserController extends Controller
{
    public function index()
    {
        return view('frontPage.main');
    }

    public function home()
    {
        $pengumumans = Pengumuman::where('status_pengumuman', true)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $logbooks = Logbook::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $logbookCount = Logbook::where('user_id', auth()->id())->whereNull('parent_logbook_id')->count();
        $logbookSelesai = Logbook::where('user_id', auth()->id())->whereNull('parent_logbook_id')->where('is_selesai', true)->count();

        // GSBPM progress — hitung per fase
        $gsbpmPhases = [
            'Specify Needs', 'Design', 'Build', 'Collect',
            'Process', 'Analyse', 'Disseminate', 'Evaluate',
        ];
        $gsbpmStats = collect($gsbpmPhases)->map(fn($phase) => [
            'phase'   => $phase,
            'total'   => Logbook::where('user_id', auth()->id())->whereNull('parent_logbook_id')->where('gsbpm', $phase)->count(),
            'selesai' => Logbook::where('user_id', auth()->id())->whereNull('parent_logbook_id')->where('gsbpm', $phase)->where('is_selesai', true)->count(),
        ]);

        $presensiToday = Presensi::where('user_id', auth()->id())
            ->whereDate('created_at', today())
            ->first();

        $presensiAllCount = Presensi::where('user_id', auth()->id())
            ->whereNotNull('jam_datang')
            ->whereRaw('DAYOFWEEK(created_at) NOT IN (1, 7)')
            ->count();

        // Izin Stats
        $izinTotal = \App\Models\Perizinan::where('user_id', auth()->id())->count();

        return \Inertia\Inertia::render('Dashboard', compact(
            'pengumumans', 'logbooks', 'logbookCount', 'logbookSelesai',
            'gsbpmStats', 'presensiToday', 'presensiAllCount', 'izinTotal'
        ));
    }

    public function profile()
    {
        // BUG8 FIX: pass authenticated user to Profile page
        $user = auth()->user();
        return \Inertia\Inertia::render('Profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $validasi = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_whatsapp' => 'required|string|max:15',
            'tanggal_lahir' => 'required|date',
            'asal_universitas' => 'required|string|max:255',
            'tim_divisi' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:10',
            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'required|date',
        ]);

        try {
            $response = Http::timeout(5)->get('https://api-harilibur.vercel.app/api');
            $data = $response->json();
            $libur = collect($data)
                ->filter(fn($item) =>
                    $item['is_national_holiday'] || ($item['is_joint_leave'] ?? false)
                )
                ->pluck('date')
                ->toArray();
        } catch (\Exception $e) {
            $libur = [];
        }

        $tanggalMulai = Carbon::parse($validasi['tanggal_masuk']);
        $tanggalAkhir = Carbon::parse($validasi['tanggal_keluar']);

        $periode = CarbonPeriod::create($tanggalMulai, $tanggalAkhir);
        $hariKerja = 0;

        foreach ($periode as $tanggal) {
            $hari = $tanggal->format('Y-m-d');
            $hariKe = $tanggal->dayOfWeekIso;

            if ($hariKe < 6 && !in_array($hari, $libur)) {
                $hariKerja++;
            }
        }

        $validasi['total_hari_kerja'] = $hariKerja;

        $user = auth()->user();
        $user->update($validasi);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

}
