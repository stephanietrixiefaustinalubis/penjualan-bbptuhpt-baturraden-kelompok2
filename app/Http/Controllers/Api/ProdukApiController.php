<?php

namespace App\Http\Controllers\Api;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Modul 2. Katalog produk untuk REST API (hanya baca, tanpa login).
class ProdukApiController extends ApiController
{
    /** GET /api/produk?cari=&kategori=&tersedia=1&urut=terbaru|nama&halaman=&per_halaman= */
    public function index(Request $request): JsonResponse
    {
        if ($salah = $this->periksa($request, [
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'integer', 'min:1'],
            'tersedia' => ['nullable', 'in:1'],
            'urut' => ['nullable', 'in:terbaru,nama'],
        ])) {
            return $salah;
        }

        $cari = trim((string) $request->query('cari'));

        $hasil = Produk::with(['kategori', 'varianHarga', 'fotoProduk' => fn ($q) => $q->orderBy('urutan')])
            ->where('status_aktif', true)
            ->when($request->query('kategori'), fn ($q, $id) => $q->where('id_kategori', $id))
            ->when($cari !== '', fn ($q) => $q->where('nama_produk', 'like', "%{$cari}%"))
            ->when($request->query('tersedia'), fn ($q) => $q->where('stok', '>', 0))
            ->when(
                $request->query('urut') === 'nama',
                fn ($q) => $q->orderBy('nama_produk'),
                fn ($q) => $q->orderByDesc('id_produk'),
            )
            ->paginate($this->perHalaman($request), ['*'], 'halaman');

        return $this->daftar('Daftar produk', $hasil, fn (Produk $p) => $this->ringkas($p));
    }

    /** GET /api/produk/{id}: produk nonaktif dianggap tidak ada. */
    public function show(int $id): JsonResponse
    {
        $produk = Produk::with(['kategori', 'varianHarga', 'fotoProduk' => fn ($q) => $q->orderBy('urutan')])
            ->where('status_aktif', true)
            ->find($id);

        if (! $produk) {
            return $this->tidakAda('Produk tidak ditemukan');
        }

        return $this->detail('Detail produk', array_merge($this->ringkas($produk), [
            'deskripsi' => $produk->deskripsi,
            'jenis_ras' => $produk->jenis_ras,
            'foto' => $produk->fotoProduk->map(fn ($f) => asset('storage/'.$f->nama_file))->values()->all(),
            'varian' => $produk->varianHarga->map(fn ($v) => [
                'jenis_kelamin' => $v->jenis_kelamin,
                'rentang_umur' => $v->rentang_umur,
                'rentang_berat' => $v->rentang_berat,
                'ukuran' => $v->ukuran,
                'rasa' => $v->rasa,
                'harga' => (float) ($v->harga + $v->tambahan_harga),
            ])->values()->all(),
        ]));
    }

    /** GET /api/kategori */
    public function kategori(): JsonResponse
    {
        return $this->detail('Daftar kategori', Kategori::orderBy('id_kategori')->get()
            ->map(fn ($k) => ['id' => $k->id_kategori, 'nama' => $k->nama_kategori])
            ->all());
    }

    /** Bentuk ringkas satu produk, dipakai di daftar dan detail. */
    private function ringkas(Produk $p): array
    {
        $foto = $p->fotoProduk->first();

        return [
            'id' => $p->id_produk,
            'sku' => $p->sku,
            'nama' => $p->nama_produk,
            'kategori' => $p->kategori?->nama_kategori,
            'satuan' => $p->satuan,
            'stok' => (int) $p->stok,
            'cara_jual' => $p->cara_jual,
            'harga_mulai' => $p->varianHarga->isNotEmpty()
                ? (float) $p->varianHarga->min(fn ($v) => $v->harga + $v->tambahan_harga)
                : null,
            'foto' => $foto ? asset('storage/'.$foto->nama_file) : null,
        ];
    }
}