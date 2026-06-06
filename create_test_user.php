<?php
use App\Models\User;
use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Carbon\CarbonPeriod;

$endDate = Carbon::today()->addDays(3);
$startDate = Carbon::today()->subDays(60);

$user = User::query()->where('username', 'testertest_99')->first();
if ($user) {
  Presensi::where('user_id', $user->id)->delete();
  $user->delete();
}

$user = User::create([
    'name' => 'Tester Testimoni',
    'username' => 'testertest_99',
    'email' => 'testertest_99@example.com',
    'no_whatsapp' => '081234567899',
    'asal_universitas' => 'Universitas Test',
    'tim_divisi' => 'IPDS',
    'tanggal_lahir' => '2000-01-01',
    'jenis_kelamin' => 'Laki-laki',
    'tanggal_masuk' => $startDate->format('Y-m-d'),
    'tanggal_keluar' => $endDate->format('Y-m-d'),
    'total_hari_kerja' => 20,
    'status' => 'Aktif',
    'role' => 'magang',
    'password' => Hash::make('password'),
    'is_approved' => true
]);

$periodeToToday = CarbonPeriod::create($startDate, Carbon::today());
$count = 0;
foreach ($periodeToToday as $tanggal) {
    if ($tanggal->dayOfWeekIso < 6 && $count < 20) {
        $dateStr = $tanggal->format('Y-m-d');
        Presensi::create([
            'user_id' => $user->id,
            'jam_datang' => '07:30:00',
            'jam_pulang' => '16:00:00',
            'status_datang' => 'Tepat Waktu',
            'status_pulang' => 'Tepat Waktu',
            'created_at' => $dateStr . ' 07:30:00',
            'updated_at' => $dateStr . ' 16:00:00',
        ]);
        $count++;
    }
}
echo "User created successfully: testertestimoni / password\n";
