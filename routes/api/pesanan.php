<?php

use App\Http\Controllers\Api\PesananApiController;
use App\Http\Middleware\AutentikasiApi;
use Illuminate\Support\Facades\Route;

// Anggota 3: wajib login, pelanggan hanya melihat miliknya
Route::middleware(AutentikasiApi::class.':admin,petugas,pelanggan')->group(function () {
    Route::get('/pesanan', [PesananApiController::class, 'index']);
    Route::get('/pesanan/{id}', [PesananApiController::class, 'show'])->whereNumber('id');
});