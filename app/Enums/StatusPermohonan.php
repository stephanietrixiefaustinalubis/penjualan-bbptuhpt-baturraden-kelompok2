<?php

namespace App\Enums;

enum StatusPermohonan: string
{
    case Diproses = 'diproses';
    case Disetujui = 'disetujui';
    case Ditolak = 'ditolak';
    case Dibatalkan = 'dibatalkan';
    case Selesai = 'selesai';

    public function label(): string
    {
        return match ($this) {
            self::Diproses => 'Diproses',
            self::Disetujui => 'Disetujui',
            self::Ditolak => 'Ditolak',
            self::Dibatalkan => 'Dibatalkan',
            self::Selesai => 'Selesai',
        };
    }

    /** Permohonan sudah berakhir dan tidak bisa diproses lagi. */
    public function berakhir(): bool
    {
        return in_array($this, [self::Ditolak, self::Dibatalkan, self::Selesai], true);
    }
}
