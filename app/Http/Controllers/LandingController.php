<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Logbook;
use App\Models\Presensi;
use App\Models\Testimoni;
use Inertia\Inertia;

class LandingController extends Controller
{
    public function index()
    {
        // BUG1: Auth user shouldn't see landing, redirect to dashboard
        if (auth()->check()) {
            return redirect('/dashboard');
        }

        // Total mahasiswa magang aktif
        $totalMahasiswa = User::where('role', 'magang')
            ->where('status', 'Aktif')
            ->count();

        // Total rekaman logbook
        $totalLogbook = Logbook::count();

        // Attendance rate (presensi lengkap / total hari kerja gabungan)
        $totalPresensi = Presensi::whereNotNull('jam_datang')
            ->whereNotNull('jam_pulang')
            ->whereRaw('DAYOFWEEK(created_at) NOT IN (1, 7)')
            ->count();
            
        $totalIzin = \App\Models\Perizinan::count();
        $totalHadirDanIzin = $totalPresensi + $totalIzin;
        
        $attendanceRate = $totalHadirDanIzin > 0
            ? round(($totalPresensi / $totalHadirDanIzin) * 100, 1)
            : 100;

        // Testimoni dari DB (ambil 10 terbaru, tampilkan nama user)
        $testimonials = Testimoni::with('user:id,name,asal_universitas')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(fn($t) => [
                'name'  => $t->user->name ?? 'Anonim',
                'univ'  => $t->user->asal_universitas ?? '-',
                'text'  => $t->konten,
                'rating'=> $t->rating,
            ]);

        $overallRating = Testimoni::avg('rating');
        $overallRating = $overallRating ? round($overallRating, 1) : 0;

        return Inertia::render('LandingPage', compact(
            'totalMahasiswa',
            'totalLogbook',
            'attendanceRate',
            'testimonials',
            'overallRating'
        ));
    }
}
