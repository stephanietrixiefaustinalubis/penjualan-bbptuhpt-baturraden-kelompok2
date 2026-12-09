<?php

namespace App\Http\Controllers\Permohonan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Permohonan\PermohonanHijauanRequest;
// Modul 4. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class PermohonanHijauanController extends Controller
{
    /** Langkah 1 syarat (12h-permohonan-1-syarat). FR-4.2 */
    public function syarat()
    {
        // TODO: lengkapi data untuk view
        return view('permohonan.hijauan.syarat');
    }

    /** Langkah 2 data diri (12h-permohonan-2-data-diri) */
    public function dataDiri()
    {
        // TODO: lengkapi data untuk view
        return view('permohonan.hijauan.data_diri');
    }

    /** Langkah 3 unggah berkas (12h-permohonan-3-kelengkapan). FR-4.3 */
    public function kelengkapan()
    {
        // TODO: lengkapi data untuk view
        return view('permohonan.hijauan.kelengkapan');
    }

    /** Langkah 4 ringkasan (12h-permohonan-4-pengajuan) */
    public function pengajuan()
    {
        // TODO: lengkapi data untuk view
        return view('permohonan.hijauan.pengajuan');
    }

    /** Kirim permohonan hijauan. FR-4.3, FR-4.4 */
    public function store(PermohonanHijauanRequest $request)
    {
        // TODO: simpan permohonan jenis='hijauan' + berkas_permohonan, lalu redirect ke permohonan.terkirim
        abort(501, 'Belum diimplementasikan.');
    }
}
