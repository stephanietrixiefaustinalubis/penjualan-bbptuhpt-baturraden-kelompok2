<?php

namespace Tests\Feature\Pengguna;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatPengguna;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use BuatPengguna, RefreshDatabase;

    private function dataValid(array $ubah = []): array
    {
        return array_merge([
            'nama_lengkap' => 'Nama Baru',
            'no_hp' => '089999999999',
            'email' => 'baru@contoh.test',
            'kota_kabupaten' => 'Cilacap',
            'alamat' => 'Alamat Baru',
        ], $ubah);
    }

    public function test_halaman_profil_tampil(): void
    {
        $this->actingAs($this->buatPelanggan(['nama_lengkap' => 'Budi Santoso']))
            ->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('Budi Santoso');
    }

    public function test_profil_bisa_diubah(): void
    {
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($pelanggan)
            ->put(route('profil.update'), $this->dataValid())
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pengguna', [
            'id_pengguna' => $pelanggan->id_pengguna,
            'nama_lengkap' => 'Nama Baru',
            'kota_kabupaten' => 'Cilacap',
            'alamat' => 'Alamat Baru',
        ]);
    }

    public function test_menyimpan_tanpa_mengubah_email_dan_no_hp_tidak_dianggap_duplikat(): void
    {
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($pelanggan)
            ->put(route('profil.update'), $this->dataValid([
                'no_hp' => $pelanggan->no_hp,
                'email' => $pelanggan->email,
            ]))
            ->assertSessionHasNoErrors();
    }

    public function test_nama_kosong_ditolak(): void
    {
        $this->actingAs($this->buatPelanggan())
            ->put(route('profil.update'), $this->dataValid(['nama_lengkap' => '']))
            ->assertSessionHasErrors('nama_lengkap');
    }

    public function test_email_milik_akun_lain_ditolak(): void
    {
        $this->buatPelanggan(['email' => 'sudahada@contoh.test']);

        $this->actingAs($this->buatPelanggan())
            ->put(route('profil.update'), $this->dataValid(['email' => 'sudahada@contoh.test']))
            ->assertSessionHasErrors('email');
    }

    public function test_no_hp_milik_akun_lain_ditolak(): void
    {
        $this->buatPelanggan(['no_hp' => '081111111111']);

        $this->actingAs($this->buatPelanggan())
            ->put(route('profil.update'), $this->dataValid(['no_hp' => '081111111111']))
            ->assertSessionHasErrors('no_hp');
    }

    public function test_email_wajib_diisi(): void
    {
        $this->actingAs($this->buatPelanggan())
            ->put(route('profil.update'), $this->dataValid(['email' => '']))
            ->assertSessionHasErrors('email');
    }

    public function test_kata_sandi_kosong_tidak_mengubah_kata_sandi_lama(): void
    {
        $pelanggan = $this->buatPelanggan();
        $lama = $pelanggan->kata_sandi;

        $this->actingAs($pelanggan)
            ->put(route('profil.update'), $this->dataValid(['kata_sandi' => '', 'kata_sandi_confirmation' => '']))
            ->assertSessionHasNoErrors();

        $this->assertSame($lama, $pelanggan->fresh()->kata_sandi);
    }

    public function test_kata_sandi_baru_tersimpan_ter_hash(): void
    {
        $pelanggan = $this->buatPelanggan();

        $this->actingAs($pelanggan)
            ->put(route('profil.update'), $this->dataValid([
                'kata_sandi' => 'sandibaru123',
                'kata_sandi_confirmation' => 'sandibaru123',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('sandibaru123', $pelanggan->fresh()->kata_sandi));
    }

    public function test_konfirmasi_kata_sandi_harus_sama(): void
    {
        $this->actingAs($this->buatPelanggan())
            ->put(route('profil.update'), $this->dataValid(['kata_sandi' => 'sandibaru123', 'kata_sandi_confirmation' => 'beda']))
            ->assertSessionHasErrors('kata_sandi');
    }
}