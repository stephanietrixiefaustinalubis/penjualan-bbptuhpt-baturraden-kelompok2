<?php

namespace App\Http\Requests\Pengguna;

use Illuminate\Foundation\Http\FormRequest;

// Modul 1.
class StoreDaftarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:pengguna,email'],
            'kota_kabupaten' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'kata_sandi' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}
