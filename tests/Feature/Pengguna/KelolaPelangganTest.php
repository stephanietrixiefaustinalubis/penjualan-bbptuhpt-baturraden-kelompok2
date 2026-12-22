<?php

namespace Tests\Feature\Pengguna;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatPengguna;
use Tests\TestCase;

// Data pelanggan admin: daftar, detail, nonaktifkan, hapus.
class KelolaPelangganTest extends TestCase
{
    use BuatPengguna, RefreshDatabase;

    public function test_admin_melihat_daftar_pelanggan(): void
    {
        $this->buatPelanggan(['nama_lengkap' => 'Andi Wijaya']);

        $this->actingAs($this->buatAdmin())
            ->get(route('admin.pelanggan.index'))
            ->assertOk()
            ->assertSee('Andi Wijaya');
    }

    public function test_pencarian_menyaring_daftar(): void
    {
        $this->buatPelanggan(['nama_lengkap' => 'Andi Wijaya']);
        $this->buatPelanggan(['nama_lengkap' => 'Dewi Lestari']);

        $this->actingAs($this->buatAdmin())
            ->get(route('admin.pelanggan.index', ['cari' => 'Dewi']))
            ->assertOk()
            ->assertSee('Dewi Lestari')
            ->assertDontSee('Andi Wijaya');
    }

    public function test_daftar_hanya_berisi_pelanggan(): void
    {
        $this->buatAdmin(['nama_lengkap' => 'Petugas Rahasia']);

        $this->actingAs($this->buatAdmin())
            ->get(route('admin.pelanggan.index'))
            ->assertDontSee('Petugas Rahasia');
    }

    public function test_admin_melihat_detail_pelanggan(): void
    {
        $pelanggan = $this->buatPelanggan(['nama_lengkap' => 'Andi Wijaya', 'alamat' => 'Jl. Raya Batu No. 45']);

        $this->actingAs($this->buatAdmin())
            ->get(route('admin.pelanggan.show', $pelanggan))
            ->assertOk()
            ->assertSee('Andi Wijaya')
            ->assertSee('Jl. Raya Batu No. 45');
    }

    public function test_detail_akun_admin_tidak_bisa_dibuka_lewat_halaman_pelanggan(): void
    {
        $petugas = $this->buatAdmin();

        $this->actingAs($this->buatAdmin())
            ->get(route('admin.pelanggan.show', $petugas))
            ->assertNotFound();
    }

    public function test_admin_bisa_menonaktifkan_dan_mengaktifkan_pelanggan(): void
    {
        $pelanggan = $this->buatPelanggan();
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->patch(route('admin.pelanggan.update', $pelanggan), ['status_akun' => 'nonaktif'])
            ->assertRedirect();
        $this->assertDatabaseHas('pengguna', ['id_pengguna' => $pelanggan->id_pengguna, 'status_akun' => 'nonaktif']);

        $this->actingAs($admin)
            ->patch(route('admin.pelanggan.update', $pelanggan), ['status_akun' => 'aktif'])
            ->assertRedirect();
        $this->assertDatabaseHas('pengguna', ['id_pengguna' => $pelanggan->id_pengguna, 'status_akun' => 'aktif']);
    }

    public function test_status_akun_yang_aneh_ditolak(): void
    {
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($this->buatAdmin())
            ->patch(route('admin.pelanggan.update', $pelanggan), ['status_akun' => 'terserah'])
            ->assertSessionHasErrors('status_akun');
    }

    public function test_pelanggan_tanpa_riwayat_bisa_dihapus(): void
    {
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($this->buatAdmin())
            ->delete(route('admin.pelanggan.destroy', $pelanggan))
            ->assertRedirect(route('admin.pelanggan.index'));

        $this->assertDatabaseMissing('pengguna', ['id_pengguna' => $pelanggan->id_pengguna]);
    }

    public function test_pelanggan_yang_pernah_chat_hanya_dinonaktifkan(): void
    {
        $pelanggan = $this->buatPelanggan();
        $this->actingAs($pelanggan)->post(route('chat.store'), ['isi' => 'Halo']);

        $this->actingAs($this->buatAdmin())
            ->delete(route('admin.pelanggan.destroy', $pelanggan))
            ->assertRedirect(route('admin.pelanggan.index'));

        $this->assertDatabaseHas('pengguna', ['id_pengguna' => $pelanggan->id_pengguna, 'status_akun' => 'nonaktif']);
    }

    public function test_pelanggan_tidak_bisa_mengelola_pelanggan_lain(): void
    {
        $lain = $this->buatPelanggan();

        $respons = $this->actingAs($this->buatPelanggan())
            ->delete(route('admin.pelanggan.destroy', $lain));

        $this->assertContains($respons->getStatusCode(), [302, 403]);
        $this->assertDatabaseHas('pengguna', ['id_pengguna' => $lain->id_pengguna]);
    }
}