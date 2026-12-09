<?php

namespace App\Http\Requests\Pengguna;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Modul 1.
class UbahProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', Rule::unique('pengguna', 'email')->ignore($this->user()?->getKey(), 'id_pengguna')],
            'kota_kabupaten' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'kata_sandi' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }
}
