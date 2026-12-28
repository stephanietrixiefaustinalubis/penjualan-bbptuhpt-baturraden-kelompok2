<?php

namespace App\Services\Permohonan;

use App\Enums\StatusPermohonan;
use App\Enums\TahapPermohonan;
use App\Models\Permohonan;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class PermohonanService
{
    /** Nama isian => nilai enum kolom jenis_berkas. */
    private const JENIS_BERKAS = [
        'surat_permohonan' => 'surat_permohonan',
        'ktp' => 'identitas',
        'perkumpulan' => 'lainnya',
        'kandang' => 'lainnya',
    ];

    public function buat(array $data, array $berkas): Permohonan
    {
        return DB::transaction(function () use ($data, $berkas) {
            $permohonan = new Permohonan($data);
            $permohonan->forceFill([
                'no_permohonan' => 'PMH-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                'tahap' => TahapPermohonan::Pengajuan,
                'status' => StatusPermohonan::Diproses,
                'batas_surat_balasan' => now()->addWeekdays(5),
            ])->save();

            foreach ($berkas as $nama => $daftar) {
                foreach ($daftar as $n => $file) {
                    $tujuan = "permohonan/{$permohonan->id_permohonan}/{$nama}-".($n + 1)
                        .'.'.pathinfo($file['path'], PATHINFO_EXTENSION);
                    Storage::disk('local')->move($file['path'], $tujuan);

                    $permohonan->berkasPermohonan()->create([
                        'jenis_berkas' => self::JENIS_BERKAS[$nama],
                        'nama_file' => $tujuan,
                    ]);
                }
            }

            return $permohonan;
        });
    }

    
    public function padaTahap(Permohonan $permohonan, TahapPermohonan $dari, Closure $aksi): void
    {
        DB::transaction(function () use ($permohonan, $dari, $aksi) {
            $p = Permohonan::whereKey($permohonan->getKey())->lockForUpdate()->firstOrFail();

            if ($p->tahap !== $dari || $p->status->berakhir()) {
                throw new AksiDitolak('Langkah ini belum waktunya atau sudah lewat.');
            }

            $aksi($p);
        });
    }

    public function ubah(Permohonan $p, TahapPermohonan $tahap, ?StatusPermohonan $status = null): void
    {
        $p->forceFill(['tahap' => $tahap, 'status' => $status ?? $p->status])->save();
    }

    public function batalkan(Permohonan $permohonan): void
    {
        DB::transaction(function () use ($permohonan) {
            $p = Permohonan::whereKey($permohonan->getKey())->lockForUpdate()->firstOrFail();

            if (! $p->bisaDibatalkan()) {
                throw new AksiDitolak('Permohonan tidak bisa dibatalkan pada tahap ini.');
            }

            $p->forceFill(['status' => StatusPermohonan::Dibatalkan])->save();
        });
    }
}