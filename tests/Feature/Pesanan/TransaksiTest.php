<?php

namespace Tests\Feature\Pesanan;

use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Produk\BuatDataProduk;
use Tests\TestCase;

class TransaksiTest extends TestCase
{
    use BuatDataProduk, BuatPesanan, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_alur_transfer_sampai_selesai(): void
    {
        Storage::fake('local');
        $pesanan = $this->pesan($this->susu(), 3);
        $pemilik = $pesanan->pengguna;
        $this->setujui($pesanan);
        $this->assertSame(43000.0, (float) $pesanan->fresh()->total);

        $this->actingAs($pemilik);
        $this->get(route('pembayaran.show', $pesanan))->assertOk()->assertSee('Transfer bank');
        $this->post(route('pembayaran.store', $pesanan), [
            'metode' => 'transfer', 'file_bukti' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ]);
        $bayar = Pembayaran::firstOrFail();
        $this->get(route('pembayaran.show', $pesanan))->assertOk()->assertSee('Menunggu verifikasi admin');

        $this->actingAs($this->akun());
        $this->get(route('admin.transaksi.index'))->assertOk()->assertSee($bayar->kode_transaksi);
        $this->get(route('admin.transaksi.bukti', $bayar))->assertOk();
        $this->post(route('admin.transaksi.verifikasi', $bayar));
        $this->assertSame('Dibayar', $pesanan->fresh()->status);

        $this->post(route('admin.pesanan.pengiriman', $pesanan), ['status' => 'Dikirim', 'no_resi' => 'JNE123']);
        $this->post(route('admin.pesanan.pengiriman', $pesanan), ['status' => 'Selesai', 'no_resi' => 'JNE123']);
        $this->assertSame('Selesai', $pesanan->fresh()->status);
    }

    public function test_cod_lunas_saat_pesanan_selesai(): void
    {
        $pesanan = $this->pesan($this->susu(), 2, 'ambil_sendiri');
        $pemilik = $pesanan->pengguna;
        $this->setujui($pesanan);

        $this->actingAs($pemilik)->post(route('pembayaran.store', $pesanan), ['metode' => 'cod']);
        $this->get(route('pembayaran.show', $pesanan))->assertOk()->assertSee('tunai');

        $this->actingAs($this->akun())->post(route('admin.pesanan.pengiriman', $pesanan), ['status' => 'Selesai', 'no_antrean' => 'A-1']);

        $this->assertSame('Selesai', $pesanan->fresh()->status);
        $this->assertSame('lunas', Pembayaran::firstOrFail()->status);
    }
}