<?php

namespace Tests\Feature\Produk;

use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Produk;

trait BuatDataProduk
{
    // Membuat akun palsu (default: admin)
    protected function akun(string $peran = 'admin'): Pengguna
    {
        static $urut = 0;   // supaya email tiap akun beda
        $urut++;

        return Pengguna::create([
            'nama_lengkap' => ucfirst($peran).' '.$urut,
            'no_hp'        => '0812000'.$urut,
            'email'        => "produk{$peran}{$urut}@contoh.test",
            'kata_sandi'   => 'rahasia123',
            'peran'        => $peran,
            'status_akun'  => 'aktif',
        ]);
    }

    // Membuat produk palsu, nilainya bisa ditimpa lewat $ubah
    protected function produk(array $ubah = []): Produk
    {
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Produk Olahan']);

        return Produk::create($ubah + [
            'id_kategori'  => $kategori->id_kategori,
            'sku'          => 'SKU-'.uniqid(),
            'nama_produk'  => 'Susu Uji',
            'satuan'       => 'botol',
            'stok'         => 10,
            'cara_jual'    => 'pesan',
            'status_aktif' => true,
        ]);
    }
}