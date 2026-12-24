<?php

namespace Tests\Feature\Permohonan;

use App\Enums\TahapPermohonan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PermohonanBibitTest extends TestCase
{
    use BuatPermohonanUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_langkah_tidak_bisa_dilompati(): void
    {
        $this->actingAs($this->akun());
        $this->get(route('permohonan.bibit.data-diri'))->assertRedirect(route('permohonan.bibit.syarat'));
        $this->get(route('permohonan.bibit.pengajuan'))->assertRedirect(route('permohonan.bibit.kelengkapan'));
    }

    public function test_empat_halaman_tampil(): void
    {
        $this->actingAs($this->akun());
        $produk = $this->produk();
        $this->get(route('permohonan.bibit.syarat'))->assertOk();
        $this->post(route('permohonan.bibit.syarat.simpan'), ['setuju' => 1]);
        $this->get(route('permohonan.bibit.data-diri'))->assertOk()->assertSee('Produk Uji');
        $this->post(route('permohonan.bibit.data-diri.simpan'), [
            'no_hp' => '08123', 'alamat' => 'Jl. A', 'id_produk' => $produk->id_produk, 'jumlah' => 1, 'jenis_kelamin' => 'jantan',
        ]);
        $this->get(route('permohonan.bibit.kelengkapan'))->assertOk();
    }

    public function test_pengajuan_menyimpan_permohonan_dan_berkas(): void
    {
        [, $p] = $this->ajukan($this->produk());

        $this->assertSame('bibit', $p->jenis);
        $this->assertSame(TahapPermohonan::Pengajuan, $p->tahap);
        $this->assertNotEmpty($p->no_permohonan);
        $this->assertCount(3, $p->berkasPermohonan);
        foreach ($p->berkasPermohonan as $b) {
            Storage::disk('local')->assertExists($b->nama_file);
        }
    }

    public function test_produk_hijauan_ditolak_di_alur_bibit(): void
    {
        $this->actingAs($this->akun());
        $this->post(route('permohonan.bibit.syarat.simpan'), ['setuju' => 1]);
        $this->post(route('permohonan.bibit.data-diri.simpan'), [
            'no_hp' => '08123', 'alamat' => 'Jl. A', 'id_produk' => $this->produk('kg')->id_produk, 'jumlah' => 1, 'jenis_kelamin' => 'betina',
        ])->assertSessionHas('galat');
    }

    public function test_tamu_dan_admin_tidak_bisa_mengajukan(): void
    {
        $this->get(route('permohonan.bibit.syarat'))->assertRedirect(route('login'));
        $this->actingAs($this->akun('admin'))->get(route('permohonan.bibit.syarat'))->assertForbidden();
    }
}