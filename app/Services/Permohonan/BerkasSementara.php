<?php

namespace App\Services\Permohonan;

use Illuminate\Support\Facades\Storage;

class BerkasSementara
{
    public function simpan(string $kunci, string $nama, array $files): void
    {
        foreach (session("{$kunci}.berkas.{$nama}", []) as $lama) {
            Storage::disk('local')->delete($lama['path']);
        }

        session(["{$kunci}.berkas.{$nama}" => array_map(fn ($f) => [
            'path' => $f->store('permohonan/sementara', 'local'),
            'asli' => $f->getClientOriginalName(),
        ], array_values($files))]);
    }
}