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

//  Pengguna 

Route::get('/', [BerandaController::class, 'index'])->name('beranda');            // beranda, beranda-tamu
Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan');     // bantuan

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'form'])->name('masuk');          // masuk
    Route::post('/masuk', [AuthController::class, 'masuk']);
    Route::post('/daftar', [AuthController::class, 'daftar'])->name('daftar');
});

// Laravel mengarahkan tamu ke route bernama "login".
Route::get('/login', fn () => redirect()->route('masuk'))->name('login');

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');      // keluar-konfirmasi
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');  // profil
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');      // chat-admin
    Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/masuk', [AuthAdminController::class, 'form'])->name('masuk');      // admin-login
    Route::post('/masuk', [AuthAdminController::class, 'masuk'])->name('masuk.proses');
    Route::post('/daftar', [AuthAdminController::class, 'daftar'])->name('daftar');

    Route::middleware(['auth', PastikanPeran::class.':admin,petugas'])->group(function () {
        Route::post('/keluar', [AuthAdminController::class, 'keluar'])->name('keluar');
        Route::get('/', [RingkasanController::class, 'index'])->name('ringkasan');  // admin-ringkasan

        Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');          
        Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
        Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
        Route::get('/pelanggan/{pengguna}/ubah', [PelangganController::class, 'edit'])->name('pelanggan.edit');
        Route::put('/pelanggan/{pengguna}', [PelangganController::class, 'perbarui'])->name('pelanggan.perbarui');
        Route::get('/pelanggan/{pengguna}', [PelangganController::class, 'show'])->name('pelanggan.show'); // 32
        Route::patch('/pelanggan/{pengguna}', [PelangganController::class, 'update'])->name('pelanggan.update');
        Route::delete('/pelanggan/{pengguna}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

        Route::get('/chat', [ChatAdminController::class, 'index'])->name('chat.index');                    
        Route::get('/chat/{percakapan}', [ChatAdminController::class, 'show'])->name('chat.show');
        Route::post('/chat/{percakapan}', [ChatAdminController::class, 'store'])->name('chat.store');
    });
});