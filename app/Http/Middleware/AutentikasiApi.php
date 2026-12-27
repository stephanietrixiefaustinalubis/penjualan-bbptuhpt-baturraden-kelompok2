<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Login untuk REST API memakai HTTP Basic (email + kata sandi akun website),
 * lalu memeriksa peran. Browser otomatis memunculkan kotak login.
 * Pakai di route: AutentikasiApi::class.':admin,petugas'
 */
class AutentikasiApi
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $masuk = $request->getUser() && Auth::once([
            'email'       => $request->getUser(),
            'password'    => (string) $request->getPassword(),
            'status_akun' => 'aktif',
        ]);

        if (! $masuk) {
            return response()->json(
                ['status' => false, 'pesan' => 'Silakan login dengan email dan kata sandi akunmu.', 'data' => null],
                401,
                ['WWW-Authenticate' => 'Basic realm="API BBPTUHPT"'],
            );
        }

        if (! in_array($request->user()->peran, $peran, true)) {
            return response()->json(
                ['status' => false, 'pesan' => 'Akunmu tidak punya akses ke data ini.', 'data' => null],
                403,
            );
        }

        return $next($request);
    }
}