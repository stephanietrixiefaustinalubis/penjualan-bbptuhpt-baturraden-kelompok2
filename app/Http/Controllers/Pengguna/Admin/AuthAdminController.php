<?php

namespace App\Http\Controllers\Pengguna\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthAdminController extends Controller
{
    private const PERAN_ADMIN = ['admin', 'petugas'];

    /** Halaman Masuk dan Daftar Admin (wireframe 20) */
    public function form()
    {
        if (Auth::check()
            && in_array(Auth::user()->peran, self::PERAN_ADMIN, true)
            && Auth::user()->status_akun === 'aktif') {
            return redirect()->route('admin.ringkasan');
        }

        return view('admin.auth.masuk');
    }

    /** Proses masuk */
    public function masuk(Request $request)
    {
        $data = $request->validate([
            'email'      => ['required', 'string'],
            'kata_sandi' => ['required', 'string'],
        ], [
            'email.required'      => 'Email wajib diisi.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
        ]);

        $berhasil = Auth::attempt([
            'email'       => $data['email'],
            'password'    => $data['kata_sandi'],
            'status_akun' => 'aktif',
            'peran'       => self::PERAN_ADMIN,
        ], $request->boolean('remember'));

        if (! $berhasil) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah, atau akun belum aktif.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.ringkasan'));
    }

    /** Proses ajukan akun petugas */
    public function daftar(Request $request)
    {
        $data = $request->validateWithBag('daftar', [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'no_hp'        => ['required', 'string', 'max:20', 'unique:pengguna,no_hp'],
            'email'        => ['required', 'email', 'max:255', 'unique:pengguna,email'],
            'bagian'       => ['required', 'string', 'max:100'],
            'kata_sandi'   => ['required', 'string', 'min:8', 'regex:/[A-Za-z]/', 'regex:/[0-9]/', 'confirmed'],
            'setuju'       => ['accepted'],
        ], [
            'kata_sandi.min'       => 'Kata sandi minimal 8 karakter.',
            'kata_sandi.regex'     => 'Kata sandi harus kombinasi huruf dan angka.',
            'kata_sandi.confirmed' => 'Ulangi kata sandi tidak sama.',
            'setuju.accepted'      => 'Anda harus menyetujui Syarat & Ketentuan dan Kebijakan Privasi.',
            'no_hp.unique'         => 'No. HP sudah terdaftar.',
            'email.unique'         => 'Email sudah terdaftar.',
        ]);

        Pengguna::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'no_hp'        => $data['no_hp'],
            'email'        => $data['email'],
            'bagian'       => $data['bagian'],
            'kata_sandi'   => Hash::make($data['kata_sandi']),
            'peran'        => 'petugas',
            'status_akun'  => 'nonaktif', // aktif setelah disetujui Administrator utama
        ]);

        return redirect()->route('admin.masuk')
            ->with('status', 'Pengajuan akun terkirim. Akun petugas aktif setelah disetujui Administrator utama. Kami kabari saat akun sudah aktif.');
    }

    /** Proses keluar */
    public function keluar(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.masuk')
            ->with('status', 'Kamu sudah keluar. Sampai jumpa lagi!');
    }
}