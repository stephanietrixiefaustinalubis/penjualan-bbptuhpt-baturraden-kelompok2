<?php

namespace App\Http\Controllers\Permohonan\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Permohonan\KoordinasiRequest;
use App\Http\Requests\Permohonan\SuratBalasanRequest;
use App\Models\Permohonan;
use Illuminate\Http\Request;
// Modul 4. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class PermohonanAdminController extends Controller
{
    /** Daftar permohonan (24). FR-4.6 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('admin.permohonan.index');
    }

    /** Detail permohonan (25). FR-4.6 */
    public function show(Permohonan $permohonan)
    {
        // TODO: lengkapi data untuk view
        return view('admin.permohonan.show', ['item' => $permohonan]);
    }

    /** Terbitkan surat balasan. FR-4.6 */
    public function suratBalasan(SuratBalasanRequest $request, Permohonan $permohonan)
    {
        // TODO: simpan surat_balasan, tahap menjadi surat_balasan
        abort(501, 'Belum diimplementasikan.');
    }

    /** Catat koordinasi petugas. FR-4.7 */
    public function koordinasi(KoordinasiRequest $request, Permohonan $permohonan)
    {
        // TODO: simpan koordinasi_petugas
        abort(501, 'Belum diimplementasikan.');
    }

    /** Unggah kontrak. FR-4.8 */
    public function kontrak(Request $request, Permohonan $permohonan)
    {
        // TODO: simpan kontrak di disk local
        abort(501, 'Belum diimplementasikan.');
    }

    /** Jadwalkan serah terima. FR-4.10 */
    public function serahTerima(Request $request, Permohonan $permohonan)
    {
        // TODO: simpan serah_terima
        abort(501, 'Belum diimplementasikan.');
    }
}
