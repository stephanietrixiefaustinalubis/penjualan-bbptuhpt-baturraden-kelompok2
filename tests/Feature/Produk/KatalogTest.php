<?php

namespace Tests\Feature\Produk;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogTest extends TestCase
{
    use BuatDataProduk, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_katalog_hanya_menampilkan_produk_aktif(): void
    {
        $this->produk(['nama_produk' => 'Susu Tampil']);
        $this->produk(['nama_produk' => 'Susu Sembunyi', 'status_aktif' => false]);

        $this->get(route('katalog'))->assertOk()->assertSee('Susu Tampil')->assertDontSee('Susu Sembunyi');
    }

    public function test_katalog_bisa_dicari(): void
    {
        $this->produk(['nama_produk' => 'Yogurt Uji']);
        $this->produk(['nama_produk' => 'Rumput Uji']);

        $this->get(route('katalog', ['cari' => 'Yogurt']))->assertSee('Yogurt Uji')->assertDontSee('Rumput Uji');
    }

    public function test_detail_produk_aktif_tampil_dan_nonaktif_404(): void
    {
        $aktif = $this->produk();
        $mati = $this->produk(['status_aktif' => false]);

        $this->get(route('produk.detail', $aktif))->assertOk()->assertSee('Masuk untuk memesan');
        $this->get(route('produk.detail', $mati))->assertNotFound();
    }
}