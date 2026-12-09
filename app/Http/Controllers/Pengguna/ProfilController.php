<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengguna\UbahProfilRequest;
// Modul 1. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class ProfilController extends Controller
{
    /** Lihat dan ubah profil (16-profil). FR-1.4 */
    public function edit()
    {
        // TODO: lengkapi data untuk view
        return view('profil.edit');
    }

    /** Simpan profil dan alamat. FR-1.4 */
    public function update(UbahProfilRequest $request)
    {
        // TODO: update data pengguna yang sedang login
        abort(501, 'Belum diimplementasikan.');
    }
}
