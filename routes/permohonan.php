<?php

use App\Http\Controllers\Permohonan\Admin\PermohonanAdminController;
use App\Http\Controllers\Permohonan\PermohonanBibitController;
use App\Http\Controllers\Permohonan\PermohonanController;
use App\Http\Controllers\Permohonan\PermohonanHijauanController;
use App\Http\Middleware\PastikanPeran;
use Illuminate\Support\Facades\Route;



Route::middleware(['auth', PastikanPeran::class.':pelanggan'])->group(function () {

    Route::prefix('permohonan/bibit')->name('permohonan.bibit.')->group(function () {
        Route::get('/syarat', [PermohonanBibitController::class, 'syarat'])->name('syarat');
        Route::post('/syarat', [PermohonanBibitController::class, 'setujuiSyarat'])->name('syarat.simpan');
        Route::get('/data-diri', [PermohonanBibitController::class, 'dataDiri'])->name('data-diri');
        Route::post('/data-diri', [PermohonanBibitController::class, 'simpanDataDiri'])->name('data-diri.simpan');
        Route::get('/kelengkapan', [PermohonanBibitController::class, 'kelengkapan'])->name('kelengkapan');
        Route::post('/kelengkapan', [PermohonanBibitController::class, 'simpanKelengkapan'])->name('kelengkapan.simpan');
        Route::get('/pengajuan', [PermohonanBibitController::class, 'pengajuan'])->name('pengajuan');
        Route::post('/', [PermohonanBibitController::class, 'store'])->name('store');
    });


    Route::prefix('permohonan/hijauan')->name('permohonan.hijauan.')->group(function () {
        Route::get('/syarat', [PermohonanHijauanController::class, 'syarat'])->name('syarat');
        Route::post('/syarat', [PermohonanHijauanController::class, 'setujuiSyarat'])->name('syarat.simpan');
        Route::get('/data-diri', [PermohonanHijauanController::class, 'dataDiri'])->name('data-diri');
        Route::post('/data-diri', [PermohonanHijauanController::class, 'simpanDataDiri'])->name('data-diri.simpan');
        Route::get('/kelengkapan', [PermohonanHijauanController::class, 'kelengkapan'])->name('kelengkapan');
        Route::post('/kelengkapan', [PermohonanHijauanController::class, 'simpanKelengkapan'])->name('kelengkapan.simpan');
        Route::get('/pengajuan', [PermohonanHijauanController::class, 'pengajuan'])->name('pengajuan');
        Route::post('/', [PermohonanHijauanController::class, 'store'])->name('store');
    });

    Route::controller(PermohonanController::class)->prefix('permohonan/{permohonan}')->name('permohonan.')->whereNumber('permohonan')->group(function () {
        Route::get('/terkirim', 'terkirim')->name('terkirim');
        Route::get('/ubah', 'edit')->name('edit');
        Route::put('', 'update')->name('update');
        Route::get('/unduh/{dokumen}', 'unduh')->name('unduh');
        Route::post('/kontrak', 'setujuiKontrak')->name('kontrak');
        Route::post('/bayar', 'bayar')->name('bayar');
        Route::post('/serah-terima', 'konfirmasiSerahTerima')->name('serah-terima');
        Route::post('/batal', 'batal')->name('batal');
        Route::post('/ajukan-ulang', 'ajukanUlang')->name('ajukan-ulang');
        Route::get('', 'show')->name('show');
    });
});

Route::prefix('admin/permohonan')->name('admin.permohonan.')
    ->middleware(['auth', PastikanPeran::class.':admin,petugas'])
    ->controller(PermohonanAdminController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/berkas/{berkas}', 'berkas')->name('berkas');
        Route::get('/{permohonan}', 'show')->name('show');
        Route::delete('/{permohonan}', 'destroy')->name('destroy');
        Route::post('/{permohonan}/surat-balasan', 'suratBalasan')->name('surat-balasan');
        Route::post('/{permohonan}/koordinasi', 'koordinasi')->name('koordinasi');
        Route::post('/{permohonan}/kontrak', 'kontrak')->name('kontrak');
        Route::post('/{permohonan}/serah-terima', 'serahTerima')->name('serah-terima');
    });