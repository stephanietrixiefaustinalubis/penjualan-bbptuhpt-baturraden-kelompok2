<?php

namespace App\Http\Requests\Pengguna;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validasi form tambah dan ubah pelanggan oleh admin. */
class SimpanPelangganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // peran sudah dijaga middleware di routes/pengguna.php
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['no_hp' => preg_replace('/\D+/', '', (string) $this->input('no_hp'))]);
    }

    public function rules(): array
    {
        $pelanggan = $this->route('pengguna'); // null saat tambah
        $abaikan = $pelanggan?->getKey();

        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'regex:/^[0-9]{9,15}$/', Rule::unique('pengguna', 'no_hp')->ignore($abaikan, 'id_pengguna')],
            'email' => ['required', 'email', 'max:255', Rule::unique('pengguna', 'email')->ignore($abaikan, 'id_pengguna')],
            'kota_kabupaten' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            // Saat ubah, kata sandi boleh dikosongkan (artinya tidak diganti).
            'kata_sandi' => [$pelanggan ? 'nullable' : 'required', 'string', 'min:8', 'regex:/[A-Za-z]/', 'regex:/[0-9]/', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'no_hp.regex' => 'No. HP harus berupa angka (9-15 digit).',
            'no_hp.unique' => 'No. HP sudah terdaftar.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'kata_sandi.min' => 'Kata sandi minimal 8 karakter.',
            'kata_sandi.regex' => 'Kata sandi harus kombinasi huruf dan angka.',
            'kata_sandi.confirmed' => 'Ulangi kata sandi tidak sama.',
        ];
    }

    public function attributes(): array
    {
        return ['nama_lengkap' => 'Nama lengkap', 'no_hp' => 'No. HP', 'email' => 'Email', 'kota_kabupaten' => 'Kota/kabupaten', 'kata_sandi' => 'Kata sandi'];
    }
}