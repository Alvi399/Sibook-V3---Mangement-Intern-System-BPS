<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateFromV2 extends Command
{
    protected $signature = 'migrate:from-v2
                            {--dry-run : Simulasi saja, tidak ada data yang diinsert}
                            {--only= : Hanya migrasikan tabel tertentu: users,logbooks,presensis,perizinans}
                            {--skip-users : Skip migrasi users}
                            {--skip-logbooks : Skip migrasi logbooks}
                            {--skip-presensis : Skip migrasi presensis}
                            {--skip-perizinans : Skip migrasi perizinans}';

    protected $description = 'Migrasi data SiBook V2 ke V3 dengan transformasi aman (idempotent)';

    // Range duplikat timezone: ID 3028-3999 adalah copy UTC dari record 1-431
    // Semua ID di luar range ini adalah data asli/unik
    const LOGBOOK_DUP_START = 3028;
    const LOGBOOK_DUP_END   = 3999;

    // Tanggal minimum untuk filter tanggal tidak valid
    const DATE_MIN = '2020-01-01';

    private bool $isDryRun = false;
    private array $stats = [
        'users'      => ['inserted' => 0, 'skipped' => 0, 'failed' => 0],
        'logbooks'   => ['inserted' => 0, 'skipped' => 0, 'filtered' => 0, 'failed' => 0],
        'presensis'  => ['inserted' => 0, 'skipped' => 0, 'failed' => 0],
        'perizinans' => ['inserted' => 0, 'skipped' => 0, 'failed' => 0],
    ];

    public function handle(): int
    {
        $this->isDryRun = $this->option('dry-run');
        $only = $this->option('only') ? explode(',', $this->option('only')) : null;

        $this->displayBanner();

        // Verifikasi koneksi V2 bisa diakses
        if (! $this->verifyV2Connection()) {
            return Command::FAILURE;
        }

        // Urutan migrasi: users harus lebih dulu (FK constraint)
        $this->runStep('users',      $only, fn() => $this->migrateUsers());
        $this->runStep('logbooks',   $only, fn() => $this->migrateLogbooks());
        $this->runStep('presensis',  $only, fn() => $this->migratePresensis());
        $this->runStep('perizinans', $only, fn() => $this->migratePerizinans());

        $this->displaySummary();

        return Command::SUCCESS;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // VERIFIKASI & SETUP
    // ─────────────────────────────────────────────────────────────────────────

    private function verifyV2Connection(): bool
    {
        $this->info('🔌 Memeriksa koneksi database V2...');
        try {
            $count = DB::connection('mysql_v2')->table('users')->count();
            $this->info("   ✅ Terhubung! Ditemukan {$count} users di V2.");
            return true;
        } catch (\Exception $e) {
            $this->error('   ❌ Gagal terhubung ke database V2!');
            $this->error('   ' . $e->getMessage());
            $this->newLine();
            $this->warn('   Pastikan:');
            $this->warn('   1. Database V2 sudah dibuat: CREATE DATABASE sibook_v2');
            $this->warn('   2. SQL dump sudah diimport: mysql -u root sibook_v2 < "u301139053_sibook (2).sql"');
            $this->warn('   3. Variabel DB_V2_* di .env sudah benar');
            return false;
        }
    }

    private function runStep(string $name, ?array $only, callable $fn): void
    {
        $skipOption = 'skip-' . $name;

        if ($only && ! in_array($name, $only)) {
            return;
        }
        if ($this->option($skipOption)) {
            $this->line("⏭️  Skip {$name} (--skip-{$name})");
            return;
        }

        $fn();
    }

    // ─────────────────────────────────────────────────────────────────────────
    // MIGRASI USERS
    // ─────────────────────────────────────────────────────────────────────────

    private function migrateUsers(): void
    {
        $this->newLine();
        $this->info('👤 Migrasi USERS...');

        $v2Users = DB::connection('mysql_v2')->table('users')->get();
        $bar = $this->output->createProgressBar($v2Users->count());
        $bar->start();

        foreach ($v2Users as $v2) {
            try {
                // Skip jika user sudah ada di V3 (idempotent berdasarkan email)
                $exists = DB::table('users')->where('email', $v2->email)->exists();
                if ($exists) {
                    $this->stats['users']['skipped']++;
                    $bar->advance();
                    continue;
                }

                // Validasi field wajib
                if (empty($v2->email) || empty($v2->username)) {
                    $this->stats['users']['failed']++;
                    $bar->advance();
                    continue;
                }

                $data = [
                    'id'                => $v2->id,
                    'name'              => $v2->name ?? 'Unknown',
                    'username'          => $v2->username,
                    'email'             => $v2->email,
                    'no_whatsapp'       => $v2->no_whatsapp ?? '0000000000',
                    'asal_universitas'  => $v2->asal_universitas ?? '-',
                    'tim_divisi'        => $v2->tim_divisi ?? null,
                    'tanggal_lahir'     => $this->safeDate($v2->tanggal_lahir ?? null),
                    'jenis_kelamin'     => in_array($v2->jenis_kelamin, ['Laki-laki', 'Perempuan'])
                                            ? $v2->jenis_kelamin : 'Laki-laki',
                    'tanggal_masuk'     => $this->safeDate($v2->tanggal_masuk ?? null),
                    'tanggal_keluar'    => $this->safeDate($v2->tanggal_keluar ?? null),
                    'total_hari_kerja'  => $v2->total_hari_kerja ?? 0,
                    'status'            => $v2->status ?? 'Aktif',
                    'role'              => in_array($v2->role, ['magang', 'admin', 'pembina'])
                                            ? $v2->role : 'magang',
                    'password'          => $v2->password,
                    'email_verified_at' => $v2->email_verified_at ?? null,
                    'created_at'        => $v2->created_at ?? now(),
                    'updated_at'        => $v2->updated_at ?? now(),
                ];

                // Handle duplikat username
                if (DB::table('users')->where('username', $data['username'])->exists()) {
                    $data['username'] = $data['username'] . '_v2';
                }

                // Handle duplikat no_whatsapp
                if (DB::table('users')->where('no_whatsapp', $data['no_whatsapp'])->exists()) {
                    $data['no_whatsapp'] = $data['no_whatsapp'] . rand(10, 99);
                }

                if (! $this->isDryRun) {
                    DB::table('users')->insert($data);
                }

                $this->stats['users']['inserted']++;
            } catch (\Exception $e) {
                $this->stats['users']['failed']++;
                $this->newLine();
                $this->warn("   ⚠️  [USER ID={$v2->id}] " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->displayStepStats('users');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // MIGRASI LOGBOOKS
    // ─────────────────────────────────────────────────────────────────────────

    private function migrateLogbooks(): void
    {
        $this->newLine();
        $this->info('📓 Migrasi LOGBOOKS...');
        $this->line('   Filter: EXCLUDE ID ' . self::LOGBOOK_DUP_START . '-' . self::LOGBOOK_DUP_END . ' (duplikat) | tanggal_pengerjaan >= ' . self::DATE_MIN);

        $v2Logbooks = DB::connection('mysql_v2')
            ->table('logbooks')
            ->where(function ($q) {
                // Exclude hanya range duplikat timezone (ID 3028-3999)
                // Semua logbook di luar range ini adalah data asli
                $q->where('id', '<', self::LOGBOOK_DUP_START)
                  ->orWhere('id', '>', self::LOGBOOK_DUP_END);
            })
            ->whereDate('tanggal_pengerjaan', '>=', self::DATE_MIN)
            ->orderBy('id')
            ->get();

        $this->line("   Total dari V2 (exclude duplikat ID 3028-3999 & filter tanggal): {$v2Logbooks->count()} records");

        // Cache user IDs V3 yang valid untuk validasi FK
        $validUserIds = DB::table('users')->pluck('id')->flip()->toArray();

        $bar = $this->output->createProgressBar($v2Logbooks->count());
        $bar->start();

        foreach ($v2Logbooks as $v2) {
            try {
                // Skip jika logbook sudah ada (idempotent berdasarkan ID)
                if (DB::table('logbooks')->where('id', $v2->id)->exists()) {
                    $this->stats['logbooks']['skipped']++;
                    $bar->advance();
                    continue;
                }

                // Filter: user_id harus ada di V3
                if (! isset($validUserIds[$v2->user_id])) {
                    $this->stats['logbooks']['filtered']++;
                    $bar->advance();
                    continue;
                }

                // Validasi tanggal
                $tanggal = $this->safeDate($v2->tanggal_pengerjaan);
                if (! $tanggal || $tanggal < self::DATE_MIN) {
                    $this->stats['logbooks']['filtered']++;
                    $bar->advance();
                    continue;
                }

                // Kalkulasi is_selesai dari V2 progress/status
                $isSelesai = ($v2->progress >= 100 || $v2->status === 'Selesai');

                $data = [
                    'id'                  => $v2->id,
                    'user_id'             => $v2->user_id,
                    'pembina_id'          => null,   // SKIP: tidak dimigrasikan
                    'petugas_id'          => null,   // SKIP: tidak dimigrasikan
                    'jenis_kegiatan'      => $v2->jenis_kegiatan ?? 'Kegiatan Lainnya',
                    'tanggal_pengerjaan'  => $tanggal,
                    'jam_mulai'           => $v2->jam_mulai ?? null,
                    'tanggal_selesai'     => $this->safeDate($v2->tanggal_selesai ?? null),
                    'jam_selesai'         => $v2->jam_selesai ?? null,
                    'deskripsi_kegiatan'  => $v2->deskripsi_kegiatan ?? null,
                    'status'              => in_array($v2->status, ['Belum Selesai', 'Selesai'])
                                              ? $v2->status : 'Belum Selesai',
                    'is_selesai'          => $isSelesai ? 1 : 0,
                    'link_bukti_dukung'   => $this->emptyToNull($v2->link_bukti_dukung ?? null),
                    'gsbpm'               => null,   // Tidak ada di V2
                    'parent_logbook_id'   => null,   // Semua V2 = induk (standalone)
                    'created_at'          => $v2->created_at ?? now(),
                    'updated_at'          => $v2->updated_at ?? now(),
                ];

                if (! $this->isDryRun) {
                    DB::table('logbooks')->insert($data);
                }

                $this->stats['logbooks']['inserted']++;
            } catch (\Exception $e) {
                $this->stats['logbooks']['failed']++;
                $this->newLine();
                $this->warn("   ⚠️  [LOGBOOK ID={$v2->id}] " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->displayStepStats('logbooks', true);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // MIGRASI PRESENSIS
    // ─────────────────────────────────────────────────────────────────────────

    private function migratePresensis(): void
    {
        $this->newLine();
        $this->info('🕒 Migrasi PRESENSIS...');

        // Cek apakah V2 punya tabel presensis
        try {
            DB::connection('mysql_v2')->table('presensis')->limit(1)->get();
        } catch (\Exception $e) {
            $this->warn('   ⏭️  Tabel presensis tidak ditemukan di V2, skip.');
            return;
        }

        $v2Presensis = DB::connection('mysql_v2')
            ->table('presensis')
            ->orderBy('id')
            ->get();

        $this->line("   Total presensis di V2: {$v2Presensis->count()} records");

        $validUserIds = DB::table('users')->pluck('id')->flip()->toArray();
        $bar = $this->output->createProgressBar($v2Presensis->count());
        $bar->start();

        foreach ($v2Presensis as $v2) {
            try {
                // Skip jika sudah ada (idempotent)
                if (DB::table('presensis')->where('id', $v2->id)->exists()) {
                    $this->stats['presensis']['skipped']++;
                    $bar->advance();
                    continue;
                }

                // Skip jika user tidak ada di V3
                if (! isset($validUserIds[$v2->user_id])) {
                    $this->stats['presensis']['skipped']++;
                    $bar->advance();
                    continue;
                }

                // Mapping kolom V2 → V3 (presensis V3 punya lebih banyak kolom)
                $data = [
                    'id'            => $v2->id,
                    'user_id'       => $v2->user_id,
                    'jam_datang'    => $v2->jam_datang ?? null,
                    'jam_pulang'    => $v2->jam_pulang ?? null,
                    'status_datang' => $v2->status_datang ?? null,
                    'status_pulang' => $v2->status_pulang ?? null,
                    // Kolom baru V3 yang tidak ada di V2:
                    'latitude'      => null,
                    'longitude'     => null,
                    'foto_bukti'    => null,
                    'created_at'    => $v2->created_at ?? now(),
                    'updated_at'    => $v2->updated_at ?? now(),
                ];

                if (! $this->isDryRun) {
                    DB::table('presensis')->insert($data);
                }

                $this->stats['presensis']['inserted']++;
            } catch (\Exception $e) {
                $this->stats['presensis']['failed']++;
                $this->newLine();
                $this->warn("   ⚠️  [PRESENSI ID={$v2->id}] " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->displayStepStats('presensis');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // MIGRASI PERIZINANS
    // ─────────────────────────────────────────────────────────────────────────

    private function migratePerizinans(): void
    {
        $this->newLine();
        $this->info('🎫 Migrasi PERIZINANS...');

        try {
            DB::connection('mysql_v2')->table('perizinans')->limit(1)->get();
        } catch (\Exception $e) {
            $this->warn('   ⏭️  Tabel perizinans tidak ditemukan di V2, skip.');
            return;
        }

        $v2Perizinans = DB::connection('mysql_v2')
            ->table('perizinans')
            ->orderBy('id')
            ->get();

        $this->line("   Total perizinans di V2: {$v2Perizinans->count()} records");

        $validUserIds = DB::table('users')->pluck('id')->flip()->toArray();
        $bar = $this->output->createProgressBar($v2Perizinans->count());
        $bar->start();

        foreach ($v2Perizinans as $v2) {
            try {
                // Skip jika sudah ada (idempotent)
                if (DB::table('perizinans')->where('id', $v2->id)->exists()) {
                    $this->stats['perizinans']['skipped']++;
                    $bar->advance();
                    continue;
                }

                // Skip jika user tidak ada di V3
                if (! isset($validUserIds[$v2->user_id])) {
                    $this->stats['perizinans']['skipped']++;
                    $bar->advance();
                    continue;
                }

                $data = [
                    'id'               => $v2->id,
                    'user_id'          => $v2->user_id,
                    'tanggal_izin'     => $this->safeDate($v2->tanggal_izin ?? null) ?? now()->toDateString(),
                    'keterangan_izin'  => $v2->keterangan_izin ?? '-',
                    'bukti'            => $v2->bukti ?? '-',
                    'created_at'       => $v2->created_at ?? now(),
                    'updated_at'       => $v2->updated_at ?? now(),
                ];

                if (! $this->isDryRun) {
                    DB::table('perizinans')->insert($data);
                }

                $this->stats['perizinans']['inserted']++;
            } catch (\Exception $e) {
                $this->stats['perizinans']['failed']++;
                $this->newLine();
                $this->warn("   ⚠️  [PERIZINANS ID={$v2->id}] " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->displayStepStats('perizinans');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // HELPER METHODS
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Validasi dan sanitasi nilai date — kembalikan null jika tidak valid.
     */
    private function safeDate(?string $value): ?string
    {
        if (empty($value) || $value === '0000-00-00') {
            return null;
        }
        try {
            $date = \Carbon\Carbon::parse($value);
            // Tanggal yang terlalu lama (sebelum 2000) dianggap salah input
            if ($date->year < 2000) {
                return null;
            }
            return $date->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Konversi string kosong ke null.
     */
    private function emptyToNull(?string $value): ?string
    {
        return (empty(trim($value ?? ''))) ? null : $value;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // DISPLAY METHODS
    // ─────────────────────────────────────────────────────────────────────────

    private function displayBanner(): void
    {
        $this->newLine();
        $this->line('┌───────────────────────────────────────────────────┐');
        $this->line('│        SiBook V2 → V3 Data Migration Tool         │');
        $this->line('│              Versi Aman & Idempotent               │');
        $this->line('└───────────────────────────────────────────────────┘');

        if ($this->isDryRun) {
            $this->newLine();
            $this->warn('  🔍 MODE DRY-RUN: Tidak ada data yang diinsert!');
            $this->warn('     Hapus --dry-run untuk eksekusi nyata.');
        }
        $this->newLine();
    }

    private function displayStepStats(string $step, bool $withFiltered = false): void
    {
        $s = $this->stats[$step];
        $this->line("   📊 Hasil {$step}:");
        $this->line("      ✅ Inserted : {$s['inserted']}");
        $this->line("      ⏭️  Skipped  : {$s['skipped']} (sudah ada)");
        if ($withFiltered) {
            $this->line("      🚫 Filtered : {$s['filtered']} (FK invalid / tanggal buruk)");
        }
        $this->line("      ❌ Failed   : {$s['failed']}");
    }

    private function displaySummary(): void
    {
        $this->newLine();
        $this->line('╔═══════════════════════════════════════════════════╗');
        $this->line('║              RINGKASAN MIGRASI SELESAI             ║');
        $this->line('╠═══════════════════════════════════════════════════╣');

        foreach ($this->stats as $table => $s) {
            $total = $s['inserted'] + $s['skipped'] + $s['failed'] + ($s['filtered'] ?? 0);
            if ($total === 0) continue;
            $label = str_pad(strtoupper($table), 10);
            $this->line("║  {$label}  insert={$s['inserted']}  skip={$s['skipped']}  fail={$s['failed']}");
        }

        $this->line('╚═══════════════════════════════════════════════════╝');

        if ($this->isDryRun) {
            $this->newLine();
            $this->warn('  🔍 Ini adalah DRY-RUN. Jalankan tanpa --dry-run untuk eksekusi nyata.');
        } else {
            $this->newLine();
            $this->info('  ✅ Migrasi selesai! Lakukan verifikasi manual di dashboard V3.');
        }
        $this->newLine();
    }
}
