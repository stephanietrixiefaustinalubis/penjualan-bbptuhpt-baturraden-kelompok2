<?php

namespace App\Http\Requests\Pengguna;

use Illuminate\Foundation\Http\FormRequest;

class StoreDaftarRequest extends FormRequest
{
    // Error ditampung di bag "daftar" agar tab Daftar terbuka lagi saat ada kesalahan
    protected $errorBag = 'daftar';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'no_hp' => preg_replace('/\D+/', '', (string) $this->input('no_hp')),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_lengkap'   => ['required', 'string', 'max:255'],
            'no_hp'          => ['required', 'regex:/^[0-9]{9,15}$/', 'unique:pengguna,no_hp'],
            'email'          => ['required', 'email', 'max:255', 'unique:pengguna,email'],
            'kota_kabupaten' => ['required', 'string', 'max:100'],
            'kata_sandi'     => ['required', 'string', 'min:8', 'regex:/[A-Za-z]/', 'regex:/[0-9]/', 'confirmed'],
            'setuju'         => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.required'   => 'Nama lengkap wajib diisi.',
            'no_hp.required'          => 'No. HP wajib diisi.',
            'no_hp.regex'             => 'No. HP harus berupa angka (9-15 digit).',
            'no_hp.unique'            => 'No. HP sudah terdaftar.',
            'email.required'          => 'Email wajib diisi.',
            'email.email'             => 'Format email tidak valid.',
            'email.unique'            => 'Email sudah terdaftar.',
            'kota_kabupaten.required' => 'Kota/kabupaten wajib diisi.',
            'kata_sandi.min'          => 'Kata sandi minimal 8 karakter.',
            'kata_sandi.regex'        => 'Kata sandi harus kombinasi huruf dan angka.',
            'kata_sandi.confirmed'    => 'Ulangi kata sandi tidak sama.',
            'setuju.accepted'         => 'Kamu harus menyetujui Syarat & Ketentuan dan Kebijakan Privasi.',
        ];
    }
}