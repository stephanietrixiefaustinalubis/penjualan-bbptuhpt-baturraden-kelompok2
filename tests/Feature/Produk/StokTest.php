<?php

namespace Tests\Feature\Produk;

use App\Models\RiwayatStok;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StokTest extends TestCase
{
    use BuatDataProduk, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_barang_masuk_dan_pengurangan_stok_tercatat(): void
    {
        $produk = $this->produk(['stok' => 10]);
        $this->actingAs($this->akun());

        $this->post(route('admin.stok.store'), ['id_produk' => $produk->id_produk, 'jumlah' => 5, 'aksi' => 'tambah']);
        $this->post(route('admin.stok.store'), ['id_produk' => $produk->id_produk, 'jumlah' => 3, 'aksi' => 'kurang']);

        $this->assertSame(12, (int) $produk->fresh()->stok);
        $this->assertSame(2, RiwayatStok::count());
    }

    public function test_stok_tidak_boleh_minus(): void
    {
        $produk = $this->produk(['stok' => 2]);

        $this->actingAs($this->akun())
            ->post(route('admin.stok.store'), ['id_produk' => $produk->id_produk, 'jumlah' => 5, 'aksi' => 'kurang'])
            ->assertSessionHas('galat');

        $this->assertSame(2, (int) $produk->fresh()->stok);
    }

    public function test_hapus_produk_yang_punya_riwayat_hanya_dinonaktifkan(): void
    {
        $produk = $this->produk();
        $admin = $this->akun();
        $this->actingAs($admin)->post(route('admin.stok.store'), ['id_produk' => $produk->id_produk, 'jumlah' => 5]);

        $this->delete(route('admin.produk.destroy', $produk));

        $this->assertFalse($produk->fresh()->status_aktif);
    }
}