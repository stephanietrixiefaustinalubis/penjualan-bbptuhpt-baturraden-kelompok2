<?php

namespace Tests\Feature\Produk;

use App\Models\VarianHarga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VarianHargaTest extends TestCase
{
    use BuatDataProduk, RefreshDatabase;   // data palsu + database direset tiap tes

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();   // tes tidak butuh npm run build
    }

    public function test_varian_harga_tanpa_jenis_kelamin_bisa_disimpan(): void
    {
        $produk = $this->produk();
        // Login admin, lalu kirim form tambah varian
        $this->actingAs($this->akun())->post(route('admin.harga.store'), [
            'id_produk' => $produk->id_produk, 'ukuran' => '250 ml', 'harga' => 6000,
        ])->assertSessionHasNoErrors();   // validasi harus lolos

        $this->assertSame(1, VarianHarga::count());   // harus ada 1 baris tersimpan
    }

    public function test_semua_halaman_admin_produk_tampil(): void
    {
        $produk = $this->produk();
        $produk->varianHarga()->create(['harga' => 5000]);
        $this->actingAs($this->akun());

        foreach ([
            route('admin.produk.index'), route('admin.produk.create'), route('admin.produk.edit', $produk),
            route('admin.kategori.index'), route('admin.stok.index'), route('admin.harga.index'),
        ] as $alamat) {
            $this->get($alamat)->assertOk();   // tiap halaman harus bisa dibuka
        }
    }
}