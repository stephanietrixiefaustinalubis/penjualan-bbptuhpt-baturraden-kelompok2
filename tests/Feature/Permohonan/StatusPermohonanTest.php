<?php

namespace Tests\Feature\Permohonan;

use App\Enums\StatusPermohonan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StatusPermohonanTest extends TestCase
{
    use BuatPermohonanUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_status_tampil_dan_hanya_pemilik_yang_bisa_batal(): void
    {
        [$pemohon, $p] = $this->ajukan($this->produk());

        $this->get(route('permohonan.terkirim', $p))->assertOk()->assertSee($p->no_permohonan);
        $this->get(route('permohonan.show', $p))->assertOk()->assertSee('Batalkan Permohonan');

        $this->actingAs($this->akun());
        $this->get(route('permohonan.show', $p))->assertForbidden();
        $this->post(route('permohonan.batal', $p))->assertForbidden();

        $this->actingAs($pemohon)->post(route('permohonan.batal', $p));
        $this->assertSame(StatusPermohonan::Dibatalkan, $p->fresh()->status);
    }

    public function test_tidak_bisa_setuju_kontrak_sebelum_ada_kontrak(): void
    {
        $produk = $this->produk();
        [, $p] = $this->ajukan($produk);

        $this->post(route('permohonan.kontrak', $p))->assertSessionHas('galat');
        $this->assertSame(5, (int) $produk->fresh()->stok);
    }

    public function test_permohonan_ditolak_bisa_diajukan_ulang(): void
    {
        [$pemohon, $p] = $this->ajukan($this->produk());

        $p->forceFill(['status' => StatusPermohonan::Ditolak])->save();

        $this->actingAs($pemohon)->get(route('permohonan.show', $p))->assertSee('Ajukan Ulang');
        $this->post(route('permohonan.ajukan-ulang', $p))->assertRedirect(route('permohonan.bibit.syarat'));
        // Syarat tetap harus disetujui lagi.
        $this->get(route('permohonan.bibit.kelengkapan'))->assertRedirect(route('permohonan.bibit.data-diri'));
    }
}