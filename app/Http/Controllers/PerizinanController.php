<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perizinan;
use App\Models\Presensi;
use Carbon\Carbon;

class PerizinanController extends Controller
{
    public function index(Request $request)
    {
        $izin = Perizinan::where('user_id', auth()->id())
            ->whereDate('tanggal_izin', today())
            ->first();

        $query = Perizinan::where('user_id', auth()->id())
            ->orderBy('tanggal_izin', 'desc');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->start_date)->format('Y-m-d');
            $end   = Carbon::parse($request->end_date)->format('Y-m-d');
            $query->whereBetween('tanggal_izin', [$start, $end]);
        }

        $izinList = $query->get();

        return \Inertia\Inertia::render('Perizinan', compact('izin', 'izinList'));
    }

    public function formPerizinan(Request $request)
    {
        $request->validate([
            'tanggal_izin'    => 'required|date',
            'keterangan_izin' => 'required|string',
            'bukti'           => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $tanggal = $request->tanggal_izin;
        $userId  = auth()->id();

        // Guard: tanggal tidak boleh lebih dari 7 hari ke belakang
        $minDate = Carbon::today()->subDays(7)->format('Y-m-d');
        if ($tanggal < $minDate) {
            return redirect()->back()->with('error', 'Izin hanya dapat diajukan untuk tanggal maksimal 7 hari ke belakang.');
        }

        // Guard: izin tidak boleh untuk tanggal lebih dari 30 hari ke depan
        $maxDate = Carbon::today()->addDays(30)->format('Y-m-d');
        if ($tanggal > $maxDate) {
            return redirect()->back()->with('error', 'Izin tidak dapat diajukan lebih dari 30 hari ke depan.');
        }

        // Guard: weekend — tidak ada kerja pada Sabtu (6) atau Minggu (0)
        $dayOfWeek = Carbon::parse($tanggal)->dayOfWeek; // 0 = Minggu, 6 = Sabtu
        if ($dayOfWeek === 0 || $dayOfWeek === 6) {
            return redirect()->back()->with('error', 'Permohonan izin tidak dapat diajukan untuk hari Sabtu atau Minggu karena bukan hari kerja.');
        }

        // Guard: sudah ada izin di tanggal yang sama
        $izinExists = Perizinan::where('user_id', $userId)
            ->where('tanggal_izin', $tanggal)
            ->exists();

        if ($izinExists) {
            return redirect()->back()->with('error', 'Anda sudah mengajukan surat izin untuk tanggal tersebut.');
        }

        $buktiPath = $request->file('bukti')->store('perizinan', 'public');

        Perizinan::create([
            'user_id'         => $userId,
            'tanggal_izin'    => $tanggal,
            'keterangan_izin' => $request->keterangan_izin,
            'bukti'           => $buktiPath,
        ]);

        return redirect('/perizinan')->with('success', 'Izin ketidakhadiran berhasil diajukan.');
    }
}


