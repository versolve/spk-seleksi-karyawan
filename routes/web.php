<?php

use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KandidatController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PerhitunganController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    // HRD dan pimpinan
    Route::get('/perhitungan', [PerhitunganController::class, 'index'])->name('perhitungan.index');
    Route::get('/analisis', [AnalisisController::class, 'index'])->name('analisis.index');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/{lowongan}/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    Route::put('/laporan/hasil/{hasil}', [LaporanController::class, 'keputusan'])->name('laporan.keputusan');

    // Khusus HRD
    Route::middleware('role:hrd')->group(function () {
        Route::resource('lowongan', LowonganController::class)->except('show')->parameters(['lowongan' => 'lowongan']);
        Route::resource('kriteria', KriteriaController::class)->except('show')->parameters(['kriteria' => 'kriteria']);
        Route::resource('kandidat', KandidatController::class)->except('show')->parameters(['kandidat' => 'kandidat']);
        Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
        Route::put('/penilaian/{lowongan}', [PenilaianController::class, 'update'])->name('penilaian.update');
        Route::post('/perhitungan/{lowongan}', [PerhitunganController::class, 'simpan'])->name('perhitungan.simpan');
        Route::post('/analisis/terapkan', [AnalisisController::class, 'terapkan'])->name('analisis.terapkan');
    });
});
