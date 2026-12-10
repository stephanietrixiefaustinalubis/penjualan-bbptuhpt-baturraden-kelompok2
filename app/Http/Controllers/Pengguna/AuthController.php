<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengguna\MasukRequest;
use App\Http\Requests\Pengguna\StoreDaftarRequest;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /** Halaman Masuk dan Daftar (wireframe 00-masuk) */
    public function form()
    {
        return view('auth.masuk');
    }

    /** Proses masuk: identitas bisa No. HP atau Email */
    public function masuk(MasukRequest $request)
    {
        $data = $request->validated();

        $kolom = filter_var($data['identitas'], FILTER_VALIDATE_EMAIL) ? 'email' : 'no_hp';

        $berhasil = Auth::attempt([
            $kolom        => $data['identitas'],
            'password'    => $data['kata_sandi'],
            'peran'       => 'pelanggan',
            'status_akun' => 'aktif',
        ], $request->boolean('remember'));

        if (! $berhasil) {
            return back()
                ->withErrors(['identitas' => 'No. HP/email atau kata sandi salah, atau akun tidak aktif.'])
                ->onlyInput('identitas');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('beranda'));
    }

    /** Proses registrasi pelanggan */
    public function daftar(StoreDaftarRequest $request)
    {
        $data = $request->validated();

        $pengguna = Pengguna::create([
            'nama_lengkap'   => $data['nama_lengkap'],
            'no_hp'          => $data['no_hp'],
            'email'          => $data['email'] ?? null,
            'kota_kabupaten' => $data['kota_kabupaten'],
            'kata_sandi'     => Hash::make($data['kata_sandi']),
            'peran'          => 'pelanggan',
            'status_akun'    => 'aktif',
        ]);

        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect()->route('beranda')
            ->with('status', 'Pendaftaran berhasil. Selamat datang!');
    }

    /** Proses keluar */
    public function keluar(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk')
            ->with('status', 'Kamu sudah keluar. Sampai jumpa lagi!');
    }
}