<?php

namespace Tests\Feature\Pengguna;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatPengguna;
use Tests\TestCase;

class BantuanDanRingkasanTest extends TestCase
{
    use BuatPengguna, RefreshDatabase;

    public function test_tamu_boleh_membuka_bantuan(): void
    {
        $this->get(route('bantuan'))
            ->assertOk()
            ->assertSee('Bagaimana alur pemesanan produk olahan');
    }

    public function test_pelanggan_login_boleh_membuka_bantuan(): void
    {
        $this->actingAs($this->buatPelanggan())
            ->get(route('bantuan'))
            ->assertOk();
    }

    public function test_tamu_yang_membuka_profil_diarahkan_ke_masuk(): void
    {
        $respons = $this->get(route('profil.edit'))->assertRedirect();
        $this->assertContains(parse_url($respons->headers->get('Location'), PHP_URL_PATH), ['/masuk', '/login']);
    }

    public function test_ringkasan_tidak_error_saat_semua_data_masih_kosong(): void
    {
        $this->actingAs($this->buatAdmin())
            ->get(route('admin.ringkasan'))
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_ringkasan_menghitung_pelanggan_terdaftar(): void
    {
        $this->buatPelanggan();
        $this->buatPelanggan();

        $this->actingAs($this->buatAdmin())
            ->get(route('admin.ringkasan'))
            ->assertOk()
            ->assertSee('Pelanggan terdaftar');
    }

    public function test_petugas_boleh_membuka_ringkasan(): void
    {
        $this->actingAs($this->buatPengguna(['peran' => 'petugas', 'bagian' => 'Pemasaran']))
            ->get(route('admin.ringkasan'))
            ->assertOk();
    }

    public function test_pelanggan_tidak_bisa_membuka_panel_admin(): void
    {
        $respons = $this->actingAs($this->buatPelanggan())->get(route('admin.ringkasan'));

        $this->assertNotSame(200, $respons->getStatusCode());
    }
}