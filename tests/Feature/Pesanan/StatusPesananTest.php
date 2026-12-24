<?php

namespace Tests\Feature\Pesanan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Produk\BuatDataProduk;
use Tests\TestCase;

class StatusPesananTest extends TestCase
{
    use BuatDataProduk, BuatPesanan, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_status_dan_riwayat_tampil(): void
    {
        $pesanan = $this->pesan($this->susu());

        $this->get(route('pesanan.show', $pesanan))->assertOk()->assertSee('Batalkan Pesanan');
        $this->get(route('pesanan.index'))->assertOk()->assertSee($pesanan->no_pesanan);
    }

    public function test_pelanggan_lain_tidak_bisa_membuka_pesanan(): void
    {
        $pesanan = $this->pesan($this->susu());
        $this->actingAs($this->akun('pelanggan'));

        $this->get(route('pesanan.show', $pesanan))->assertForbidden();
        $this->post(route('pesanan.batal', $pesanan))->assertForbidden();
    }

    public function test_batal_mengembalikan_stok_satu_kali_saja(): void
    {
        $produk = $this->susu(10);
        $pesanan = $this->pesan($produk, 3);

        $this->post(route('pesanan.batal', $pesanan));
        $this->post(route('pesanan.batal', $pesanan))->assertSessionHas('galat');

        $this->assertSame('Dibatalkan', $pesanan->fresh()->status);
        $this->assertSame(10, (int) $produk->fresh()->stok);
    }
}