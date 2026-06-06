<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Presensi;
use App\Models\Logbook;
use App\Models\Perizinan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    /**
     * Seed dummy data for local development & dashboard simulation.
     *
     * Creates: 1 admin, 2 pegawai, 10 mahasiswa magang,
     * spreads presensi/logbook/perizinan over 3+ months so every
     * filter period (bulan ini, 1-3 bulan, semua) shows real data.
     */
    public function run(): void
    {
        $this->command->info('🚀 Seeding dummy data for dashboard simulation...');

        // ── 1. Admin ──────────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['username' => 'adminbps3578'],
            [
                'name'             => 'Admin BPS',
                'email'            => 'adminbps3578@gmail.com',
                'no_whatsapp'      => '081234567890',
                'asal_universitas' => '-',
                'jenis_kelamin'    => 'Laki-laki',
                'status'           => 'Aktif',
                'role'             => 'admin',
                'is_approved'      => true,
                'password'         => bcrypt('paSSword3578'),
            ]
        );

        // ── 2. Pegawai (for logbook FK) ───────────────────────────
        $pembina = DB::table('pegawais')->insertGetId([
            'nama'        => 'Pak Bambang Suryadi',
            'team_divisi' => 'Statistik Produksi',
            'jabatan'     => 'Pembina Magang',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        $petugas = DB::table('pegawais')->insertGetId([
            'nama'        => 'Ibu Sari Dewi',
            'team_divisi' => 'Statistik Distribusi',
            'jabatan'     => 'Petugas Lapangan',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // ── 3. Mahasiswa Magang ───────────────────────────────────
        $mahasiswaData = [
            [
                'name' => 'Andi Pratama',      'username' => 'andiprtm',
                'email' => 'andi.pratama@unpad.ac.id', 'no_whatsapp' => '081200000001',
                'asal_universitas' => 'Universitas Padjadjaran', 'tim_divisi' => 'Statistik Produksi',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_masuk' => Carbon::now()->subMonths(3)->toDateString(),
                'tanggal_keluar' => Carbon::now()->addDays(20)->toDateString(),
                'status' => 'Aktif',
            ],
            [
                'name' => 'Siti Nurhaliza',    'username' => 'sitinurh',
                'email' => 'siti.nurhaliza@ugm.ac.id', 'no_whatsapp' => '081200000002',
                'asal_universitas' => 'Universitas Gadjah Mada', 'tim_divisi' => 'Statistik Distribusi',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_masuk' => Carbon::now()->subMonths(2)->subDays(10)->toDateString(),
                'tanggal_keluar' => Carbon::now()->addDays(35)->toDateString(),
                'status' => 'Aktif',
            ],
            [
                'name' => 'Budi Setiawan',     'username' => 'budistw',
                'email' => 'budi.setiawan@its.ac.id', 'no_whatsapp' => '081200000003',
                'asal_universitas' => 'Institut Teknologi Sepuluh Nopember', 'tim_divisi' => 'IPDS',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_masuk' => Carbon::now()->subMonths(3)->subDays(5)->toDateString(),
                'tanggal_keluar' => Carbon::now()->addDays(5)->toDateString(),  // hampir selesai
                'status' => 'Aktif',
            ],
            [
                'name' => 'Dewi Lestari',      'username' => 'dewilstr',
                'email' => 'dewi.lestari@ui.ac.id', 'no_whatsapp' => '081200000004',
                'asal_universitas' => 'Universitas Indonesia', 'tim_divisi' => 'Statistik Produksi',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_masuk' => Carbon::now()->subMonths(4)->toDateString(),
                'tanggal_keluar' => Carbon::now()->subDays(10)->toDateString(),  // sudah selesai
                'status' => 'Selesai',
            ],
            [
                'name' => 'Reza Firmansyah',   'username' => 'rezafrmn',
                'email' => 'reza.firman@unair.ac.id', 'no_whatsapp' => '081200000005',
                'asal_universitas' => 'Universitas Airlangga', 'tim_divisi' => 'Statistik Distribusi',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_masuk' => Carbon::now()->subMonths(2)->toDateString(),
                'tanggal_keluar' => Carbon::now()->addMonths(1)->toDateString(),
                'status' => 'Aktif',
            ],
            [
                'name' => 'Putri Maharani',    'username' => 'putrimhr',
                'email' => 'putri.maharani@undip.ac.id', 'no_whatsapp' => '081200000006',
                'asal_universitas' => 'Universitas Diponegoro', 'tim_divisi' => 'IPDS',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_masuk' => Carbon::now()->subMonths(1)->subDays(15)->toDateString(),
                'tanggal_keluar' => Carbon::now()->addDays(3)->toDateString(),  // hampir selesai
                'status' => 'Aktif',
            ],
            [
                'name' => 'Fajar Ramadhan',    'username' => 'fajarrmd',
                'email' => 'fajar.ramadhan@itb.ac.id', 'no_whatsapp' => '081200000007',
                'asal_universitas' => 'Institut Teknologi Bandung', 'tim_divisi' => 'Statistik Produksi',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_masuk' => Carbon::now()->subMonths(1)->toDateString(),
                'tanggal_keluar' => Carbon::now()->addMonths(2)->toDateString(),
                'status' => 'Aktif',
            ],
            [
                'name' => 'Nadia Safira',      'username' => 'nadiasf',
                'email' => 'nadia.safira@unpad.ac.id', 'no_whatsapp' => '081200000008',
                'asal_universitas' => 'Universitas Padjadjaran', 'tim_divisi' => 'Neraca',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_masuk' => Carbon::now()->subMonths(3)->subDays(20)->toDateString(),
                'tanggal_keluar' => Carbon::now()->subDays(5)->toDateString(), // selesai
                'status' => 'Selesai',
            ],
            [
                'name' => 'Ilham Akbar',       'username' => 'ilhamakb',
                'email' => 'ilham.akbar@ugm.ac.id', 'no_whatsapp' => '081200000009',
                'asal_universitas' => 'Universitas Gadjah Mada', 'tim_divisi' => 'Statistik Distribusi',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_masuk' => Carbon::now()->subMonths(2)->subDays(5)->toDateString(),
                'tanggal_keluar' => Carbon::now()->addDays(40)->toDateString(),
                'status' => 'Aktif',
            ],
            [
                'name' => 'Maya Anggraini',    'username' => 'mayaangg',
                'email' => 'maya.anggraini@ui.ac.id', 'no_whatsapp' => '081200000010',
                'asal_universitas' => 'Universitas Indonesia', 'tim_divisi' => 'Neraca',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_masuk' => Carbon::now()->subDays(20)->toDateString(),
                'tanggal_keluar' => Carbon::now()->addMonths(2)->addDays(10)->toDateString(),
                'status' => 'Aktif',
            ],
        ];

        $createdUsers = [];
        foreach ($mahasiswaData as $data) {
            $user = User::firstOrCreate(
                ['username' => $data['username']],
                array_merge($data, [
                    'role'        => 'magang',
                    'is_approved' => true,
                    'password'    => bcrypt('password123'),
                ])
            );
            $createdUsers[] = $user;
        }

        $this->command->info('  ✅ Created ' . count($createdUsers) . ' mahasiswa magang');

        // ── 4. Presensi Data ──────────────────────────────────────
        $statusDatang = ['ontime', 'ontime', 'ontime', 'telat', 'ontime']; // 80% ontime
        $statusPulang = ['ontime', 'ontime', 'pulang_awal', 'ontime', 'ontime'];
        $presensiCount = 0;

        foreach ($createdUsers as $user) {
            $masuk  = Carbon::parse($user->tanggal_masuk);
            $keluar = Carbon::parse($user->tanggal_keluar);
            $today  = Carbon::now()->endOfDay();
            $endDate = $keluar->lt($today) ? $keluar : $today;

            $currentDate = $masuk->copy();

            while ($currentDate->lte($endDate)) {
                // Skip weekends
                if ($currentDate->isWeekday()) {
                    // ~85% attendance rate (skip some days)
                    if (rand(1, 100) <= 85) {
                        $sdIndex = array_rand($statusDatang);
                        $spIndex = array_rand($statusPulang);

                        $jamDatang = $statusDatang[$sdIndex] === 'ontime'
                            ? sprintf('%02d:%02d:00', rand(7,7), rand(0,30))
                            : sprintf('%02d:%02d:00', rand(8,9), rand(0,59));

                        $jamPulang = $statusPulang[$spIndex] === 'pulang_awal'
                            ? sprintf('%02d:%02d:00', rand(14,15), rand(0,59))
                            : sprintf('%02d:%02d:00', rand(16,17), rand(0,30));

                        Presensi::create([
                            'user_id'        => $user->id,
                            'jam_datang'     => $jamDatang,
                            'jam_pulang'     => $jamPulang,
                            'status_datang'  => $statusDatang[$sdIndex],
                            'status_pulang'  => $statusPulang[$spIndex],
                            'created_at'     => $currentDate->copy()->setTime(rand(7,8), rand(0,59)),
                            'updated_at'     => $currentDate->copy()->setTime(rand(16,17), rand(0,59)),
                        ]);
                        $presensiCount++;
                    }
                }
                $currentDate->addDay();
            }
        }

        $this->command->info("  ✅ Created {$presensiCount} presensi records");

        // ── 5. Logbook Data ───────────────────────────────────────
        $jenisKegiatan = [
            'Humas',
            'Distribusi',
            'IPDS',
            'Nerwilis',
            'Sosial',
            'Produksi',
        ];
        $deskripsi = [
            'Melakukan pengolahan data survei triwulanan',
            'Menginput data hasil pencacahan ke dalam sistem',
            'Verifikasi data di lapangan bersama petugas',
            'Membuat laporan mingguan untuk pembimbing',
            'Menghadiri rapat koordinasi tim statistik',
            'Menganalisis data menggunakan SPSS dan Excel',
            'Entry dokumen administrasi ke sistem online',
            'Melakukan survei lapangan di wilayah sampel',
        ];
        $logbookCount = 0;

        foreach ($createdUsers as $user) {
            $masuk  = Carbon::parse($user->tanggal_masuk);
            $keluar = Carbon::parse($user->tanggal_keluar);
            $today  = Carbon::now()->endOfDay();
            $endDate = $keluar->lt($today) ? $keluar : $today;

            $currentDate = $masuk->copy();

            while ($currentDate->lte($endDate)) {
                if ($currentDate->isWeekday()) {
                    // ~75% logbook fill rate
                    if (rand(1, 100) <= 75) {
                        $kegiatanIdx = array_rand($jenisKegiatan);
                        $jamMulai = sprintf('%02d:%02d:00', rand(8,10), rand(0,59));
                        $jamSelesai = sprintf('%02d:%02d:00', rand(14,16), rand(0,59));

                        // 70% selesai, 30% belum
                        $status = rand(1,10) <= 7 ? 'Selesai' : 'Belum Selesai';

                        Logbook::create([
                            'user_id'             => $user->id,
                            'pembina_id'          => $pembina,
                            'petugas_id'          => $petugas,
                            'jenis_kegiatan'      => $jenisKegiatan[$kegiatanIdx],
                            'tanggal_pengerjaan'  => $currentDate->toDateString(),
                            'jam_mulai'           => $jamMulai,
                            'tanggal_selesai'     => $status === 'Selesai' ? $currentDate->toDateString() : null,
                            'jam_selesai'         => $status === 'Selesai' ? $jamSelesai : null,
                            'deskripsi_kegiatan'  => $deskripsi[$kegiatanIdx],
                            'link_bukti_dukung'   => 'https://drive.google.com/dummy-bukti-' . $user->id . '-' . $currentDate->format('Ymd'),
                            'status'              => $status,
                            'created_at'          => $currentDate->copy()->setTime(rand(8,10), rand(0,59)),
                            'updated_at'          => $currentDate->copy()->setTime(rand(15,17), rand(0,59)),
                        ]);
                        $logbookCount++;
                    }
                }
                $currentDate->addDay();
            }
        }

        $this->command->info("  ✅ Created {$logbookCount} logbook records");

        // ── 6. Perizinan Data ─────────────────────────────────────
        $keteranganIzin = [
            'Sakit demam dan flu',
            'Urusan keluarga mendesak',
            'Jadwal kuliah bentrok',
            'Sakit perut',
            'Mengurus administrasi kampus',
            'Acara wisuda keluarga',
            'Kontrol ke dokter',
            'Izin tidak masuk karena banjir',
        ];
        $perizinanCount = 0;

        foreach ($createdUsers as $user) {
            // 2-6 izin per mahasiswa, spread across their internship period
            $jumlahIzin = rand(2, 6);
            $masuk  = Carbon::parse($user->tanggal_masuk);
            $keluar = Carbon::parse($user->tanggal_keluar);
            $today  = Carbon::now()->endOfDay();
            $endDate = $keluar->lt($today) ? $keluar : $today;
            $totalDays = $masuk->diffInDays($endDate);

            if ($totalDays < 1) continue;

            for ($i = 0; $i < $jumlahIzin; $i++) {
                $randomDay = $masuk->copy()->addDays(rand(0, $totalDays));
                // Make sure it's a weekday
                while ($randomDay->isWeekend()) {
                    $randomDay->addDay();
                }
                if ($randomDay->gt($endDate)) continue;

                $ketIdx = array_rand($keteranganIzin);

                Perizinan::create([
                    'user_id'         => $user->id,
                    'tanggal_izin'    => $randomDay->toDateString(),
                    'keterangan_izin' => $keteranganIzin[$ketIdx],
                    'bukti'           => 'dummy/surat_izin_' . $user->id . '_' . ($i+1) . '.pdf',
                    'created_at'      => $randomDay->copy()->setTime(rand(6,8), rand(0,59)),
                    'updated_at'      => $randomDay->copy()->setTime(rand(6,8), rand(0,59)),
                ]);
                $perizinanCount++;
            }
        }

        $this->command->info("  ✅ Created {$perizinanCount} perizinan records");
        $this->command->info('');
        $this->command->info('🎉 Dummy data seeding complete!');
        $this->command->info('   Admin login: adminbps3578 / paSSword3578');
        $this->command->info('   ' . count($createdUsers) . ' mahasiswa with username/password123');
    }
}
