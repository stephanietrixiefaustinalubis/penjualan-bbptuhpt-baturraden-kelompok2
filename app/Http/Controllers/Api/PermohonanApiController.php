<?php

namespace App\Http\Controllers\Api;

use App\Enums\StatusPermohonan;
use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * [API] Anggota 4 - Permohonan bibit dan hijauan (wajib login)
 *   GET /api/permohonan?jenis=bibit&status=diproses&halaman=1&per_halaman=10
 *   GET /api/permohonan/{id}
 * Pelanggan hanya melihat permohonannya sendiri; admin dan petugas melihat semua.
 */
class PermohonanApiController extends ApiController
{
    public function index(Request $request)
    {
        if ($salah = $this->periksa($request, [
            'jenis' => ['nullable', 'string', 'in:bibit,hijauan'],
            'status' => ['nullable', 'string', Rule::in(array_column(StatusPermohonan::cases(), 'value'))],
        ])) {
            return $salah;
        }

        $hasil = $this->milik($request)->with('produk')
            ->when($request->query('jenis'), fn ($q, $jenis) => $q->where('jenis', $jenis))
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('id_permohonan')
            ->paginate($this->perHalaman($request), ['*'], 'halaman');

        return $this->daftar('Daftar permohonan berhasil diambil', $hasil, fn (Permohonan $p) => $this->ringkas($p));
    }

    public function show(Request $request, string $id)
    {
        $p = $this->milik($request)->with('produk')->find($id);

        // Milik orang lain juga dijawab 404, supaya keberadaannya tidak bocor.
        if (! $p) {
            return $this->tidakAda("Permohonan dengan ID {$id} tidak ditemukan");
        }

        return $this->detail('Detail permohonan berhasil diambil', $this->ringkas($p) + [
            'jenis_kelamin' => $p->jenis_kelamin,
            'umur' => $p->umur,
            'catatan' => $p->catatan,
            'batas_surat_balasan' => $p->batas_surat_balasan?->format('Y-m-d'),
        ]);
    }

    private function milik(Request $request)
    {
        $pengguna = $request->user();

        return Permohonan::query()->when(
            $pengguna->peran === 'pelanggan',
            fn ($q) => $q->where('id_pengguna', $pengguna->id_pengguna),
        );
    }

    private function ringkas(Permohonan $p): array
    {
        return [
            'id' => $p->id_permohonan,
            'no_permohonan' => $p->no_permohonan,
            'jenis' => $p->jenis,
            'produk' => $p->produk?->nama_produk,
            'jumlah' => (int) $p->jumlah,
            'satuan' => $p->satuan,
            'tahap' => $p->tahap->value,
            'status' => $p->status->value,
            'tanggal_kirim' => $p->tanggal_kirim?->format('Y-m-d H:i'),
        ];
    }
}