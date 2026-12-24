<?php

namespace Tests\Feature\Pesanan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Produk\BuatDataProduk;
use Tests\TestCase;

class KeranjangTest extends TestCase
{
    use BuatDataProduk, BuatPesanan, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_varian_sama_digabung_dan_tidak_boleh_melebihi_stok(): void
    {
        $produk = $this->susu(5);
        $this->actingAs($this->akun('pelanggan'));

        $this->tambahKeKeranjang($produk, 2);
        $this->tambahKeKeranjang($produk, 2);
        $this->tambahKeKeranjang($produk, 2)->assertSessionHas('galat');

        $this->assertDatabaseCount('item_keranjang', 1);
        $this->assertDatabaseHas('item_keranjang', ['jumlah' => 4]);
        $this->get(route('keranjang.index'))->assertOk()->assertSee('Rp 24.000');
    }

    public function test_produk_permohonan_tidak_bisa_masuk_keranjang(): void
    {
        $sapi = $this->produk(['cara_jual' => 'permohonan']);
        $this->actingAs($this->akun('pelanggan'));

        $this->tambahKeKeranjang($sapi, 1)->assertSessionHas('galat');
        $this->assertDatabaseCount('item_keranjang', 0);
    }
}