<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\Presensi;
use App\Models\PresensiManual;
use App\Models\Perizinan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $query = Logbook::with('subtasks')
            ->where('user_id', auth()->id())
            ->whereNull('parent_logbook_id')
            ->orderBy('tanggal_pengerjaan', 'desc');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->start_date)->format('Y-m-d');
            $end   = Carbon::parse($request->end_date)->format('Y-m-d');
            $query->whereBetween('tanggal_pengerjaan', [$start, $end]);
        }

        $logbooks = $query->get();

        return Inertia::render('Logbook', compact('logbooks'));
    }

    public function buatLogbook(Request $request)
    {
        $today = Carbon::today()->format('Y-m-d');
        
        $targetDate = $request->tanggal_pengerjaan ?? $today;
        // ── Guard Global: Wajib Presensi Datang (GPS atau WebRTC) sebelum buat/lanjutkan Logbook
        $userId = auth()->id();

        // Cek presensi GPS (tabel presensis) — harus ada jam_datang
        $hasPresensiGPS = Presensi::where('user_id', $userId)
            ->whereDate('created_at', $targetDate)
            ->whereNotNull('jam_datang')
            ->exists();

        // Cek presensi WebRTC/Manual (tabel presensi_manuals) — harus ada jam_datang
        $hasPresensiManual = PresensiManual::where('user_id', $userId)
            ->whereDate('created_at', $targetDate)
            ->whereNotNull('jam_datang')
            ->exists();

        if (! $hasPresensiGPS && ! $hasPresensiManual) {
            // Gunakan withErrors() agar Inertia.js mengenalinya sebagai validasi (422)
            // bukan redirect sukses — sehingga modal tidak tertutup dan error tampil
            return redirect()->back()->withErrors([
                'tanggal_pengerjaan' => 'Akses ditolak! Anda harus melakukan presensi masuk (GPS atau WebRTC) terlebih dahulu pada tanggal ' . $targetDate . ' sebelum dapat membuat atau melanjutkan logbook.',
            ]);
        }

        // ── Mode: LANJUTKAN ────────────────────────────────────────────────────
        if ($request->parent_logbook_id) {

            $data = $request->validate([
                'parent_logbook_id'  => 'required|exists:logbooks,id',
                'tanggal_pengerjaan' => 'required|date',
                'is_selesai'         => 'boolean',
            ]);

            $parent = Logbook::with('subtasks')->findOrFail($data['parent_logbook_id']);

            // Guard: parent must belong to the authenticated user
            if ($parent->user_id !== auth()->id()) {
                return redirect()->back()->withErrors(['tanggal_pengerjaan' => 'Logbook induk tidak ditemukan.']);
            }

            // Guard: cannot continue a logbook that is already finished
            if ($parent->is_selesai) {
                return redirect()->back()->withErrors([
                    'tanggal_pengerjaan' => 'Logbook induk sudah berstatus Selesai dan tidak dapat dilanjutkan.',
                ]);
            }

            $newDate = $data['tanggal_pengerjaan'];

            // Guard: cannot be today or in the future (strict past-only)
            // Allow today only — no future dates
            if ($newDate > $today) {
                return redirect()->back()->withErrors([
                    'tanggal_pengerjaan' => 'Tanggal lanjutan tidak boleh melebihi hari ini.',
                ]);
            }

            // Guard: must be strictly after parent date
            if ($newDate <= $parent->tanggal_pengerjaan) {
                return redirect()->back()->withErrors([
                    'tanggal_pengerjaan' => 'Tanggal lanjutan harus lebih besar dari tanggal logbook induk (' . $parent->tanggal_pengerjaan . ').',
                ]);
            }

            // Guard: no duplicate date in the same task tree (parent + all siblings)
            $duplicateExists = Logbook::where('user_id', auth()->id())
                ->where(function ($q) use ($parent) {
                    $q->where('id', $parent->id)
                      ->orWhere('parent_logbook_id', $parent->id);
                })
                ->where('tanggal_pengerjaan', $newDate)
                ->exists();

            if ($duplicateExists) {
                return redirect()->back()->withErrors([
                    'tanggal_pengerjaan' => 'Sudah ada logbook lanjutan pada tanggal ini. Pilih tanggal yang berbeda.',
                ]);
            }

            // Guard: chronological order — new date must be after every existing sibling
            $latestSiblingDate = $parent->subtasks->max('tanggal_pengerjaan') ?? $parent->tanggal_pengerjaan;
            if ($newDate <= $latestSiblingDate) {
                return redirect()->back()->withErrors([
                    'tanggal_pengerjaan' => 'Tanggal lanjutan harus lebih besar dari semua lanjutan sebelumnya (terakhir: ' . $latestSiblingDate . ').',
                ]);
            }

            // Inherit fields from parent
            $data['jenis_kegiatan']     = $parent->jenis_kegiatan;
            $data['gsbpm']              = $parent->gsbpm;
            $data['deskripsi_kegiatan'] = null; // continuation has its own optional desc

        // ── Mode: BUAT BARU ───────────────────────────────────────────────────
        } else {
            // Guard: no future dates
            if ($targetDate > $today) {
                return redirect()->back()->withErrors([
                    'tanggal_pengerjaan' => 'Tanggal logbook tidak boleh melebihi hari ini.',
                ]);
            }

            $data = $request->validate([
                'jenis_kegiatan'     => 'required|in:Distribusi,ZI,PSS,POTIK,Produksi,Sosial,TU,Neraca,Humas,IPDS,Umum,UKK',
                'gsbpm'              => 'nullable|string',
                'tanggal_pengerjaan' => 'required|date|before_or_equal:today',
                'jam_mulai'          => 'required',
                'deskripsi_kegiatan' => 'required',
                'link_bukti_dukung'  => 'nullable|url',
                'is_selesai'         => 'boolean',
                'jam_selesai'        => 'nullable|date_format:H:i',
            ]);

            // Guard: duplicate must match tim + tanggal + deskripsi (not just tim + tanggal)
            $duplicate = Logbook::where('user_id', auth()->id())
                ->whereNull('parent_logbook_id')
                ->where('jenis_kegiatan', $data['jenis_kegiatan'])
                ->where('tanggal_pengerjaan', $data['tanggal_pengerjaan'])
                ->where('deskripsi_kegiatan', $data['deskripsi_kegiatan'])
                ->exists();

            if ($duplicate) {
                return redirect()->back()->withErrors([
                    'deskripsi_kegiatan' => 'Logbook dengan tim, tanggal, dan keterangan yang sama sudah ada. Ubah keterangan untuk membedakannya.',
                ]);
            }
        }

        // ── Shared: set status & timestamps ─────────────────────────────────
        $data['user_id'] = auth()->id();
        $isSelesai = ! empty($data['is_selesai']) && $data['is_selesai'];
        $data['status']          = $isSelesai ? 'Selesai' : 'Belum Selesai';
        $data['tanggal_selesai'] = $isSelesai ? now()->format('Y-m-d') : null;
        // Use jam_selesai from form if provided, otherwise auto-set server time
        $data['jam_selesai']     = $isSelesai
            ? (! empty($data['jam_selesai']) ? $data['jam_selesai'] . ':00' : now()->format('H:i:s'))
            : null;

        $logbook = Logbook::create($data);

        // If continuation is marked selesai, propagate to parent
        if ($isSelesai && ! empty($data['parent_logbook_id'])) {
            Logbook::where('id', $data['parent_logbook_id'])->update([
                'is_selesai'      => true,
                'status'          => 'Selesai',
                'tanggal_selesai' => now()->format('Y-m-d'),
                'jam_selesai'     => now()->format('H:i:s'),
            ]);
        }

        return redirect()->back()->with('success', 'Logbook berhasil disimpan.');
    }

    public function editLogbook(Request $request, $id)
    {
        $logbook = Logbook::where('user_id', auth()->id())->findOrFail($id);

        $data = $request->validate([
            'jenis_kegiatan'     => 'required|in:Distribusi,ZI,PSS,POTIK,Produksi,Sosial,TU,Neraca,Humas,IPDS,Umum,UKK',
            'tanggal_pengerjaan' => 'required|date|before_or_equal:today',
            'jam_mulai'          => 'required',
            'deskripsi_kegiatan' => 'required',
            'link_bukti_dukung'  => 'nullable|url',
            'is_selesai'         => 'boolean',
            'gsbpm'              => 'nullable|string',
            'jam_selesai'        => 'nullable|date_format:H:i',
        ]);

        // Guard: Check attendance even for editing (if date changed)
        $userId = auth()->id();
        $targetDate = $data['tanggal_pengerjaan'];

        $hasPresensiGPS = Presensi::where('user_id', $userId)
            ->whereDate('created_at', $targetDate)
            ->whereNotNull('jam_datang')
            ->exists();

        $hasPresensiManual = PresensiManual::where('user_id', $userId)
            ->whereDate('created_at', $targetDate)
            ->whereNotNull('jam_datang')
            ->exists();

        if (! $hasPresensiGPS && ! $hasPresensiManual) {
            return redirect()->back()->withErrors([
                'tanggal_pengerjaan' => 'Akses ditolak! Anda harus memiliki catatan presensi masuk pada tanggal ' . $targetDate . ' untuk dapat menyimpan logbook ini.',
            ]);
        }

        $isSelesai = isset($data['is_selesai']) && $data['is_selesai'];
        $data['status']          = $isSelesai ? 'Selesai' : 'Belum Selesai';
        $data['tanggal_selesai'] = $isSelesai ? now()->format('Y-m-d') : null;
        $data['jam_selesai']     = $isSelesai
            ? (! empty($data['jam_selesai']) ? $data['jam_selesai'] . ':00' : now()->format('H:i:s'))
            : null;
        if (! $isSelesai) $data['is_selesai'] = false;

        $logbook->update($data);

        // If a child is marked selesai, propagate to its parent
        if ($isSelesai && $logbook->parent_logbook_id) {
            Logbook::where('id', $logbook->parent_logbook_id)->update([
                'is_selesai'      => true,
                'status'          => 'Selesai',
                'tanggal_selesai' => now()->format('Y-m-d'),
                'jam_selesai'     => now()->format('H:i:s'),
            ]);
        }

        return redirect()->back()->with('success', 'Logbook berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $logbook = Logbook::withCount('subtasks')->where('user_id', auth()->id())->findOrFail($id);

        // Guard: cannot delete a parent that still has active (unfinished) subtasks
        if ($logbook->subtasks_count > 0) {
            $hasActive = Logbook::where('parent_logbook_id', $logbook->id)
                ->where('is_selesai', false)
                ->exists();

            if ($hasActive) {
                return redirect()->back()->with('error', 'Logbook tidak dapat dihapus karena masih memiliki lanjutan yang aktif.');
            }
        }

        $logbook->delete();

        return redirect()->back()->with('success', 'Logbook berhasil dihapus.');
    }

    public function selesai($id)
    {
        // Disabled: cannot toggle completion directly from history list.
        // Users must use the Edit, Lanjutkan, or Buat Baru form to mark logbook as selesai.
        return redirect()->back()->with('error', 'Status selesai hanya dapat diubah melalui form Edit, Lanjutkan, atau Buat Baru.');
    }
}
