<?php

namespace Tests\Unit;

use App\Enums\StatusPermohonan;
use App\Enums\TahapPermohonan;
use PHPUnit\Framework\TestCase;

class PermohonanEnumTest extends TestCase
{
    public function test_tahap_mengikuti_urutan_skema(): void
    {
        $this->assertSame(
            ['pengajuan', 'surat_balasan', 'koordinasi', 'kontrak', 'pembayaran', 'serah_terima', 'selesai'],
            array_column(TahapPermohonan::cases(), 'value'),
        );
    }

    public function test_urutan_dimulai_dari_satu(): void
    {
        $this->assertSame(1, TahapPermohonan::Pengajuan->urutan());
        $this->assertSame(7, TahapPermohonan::Selesai->urutan());
    }

    public function test_tahap_berikutnya(): void
    {
        $this->assertSame(TahapPermohonan::SuratBalasan, TahapPermohonan::Pengajuan->berikutnya());
        $this->assertSame(TahapPermohonan::Selesai, TahapPermohonan::SerahTerima->berikutnya());
        $this->assertNull(TahapPermohonan::Selesai->berikutnya());
    }

    public function test_status_mengikuti_skema(): void
    {
        $this->assertSame(
            ['diproses', 'disetujui', 'ditolak', 'dibatalkan', 'selesai'],
            array_column(StatusPermohonan::cases(), 'value'),
        );
    }

    public function test_status_berakhir(): void
    {
        $this->assertFalse(StatusPermohonan::Diproses->berakhir());
        $this->assertFalse(StatusPermohonan::Disetujui->berakhir());
        $this->assertTrue(StatusPermohonan::Ditolak->berakhir());
        $this->assertTrue(StatusPermohonan::Dibatalkan->berakhir());
        $this->assertTrue(StatusPermohonan::Selesai->berakhir());
    }

    public function test_semua_label_terisi(): void
    {
        foreach ([...TahapPermohonan::cases(), ...StatusPermohonan::cases()] as $kasus) {
            $this->assertNotSame('', $kasus->label());
        }
    }
}
