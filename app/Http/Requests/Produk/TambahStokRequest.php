<?php

namespace App\Http\Requests\Produk;

use Illuminate\Foundation\Http\FormRequest;

// Modul 2.
class TambahStokRequest extends FormRequest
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
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'aksi' => ['nullable', 'in:tambah,kurang'],
        ];
    }
}