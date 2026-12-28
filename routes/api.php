<?php

use Illuminate\Support\Facades\Route;

/*
| throttle:60,1 = maksimal 60 permintaan per menit per pengguna/alamat IP.
*/
Route::middleware('throttle:60,1')->group(function () {
    foreach (['pengguna', 'produk', 'pesanan', 'permohonan'] as $bagian) {
        if (file_exists($berkas = __DIR__."/api/{$bagian}.php")) {
            require $berkas;
        }
    }
});