<?php

namespace App\Http\Requests\Pengguna;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Modul 1. TODO: batasi authorize() sesuai peran setelah login selesai.
class UpdatePenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'max:255', Rule::unique('pengguna', 'email')->ignore($this->route('pengguna')?->getKey(), 'id_pengguna')],
            'kota_kabupaten' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'kata_sandi' => [$this->isMethod('POST') ? 'required' : 'nullable', 'string', 'min:8'],
            'peran' => ['required', 'in:pelanggan,admin,petugas'],
            'bagian' => ['nullable', 'string', 'max:255'],
            'status_akun' => ['required', 'in:aktif,nonaktif'],
        ];
    }
}
