<?php

use App\Http\Controllers\Pesanan\Admin\EkspedisiController;
use App\Http\Controllers\Pesanan\Admin\PesananAdminController;
use App\Http\Controllers\Pesanan\Admin\TransaksiController;
use App\Http\Controllers\Pesanan\CheckoutController;
use App\Http\Controllers\Pesanan\KeranjangController;
use App\Http\Controllers\Pesanan\PembayaranController;
use App\Http\Controllers\Pesanan\PesananController;
use App\Http\Middleware\PastikanPeran;
use Illuminate\Support\Facades\Route;

// Modul 3 - Pesanan (Anggota 3)

Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');   // 04
    Route::post('/keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::patch('/keranjang/{item}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{item}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');      // 05
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');         // 15
    Route::get('/pesanan/{pesanan}/dibuat', [PesananController::class, 'dibuat'])->name('pesanan.dibuat');   // 06
    Route::get('/pesanan/{pesanan}/pembayaran', [PembayaranController::class, 'show'])->name('pembayaran.show'); // 07
    Route::post('/pesanan/{pesanan}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::post('/pesanan/{pesanan}/konfirmasi', [PesananController::class, 'konfirmasi'])->name('pesanan.konfirmasi'); // 08-pickup/dikirim
    Route::post('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');     // 08-batal
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');    // 08
});

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', PastikanPeran::class.':admin,petugas'])
    ->group(function () {
        Route::get('/pesanan', [PesananAdminController::class, 'index'])->name('pesanan.index');   // 22
        Route::get('/pesanan/{pesanan}', [PesananAdminController::class, 'show'])->name('pesanan.show'); // 23
        Route::post('/pesanan/{pesanan}/setujui', [PesananAdminController::class, 'setujui'])->name('pesanan.setujui');
        Route::post('/pesanan/{pesanan}/tolak', [PesananAdminController::class, 'tolak'])->name('pesanan.tolak');
        Route::post('/pesanan/{pesanan}/pengiriman', [PesananAdminController::class, 'pengiriman'])->name('pesanan.pengiriman');

        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');  // 26
        Route::get('/transaksi/{pembayaran}/bukti', [TransaksiController::class, 'bukti'])->name('transaksi.bukti');
        Route::post('/transaksi/{pembayaran}/verifikasi', [TransaksiController::class, 'verifikasi'])->name('transaksi.verifikasi');
        Route::post('/transaksi/{pembayaran}/tolak', [TransaksiController::class, 'tolak'])->name('transaksi.tolak');

        Route::get('/ekspedisi', [EkspedisiController::class, 'index'])->name('ekspedisi.index'); // 36
        Route::post('/ekspedisi', [EkspedisiController::class, 'store'])->name('ekspedisi.store');
        Route::put('/ekspedisi/{ekspedisi}', [EkspedisiController::class, 'update'])->name('ekspedisi.update');
        Route::delete('/ekspedisi/{ekspedisi}', [EkspedisiController::class, 'destroy'])->name('ekspedisi.destroy');
    });