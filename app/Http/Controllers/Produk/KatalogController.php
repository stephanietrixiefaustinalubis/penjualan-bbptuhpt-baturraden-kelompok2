<?php

namespace App\Http\Controllers\Produk;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
// Modul 2. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class KatalogController extends Controller
{
    /** Katalog dan saring kategori (02). FR-2.1 */
    public function index(Request $request)
    {
        // TODO: lengkapi data untuk view
        return view('produk.katalog');
    }

    /** Detail produk (detail-*). FR-2.2 sampai FR-2.4 */
    public function show(Produk $produk)
    {
        // TODO: lengkapi data untuk view
        return view('produk.detail', ['item' => $produk]);
    }
}
