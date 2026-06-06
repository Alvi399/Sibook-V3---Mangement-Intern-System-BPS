<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class JadwalPresensi extends Model
{
    protected $fillable = ['tanggal_mulai', 'tanggal_selesai', 'jam_masuk_batas', 'jam_pulang_batas', 'keterangan'];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    /**
     * Ambil jadwal aktif untuk tanggal tertentu.
     * Jika tidak ada, kembalikan default (07:30 masuk, 16:00 pulang).
     */
    public static function getForDate(Carbon $date): array
    {
        $jadwal = self::whereDate('tanggal_mulai', '<=', $date)
            ->whereDate('tanggal_selesai', '>=', $date)
            ->orderByDesc('tanggal_mulai')
            ->first();

        return [
            'jam_masuk_batas'  => $jadwal?->jam_masuk_batas  ?? '07:30:00',
            'jam_pulang_batas' => $jadwal?->jam_pulang_batas ?? '16:00:00',
        ];
    }
}
