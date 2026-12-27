<?php

namespace Tests\Feature\Pesanan;

use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Produk\BuatDataProduk;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use BuatDataProduk, BuatPesanan, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_bukti_transfer_tersimpan_dan_tidak_bisa_dikirim_dua_kali(): void
    {
        Storage::fake('local');
        $pesanan = $this->pesan($this->susu(), 3);
        $this->setujui($pesanan);
        $isian = fn () => ['metode' => 'transfer', 'file_bukti' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf')];

        $this->get(route('pembayaran.show', $pesanan))->assertOk()->assertSee('Transfer bank');
        $this->post(route('pembayaran.store', $pesanan), $isian());
        $this->post(route('pembayaran.store', $pesanan), $isian())->assertSessionHas('galat');

        $this->assertDatabaseCount('pembayaran', 1);
        Storage::disk('local')->assertExists(Pembayaran::firstOrFail()->file_bukti);
        $this->get(route('pembayaran.show', $pesanan))->assertOk()->assertSee('Menunggu verifikasi admin');
    }

    public function test_lewat_batas_bayar_tidak_bisa_membayar(): void
    {
        $pesanan = $this->pesan($this->susu());
        $this->setujui($pesanan);
        $this->travel(2)->days();

        $this->get(route('pembayaran.show', $pesanan))->assertOk()->assertSee('sudah habis');
        $this->post(route('pembayaran.store', $pesanan), ['metode' => 'cod'])->assertSessionHas('galat');
        $this->assertDatabaseCount('pembayaran', 0);
    }
}