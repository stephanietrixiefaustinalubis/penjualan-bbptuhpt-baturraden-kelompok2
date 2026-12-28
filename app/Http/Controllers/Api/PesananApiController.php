<?php

namespace App\Http\Controllers\Api;

use App\Models\Pesanan;
use Illuminate\Http\Request;

/**
 * [API] Anggota 3 - Pesanan (wajib login)
 * GET /api/pesanan?status=...&cari=...&halaman=1&per_halaman=10
 * GET /api/pesanan/{id}
 * Pelanggan hanya melihat pesanannya sendiri; admin dan petugas melihat semua.
 */
class PesananApiController extends ApiController
{
    public function index(Request $request)
    {
        if ($salah = $this->periksa($request, [
            'status' => ['nullable', 'string', 'max:50'],
            'cari' => ['nullable', 'string', 'max:50'],
        ])) {
            return $salah;
        }

        $cari = trim((string) $request->query('cari'));

        $hasil = $this->milik($request)
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($cari !== '', fn ($q) => $q->where('no_pesanan', 'like', "%{$cari}%"))
            ->orderByDesc('id_pesanan')
            ->paginate($this->perHalaman($request), ['*'], 'halaman');

        return $this->daftar('Daftar pesanan berhasil diambil', $hasil, fn (Pesanan $p) => $this->ringkas($p));
    }

    public function show(Request $request, string $id)
    {
        $p = $this->milik($request)->with('itemPesanan')->find($id);

        // Pesanan milik orang lain juga dijawab 404, supaya keberadaannya tidak bocor.
        if (! $p) {
            return $this->tidakAda("Pesanan dengan ID {$id} tidak ditemukan");
        }

        return $this->detail('Detail pesanan berhasil diambil', $this->ringkas($p) + [
            'nama_penerima' => $p->nama_penerima,
            'alamat_kirim' => $p->alamat_kirim,
            'metode_pengiriman' => $p->metode_pengiriman,
            'ongkos_kirim' => (float) $p->ongkos_kirim,
            'no_resi' => $p->no_resi,
            'item' => $p->itemPesanan->map(fn ($i) => $i->makeHidden(['id_pesanan'])->toArray())->values(),
        ]);
    }

    private function milik(Request $request)
    {
        $pengguna = $request->user();

        return Pesanan::query()->when(
            $pengguna->peran === 'pelanggan',
            fn ($q) => $q->where('id_pengguna', $pengguna->id_pengguna),
        );
    }

    private function ringkas(Pesanan $p): array
    {
        return [
            'id' => $p->id_pesanan,
            'no_pesanan' => $p->no_pesanan,
            'status' => $p->status,
            'total' => (float) $p->total,
            'tanggal_pesan' => $p->tanggal_pesan?->format('Y-m-d H:i'),
        ];
    }
}