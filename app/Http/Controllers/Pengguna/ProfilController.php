<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pengguna\UbahProfilRequest;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('profil.edit', ['item' => auth()->user()]);
    }

    public function update(UbahProfilRequest $request)
    {
        // validated() hanya berisi kolom yang lolos aturan, jadi aman dipakai forceFill
        // (tidak bergantung pada $fillable di model Pengguna).
        $data = $request->validated();

        // Kata sandi kosong berarti tidak diganti. Kalau diisi, cast 'hashed' di model Pengguna yang meng-hash.
        if (empty($data['kata_sandi'])) {
            unset($data['kata_sandi']);
        }

        $request->user()->forceFill($data)->save();

        return redirect()->route('profil.edit')->with('sukses', 'Profil berhasil diperbarui.');
    }
}