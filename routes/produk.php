<?php

use App\Http\Controllers\Produk\Admin\KategoriController;
use App\Http\Controllers\Produk\Admin\ProdukController;
use App\Http\Controllers\Produk\Admin\StokController;
use App\Http\Controllers\Produk\Admin\VarianHargaController;
use App\Http\Controllers\Produk\KatalogController;
use App\Http\Middleware\PastikanPeran;
use Illuminate\Support\Facades\Route;

// Modul 2 - Produk (Anggota 2)

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');          // 02-katalog
Route::get('/produk/{produk}', [KatalogController::class, 'show'])->name('produk.detail'); // detail-*

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', PastikanPeran::class.':admin,petugas'])
    ->group(function () {
        Route::resource('produk', ProdukController::class)->except('show');  // 27, 28
        // hapus satu foto milik satu produk
        Route::delete('/produk/{produk}/foto/{foto}', [ProdukController::class, 'hapusFoto'])->name('produk.foto.destroy');

        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');  // 35
        Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
        Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
        Route::get('/kategori/{kategori}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');

        Route::get('/harga', [VarianHargaController::class, 'index'])->name('harga.index');     // 30
        Route::post('/harga', [VarianHargaController::class, 'store'])->name('harga.store');
        Route::put('/harga/{harga}', [VarianHargaController::class, 'update'])->name('harga.update');
        Route::delete('/harga/{harga}', [VarianHargaController::class, 'destroy'])->name('harga.destroy');

        Route::get('/stok', [StokController::class, 'index'])->name('stok.index');              // 29
        Route::post('/stok', [StokController::class, 'store'])->name('stok.store');
    });