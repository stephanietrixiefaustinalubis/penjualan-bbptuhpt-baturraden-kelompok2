<?php

namespace Tests\Feature\Produk;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriTest extends TestCase
{
    use BuatDataProduk, RefreshDatabase;   // data palsu + database direset

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();              // tes tidak butuh npm run build
    }

    public function test_pelanggan_tidak_boleh_masuk_halaman_admin_produk(): void
    {
        // login sebagai pelanggan, harus ditolak (403)
        $this->actingAs($this->akun('pelanggan'))->get(route('admin.kategori.index'))->assertForbidden();
    }

    public function test_kategori_yang_dipakai_produk_tidak_bisa_dihapus(): void
    {
        $produk = $this->produk();         // otomatis punya kategori

        $this->actingAs($this->akun())     // login admin, coba hapus
            ->delete(route('admin.kategori.destroy', $produk->id_kategori))
            ->assertSessionHas('galat');   // harus muncul pesan penolakan

        // kategorinya harus masih ada
        $this->assertDatabaseHas('kategori', ['id_kategori' => $produk->id_kategori]);
    }
}