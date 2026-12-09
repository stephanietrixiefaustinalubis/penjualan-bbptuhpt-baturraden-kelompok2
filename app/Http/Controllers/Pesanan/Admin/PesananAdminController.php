<?php

namespace App\Http\Controllers\Pesanan\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\Produk\StokService;
use Illuminate\Http\Request;
// Modul 3. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class PesananAdminController extends Controller
{
    /** Daftar pesanan (22). FR-3.10 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('admin.pesanan.index');
    }

    /** Detail pesanan (23). FR-3.10 */
    public function show(Pesanan $pesanan)
    {
        // TODO: lengkapi data untuk view
        return view('admin.pesanan.show', ['item' => $pesanan]);
    }

    /** Setujui pesanan. FR-3.10 */
    public function setujui(Pesanan $pesanan)
    {
        // TODO: status menjadi Disetujui
        abort(501, 'Belum diimplementasikan.');
    }

    /** Tolak pesanan + alasan. FR-3.10 */
    public function tolak(Request $request, Pesanan $pesanan, StokService $stok)
    {
        // TODO: wajib alasan_penolakan, lalu $stok->kembalikanStok()
        abort(501, 'Belum diimplementasikan.');
    }

    /** Isi resi, antrean, estimasi. FR-3.11 */
    public function pengiriman(Request $request, Pesanan $pesanan)
    {
        // TODO: isi no_resi atau no_antrean sesuai metode_pengiriman
        abort(501, 'Belum diimplementasikan.');
    }
}
