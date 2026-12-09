<?php

namespace App\Http\Requests\Produk;

use Illuminate\Foundation\Http\FormRequest;

// Modul 2.
class SimpanKategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'nama_kategori' => ['required', 'string', 'max:255'],
        ];
    }
}
