<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EkskulController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\PilihEkskulController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\RombelController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalEkskulController;

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Ekskul routes - Admin & Instruktur
    Route::middleware('role:admin,instruktur')->group(function () {
        Route::resource('ekskul', EkskulController::class);
        Route::resource('absensi', AbsensiController::class);
        Route::resource('nilai', NilaiController::class);
    });

    // Pilih Ekskul routes - accessible by siswa, instruktur, and admin
    Route::middleware('role:siswa,instruktur,admin')->group(function () {
        Route::get('/pilih-ekskul', [PilihEkskulController::class, 'index'])->name('pilih-ekskul.index');
    });

    // Siswa routes - only for siswa
    Route::middleware('role:siswa')->group(function () {
        Route::post('/pilih-ekskul', [PilihEkskulController::class, 'store'])->name('pilih-ekskul.store');
        Route::delete('/pilih-ekskul/{pilihEkskul}', [PilihEkskulController::class, 'destroy'])->name('pilih-ekskul.destroy');
    });

    // Instruktur routes - approve/reject
    Route::middleware('role:instruktur,admin')->group(function () {
        Route::post('/pilih-ekskul/{pilihEkskul}/approve', [PilihEkskulController::class, 'approve'])->name('pilih-ekskul.approve');
        Route::post('/pilih-ekskul/{pilihEkskul}/reject', [PilihEkskulController::class, 'reject'])->name('pilih-ekskul.reject');
    });

    // Admin routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas']);
        Route::resource('jurusan', JurusanController::class);
        Route::resource('rombel', RombelController::class);
        Route::resource('siswa', SiswaController::class);
        Route::resource('jadwal-ekskul', JadwalEkskulController::class);
    });

    // Guru CRUD - Admin & Guru/Walikelas
    Route::middleware('role:admin,guru')->group(function () {
        Route::resource('guru', GuruController::class);
    });

    // Guru/Walikelas routes
    Route::middleware('role:guru,admin')->group(function () {
        Route::get('/rombel', [RombelController::class, 'index'])->name('rombel.index');
        Route::get('/rombel/{rombel}', [RombelController::class, 'show'])->name('rombel.show');
    });

    // View routes (accessible by all authenticated users)
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
});
