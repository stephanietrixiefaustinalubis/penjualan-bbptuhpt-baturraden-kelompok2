<?php

namespace App\Http\Controllers\Produk;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

// Modul 2. Katalog dan detail produk (wireframe 02 dan detail-*, FR-2.1 sampai FR-2.4).
class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $idKategori = (int) $request->query('kategori');
        $cari = trim((string) $request->query('cari'));

        $items = Produk::with(['kategori', 'varianHarga', 'fotoProduk' => fn ($q) => $q->orderBy('urutan')])
            ->where('status_aktif', true)
            ->when($idKategori, fn ($q) => $q->where('id_kategori', $idKategori))
            ->when($cari !== '', fn ($q) => $q->where('nama_produk', 'like', "%{$cari}%"))
            ->orderBy('nama_produk')
            ->paginate(9)
            ->withQueryString();

        return view('produk.katalog', [
            'items' => $items,
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
            'idKategori' => $idKategori,
            'cari' => $cari,
        ]);
    }

    public function show(Produk $produk)
    {
        // Produk nonaktif dianggap tidak ada bagi pengunjung.
        abort_unless($produk->status_aktif, 404);

        $produk->load(['kategori', 'varianHarga', 'fotoProduk' => fn ($q) => $q->orderBy('urutan')]);

        return view('produk.detail', ['item' => $produk]);
    }
}