<?php

namespace App\Http\Controllers\Pengguna\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Modul 1. Kerangka: isi sesuai docs/PRD.md dan docs/user-flow.md.
class AuthAdminController extends Controller
{
    /** Masuk admin (20-admin-login). FR-1.9 */
    public function form()
    {
        // TODO: lengkapi data untuk view
        return view('admin.auth.masuk');
    }

    /** Proses masuk admin. FR-1.9 */
    public function masuk(Request $request)
    {
        // TODO: Auth::attempt lalu pastikan peran admin atau petugas
        abort(501, 'Belum diimplementasikan.');
    }

    /** Keluar admin */
    public function keluar(Request $request)
    {
        // TODO: logout lalu redirect ke admin.masuk
        abort(501, 'Belum diimplementasikan.');
    }
}
