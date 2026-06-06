<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Presensi;
use App\Models\Perizinan;
use Illuminate\Http\Request;

class LaporanMahasiswaController extends Controller
{
    public function show($id)
    {
        $mahasiswa = User::findOrFail($id);

        $presensis = Presensi::where('user_id', $id)->get();
        
        $stats = [
            'total_presensi' => $presensis->count(),
            'datang_ontime' => $presensis->filter(fn($p) => in_array(strtolower($p->status_datang ?? ''), ['ontime', 'tepat waktu']))->count(),
            'datang_telat' => $presensis->filter(fn($p) => in_array(strtolower($p->status_datang ?? ''), ['telat', 'terlambat']))->count(),
            'pulang_ontime' => $presensis->filter(fn($p) => in_array(strtolower($p->status_pulang ?? ''), ['ontime', 'tepat waktu', 'pulang']))->count(),
            'pulang_awal' => $presensis->filter(fn($p) => in_array(strtolower($p->status_pulang ?? ''), ['pulang_awal', 'pulang awal']))->count(),
        ];

        $perizinans = Perizinan::where('user_id', $id)->orderBy('tanggal_izin', 'desc')->get();

        return view('laporan.mahasiswa', compact(
            'mahasiswa',
            'stats',
            'perizinans'
        ));
    }
}
