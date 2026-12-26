<?php

namespace App\Http\Controllers\Produk;

use App\Http\Controllers\Controller;
use App\Models\ItemKeranjang;
use App\Models\Kategori;
use App\Models\Produk;
use App\Support\IsiProduk;
use Illuminate\Http\Request;

// Modul 2. Katalog dan detail produk (wireframe 02 dan detail-*, FR-2.1 sampai FR-2.4).
class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $idKategori = (int) $request->query('kategori');
        $cari = trim((string) $request->query('cari'));

        $urut = in_array($request->query('urut'), ['terbaru', 'nama'], true) ? $request->query('urut') : 'kategori';

        $items = Produk::with(['kategori', 'varianHarga', 'fotoProduk' => fn ($q) => $q->orderBy('urutan')])
            ->where('status_aktif', true)
            ->when($idKategori, fn ($q) => $q->where('id_kategori', $idKategori))
            ->when($cari !== '', fn ($q) => $q->where('nama_produk', 'like', "%{$cari}%"))
            ->when($urut === 'kategori', fn ($q) => $q->orderBy('id_kategori')->orderBy('id_produk'))
            ->when($urut === 'terbaru', fn ($q) => $q->orderByDesc('id_produk'))
            ->when($urut === 'nama', fn ($q) => $q->orderBy('nama_produk'))
            ->paginate(9)
            ->withQueryString();

        return view('produk.katalog', [
            'items' => $items,
            'kategori' => Kategori::orderBy('id_kategori')->get(),
            'urut' => $urut,
            'jumlahKeranjang' => (int) ItemKeranjang::whereHas('keranjang', fn ($q) => $q->where('id_pengguna', auth()->id()))->sum('jumlah'),
            'idKategori' => $idKategori,
            'cari' => $cari,
        ]);
    }

    public function show(Produk $produk)
    {
        // Produk nonaktif dianggap tidak ada bagi pengunjung.
        abort_unless($produk->status_aktif, 404);

        $produk->load(['kategori', 'varianHarga', 'fotoProduk' => fn ($q) => $q->orderBy('urutan')]);

        // "Produk Lainnya": urutan dari wireframe bila ada, selain itu tiga produk aktif (sekategori dulu).
        $pilihan = IsiProduk::untuk($produk)['lainnya'] ?? [];
        $lainnya = Produk::with(['kategori', 'varianHarga', 'fotoProduk' => fn ($q) => $q->orderBy('urutan')])
            ->where('status_aktif', true)
            ->when($pilihan, fn ($q) => $q->whereIn('sku', $pilihan),
                fn ($q) => $q->where('id_produk', '!=', $produk->id_produk)
                    ->orderByRaw('id_kategori = ? desc', [$produk->id_kategori])->orderBy('id_produk')->take(3))
            ->get()
            ->sortBy(fn ($p) => array_search($p->sku, $pilihan, true))->values();

        return view('produk.detail', ['item' => $produk, 'lainnya' => $lainnya]);
    }
}