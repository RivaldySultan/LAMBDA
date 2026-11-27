<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ModulController;
use App\Http\Controllers\LaporanController;

// Autentikasi Publik
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [ModulController::class, 'laporan'])->name('laporan.index');
    Route::get('/cetak', [ModulController::class, 'cetak'])->name('cetak.index');
    Route::get('/info-bps', [ModulController::class, 'info'])->name('info.index');

    // Rute pegawai: laporan pribadi, profil, dan cetak mandiri.
    Route::middleware('role:pegawai')->group(function () {
        Route::get('/portal-pegawai', [LaporanController::class, 'portalPegawai'])->name('pegawai.portal');
        Route::post('/portal-pegawai/laporan', [LaporanController::class, 'store'])->name('pegawai.laporan.store');
        Route::post('/portal-pegawai/profil', [LaporanController::class, 'updateProfil'])->name('pegawai.profil.update');
        Route::get('/portal-pegawai/cetak', [LaporanController::class, 'cetakMandiri'])->name('pegawai.cetak');
    });

    // Modul khusus admin.
    Route::middleware('role:admin')->group(function () {
        Route::get('/kelola-pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::post('/kelola-pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::put('/kelola-pengguna/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::delete('/kelola-pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
        Route::get('/kelola-teknis', [ModulController::class, 'teknis'])->name('teknis.index');
        Route::post('/kelola-teknis', [ModulController::class, 'storeBidang'])->name('teknis.store');
        Route::get('/kelola-survei', [ModulController::class, 'survei'])->name('survei.index');
        Route::post('/kelola-survei', [ModulController::class, 'storeSurvei'])->name('survei.store');
        Route::put('/kelola-survei/{id}', [ModulController::class, 'updateSurvei'])->name('survei.update');
        Route::delete('/kelola-survei/{id}', [ModulController::class, 'destroySurvei'])->name('survei.destroy');
        Route::post('/laporan/{id}/verifikasi', [LaporanController::class, 'verifikasi'])->name('laporan.verifikasi');
    });
});