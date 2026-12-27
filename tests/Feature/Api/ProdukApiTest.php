<?php

namespace Tests\Feature\Api;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Modul 2. Pengujian REST API katalog produk (kasus berhasil dan kasus ditolak).
class ProdukApiTest extends TestCase
{
    use RefreshDatabase;

    private function buatProduk(array $isian = []): Produk
    {
        return Produk::create($isian + [
            'id_kategori' => Kategori::firstOrCreate(['nama_kategori' => 'Uji'])->id_kategori,
            'sku' => 'UJI-'.uniqid(),
            'nama_produk' => 'Susu Uji',
            'satuan' => 'botol',
            'stok' => 10,
            'cara_jual' => 'pesan',
            'status_aktif' => true,
        ]);
    }

    public function test_daftar_produk_hanya_menampilkan_produk_aktif(): void
    {
        $this->buatProduk(['nama_produk' => 'Produk Aktif']);
        $this->buatProduk(['nama_produk' => 'Produk Mati', 'status_aktif' => false]);

        $this->getJson('/api/produk')
            ->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama', 'Produk Aktif');
    }

    public function test_daftar_produk_bisa_dicari(): void
    {
        $this->buatProduk(['nama_produk' => 'Yogurt Raden']);
        $this->buatProduk(['nama_produk' => 'Susu Milky']);

        $this->getJson('/api/produk?cari=Yogurt')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama', 'Yogurt Raden');
    }

    public function test_detail_produk_tampil_beserta_varian(): void
    {
        $produk = $this->buatProduk();
        $produk->varianHarga()->create(['ukuran' => '250 ml', 'rasa' => 'Coklat', 'harga' => 6000]);

        $this->getJson('/api/produk/'.$produk->id_produk)
            ->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.sku', $produk->sku)
            ->assertJsonPath('data.varian.0.rasa', 'Coklat');
    }

    public function test_produk_nonaktif_dijawab_404(): void
    {
        $produk = $this->buatProduk(['status_aktif' => false]);

        $this->getJson('/api/produk/'.$produk->id_produk)
            ->assertNotFound()
            ->assertJsonPath('status', false);
    }

    public function test_parameter_yang_salah_dijawab_422(): void
    {
        $this->getJson('/api/produk?urut=acak')
            ->assertStatus(422)
            ->assertJsonPath('status', false);
    }

    public function test_daftar_kategori_tampil(): void
    {
        Kategori::create(['nama_kategori' => 'Bibit Sapi']);

        $this->getJson('/api/kategori')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama', 'Bibit Sapi');
    }
}