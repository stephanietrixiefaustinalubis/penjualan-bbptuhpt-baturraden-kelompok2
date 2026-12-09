<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\Produk\StokService;
// Modul 3. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class PesananController extends Controller
{
    /** Riwayat pesanan (15). FR-3.9 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('pesanan.index');
    }

    /** Status pesanan (08). FR-3.7 */
    public function show(Pesanan $pesanan)
    {
        // TODO: lengkapi data untuk view
        return view('pesanan.status', ['item' => $pesanan]);
    }

    /** Pesanan berhasil dibuat (06). FR-3.4 */
    public function dibuat(Pesanan $pesanan)
    {
        // TODO: lengkapi data untuk view
        return view('pesanan.dibuat', ['item' => $pesanan]);
    }

    /** Batalkan pesanan. FR-3.8 */
    public function batal(Pesanan $pesanan, StokService $stok)
    {
        // TODO: hanya boleh sebelum Disiapkan. Ubah status lalu $stok->kembalikanStok()
        abort(501, 'Belum diimplementasikan.');
    }
}
