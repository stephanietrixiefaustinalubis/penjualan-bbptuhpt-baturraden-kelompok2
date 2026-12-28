<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

class PermohonanHijauanRequest extends FormRequest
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
            'id_produk' => ['required', 'integer'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'benar' => ['accepted'],
        ];
    }
}