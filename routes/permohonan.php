<?php

use App\Http\Controllers\Permohonan\Admin\PermohonanAdminController;
use App\Http\Controllers\Permohonan\PermohonanBibitController;
use App\Http\Controllers\Permohonan\PermohonanController;
use App\Http\Controllers\Permohonan\PermohonanHijauanController;
use App\Http\Middleware\PastikanPeran;
use Illuminate\Support\Facades\Route;

// Modul 4 - Permohonan (Anggota 4)

Route::middleware('auth')->group(function () {
    // Alur bibit - TERPISAH dari alur satunya, jangan disatukan.
    Route::prefix('permohonan/bibit')->name('permohonan.bibit.')->group(function () {
        Route::get('/syarat', [PermohonanBibitController::class, 'syarat'])->name('syarat');
        Route::get('/data-diri', [PermohonanBibitController::class, 'dataDiri'])->name('data-diri');
        Route::get('/kelengkapan', [PermohonanBibitController::class, 'kelengkapan'])->name('kelengkapan');
        Route::get('/pengajuan', [PermohonanBibitController::class, 'pengajuan'])->name('pengajuan');
        Route::post('/', [PermohonanBibitController::class, 'store'])->name('store');
    });

    // Alur hijauan - TERPISAH dari alur satunya, jangan disatukan.
    Route::prefix('permohonan/hijauan')->name('permohonan.hijauan.')->group(function () {
        Route::get('/syarat', [PermohonanHijauanController::class, 'syarat'])->name('syarat');
        Route::get('/data-diri', [PermohonanHijauanController::class, 'dataDiri'])->name('data-diri');
        Route::get('/kelengkapan', [PermohonanHijauanController::class, 'kelengkapan'])->name('kelengkapan');
        Route::get('/pengajuan', [PermohonanHijauanController::class, 'pengajuan'])->name('pengajuan');
        Route::post('/', [PermohonanHijauanController::class, 'store'])->name('store');
    });

    Route::get('/permohonan/{permohonan}/terkirim', [PermohonanController::class, 'terkirim'])->name('permohonan.terkirim'); // 13
    Route::post('/permohonan/{permohonan}/kontrak', [PermohonanController::class, 'setujuiKontrak'])->name('permohonan.kontrak');
    Route::post('/permohonan/{permohonan}/serah-terima', [PermohonanController::class, 'konfirmasiSerahTerima'])->name('permohonan.serah-terima');
    Route::post('/permohonan/{permohonan}/batal', [PermohonanController::class, 'batal'])->name('permohonan.batal');
    Route::get('/permohonan/{permohonan}', [PermohonanController::class, 'show'])->name('permohonan.show');  // 14
});

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', PastikanPeran::class.':admin,petugas'])
    ->group(function () {
        Route::get('/permohonan', [PermohonanAdminController::class, 'index'])->name('permohonan.index');    // 24
        Route::get('/permohonan/{permohonan}', [PermohonanAdminController::class, 'show'])->name('permohonan.show'); // 25
        Route::post('/permohonan/{permohonan}/surat-balasan', [PermohonanAdminController::class, 'suratBalasan'])->name('permohonan.surat-balasan');
        Route::post('/permohonan/{permohonan}/koordinasi', [PermohonanAdminController::class, 'koordinasi'])->name('permohonan.koordinasi');
        Route::post('/permohonan/{permohonan}/kontrak', [PermohonanAdminController::class, 'kontrak'])->name('permohonan.kontrak');
        Route::post('/permohonan/{permohonan}/serah-terima', [PermohonanAdminController::class, 'serahTerima'])->name('permohonan.serah-terima');
    });
