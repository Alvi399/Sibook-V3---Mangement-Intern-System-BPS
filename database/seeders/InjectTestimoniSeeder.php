<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InjectTestimoniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Mulai meng-inject data testimoni untuk mahasiswa magang yang sudah selesai...');

        // Cari user yang magangnya sudah selesai (tanggal kelur <= hari ini atau status Selesai)
        $oldUsers = DB::table('users')
            ->where('role', 'magang')
            ->where(function($query) {
                $query->whereDate('tanggal_keluar', '<=', now()->toDateString())
                      ->orWhere('status', 'Selesai');
            })
            ->get();

        $this->command->info('Ditemukan ' . $oldUsers->count() . ' mahasiswa magang lama.');

        $glowingReviews = [
            "Magang di BPS Kota Surabaya adalah pengalaman yang sangat luar biasa! Pembina magangnya super ramah, tidak pelit ilmu, dan saya banyak belajar hal teknis yang berguna di dunia kerja nyata. Sangat direkomendasikan!",
            "Terima kasih BPS! Lingkungan kerjanya sangat supportif dan asik. Sistem pembelajarannya terstruktur dan tugasnya relate dengan jurusan kuliah saya. Mantap BPS Kota Surabaya!",
            "Pengalaman magang terbaik! Pembina magang selalu sabar membimbing kami dari nol. Program SiBook ini juga ngebantu banget buat track progres kerjaan harian. 5 bintang buat BPS!",
            "Sangat bersyukur bisa dapat kesempatan magang di BPS Surabaya. Staffnya baik-baik, seru, dan selalu memberikan feedback yang membangun. Saya merasa benar-benar menjadi bagian dari tim.",
            "Magang di sini membuka wawasan baru tentang pendataan, statistik, hingga programming-nya! Lingkungan kerjanya profesional tapi nggak kaku. BPS Kota Surabaya juara!",
            "Pilihan terbaik untuk tempat magang! Suasananya hangat, banyak belajar dari staf BPS, dan tugas yang diberikan selalu menantang skill saya jadi lebih baik. Sukses terus BPS Kota Surabaya."
        ];

        $inserted = 0;
        $skipped = 0;

        foreach ($oldUsers as $user) {
            // Cek jika sudah punya testimoni, agar tidak dobel
            $exists = DB::table('testimonials')->where('user_id', $user->id)->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            // Pilih review secara acak
            $randomReview = $glowingReviews[array_rand($glowingReviews)];

            DB::table('testimonials')->insert([
                'user_id' => $user->id,
                'konten' => $randomReview,
                'rating' => 5, // Rating sempurna
                'created_at' => Carbon::parse($user->tanggal_keluar ?? now())->addDays(rand(1, 4)), // Dibuat beberapa hari setelah tanggal keluar
                'updated_at' => Carbon::parse($user->tanggal_keluar ?? now())->addDays(rand(1, 4))
            ]);

            $inserted++;
        }

        $this->command->info("Selesai! Berhasil meng-inject $inserted testimoni bintang 5. (Skipped: $skipped karena sudah ada)");
    }
}
