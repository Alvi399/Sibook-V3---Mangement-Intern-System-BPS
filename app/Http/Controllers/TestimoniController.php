<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Testimoni;
use App\Models\Logbook;
use Carbon\Carbon;

class TestimoniController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Cek Kelengkapan Profil
        if (!$user->tanggal_keluar || !$user->total_hari_kerja || $user->total_hari_kerja <= 0) {
            return Inertia::render('Testimoni', [
                'testimoni' => Testimoni::where('user_id', $user->id)->first(),
                'isLocked' => true,
                'lockReason' => 'Profil Belum Lengkap. Silakan lengkapi Tanggal Masuk & Keluar di halaman Profil Anda terlebih dahulu untuk mengaktifkan fitur testimoni.'
            ]);
        }

        $endDate = Carbon::parse($user->tanggal_keluar);
        $diffDays = now()->diffInDays($endDate, false); 
        
        $presensiCount = \App\Models\Presensi::where('user_id', $user->id)
            ->whereNotNull('jam_datang')
            ->whereRaw('DAYOFWEEK(created_at) NOT IN (1, 7)')
            ->count();
        
        $izinCount = \App\Models\Perizinan::where('user_id', $user->id)->count();
        
        // Kehadiran = (Hadir + Izin) / Total Hari Kerja
        $attendanceRate = (($presensiCount + $izinCount) / $user->total_hari_kerja) * 100;
        
        // Kriteria: H-7 DAN kehadiran >= 80%
        $isLocked = !($diffDays <= 7 && $attendanceRate >= 80);
        
        $testimoni = Testimoni::where('user_id', $user->id)->first();
        return Inertia::render('Testimoni', [
            'testimoni' => $testimoni,
            'isLocked' => $isLocked,
            'lockReason' => $isLocked ? 'Testimoni hanya dapat diisi mulai H-7 sebelum masa magang berakhir dengan total kehadiran (termasuk izin) minimal 80%.' : null
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->tanggal_keluar || !$user->total_hari_kerja || $user->total_hari_kerja <= 0) {
            return redirect()->back()->with('error', 'Lengkapi profil (Tanggal Keluar & Total Hari Kerja) Anda terlebih dahulu.');
        }

        $endDate        = \Carbon\Carbon::parse($user->tanggal_keluar);
        $diffDays       = now()->diffInDays($endDate, false);
        $presensiCount  = \App\Models\Presensi::where('user_id', $user->id)
            ->whereNotNull('jam_datang')
            ->whereRaw('DAYOFWEEK(created_at) NOT IN (1, 7)')
            ->count();
        
        $izinCount      = \App\Models\Perizinan::where('user_id', $user->id)->count();
        $attendanceRate = (($presensiCount + $izinCount) / $user->total_hari_kerja) * 100;
        
        $isLocked       = ! ($diffDays <= 7 && $attendanceRate >= 80);

        if ($isLocked) {
            return redirect()->back()->with('error', 'Kriteria belum terpenuhi: Minimal H-7 sebelum selesai magang dengan kehadiran (termasuk izin) >= 80%.');
        }

        $request->validate([
            'konten' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Testimoni::updateOrCreate(
            ['user_id' => $user->id],
            ['konten' => $request->konten, 'rating' => $request->rating]
        );

        return redirect()->back()->with('success', 'Testimoni berhasil disimpan!');
    }
}
