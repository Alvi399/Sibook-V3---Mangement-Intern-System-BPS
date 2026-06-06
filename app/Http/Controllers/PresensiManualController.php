<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\PresensiManual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PresensiManualController extends Controller
{
    public function presensiManual(Request $request)
    {
        $validated = $request->validate([
            'latitude_manual' => 'required',
            'longitude_manual' => 'required',
            'type_manual' => 'required',
            'photo' => 'required',
        ]);

        $type = $validated['type_manual'];

        // validasi tipe absen
        if (! in_array($type, ['datang', 'pulang'])) {
            return redirect()->back()->with('error', 'Tipe absen tidak valid.');
        }

        // Guard: tidak bisa presensi manual di hari Sabtu/Minggu
        if (now()->isWeekend()) {
            return redirect()->back()->with('error', 'Presensi tidak dapat dilakukan di hari Sabtu atau Minggu.');
        }



        // Cek duplikasi
        if ($type == 'datang') {
            $exists = Presensi::where('user_id', auth()->id())
                ->whereDate('created_at', today())
                ->whereNotNull('status_datang')
                ->exists();

            if ($exists) {
                return redirect()->back()->with('error', 'Anda sudah melakukan presensi datang hari ini.');
            }

            $existsManual = PresensiManual::where('user_id', auth()->id())
                ->whereDate('created_at', today())
                ->whereNotNull('jam_datang')
                ->exists();

            if ($existsManual) {
                return redirect()->back()->with('error', 'Anda sudah melakukan presensi manual datang hari ini.');
            }
        } else {
            // Untuk pulang: cek presensi datang via GPS ATAU WebRTC/Manual
            $hasPresensiGPS = Presensi::where('user_id', auth()->id())
                ->whereDate('created_at', today())
                ->whereNotNull('status_datang')
                ->exists();

            $presensiManualToday = PresensiManual::where('user_id', auth()->id())
                ->whereDate('created_at', today())
                ->whereNotNull('jam_datang')
                ->first();

            if (! $hasPresensiGPS && ! $presensiManualToday) {
                return redirect()->back()->with('error', 'Anda belum melakukan presensi datang hari ini (GPS maupun WebRTC).');
            }

            // Guard: wajib buat logbook terlebih dahulu sebelum pulang
            $logbookToday = \App\Models\Logbook::where('user_id', auth()->id())
                ->whereDate('tanggal_pengerjaan', today())
                ->exists();

            if (! $logbookToday) {
                return redirect()->back()->withErrors([
                    'error' => 'Akses ditolak! Buat atau melanjutkan logbook hari ini terlebih dahulu sebelum melakukan presensi pulang.'
                ]);
            }

            if ($presensiManualToday && $presensiManualToday->jam_pulang) {
                return redirect()->back()->with('error', 'Anda sudah melakukan presensi manual pulang hari ini.');
            }
        }

        // Proses foto
        $image = $validated['photo'];

        if (preg_match('/^data:image\/(\w+);base64,/', $image, $matches)) {
            $imageType = strtolower($matches[1]);
            $imageData = substr($image, strpos($image, ',') + 1);
            $imageData = base64_decode($imageData);
            $filename = 'photo_'.time().'.'.$imageType;

            Storage::disk('public')->put('presensiManual/'.$filename, $imageData);
            $photoPath = 'presensiManual/'.$filename;
        } else {
            return redirect()->back()->with('error', 'Format foto tidak valid.');
        }

        $now = now()->format('H:i:s');

        if ($type == 'datang') {
            // CREATE untuk datang
            Presensi::create([
                'user_id' => auth()->id(),
                'jam_datang' => $now,
                'status_datang' => 'Manual',
            ]);

            PresensiManual::create([
                'user_id' => auth()->id(),
                'jam_datang' => $now,
                'long_datang' => $validated['longitude_manual'],
                'lat_datang' => $validated['latitude_manual'],
                'bukti_datang' => $photoPath,
            ]);
        } else {
            $presensiToday = Presensi::where('user_id', auth()->id())
                ->whereDate('created_at', today())
                ->whereNotNull('status_datang')
                ->first();

            $presensiToday->update([
                'jam_pulang' => $now,
                'status_pulang' => 'Manual',
            ]);

            $presensiManualToday = PresensiManual::where('user_id', auth()->id())
                ->whereDate('created_at', today())
                ->whereNotNull('jam_datang')
                ->first();

            $presensiManualToday->update([
                'jam_pulang' => $now,
                'long_pulang' => $validated['longitude_manual'],
                'lat_pulang' => $validated['latitude_manual'],
                'bukti_pulang' => $photoPath,
            ]);
        }

        return redirect()->back()->with('success', "Presensi {$type} berhasil disimpan.");
    }
}
