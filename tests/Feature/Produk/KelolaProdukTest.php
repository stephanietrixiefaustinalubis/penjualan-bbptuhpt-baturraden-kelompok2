<?php

namespace Tests\Feature\Produk;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KelolaProdukTest extends TestCase
{
    use BuatDataProduk, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function isian(array $ubah = []): array
    {
        return $ubah + [
            'id_kategori' => Kategori::firstOrCreate(['nama_kategori' => 'Produk Olahan'])->id_kategori,
            'sku' => 'BBP-UJI-001', 'nama_produk' => 'Keju Uji', 'satuan' => 'pak',
            'cara_jual' => 'pesan', 'status_aktif' => '1',
        ];
    }

    public function test_tambah_produk_dengan_foto_dan_stok_awal_nol(): void
    {
        Storage::fake('public');

        $this->actingAs($this->akun())
            ->post(route('admin.produk.store'), $this->isian([
                'stok' => 999,
                'foto' => [UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg')],
            ]))
            ->assertRedirect(route('admin.produk.index'));

        $produk = Produk::where('sku', 'BBP-UJI-001')->firstOrFail();
        $this->assertSame(0, (int) $produk->stok);
        $this->assertCount(1, $produk->fotoProduk);
        Storage::disk('public')->assertExists($produk->fotoProduk->first()->nama_file);
    }

    public function test_sku_tidak_boleh_kembar(): void
    {
        $this->produk(['sku' => 'BBP-UJI-001']);

        $this->actingAs($this->akun())
            ->post(route('admin.produk.store'), $this->isian())
            ->assertSessionHasErrors('sku');
    }

    public function test_ubah_produk_tidak_mengubah_stok(): void
    {
        $produk = $this->produk(['stok' => 7]);

        $this->actingAs($this->akun())
            ->put(route('admin.produk.update', $produk), $this->isian(['stok' => 100, 'nama_produk' => 'Nama Baru']));

        $this->assertSame('Nama Baru', $produk->fresh()->nama_produk);
        $this->assertSame(7, (int) $produk->fresh()->stok);
    }

    public function test_hapus_produk_tanpa_riwayat_benar_benar_terhapus(): void
    {
        $produk = $this->produk();

        $this->actingAs($this->akun())->delete(route('admin.produk.destroy', $produk));

        $this->assertDatabaseMissing('produk', ['id_produk' => $produk->id_produk]);
    }
}