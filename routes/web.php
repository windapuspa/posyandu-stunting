<?php

use App\Http\Controllers\SkriningStuntingController;
use App\Http\Controllers\PemeriksaanBalitaController;
use App\Http\Controllers\PemeriksaanIbuHamilController;
use App\Http\Controllers\SesiPertemuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IbuController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PeninjauanController;
use App\Http\Controllers\KonsultasiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RiwayatPemeriksaanController;
use App\Http\Controllers\MonitoringBalitaController;
use App\Http\Controllers\GrafikLaporanController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/users', [AdminController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [AdminController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [AdminController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user}/edit', [AdminController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [AdminController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [AdminController::class, 'destroy'])
            ->name('users.destroy');
    });

// Dashboard Kader
Route::middleware(['auth', 'role:kader'])
    ->prefix('kader')
    ->name('kader.')
    ->group(function () {
        Route::view('/dashboard', 'kader.dashboard')->name('dashboard');
    });

// Dashboard Bidan
Route::middleware(['auth', 'role:bidan'])
    ->prefix('bidan')
    ->name('bidan.')
    ->group(function () {
        Route::view('/dashboard', 'bidan.dashboard')->name('dashboard');
    });

// Dashboard Ibu
Route::middleware(['auth', 'role:ibu'])
    ->prefix('ibu')
    ->name('ibu.')
    ->group(function () {
        Route::view('/dashboard', 'ibu.dashboard')->name('dashboard');
    });

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Data Ibu
Route::resource('ibu', IbuController::class);

// Data Balita
Route::resource('balita', BalitaController::class);
});
// Peninjauan dan konsultasi (khusus bidan)
Route::middleware(['auth', 'role:bidan'])->group(function () {
    Route::get('/peninjauan', [PeninjauanController::class, 'index'])
        ->name('peninjauan.index');

    Route::resource('konsultasi', KonsultasiController::class)
    ->except('show');

    Route::get('/peninjauan/{jenis}/{id}', [PeninjauanController::class, 'create'])
    ->whereIn('jenis', ['ibu', 'balita'])->name('peninjauan.create');

    Route::post('/peninjauan/{jenis}/{id}', [PeninjauanController::class, 'store'])
    ->whereIn('jenis', ['ibu', 'balita'])->name('peninjauan.store');

    Route::get('/riwayat-pemeriksaan', [RiwayatPemeriksaanController::class, 'index'])
    ->name('riwayat-pemeriksaan.index');

    Route::get('/monitoring-balita', [MonitoringBalitaController::class, 'index'])
    ->name('monitoring-balita.index');

    Route::get('/grafik-laporan', [GrafikLaporanController::class, 'index'])
    ->name('grafik-laporan.index');
});

// Fitur Sesi Pertemuan
Route::middleware(['auth', 'role:kader,bidan'])->group(function () {
    Route::resource('sesi-pertemuan', SesiPertemuanController::class)
        ->except(['show']);
});

Route::middleware(['auth', 'role:kader,bidan'])->group(function () {
    Route::resource(
        'pemeriksaan-ibu-hamil',
        PemeriksaanIbuHamilController::class
    )->only(['index', 'create', 'store']);
});
Route::middleware(['auth', 'role:kader,bidan'])->group(function () {
    Route::resource(
        'pemeriksaan-balita',
        PemeriksaanBalitaController::class
    )->only(['index', 'create', 'store']);
});
Route::middleware(['auth', 'role:kader,bidan'])->group(function () {
    Route::get('/hasil-skrining-stunting',
        [SkriningStuntingController::class, 'index']
    )->name('skrining-stunting.index');
});
require __DIR__.'/auth.php';
