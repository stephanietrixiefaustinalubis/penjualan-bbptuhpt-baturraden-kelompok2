<?php

namespace App\Http\Requests\Pengguna;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class UbahProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route sudah dilindungi middleware auth
    }

    public function rules(): array
    {
        $idSaya = $this->user()?->getKey();

        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            // No. HP dipakai untuk masuk, jadi tidak boleh sama dengan milik akun lain.
            'no_hp' => ['required', 'string', 'max:20', Rule::unique('pengguna', 'no_hp')->ignore($idSaya, 'id_pengguna')],
            'email' => ['required', 'email', 'max:255', Rule::unique('pengguna', 'email')->ignore($idSaya, 'id_pengguna')],
            'kota_kabupaten' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            // Opsional (kerangka repo: "Ubah kata sandi opsional"). Kosong = tidak diganti.
            'kata_sandi' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'no_hp.unique' => 'No. HP ini sudah dipakai akun lain.',
            'kata_sandi.min' => 'Kata sandi baru minimal 8 karakter.',
            'kata_sandi.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'email.email' => 'Format email belum benar.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'kota_kabupaten.required' => 'Kota atau kabupaten wajib diisi.',
            'email.required' => 'Email wajib diisi.',
        ];
    }
}