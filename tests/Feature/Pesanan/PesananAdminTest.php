<?php

namespace Tests\Feature\Pesanan;

use App\Models\Ekspedisi;
use App\Models\Pesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Produk\BuatDataProduk;
use Tests\TestCase;

class PesananAdminTest extends TestCase
{
    use BuatDataProduk, BuatPesanan, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_setujui_menghitung_ongkir_dan_batas_bayar(): void
    {
        $pesanan = $this->pesan($this->susu(), 3);
        $eks = Ekspedisi::create(['kurir' => 'JNE', 'layanan' => 'REG', 'biaya' => 25000]);
        $this->actingAs($this->akun());
        $this->get(route('admin.pesanan.show', $pesanan))->assertOk()->assertSee('Validasi Pesanan');

        $this->post(route('admin.pesanan.setujui', $pesanan), ['id_ekspedisi' => $eks->id_ekspedisi]);

        $pesanan->refresh();
        $this->assertSame('Disetujui', $pesanan->status);
        $this->assertSame(43000.0, (float) $pesanan->total);
        $this->assertNotNull($pesanan->batas_bayar);
        $this->get(route('admin.pesanan.index'))->assertOk()->assertSee($pesanan->no_pesanan);
    }

    public function test_tolak_wajib_alasan_dan_mengembalikan_stok(): void
    {
        $produk = $this->susu(10);
        $pesanan = $this->pesan($produk, 4);
        $this->actingAs($this->akun());

        $this->post(route('admin.pesanan.tolak', $pesanan))->assertSessionHasErrors('alasan_penolakan');
        $this->post(route('admin.pesanan.tolak', $pesanan), ['alasan_penolakan' => 'Stok rusak']);

        $this->assertSame('Ditolak', $pesanan->fresh()->status);
        $this->assertSame(10, (int) $produk->fresh()->stok);
    }
}