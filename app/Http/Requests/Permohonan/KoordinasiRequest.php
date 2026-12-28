<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

// Modul 4.
class KoordinasiRequest extends FormRequest
{
    use PesanIndonesia;

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'stok_tersedia' => ['required', 'integer', 'min:0'],
            'tanggal_pengambilan' => ['required', 'date'],
            'waktu_dihubungi' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }
}
