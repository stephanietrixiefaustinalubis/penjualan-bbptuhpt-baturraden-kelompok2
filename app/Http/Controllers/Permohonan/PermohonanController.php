<?php

namespace App\Http\Controllers\Permohonan;

use App\Http\Controllers\Controller;
use App\Models\Permohonan;
// Modul 4. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class PermohonanController extends Controller
{
    /** Permohonan terkirim (13). FR-4.4 */
    public function terkirim(Permohonan $permohonan)
    {
        // TODO: lengkapi data untuk view
        return view('permohonan.terkirim', ['item' => $permohonan]);
    }

    /** Pelacakan tahap (14). FR-4.5 */
    public function show(Permohonan $permohonan)
    {
        // TODO: lengkapi data untuk view
        return view('permohonan.status', ['item' => $permohonan]);
    }

    /** Setujui kontrak. FR-4.8 */
    public function setujuiKontrak(Permohonan $permohonan)
    {
        // TODO: tandai kontrak disetujui lalu lanjut ke pembayaran
        abort(501, 'Belum diimplementasikan.');
    }

    /** Konfirmasi serah terima. FR-4.10 */
    public function konfirmasiSerahTerima(Permohonan $permohonan)
    {
        // TODO: isi dikonfirmasi dan tanggal_selesai, tahap menjadi selesai
        abort(501, 'Belum diimplementasikan.');
    }

    /** Batalkan permohonan. FR-4.11 */
    public function batal(Permohonan $permohonan)
    {
        // TODO: hanya boleh sebelum tahap kontrak
        abort(501, 'Belum diimplementasikan.');
    }
}
