<?php

namespace App\Http\Controllers\Produk\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\SimpanProdukRequest;
use App\Models\Produk;
// Modul 2. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class ProdukController extends Controller
{
    /** Daftar produk (27). FR-2.5 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('admin.produk.index');
    }

    /** Form tambah produk. FR-2.5 */
    public function create()
    {
        // TODO: lengkapi data untuk view
        return view('admin.produk.create');
    }

    /** Simpan produk baru. FR-2.5 */
    public function store(SimpanProdukRequest $request)
    {
        // TODO: simpan produk dan foto_produk
        abort(501, 'Belum diimplementasikan.');
    }

    /** Form ubah produk (28). FR-2.5 */
    public function edit(Produk $produk)
    {
        // TODO: lengkapi data untuk view
        return view('admin.produk.edit', ['item' => $produk]);
    }

    /** Simpan perubahan. FR-2.5 */
    public function update(SimpanProdukRequest $request, Produk $produk)
    {
        // TODO: update produk, jangan ubah kolom stok di sini
        abort(501, 'Belum diimplementasikan.');
    }

    /** Hapus atau nonaktifkan produk. FR-2.5 */
    public function destroy(Produk $produk)
    {
        // TODO: utamakan status_aktif = false bila produk sudah pernah dipesan
        abort(501, 'Belum diimplementasikan.');
    }
}
