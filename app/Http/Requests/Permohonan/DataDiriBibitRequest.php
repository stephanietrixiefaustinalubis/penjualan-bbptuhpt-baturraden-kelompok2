<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

class DataDiriBibitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'id_produk' => ['required', 'integer'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'jenis_kelamin' => ['required', 'in:jantan,betina'],
            'umur' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }
}