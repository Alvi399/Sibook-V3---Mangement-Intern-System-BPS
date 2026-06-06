<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardUserController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\PresensiManualController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\PerizinanController;
use App\Http\Controllers\PermohonanMagangController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\LandingController;
use Inertia\Inertia;

// Public Routes
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [LoginController::class, 'indexRegister'])->name('register');
    Route::post('/register', [LoginController::class, 'register'])->name('register.post');
});

Route::get('/permohonan-magang', [PermohonanMagangController::class, 'index'])->name('permohonan.index');
Route::post('/permohonan-magang', [PermohonanMagangController::class, 'store'])->name('permohonan.store');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', [DashboardUserController::class, 'home'])->name('dashboard');
    Route::get('/home', function () { return redirect('/dashboard'); }); // backward compatibility
    
    Route::get('/profile', [DashboardUserController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [DashboardUserController::class, 'updateProfile'])->name('profile.update');
    
    Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');
    Route::post('/presensi', [PresensiController::class, 'storePresensi'])->name('presensi.store');
    Route::post('/presensi-webrtc', [PresensiController::class, 'storeWebRTC'])->name('presensi.webrtc');
    Route::post('/presensi-manual', [PresensiManualController::class, 'presensiManual'])->name('presensi-manual.store');
    
    Route::get('/logbook', [LogbookController::class, 'index'])->name('logbook.index');
    Route::post('/buat-logbook', [LogbookController::class, 'buatLogbook'])->name('logbook.store');
    Route::put('/edit-logbook/{id}', [LogbookController::class, 'editLogbook'])->name('logbook.update');
    Route::post('/hapus-logbook/{id}', [LogbookController::class, 'hapus'])->name('logbook.destroy');
    Route::post('/selesai-logbook/{id}', [LogbookController::class, 'selesai'])->name('logbook.selesai');
    
    Route::get('/perizinan', [PerizinanController::class, 'index'])->name('perizinan.index');
    Route::post('/form-perizinan', [PerizinanController::class, 'formPerizinan'])->name('perizinan.store');

    Route::get('/testimoni', [TestimoniController::class, 'index'])->name('testimoni.index');
    Route::post('/testimoni', [TestimoniController::class, 'store'])->name('testimoni.store');

    // Admin Reports
    Route::get('/admin/laporan-mahasiswa/{id}', [\App\Http\Controllers\LaporanMahasiswaController::class, 'show'])->name('laporan.mahasiswa');
});
