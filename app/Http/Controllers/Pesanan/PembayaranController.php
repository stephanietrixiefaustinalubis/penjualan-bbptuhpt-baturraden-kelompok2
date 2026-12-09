<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\UnggahBuktiRequest;
use App\Models\Pesanan;
use App\Services\Pesanan\PembayaranService;
// Modul 3. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class PembayaranController extends Controller
{
    /** Halaman bayar: transfer, COD, atau kedaluwarsa (07). FR-3.5, FR-3.6 */
    public function show(Pesanan $pesanan)
    {
        // TODO: pilih view pembayaran.form, pembayaran.cod, atau pembayaran.kedaluwarsa sesuai metode dan batas_bayar
        abort(501, 'Belum diimplementasikan.');
    }

    /** Unggah bukti transfer. FR-3.5 */
    public function store(UnggahBuktiRequest $request, Pesanan $pesanan, PembayaranService $bayar)
    {
        // TODO: simpan berkas di disk local, lalu $bayar->buatPembayaran()
        abort(501, 'Belum diimplementasikan.');
    }
}
