<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

        $this->lengkapiBibit();
        $this->pasangFoto();
    }

    /** Deskripsi lengkap dan tabel harga per umur untuk 3 produk bibit (wireframe detail). */
    private function lengkapiBibit(): void
    {
        $data = [
            'BBP-SPR-001' => [
                'Sapi perah ras Friesian Holstein (FH) ini merupakan keturunan hasil Inseminasi Buatan (IB) dari pejantan unggul asal Selandia Baru dan indukan lokal Lembang. Saat ini sapi berada dalam kondisi sehat, aktif, pada periode laktasi kedua dengan bobot sekitar 480 kg dan mampu memproduksi rata-rata 18 liter susu per hari. Pakan harian berupa 40 kg hijauan segar (rumput gajah/odot) dan 7 kg konsentrat tinggi protein.',
                [
                    ['6 – 8 bulan', 6000000, 7500000],
                    ['> 8 – 10 bulan', 8000000, 9500000],
                    ['> 10 – 12 bulan', 9000000, 10500000],
                    ['> 12 – 14 bulan', 11000000, 12500000],
                    ['> 14 – 16 bulan', 13000000, 14500000],
                ],
            ],
            'BBP-KSA-001' => [
                'Kambing perah ras Saanen ini merupakan keturunan hasil persilangan pejantan impor asal Australia dengan indukan Saanen lokal unggulan asal Turi, Sleman. Saat ini kambing berada dalam kondisi sehat, lincah, dan sedang memasuki masa laktasi pertama dengan bobot badan sekitar 45 kg serta mampu memproduksi susu rata-rata 2,5 liter per hari. Kebutuhan pakan hariannya dipenuhi melalui pemberian 4 kg hijauan segar (daun kaliandra, indigofera, dan rumput odot), 0,8 kg konsentrat khusus kambing perah, serta air minum yang tersedia secara tidak terbatas.',
                [
                    ['4 – 6 bulan', 5000000, 5500000],
                    ['> 6 – 8 bulan', 6000000, 6500000],
                    ['> 8 – 12 bulan', 8000000, 8500000],
                    ['> 12 – 18 bulan', 10000000, 10500000],
                    ['> 18 – 24 bulan', 12000000, 12500000],
                ],
            ],
            'BBP-KPE-001' => [
                'Kambing perah Peranakan Etawa (PE) ini merupakan hasil persilangan kambing Etawa dengan kambing lokal yang dikenal tangguh, mudah beradaptasi, dan produktif menghasilkan susu. Saat ini kambing berada dalam kondisi sehat dan aktif dengan bobot sekitar 25 kg pada umur 8 – 12 bulan. Pakan harian berupa hijauan segar dan konsentrat khusus kambing perah, dengan pemeriksaan kesehatan serta pemberian obat cacing secara berkala.',
                [
                    ['4 – 6 bulan', 1500000],
                    ['> 6 – 8 bulan', 2000000],
                    ['> 8 – 12 bulan', 2500000],
                    ['> 12 – 18 bulan', 3000000],
                    ['> 18 – 24 bulan', 4000000],
                ],
            ],
        ];

        foreach ($data as $sku => [$deskripsi, $tabel]) {
            $produk = Produk::where('sku', $sku)->first();
            if (! $produk) {
                continue;
            }

            $produk->update(['deskripsi' => $deskripsi]);
            $produk->varianHarga()->delete();

            foreach ($tabel as $baris) {
                if (count($baris) === 3) {
                    $produk->varianHarga()->create(['jenis_kelamin' => 'betina', 'rentang_umur' => $baris[0], 'harga' => $baris[1]]);
                    $produk->varianHarga()->create(['jenis_kelamin' => 'jantan', 'rentang_umur' => $baris[0], 'harga' => $baris[2]]);
                } else {
                    $produk->varianHarga()->create(['rentang_umur' => $baris[0], 'harga' => $baris[1]]);
                }
            }
        }
    }

    /**
     * Pasang foto contoh untuk produk yang belum punya foto.
     * File sumber ada di database/seeders/foto, nama file = slug nama produk.
     */
    private function pasangFoto(): void
    {
        foreach (Produk::with('fotoProduk')->get() as $produk) {
            if ($produk->fotoProduk->isNotEmpty()) {
                continue;
            }

            $slug = Str::slug($produk->nama_produk);
            $sumber = glob(database_path('seeders/foto/'.$slug.'.*'));

            if (! $sumber) {
                continue;
            }

            $tujuan = 'produk/contoh-'.$slug.'.'.pathinfo($sumber[0], PATHINFO_EXTENSION);

            Storage::disk('public')->put($tujuan, file_get_contents($sumber[0]));

            $produk->fotoProduk()->forceCreate([
                'nama_file' => $tujuan,
                'urutan' => 1,
            ]);
        }
    }
}