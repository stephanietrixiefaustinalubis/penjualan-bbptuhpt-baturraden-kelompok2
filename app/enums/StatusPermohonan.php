<?php

namespace App\Enums;

enum StatusPermohonan: string
{
    case Draf = 'draf';
    case MenungguSuratBalasan = 'menunggu_surat_balasan';
    case Ditolak = 'ditolak';
    case Koordinasi = 'koordinasi';
    case Kontrak = 'kontrak';
    case MenungguPembayaran = 'menunggu_pembayaran';
    case SerahTerima = 'serah_terima';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    /** Teks yang tampil di badge dan halaman status. */
    public function label(): string
    {
        return match ($this) {
            self::Draf => 'Draf',
            self::MenungguSuratBalasan => 'Menunggu surat balasan',
            self::Ditolak => 'Ditolak',
            self::Koordinasi => 'Disetujui, menunggu koordinasi petugas',
            self::Kontrak => 'Menunggu tanda tangan kontrak',
            self::MenungguPembayaran => 'Menunggu pembayaran e-billing',
            self::SerahTerima => 'Lunas, siap serah terima',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /**
     * Posisi pada linimasa 5 tahap:
     * 1 Permohonan, 2 Surat balasan, 3 Koordinasi,
     * 4 Kontrak & e-billing, 5 Serah terima. 0 = di luar linimasa.
     */
    public function tahap(): int
    {
        return match ($this) {
            self::Draf, self::Dibatalkan => 0,
            self::MenungguSuratBalasan, self::Ditolak => 2,
            self::Koordinasi => 3,
            self::Kontrak, self::MenungguPembayaran => 4,
            self::SerahTerima, self::Selesai => 5,
        };
    }

    /** Masih berjalan dan perlu tindakan (filter "Perlu diproses" di admin). */
    public function aktif(): bool
    {
        return ! in_array($this, [
            self::Draf, self::Ditolak, self::Selesai, self::Dibatalkan,
        ], true);
    }

    /** Pemohon boleh membatalkan selama kontrak belum ditandatangani. */
    public function bisaDibatalkan(): bool
    {
        return in_array($this, [
            self::Draf, self::MenungguSuratBalasan, self::Koordinasi, self::Kontrak,
        ], true);
    }

    /** Daftar nilai string, berguna untuk validasi dan filter. */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}