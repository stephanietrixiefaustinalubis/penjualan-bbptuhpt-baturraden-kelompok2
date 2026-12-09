<?php

namespace App\Http\Controllers\Pengguna\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
// Modul 1. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class PelangganController extends Controller
{
    /** Daftar pelanggan (31). FR-1.7 */
    public function index()
    {
        // TODO: lengkapi data untuk view
        return view('admin.pelanggan.index');
    }

    /** Detail pelanggan (32). FR-1.7 */
    public function show(Pengguna $pengguna)
    {
        // TODO: lengkapi data untuk view
        return view('admin.pelanggan.show', ['item' => $pengguna]);
    }

    /** Aktifkan atau nonaktifkan. FR-1.8 */
    public function update(Request $request, Pengguna $pengguna)
    {
        // TODO: ubah status_akun, bukan hapus data
        abort(501, 'Belum diimplementasikan.');
    }

    /** Hapus pelanggan. FR-1.8. Riwayat pesanan tetap tersimpan */
    public function destroy(Pengguna $pengguna)
    {
        // TODO: pastikan relasi pesanan tidak ikut terhapus
        abort(501, 'Belum diimplementasikan.');
    }
}
