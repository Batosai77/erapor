<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\SantriController;
use Illuminate\Support\Facades\Route;

// Pengunjung awal otomatis diarahkan ke halaman login
Route::redirect('/', '/login');

// Kelompok rute untuk pengunjung yang belum login (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

// Kelompok rute yang wajib login terlebih dahulu (Auth)
Route::middleware('auth')->group(function () {
    // 1. DASHBOARD UTAMA
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 2. MANAGEMENT/CRUD DATA SANTRI
    Route::get('/santri', [SantriController::class, 'index']);
    Route::get('/santri/create', [SantriController::class, 'create']);
    Route::post('/santri', [SantriController::class, 'store']);
    Route::get('/santri/{id}/edit', [SantriController::class, 'edit']);
    Route::put('/santri/{id}', [SantriController::class, 'update']);
    Route::delete('/santri/{id}', [SantriController::class, 'destroy']);

    // 3. MONITORING AKADEMIK HARIAN (IQRA & HAFALAN)
    Route::get('/monitoring', [AcademicController::class, 'index'])->name('monitoring.index');
    Route::get('/monitoring/create', [AcademicController::class, 'create'])->name('monitoring.create');
    Route::post('/monitoring', [AcademicController::class, 'store'])->name('monitoring.store');
    Route::delete('/monitoring/hafalan/{id}', [AcademicController::class, 'destroyHafalan']);
    Route::delete('/monitoring/iqra/{id}', [AcademicController::class, 'destroyIqra']);

    // 4. MODUL CETAK RAPOR SANTRI (E-RAPOR)
    Route::get('/rapor', [RaporController::class, 'index'])->name('rapor.index');
    Route::get('/rapor/{id}/cetak', [RaporController::class, 'cetak'])->name('rapor.cetak');

    // 5. MODUL DATA GURU (KHUSUS ADMIN)
    Route::get('/guru', [GuruController::class, 'index']);
    Route::get('/guru/create', [GuruController::class, 'create']);
    Route::post('/guru', [GuruController::class, 'store']);
    Route::get('/guru/{id}/edit', [GuruController::class, 'edit']);
    Route::put('/guru/{id}', [GuruController::class, 'update']);
    Route::delete('/guru/{id}', [GuruController::class, 'destroy']);

    // 6. MODUL DATA ABSENSI
    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [AbsensiController::class, 'index'])->name('index');
        Route::get('/create', [AbsensiController::class, 'create'])->name('create');
        Route::post('/', [AbsensiController::class, 'store'])->name('store');
        Route::get('/{absensi}/edit', [AbsensiController::class, 'edit'])->name('edit');
        Route::put('/{absensi}', [AbsensiController::class, 'update'])->name('update');
        Route::delete('/{absensi}', [AbsensiController::class, 'destroy'])->name('destroy');
    });
    Route::post('/santri/import', [SantriController::class, 'import'])
        ->name('santri.import');
});
