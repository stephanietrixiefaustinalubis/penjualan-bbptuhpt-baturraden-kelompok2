<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Modul 4. TODO: batasi authorize() sesuai peran setelah login selesai.
class UpdatePermohonanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_produk' => ['required', 'exists:produk,id_produk'],
            'jenis' => ['required', 'in:bibit,hijauan'],
            'jumlah' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'in:ekor,kg'],
            'jenis_kelamin' => ['required', 'in:jantan,betina'],
            'umur' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ];
    }
}
