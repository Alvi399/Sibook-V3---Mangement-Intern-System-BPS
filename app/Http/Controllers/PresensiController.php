<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\PresensiManual;
use App\Models\JadwalPresensi;
use App\Models\Perizinan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class PresensiController extends Controller
{
    // Koordinat kantor BPS Kota Surabaya
    const OFFICE_LAT = -7.3283651;
    const OFFICE_LNG = 112.7238679;
    const MAX_RADIUS_KM = 1.0; // radius 1 km

    public function index(Request $request)
    {
        $query = Presensi::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->start_date)->startOfDay();
            $end = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('created_at', [$start, $end]);
            $presensis = $query->get();
        } else {
            $presensis = $query->take(30)->get();
        }

        $presensiToday = Presensi::where('user_id', auth()->id())->whereDate('created_at', today())->first();
        $logbookToday = \App\Models\Logbook::where('user_id', auth()->id())->whereDate('tanggal_pengerjaan', today())->exists();
        return Inertia::render('Presensi', compact('presensis', 'presensiToday', 'logbookToday'));
    }

    /**
     * Haversine formula — hitung jarak dua titik GPS dalam km
     */
    private function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat/2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng/2) ** 2;
        return $earthRadius * 2 * asin(sqrt($a));
    }

    /**
     * BUG5 FIX: Presensi via GPS — validasi radius
     */
    public function storePresensi(Request $request)
    {
        $request->validate([
            'button_absen' => 'required|in:datang,pulang',
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
        ]);

        $now    = Carbon::now();
        $userId = auth()->id();

        // Guard: tidak bisa presensi di hari libur (Sabtu/Minggu)
        if ($now->isWeekend()) {
            return back()->with('error', 'Presensi tidak dapat dilakukan di hari Sabtu atau Minggu.');
        }



        $lat = (float) $request->latitude;
        $lng = (float) $request->longitude;
        $jarak = $this->haversineDistance($lat, $lng, self::OFFICE_LAT, self::OFFICE_LNG);

        if ($jarak > self::MAX_RADIUS_KM) {
            $jarakM = round($jarak * 1000);
            return back()->with('error', "Anda berada di luar radius kantor ({$jarakM}m). Presensi hanya bisa dilakukan dalam jarak 1km dari kantor BPS Surabaya.");
        }

        $presensiToday = Presensi::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->first();

        $nowStr = $now->format('Y-m-d H:i:s');

        $jadwal = JadwalPresensi::getForDate($now);

        $manualToday = PresensiManual::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->first();

        if ($request->button_absen === 'datang') {
            if (($presensiToday && $presensiToday->jam_datang) || ($manualToday && $manualToday->jam_datang)) {
                return back()->with('error', 'Anda sudah melakukan presensi masuk hari ini.');
            }

            $batasMasuk   = Carbon::today()->setTimeFromTimeString($jadwal['jam_masuk_batas']);
            $statusDatang = $now->greaterThan($batasMasuk) ? 'Terlambat' : 'Tepat Waktu';

            if ($presensiToday) {
                $presensiToday->update([
                    'jam_datang'    => $nowStr,
                    'status_datang' => $statusDatang,
                    'latitude'      => $lat,
                    'longitude'     => $lng,
                ]);
            } else {
                Presensi::create([
                    'user_id'       => auth()->id(),
                    'jam_datang'    => $nowStr,
                    'status_datang' => $statusDatang,
                    'latitude'      => $lat,
                    'longitude'     => $lng,
                ]);
            }

            return back()->with('success', 'Presensi masuk berhasil dicatat! Status: ' . $statusDatang);
        }

        // Pulang
        if ((!$presensiToday || !$presensiToday->jam_datang) && (!$manualToday || !$manualToday->jam_datang)) {
            return back()->with('error', 'Anda belum melakukan presensi masuk hari ini.');
        }
        
        // Guard: wajib buat logbook terlebih dahulu sebelum pulang
        $logbookToday = \App\Models\Logbook::where('user_id', $userId)
            ->whereDate('tanggal_pengerjaan', today())
            ->exists();

        if (!$logbookToday) {
            return back()->with('error', 'Akses ditolak! Anda harus membuat logbook baru atau melanjutkan logbook kegiatan untuk hari ini terlebih dahulu sebelum dapat melakukan presensi pulang.');
        }

        if (($presensiToday && $presensiToday->jam_pulang) || ($manualToday && $manualToday->jam_pulang)) {
            return back()->with('error', 'Anda sudah melakukan presensi pulang hari ini.');
        }

        $batasPulang   = Carbon::today()->setTimeFromTimeString($jadwal['jam_pulang_batas']);
        $statusPulang  = $now->greaterThanOrEqualTo($batasPulang) ? 'Tepat Waktu' : 'Pulang Cepat';

        if (!$presensiToday) {
            $presensiToday = Presensi::create(['user_id' => $userId, 'jam_datang' => null]);
        }

        $presensiToday->update([
            'jam_pulang'    => $nowStr,
            'status_pulang' => $statusPulang,
            'latitude'      => $lat,
            'longitude'     => $lng,
        ]);

        return back()->with('success', 'Presensi pulang berhasil dicatat! Status: ' . $statusPulang);
    }

    /**
     * BUG5 FIX: Presensi WebRTC — simpan ke presensi_manuals dan presensi
     */
    public function storeWebRTC(Request $request)
    {
        $request->validate([
            'button_absen' => 'required|in:datang,pulang',
            'latitude'     => 'nullable|numeric',
            'longitude'    => 'nullable|numeric',
            'foto_bukti'   => 'required|string', // base64
        ]);

        $userId = auth()->id();
        $today  = Carbon::today();

        // Guard: tidak bisa presensi di hari libur
        if ($today->isWeekend()) {
            return back()->with('error', 'Presensi tidak dapat dilakukan di hari Sabtu atau Minggu.');
        }



        // Simpan foto (base64 → file di storage)
        $foto = $request->foto_bukti;
        $fotoPath = null;
        if (str_contains($foto, 'base64,')) {
            $imageData = base64_decode(substr($foto, strpos($foto, ',') + 1));
            $filename  = 'presensi_faces/' . $userId . '_' . time() . '.jpg';
            \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $imageData);
            $fotoPath = $filename;
        }

        $now     = Carbon::now();
        $nowStr  = $now->format('Y-m-d H:i:s');
        $userId  = auth()->id();
        $lat     = $request->latitude;
        $lng     = $request->longitude;

        // Ambil jadwal aktif hari ini
        $jadwal = JadwalPresensi::getForDate($now);

        $manual = PresensiManual::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->first();

        $presensiToday = Presensi::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->first();

        if ($request->button_absen === 'datang') {
            if (($manual && $manual->jam_datang) || ($presensiToday && $presensiToday->jam_datang)) {
                return back()->with('error', 'Presensi masuk sudah dicatat hari ini.');
            }

            $batasMasuk = Carbon::today()->setTimeFromTimeString($jadwal['jam_masuk_batas']);
            $status     = $now->greaterThan($batasMasuk) ? 'Terlambat' : 'Tepat Waktu';

            if ($manual) {
                $manual->update(['jam_datang' => $nowStr, 'lat_datang' => $lat, 'long_datang' => $lng, 'bukti_datang' => $fotoPath]);
            } else {
                PresensiManual::create([
                    'user_id'     => $userId,
                    'jam_datang'  => $nowStr,
                    'lat_datang'  => $lat,
                    'long_datang' => $lng,
                    'bukti_datang'=> $fotoPath,
                ]);
            }

            // Sync ke tabel presensis
            $presensiToday = Presensi::where('user_id', $userId)->whereDate('created_at', today())->first();
            if (!$presensiToday) {
                Presensi::create(['user_id' => $userId, 'jam_datang' => $nowStr, 'status_datang' => $status]);
            } elseif (!$presensiToday->jam_datang) {
                $presensiToday->update(['jam_datang' => $nowStr, 'status_datang' => $status]);
            }

            return back()->with('success', 'Presensi masuk (WebRTC) berhasil dicatat! Status: ' . $status);
        }

        // Pulang
        if ((!$manual || !$manual->jam_datang) && (!$presensiToday || !$presensiToday->jam_datang)) {
            return back()->with('error', 'Anda belum melakukan presensi masuk hari ini.');
        }

        // Guard: wajib buat logbook terlebih dahulu sebelum pulang
        $logbookToday = \App\Models\Logbook::where('user_id', $userId)
            ->whereDate('tanggal_pengerjaan', $today)
            ->exists();

        if (!$logbookToday) {
            return back()->with('error', 'Akses ditolak! Anda harus membuat logbook baru atau melanjutkan logbook kegiatan untuk hari ini terlebih dahulu sebelum dapat melakukan presensi pulang.');
        }

        if (($manual && $manual->jam_pulang) || ($presensiToday && $presensiToday->jam_pulang)) {
            return back()->with('error', 'Anda sudah melakukan presensi pulang hari ini.');
        }

        $batasPulang  = Carbon::today()->setTimeFromTimeString($jadwal['jam_pulang_batas']);
        $statusPulang = $now->greaterThanOrEqualTo($batasPulang) ? 'Tepat Waktu' : 'Pulang Cepat';

        if (!$manual) {
            $manual = PresensiManual::create(['user_id' => $userId, 'jam_datang' => null]);
        }

        $manual->update(['jam_pulang' => $nowStr, 'lat_pulang' => $lat, 'long_pulang' => $lng, 'bukti_pulang' => $fotoPath]);

        $presensiToday = Presensi::where('user_id', $userId)->whereDate('created_at', today())->first();
        if ($presensiToday && !$presensiToday->jam_pulang) {
            $presensiToday->update(['jam_pulang' => $nowStr, 'status_pulang' => $statusPulang]);
        }

        return back()->with('success', 'Presensi pulang (WebRTC) berhasil dicatat! Status: ' . $statusPulang);
    }
}
