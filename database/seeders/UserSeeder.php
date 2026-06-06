<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'adminbps3578@gmail.com'],
            [
                'username' => 'adminbps3578',
                'name' => 'Admin BPS',
                'no_whatsapp' => '081234567890',
                'asal_universitas' => '-',
                'jenis_kelamin' => 'Laki-laki',
                'status' => 'Aktif',
                'role' => 'admin',
                'is_approved' => true,
                'password' => Hash::make('paSSword3578'),
            ]
        );

        // Peserta Magang user
        User::updateOrCreate(
            ['email' => 'magang@sibook.id'],
            [
                'username' => 'pesertamagang',
                'name' => 'Peserta Magang',
                'no_whatsapp' => '089876543210',
                'asal_universitas' => 'Universitas Indonesia',
                'jenis_kelamin' => 'Laki-laki',
                'status' => 'Aktif',
                'role' => 'user', // Magang role
                'is_approved' => true,
                'tanggal_masuk' => Carbon::now()->subMonths(1),
                'tanggal_keluar' => Carbon::now()->addMonths(2),
                'total_hari_kerja' => 60,
                'password' => Hash::make('magang123'),
            ]
        );
    }
}
