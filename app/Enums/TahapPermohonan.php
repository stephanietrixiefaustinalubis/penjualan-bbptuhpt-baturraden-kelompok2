<?php

namespace App\Enums;

enum TahapPermohonan: string
{
    case Pengajuan = 'pengajuan';
    case SuratBalasan = 'surat_balasan';
    case Koordinasi = 'koordinasi';
    case Kontrak = 'kontrak';
    case Pembayaran = 'pembayaran';
    case SerahTerima = 'serah_terima';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Pengajuan => 'Pengajuan',
            self::SuratBalasan => 'Surat balasan',
            self::Koordinasi => 'Koordinasi petugas',
            self::Kontrak => 'Kontrak',
            self::Pembayaran => 'Pembayaran',
            self::SerahTerima => 'Serah terima',
            self::Selesai => 'Selesai',
        };
    }

    /** Posisi 1 sampai 7, dipakai untuk garis waktu. */
    public function urutan(): int
    {
        return array_search($this, self::cases(), true) + 1;
    }

    public function berikutnya(): ?self
    {
        return self::cases()[$this->urutan()] ?? null;
    }
}
