<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

// Modul 4.
class PermohonanHijauanRequest extends FormRequest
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
            'satuan' => ['required', 'in:kg'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'berkas' => ['required', 'array', 'min:1'],
            'berkas.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ];
    }
}
