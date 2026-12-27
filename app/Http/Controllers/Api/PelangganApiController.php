<?php

namespace App\Http\Controllers\Api;

use App\Models\Pengguna;
use Illuminate\Http\Request;

/**
 * [API] Pelanggan (khusus admin/petugas)
 *   GET /api/pelanggan?cari=budi&status=aktif&halaman=1&per_halaman=10
 *   GET /api/pelanggan/{id}
 */
class PelangganApiController extends ApiController
{
    public function index(Request $request)
    {
        if ($salah = $this->periksa($request, [
            'cari' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:aktif,nonaktif'],
        ])) {
            return $salah;
        }

        $cari = trim((string) $request->query('cari'));
        $hasil = Pengguna::where('peran', 'pelanggan')
            ->when($request->query('status'), fn ($q, $status) => $q->where('status_akun', $status))
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nama_lengkap', 'like', "%{$cari}%")
                ->orWhere('email', 'like', "%{$cari}%")))
            ->orderBy('id_pengguna')
            ->paginate($this->perHalaman($request), ['*'], 'halaman');

        return $this->daftar('Daftar pelanggan berhasil diambil', $hasil, fn (Pengguna $p) => $this->ringkas($p));
    }

    public function show(string $id)
    {
        $p = Pengguna::where('peran', 'pelanggan')->withCount(['pesanan', 'permohonan'])->find($id);

        if (! $p) {
            return $this->tidakAda("Pelanggan dengan ID {$id} tidak ditemukan");
        }

        return $this->detail('Detail pelanggan berhasil diambil', $this->ringkas($p) + [
            'alamat' => $p->alamat,
            'jumlah_pesanan' => $p->pesanan_count,
            'jumlah_permohonan' => $p->permohonan_count,
        ]);
    }

    // Hanya kolom ini yang dikirim. Kata sandi tidak pernah ikut.
    private function ringkas(Pengguna $p): array
    {
        return [
            'id' => $p->id_pengguna,
            'nama_lengkap' => $p->nama_lengkap,
            'email' => $p->email,
            'no_hp' => $p->no_hp,
            'kota_kabupaten' => $p->kota_kabupaten,
            'status_akun' => $p->status_akun,
        ];
    }
}