<?php

namespace App\Http\Controllers\Produk\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\SimpanKategoriRequest;
use App\Models\Kategori;
// Modul 2. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class KategoriController extends Controller
{
    /** Kelola kategori (35). FR-2.6 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('admin.kategori.index');
    }

    /** Tambah kategori. FR-2.6 */
    public function store(SimpanKategoriRequest $request)
    {
        // TODO: simpan kategori
        abort(501, 'Belum diimplementasikan.');
    }

    /** Ubah kategori. FR-2.6 */
    public function update(SimpanKategoriRequest $request, Kategori $kategori)
    {
        // TODO: update kategori
        abort(501, 'Belum diimplementasikan.');
    }

    /** Hapus kategori. FR-2.6 */
    public function destroy(Kategori $kategori)
    {
        // TODO: tolak bila masih dipakai produk
        abort(501, 'Belum diimplementasikan.');
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }
}
