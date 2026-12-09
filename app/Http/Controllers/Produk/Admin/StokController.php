<?php

namespace App\Http\Controllers\Produk\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\TambahStokRequest;
use App\Services\Produk\StokService;
// Modul 2. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class StokController extends Controller
{
    /** Stok dan riwayatnya (29). FR-2.8 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('admin.stok.index');
    }

    /** Tambah stok masuk. FR-2.8, FR-2.9 */
    public function store(TambahStokRequest $request, StokService $stok)
    {
        // TODO: panggil $stok->tambahStok(...). Jangan update kolom stok langsung
        abort(501, 'Belum diimplementasikan.');
    }
}
