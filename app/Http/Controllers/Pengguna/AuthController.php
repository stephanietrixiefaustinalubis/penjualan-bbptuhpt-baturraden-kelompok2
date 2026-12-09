<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengguna\StoreDaftarRequest;
use Illuminate\Http\Request;
// Modul 1. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class AuthController extends Controller
{
    /** Halaman masuk dan daftar (00-masuk) */
    public function form()
    {
        // TODO: lengkapi data untuk view
        return view('auth.masuk');
    }

    /** Proses masuk. Tolak akun nonaktif. FR-1.2 */
    public function masuk(Request $request)
    {
        // TODO: validasi lewat MasukRequest, Auth::attempt, cek status_akun
        abort(501, 'Belum diimplementasikan.');
    }

    /** Registrasi pelanggan. FR-1.1 */
    public function daftar(StoreDaftarRequest $request)
    {
        // TODO: buat Pengguna peran=pelanggan status_akun=aktif, lalu login
        abort(501, 'Belum diimplementasikan.');
    }

    /** Keluar (00-keluar-konfirmasi). FR-1.2 */
    public function keluar(Request $request)
    {
        // TODO: Auth::logout, invalidate session, redirect ke masuk
        abort(501, 'Belum diimplementasikan.');
    }
}
