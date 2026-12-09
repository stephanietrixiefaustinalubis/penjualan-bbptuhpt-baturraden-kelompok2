<?php

namespace App\Http\Controllers\Pesanan\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\SimpanEkspedisiRequest;
use App\Models\Ekspedisi;
// Modul 3. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class EkspedisiController extends Controller
{
    /** Kelola ekspedisi (36). FR-3.13 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('admin.ekspedisi.index');
    }

    /** Tambah layanan. FR-3.13 */
    public function store(SimpanEkspedisiRequest $request)
    {
        // TODO: simpan ekspedisi
        abort(501, 'Belum diimplementasikan.');
    }

    /** Ubah layanan. FR-3.13 */
    public function update(SimpanEkspedisiRequest $request, Ekspedisi $ekspedisi)
    {
        // TODO: update ekspedisi
        abort(501, 'Belum diimplementasikan.');
    }

    /** Hapus layanan. FR-3.13 */
    public function destroy(Ekspedisi $ekspedisi)
    {
        // TODO: utamakan status_aktif = false bila sudah dipakai pesanan
        abort(501, 'Belum diimplementasikan.');
    }
}
