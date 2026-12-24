<?php

namespace Tests\Feature\Permohonan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PermohonanHijauanTest extends TestCase
{
    use BuatPermohonanUji, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_pengajuan_hijauan_dalam_kg_tanpa_jenis_kelamin(): void
    {
        [, $p] = $this->ajukan($this->produk('kg', 500), 'hijauan');

        $this->assertSame('hijauan', $p->jenis);
        $this->assertSame('kg', $p->satuan);
        $this->assertNull($p->jenis_kelamin);
    }

    public function test_halaman_langkah_hijauan_tampil(): void
    {
        $this->actingAs($this->akun());
        $this->get(route('permohonan.hijauan.syarat'))->assertOk();
        $this->post(route('permohonan.hijauan.syarat.simpan'), ['setuju' => 1]);
        $this->get(route('permohonan.hijauan.data-diri'))->assertOk()->assertSee('Jumlah (kg atau polibag, sesuai jenis)');
    }

    public function test_hijauan_polibag_bisa_diajukan(): void
    {
        [, $p] = $this->ajukan($this->produk('polibag', 300), 'hijauan');

        $this->assertSame('polibag', $p->satuan);
    }
}