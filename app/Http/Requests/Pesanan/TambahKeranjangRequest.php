<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;

// Modul 3.
class TambahKeranjangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'id_produk' => ['required', 'exists:produk,id_produk'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'ukuran' => ['nullable', 'string', 'max:100'],
            'rasa' => ['nullable', 'string', 'max:100'],
        ];
    }
}
