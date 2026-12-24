<?php

namespace App\Policies;

use App\Models\Pengguna;
use App\Models\Permohonan;


class PermohonanPolicy
{
    /** Pelanggan hanya boleh membuka permohonannya sendiri. */
    public function lihat(Pengguna $pengguna, Permohonan $permohonan): bool
    {
        return (int) $permohonan->id_pengguna === (int) $pengguna->id_pengguna;
    }

    /** Surat balasan dan kontrak hanya oleh admin, bukan petugas. */
    public function putuskan(Pengguna $pengguna, Permohonan $permohonan): bool
    {
        return $pengguna->peran === 'admin';
    }
}