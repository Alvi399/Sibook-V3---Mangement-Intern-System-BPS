<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'pembina3578'],
            [
                'name' => 'Pembina Magang',
                'email' => 'pembina3578@gmail.com',
                'no_whatsapp' => '081234566543',
                'asal_universitas' => '-',
                'jenis_kelamin' => 'Laki-laki',
                'status' => 'Aktif',
                'role' => 'pembina',
                'password' => bcrypt('pembinaMagang3578'),
            ]
        );
    }
}
