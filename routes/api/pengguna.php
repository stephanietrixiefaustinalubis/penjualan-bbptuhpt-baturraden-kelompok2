<?php

use App\Http\Controllers\Api\PelangganApiController;
use App\Http\Middleware\AutentikasiApi;
use Illuminate\Support\Facades\Route;

// Data pribadi, khusus admin dan petugas
Route::middleware(AutentikasiApi::class.':admin,petugas')->group(function () {
    Route::get('/pelanggan', [PelangganApiController::class, 'index']);
    Route::get('/pelanggan/{id}', [PelangganApiController::class, 'show'])->whereNumber('id');
});