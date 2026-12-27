<?php

use App\Http\Controllers\Api\PermohonanApiController;
use App\Http\Middleware\AutentikasiApi;
use Illuminate\Support\Facades\Route;

// Anggota 4: wajib login, pelanggan hanya melihat miliknya
Route::middleware(AutentikasiApi::class.':admin,petugas,pelanggan')->group(function () {
    Route::get('/permohonan', [PermohonanApiController::class, 'index']);
    Route::get('/permohonan/{id}', [PermohonanApiController::class, 'show'])->whereNumber('id');
});