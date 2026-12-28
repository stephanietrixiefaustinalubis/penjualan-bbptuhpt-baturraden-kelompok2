<?php

namespace Tests\Feature\Pesanan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Produk\BuatDataProduk;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use BuatDataProduk, BuatPesanan, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_checkout_membuat_pesanan_memotong_stok_dan_mengosongkan_keranjang(): void
    {
        $produk = $this->susu(10);
        $pesanan = $this->pesan($produk, 3);

        $this->assertSame('Diproses', $pesanan->status);
        $this->assertSame(18000.0, (float) $pesanan->total);
        $this->assertSame(7, (int) $produk->fresh()->stok);
        $this->assertDatabaseCount('item_keranjang', 0);
        $this->get(route('pesanan.dibuat', $pesanan))->assertOk();
    }

    public function test_checkout_gagal_tidak_menyisakan_apa_pun(): void
    {
        $produk = $this->susu(5);
        $this->actingAs($this->akun('pelanggan'));
        $this->tambahKeKeranjang($produk, 5);
        $produk->update(['stok' => 1]); // stok habis dibeli orang lain

        $this->post(route('checkout.store'), [
            'nama_penerima' => 'Budi', 'no_hp' => '08123', 'metode_pengiriman' => 'ambil_sendiri',
        ])->assertSessionHas('galat');

        $this->assertDatabaseCount('pesanan', 0);
        $this->assertDatabaseCount('item_keranjang', 1);
        $this->assertSame(1, (int) $produk->fresh()->stok);
    }
}