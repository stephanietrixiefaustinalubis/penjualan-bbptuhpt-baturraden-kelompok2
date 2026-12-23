<?php

namespace App\Http\Controllers\Produk\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\SimpanVarianHargaRequest;
use App\Models\VarianHarga;
// Modul 2. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class VarianHargaController extends Controller
{
    /** Kelola varian harga (30). FR-2.7 */
    public function index()
    {
        // Ambil semua produk beserta kategori dan varian harganya, diurutkan nama produk
        $produk = \App\Models\Produk::with(['kategori', 'varian'])
            ->orderBy('nama_produk')
            ->get();

        return view('admin.harga.index', compact('produk'));
    }

    /** Tambah varian. FR-2.7 */
    public function store(SimpanVarianHargaRequest $request)
    {
        // TODO: simpan varian_harga
        abort(501, 'Belum diimplementasikan.');
    }

    /** Ubah varian. FR-2.7 */
    public function update(SimpanVarianHargaRequest $request, VarianHarga $harga)
    {
        // TODO: update varian_harga
        abort(501, 'Belum diimplementasikan.');
    }

    /** Hapus varian. FR-2.7 */
    public function destroy(VarianHarga $harga)
    {
        // TODO: hapus varian_harga
        abort(501, 'Belum diimplementasikan.');
    }
}
