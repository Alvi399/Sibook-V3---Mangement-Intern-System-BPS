<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class LoginController extends Controller
{
    public function index()
    {
        // BUG1: If already authenticated, redirect to dashboard
        if (auth()->check()) {
            return redirect('/dashboard');
        }
        return \Inertia\Inertia::render('Auth/Login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user and check approval
        $user = User::where('username', $credentials['username'])->first();

        if ($user && $user->is_approved == false) {
            return back()->with('error', 'Akun Anda belum disetujui oleh admin. Harap tunggu konfirmasi.');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = auth()->user();
            // Allow both magang and admin
            return redirect()->intended('/dashboard')
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->with('error', 'Username atau password salah, silakan coba lagi!')->withInput($request->only('username'));
    }

    public function indexRegister()
    {
        // BUG1: If already authenticated, redirect to dashboard
        if (auth()->check()) {
            return redirect('/dashboard');
        }
        return \Inertia\Inertia::render('Auth/Register');
    }

    public function register(Request $request)
    {
        $validasi = $request->validate([
            'name'            => 'required|max:255',
            'email'           => 'required|email:dns|unique:users',
            'username'        => 'required|min:3|max:255|unique:users',
            'no_whatsapp'     => 'required',
            'asal_universitas'=> 'required',
            'tanggal_lahir'   => 'required',
            'jenis_kelamin'   => 'required',
            'tanggal_masuk'   => 'required',
            'tanggal_keluar'  => 'required',
            'password'        => 'required|min:5|confirmed',
        ]);

        $validasi['role']        = 'magang';
        $validasi['status']      = 'Aktif';
        $validasi['is_approved'] = false;
        $validasi['password']    = Hash::make($validasi['password']);

        // Calculate working days
        try {
            $response = Http::timeout(5)->get('https://api-harilibur.vercel.app/api');
            $libur = collect($response->json())
                ->filter(fn($item) => $item['is_national_holiday'] || ($item['is_joint_leave'] ?? false))
                ->pluck('date')->toArray();
        } catch (\Exception $e) {
            $libur = [];
        }

        $tanggalMulai = Carbon::parse($validasi['tanggal_masuk']);
        $tanggalAkhir = Carbon::parse($validasi['tanggal_keluar']);
        $periode      = CarbonPeriod::create($tanggalMulai, $tanggalAkhir);
        $hariKerja    = 0;

        foreach ($periode as $tanggal) {
            $hari  = $tanggal->format('Y-m-d');
            $hariKe = $tanggal->dayOfWeekIso;
            if ($hariKe < 6 && !in_array($hari, $libur)) {
                $hariKerja++;
            }
        }
        $validasi['total_hari_kerja'] = $hariKerja;

        User::create($validasi);

        // BUG2 FIX: Redirect to login with success, NOT dashboard
        return redirect('/login')->with('success', 'Registrasi berhasil! Akun Anda sedang menunggu persetujuan admin. Silakan login setelah disetujui.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        // BUG1: Fully invalidate session + regenerate CSRF token
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda berhasil keluar dari sistem.');
    }
}
