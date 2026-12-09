<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;

// Modul 3.
class SimpanEkspedisiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'kurir' => ['required', 'string', 'max:100'],
            'layanan' => ['required', 'string', 'max:100'],
            'estimasi' => ['nullable', 'string', 'max:100'],
            'biaya' => ['required', 'numeric', 'min:0'],
            'status_aktif' => ['boolean'],
        ];
    }
}
