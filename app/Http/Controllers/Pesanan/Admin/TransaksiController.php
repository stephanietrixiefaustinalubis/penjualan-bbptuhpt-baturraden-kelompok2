<?php

namespace App\Http\Controllers\Pesanan\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Services\Pesanan\PembayaranService;
use Illuminate\Http\Request;
// Modul 3. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class TransaksiController extends Controller
{
    /** Daftar pembayaran (26). FR-3.12 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('admin.transaksi.index');
    }

    /** Verifikasi bukti. FR-3.12 */
    public function verifikasi(Pembayaran $pembayaran, PembayaranService $bayar)
    {
        // TODO: $bayar->konfirmasi(), status pesanan menjadi Dibayar
        abort(501, 'Belum diimplementasikan.');
    }

    /** Tolak bukti. FR-3.12 */
    public function tolak(Request $request, Pembayaran $pembayaran, PembayaranService $bayar)
    {
        // TODO: $bayar->tolak() dengan alasan
        abort(501, 'Belum diimplementasikan.');
    }
}
