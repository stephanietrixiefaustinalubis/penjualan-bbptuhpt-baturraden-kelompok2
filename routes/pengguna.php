<?php

use App\Http\Controllers\Pengguna\Admin\AuthAdminController;
use App\Http\Controllers\Pengguna\Admin\ChatAdminController;
use App\Http\Controllers\Pengguna\Admin\PelangganController;
use App\Http\Controllers\Pengguna\Admin\RingkasanController;
use App\Http\Controllers\Pengguna\AuthController;
use App\Http\Controllers\Pengguna\BantuanController;
use App\Http\Controllers\Pengguna\BerandaController;
use App\Http\Controllers\Pengguna\ChatController;
use App\Http\Controllers\Pengguna\ProfilController;
use App\Http\Middleware\PastikanPeran;
use Illuminate\Support\Facades\Route;

// Modul 1 - Pengguna (Anggota 1). Peta halaman: docs/DESAIN.md

Route::get('/', [BerandaController::class, 'index'])->name('beranda');            // 01-beranda, 01-beranda-tamu
Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan');     // 10-bantuan

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'form'])->name('masuk');          // 00-masuk
    Route::post('/masuk', [AuthController::class, 'masuk']);
    Route::post('/daftar', [AuthController::class, 'daftar'])->name('daftar');
});

// Laravel mengarahkan tamu ke route bernama "login".
Route::get('/login', fn () => redirect()->route('masuk'))->name('login');

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');      // 00-keluar-konfirmasi
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');  // 16-profil
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');      // 09-chat-admin
    Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/masuk', [AuthAdminController::class, 'form'])->name('masuk');      // 20-admin-login
    Route::post('/masuk', [AuthAdminController::class, 'masuk'])->name('masuk.proses');
    Route::post('/daftar', [AuthAdminController::class, 'daftar'])->name('daftar');

    Route::middleware(['auth', PastikanPeran::class.':admin,petugas'])->group(function () {
        Route::post('/keluar', [AuthAdminController::class, 'keluar'])->name('keluar');
        Route::get('/', [RingkasanController::class, 'index'])->name('ringkasan');  // 21-admin-ringkasan

        Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');          // 31
        Route::get('/pelanggan/{pengguna}', [PelangganController::class, 'show'])->name('pelanggan.show'); // 32
        Route::patch('/pelanggan/{pengguna}', [PelangganController::class, 'update'])->name('pelanggan.update');
        Route::delete('/pelanggan/{pengguna}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

        Route::get('/chat', [ChatAdminController::class, 'index'])->name('chat.index');                    // 33
        Route::get('/chat/{percakapan}', [ChatAdminController::class, 'show'])->name('chat.show');
        Route::post('/chat/{percakapan}', [ChatAdminController::class, 'store'])->name('chat.store');
    });
});
