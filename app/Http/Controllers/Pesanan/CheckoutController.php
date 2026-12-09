<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\CheckoutRequest;
use App\Services\Produk\StokService;
// Modul 3. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class CheckoutController extends Controller
{
    /** Form checkout (05). FR-3.2 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('pesanan.checkout');
    }

    /** Buat pesanan. FR-3.3, FR-3.4 */
    public function store(CheckoutRequest $request, StokService $stok)
    {
        // TODO: cek stok, buat pesanan + item_pesanan, panggil $stok->potongStok(), semuanya dalam satu transaction
        abort(501, 'Belum diimplementasikan.');
    }
}
