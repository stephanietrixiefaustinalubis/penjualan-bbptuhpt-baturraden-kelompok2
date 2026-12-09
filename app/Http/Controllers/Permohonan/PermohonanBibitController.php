<?php

namespace App\Http\Controllers\Permohonan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Permohonan\PermohonanBibitRequest;
// Modul 4. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class PermohonanBibitController extends Controller
{
    /** Langkah 1 syarat (12-permohonan-1-syarat). FR-4.1 */
    public function syarat()
    {
        // TODO: lengkapi data untuk view
        return view('permohonan.bibit.syarat');
    }

    /** Langkah 2 data diri (12-permohonan-2-data-diri) */
    public function dataDiri()
    {
        // TODO: lengkapi data untuk view
        return view('permohonan.bibit.data_diri');
    }

    /** Langkah 3 unggah berkas (12-permohonan-3-kelengkapan). FR-4.3 */
    public function kelengkapan()
    {
        // TODO: lengkapi data untuk view
        return view('permohonan.bibit.kelengkapan');
    }

    /** Langkah 4 ringkasan (12-permohonan-4-pengajuan) */
    public function pengajuan()
    {
        // TODO: lengkapi data untuk view
        return view('permohonan.bibit.pengajuan');
    }

    /** Kirim permohonan bibit. FR-4.3, FR-4.4 */
    public function store(PermohonanBibitRequest $request)
    {
        // TODO: simpan permohonan jenis='bibit' + berkas_permohonan, lalu redirect ke permohonan.terkirim
        abort(501, 'Belum diimplementasikan.');
    }
}
