<?php

namespace App\Http\Requests\Produk;

use Illuminate\Foundation\Http\FormRequest;

// Modul 2.
class SimpanVarianHargaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'id_produk' => ['required', 'exists:produk,id_produk'],
            'jenis_kelamin' => ['nullable', 'in:jantan,betina'],
            'rentang_umur' => ['nullable', 'string', 'max:100'],
            'rentang_berat' => ['nullable', 'string', 'max:100'],
            'ukuran' => ['nullable', 'string', 'max:100'],
            'rasa' => ['nullable', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'tambahan_harga' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
