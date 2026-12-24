<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

// Modul 2. Data contoh mengikuti wireframe. Aman dijalankan berulang (firstOrCreate).
class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            // [kategori, sku, nama, ras, satuan, stok, cara_jual, varian]
            ['Bibit Sapi', 'BBP-SPR-001', 'Sapi Perah', 'Friesian Holstein', 'ekor', 12, 'permohonan', [
                ['jenis_kelamin' => 'betina', 'rentang_umur' => '10-12 bulan', 'harga' => 9000000],
                ['jenis_kelamin' => 'jantan', 'rentang_umur' => '10-12 bulan', 'harga' => 6000000],
            ]],
            ['Bibit Kambing', 'BBP-KSA-001', 'Kambing Perah Saanen', 'Saanen', 'ekor', 8, 'permohonan', [
                ['jenis_kelamin' => 'betina', 'rentang_umur' => '8-12 bulan', 'harga' => 8000000],
            ]],
            ['Bibit Kambing', 'BBP-KPE-001', 'Kambing Perah PE', 'Peranakan Etawa', 'ekor', 5, 'permohonan', [
                ['jenis_kelamin' => 'betina', 'rentang_umur' => '8-12 bulan', 'harga' => 5000000],
            ]],
            ['Hijauan Pakan', 'BBP-RPT-001', 'Rumput Odot', null, 'kg', 500, 'permohonan', [['harga' => 1000]]],
            ['Hijauan Pakan', 'BBP-RPT-002', 'Rumput Raja', null, 'kg', 500, 'permohonan', [['harga' => 800]]],
            ['Hijauan Pakan', 'BBP-IDG-001', 'Indigofera', null, 'polibag', 300, 'permohonan', [['harga' => 5000]]],
            ['Produk Olahan', 'BBP-SSU-001', 'Susu Milky Raden', null, 'botol', 40, 'pesan', [
                ['ukuran' => '250 ml', 'rasa' => 'Strawberry', 'harga' => 6000],
                ['ukuran' => '250 ml', 'rasa' => 'Coklat', 'harga' => 6000],
            ]],
            ['Produk Olahan', 'BBP-YGT-001', 'Yogurt Raden', null, 'cup', 20, 'pesan', [
                ['ukuran' => '500 ml', 'rasa' => 'Original', 'harga' => 13000],
            ]],
        ];

        foreach ($daftar as [$kategori, $sku, $nama, $ras, $satuan, $stok, $caraJual, $varian]) {
            $kat = Kategori::firstOrCreate(['nama_kategori' => $kategori]);

            $produk = Produk::firstOrCreate(['sku' => $sku], [
                'id_kategori' => $kat->id_kategori,
                'nama_produk' => $nama,
                'deskripsi' => $nama.' produksi BBPTUHPT Baturraden.',
                'jenis_ras' => $ras,
                'satuan' => $satuan,
                'stok' => $stok,
                'cara_jual' => $caraJual,
                'status_aktif' => true,
            ]);

            if ($produk->wasRecentlyCreated) {
                foreach ($varian as $baris) {
                    $produk->varianHarga()->create($baris);
                }
            }
        }
    }
}