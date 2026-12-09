<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi akses berdasarkan kolom `peran` di tabel pengguna.
 * Pakai di route: PastikanPeran::class.':admin,petugas'
 * Pemilik: Modul 1 (Anggota 1).
 */
class PastikanPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $pengguna = $request->user();

        if (! $pengguna || ! in_array($pengguna->peran, $peran, true)) {
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }

        if ($pengguna->status_akun !== 'aktif') {
            abort(403, 'Akun Anda dinonaktifkan.');
        }

        return $next($request);
    }
}
