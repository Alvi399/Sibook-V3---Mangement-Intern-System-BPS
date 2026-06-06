<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $canAccessTestimoni = false;
        
        if ($user = $request->user()) {
            if ($user->tanggal_keluar && $user->total_hari_kerja > 0) {
                $endDate = \Carbon\Carbon::parse($user->tanggal_keluar);
                $diffDays = now()->diffInDays($endDate, false); 
                
                $presensiCount = \App\Models\Presensi::where('user_id', $user->id)
                    ->whereNotNull('jam_datang')
                    ->whereRaw('DAYOFWEEK(created_at) NOT IN (1, 7)')
                    ->count();

                $izinCount = \App\Models\Perizinan::where('user_id', $user->id)->count();
                $attendanceRate = (($presensiCount + $izinCount) / $user->total_hari_kerja) * 100;
                
                if ($diffDays <= 7 && $attendanceRate >= 80) {
                    $canAccessTestimoni = true;
                }
            }
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
                'canAccessTestimoni' => $canAccessTestimoni,
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
        ];
    }
}
