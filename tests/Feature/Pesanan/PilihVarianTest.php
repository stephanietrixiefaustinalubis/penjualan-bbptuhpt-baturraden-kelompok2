<?php

namespace Tests\Feature\Pesanan;

use App\Models\ItemKeranjang;
use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Modul 3. Pilih varian di popup lalu masuk keranjang (wireframe "Katalog Pilih", FR-3.1).
class PilihVarianTest extends TestCase
{
    use RefreshDatabase;

    private Produk $susu;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $kategori = Kategori::create(['nama_kategori' => 'Produk Olahan']);
        $this->susu = Produk::create([
            'id_kategori' => $kategori->id_kategori, 'sku' => 'UJI-SUSU', 'nama_produk' => 'Susu Uji',
            'deskripsi' => 'Susu untuk tes.', 'satuan' => 'botol', 'stok' => 10, 'cara_jual' => 'pesan', 'status_aktif' => true,
        ]);
        $this->susu->varianHarga()->create(['ukuran' => '250 ml', 'rasa' => 'Mangga', 'harga' => 6000]);
        $this->susu->varianHarga()->create(['ukuran' => '500 ml', 'rasa' => 'Coklat', 'harga' => 11000]);

        $this->actingAs(Pengguna::create([
            'nama_lengkap' => 'Budi', 'no_hp' => '081234567890', 'email' => 'budi@uji.test',
            'kata_sandi' => 'rahasia123', 'peran' => 'pelanggan', 'status_akun' => 'aktif',
        ]));
    }

    private function masukkan(string $ukuran, string $rasa, int $jumlah = 1)
    {
        return $this->post(route('keranjang.store'), [
            'id_produk' => $this->susu->id_produk, 'ukuran' => $ukuran, 'rasa' => $rasa, 'jumlah' => $jumlah,
        ]);
    }

    public function test_popup_varian_ada_di_katalog_dan_detail(): void
    {
        foreach ([route('katalog'), route('produk.detail', $this->susu)] as $halaman) {
            $this->get($halaman)->assertOk()
                ->assertSee('id="pop-'.$this->susu->id_produk.'"', false)
                ->assertSee('data-v="250 ml"', false)
                ->assertSee('data-v="Coklat"', false)
                ->assertSee('Masukkan Keranjang');
        }
    }

    public function test_varian_yang_dipilih_masuk_keranjang(): void
    {
        $this->masukkan('250 ml', 'Mangga', 2)->assertRedirect(route('keranjang.index'));

        $this->get(route('keranjang.index'))->assertSee('250 ml · rasa Mangga')->assertSee('Rp 12.000');
    }

    public function test_varian_sama_digabung_dan_varian_lain_jadi_baris_baru(): void
    {
        $this->masukkan('250 ml', 'Mangga');
        $this->masukkan('250 ml', 'Mangga', 2);
        $this->masukkan('500 ml', 'Coklat');

        $this->assertSame([3, 1], ItemKeranjang::orderBy('id_item')->pluck('jumlah')->map(fn ($j) => (int) $j)->all());
    }

    public function test_kombinasi_yang_tidak_ada_ditolak(): void
    {
        $this->masukkan('250 ml', 'Coklat')->assertSessionHas('galat', 'Varian yang dipilih tidak tersedia.');

        $this->assertSame(0, ItemKeranjang::count());
    }
}