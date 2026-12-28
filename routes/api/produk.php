<?php

use App\Http\Controllers\Api\ProdukApiController;
use Illuminate\Support\Facades\Route;

// Modul 2. Katalog boleh dibaca tanpa login, sama seperti website.
Route::get('/produk', [ProdukApiController::class, 'index']);
Route::get('/produk/{id}', [ProdukApiController::class, 'show'])->whereNumber('id');
Route::get('/kategori', [ProdukApiController::class, 'kategori']);