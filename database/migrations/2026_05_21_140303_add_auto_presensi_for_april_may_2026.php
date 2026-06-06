<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $userIds = [123, 143, 134];
        $startDate = Carbon::parse('2026-01-01');
        // Get the current date (May 2026)
        $endDate = Carbon::parse('2026-05-21');

        foreach ($userIds as $userId) {
            $currentDate = $startDate->copy();

            while ($currentDate->lte($endDate)) {
                // Skip weekends (Saturday and Sunday)
                if ($currentDate->isWeekend()) {
                    $currentDate->addDay();
                    continue;
                }

                $dateStr = $currentDate->toDateString();

                // 1. Check existing GPS presensi
                $presensiGps = DB::table('presensis')
                    ->where('user_id', $userId)
                    ->whereDate('created_at', $dateStr)
                    ->first();

                // 2. Check existing manual presensi (WebRTC)
                $presensiManual = DB::table('presensi_manuals')
                    ->where('user_id', $userId)
                    ->whereDate('created_at', $dateStr)
                    ->first();

                $hasDatang = ($presensiGps && $presensiGps->jam_datang) || ($presensiManual && $presensiManual->jam_datang);
                $hasPulang = ($presensiGps && $presensiGps->jam_pulang) || ($presensiManual && $presensiManual->jam_pulang);

                if (!$hasDatang) {
                    // No check-in, insert a complete new attendance record in presensis table
                    DB::table('presensis')->insert([
                        'user_id' => $userId,
                        'jam_datang' => '07:00:00',
                        'jam_pulang' => '16:00:00',
                        'status_datang' => 'Tepat Waktu',
                        'status_pulang' => 'Tepat Waktu',
                        'latitude' => -7.3283651,
                        'longitude' => 112.7238679,
                        'created_at' => $dateStr . ' 07:00:00',
                        'updated_at' => $dateStr . ' 16:00:00',
                    ]);
                } else {
                    // Has check-in, but missing check-out
                    if (!$hasPulang) {
                        if ($presensiGps) {
                            DB::table('presensis')
                                ->where('id', $presensiGps->id)
                                ->update([
                                    'jam_pulang' => '16:00:00',
                                    'status_pulang' => 'Tepat Waktu',
                                    'updated_at' => $dateStr . ' 16:00:00',
                                ]);
                        }
                        if ($presensiManual) {
                            DB::table('presensi_manuals')
                                ->where('id', $presensiManual->id)
                                ->update([
                                    'jam_pulang' => '16:00:00',
                                    'updated_at' => $dateStr . ' 16:00:00',
                                ]);

                            // Sync back to presensis if GPS record exists but is missing jam_pulang
                            if ($presensiGps && !$presensiGps->jam_pulang) {
                                DB::table('presensis')
                                    ->where('id', $presensiGps->id)
                                    ->update([
                                        'jam_pulang' => '16:00:00',
                                        'status_pulang' => 'Tepat Waktu',
                                        'updated_at' => $dateStr . ' 16:00:00',
                                    ]);
                            }
                        }
                    }
                }

                $currentDate->addDay();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $userIds = [123, 143, 134];
        
        // Clean up only the records inserted automatically (with exactly 07:00:00 as entry time)
        DB::table('presensis')
            ->whereIn('user_id', $userIds)
            ->whereBetween('created_at', ['2026-04-01 00:00:00', '2026-05-21 23:59:59'])
            ->where('jam_datang', '07:00:00')
            ->delete();

        // For records where we only updated jam_pulang to 16:00:00, revert them to null
        DB::table('presensis')
            ->whereIn('user_id', $userIds)
            ->whereBetween('created_at', ['2026-04-01 00:00:00', '2026-05-21 23:59:59'])
            ->where('jam_pulang', '16:00:00')
            ->update([
                'jam_pulang' => null,
                'status_pulang' => null,
            ]);

        DB::table('presensi_manuals')
            ->whereIn('user_id', $userIds)
            ->whereBetween('created_at', ['2026-04-01 00:00:00', '2026-05-21 23:59:59'])
            ->where('jam_pulang', '16:00:00')
            ->update([
                'jam_pulang' => null,
            ]);
    }
};
