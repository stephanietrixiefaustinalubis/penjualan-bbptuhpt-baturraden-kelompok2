<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

class SerahTerimaRequest extends FormRequest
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
            'jadwal' => ['required', 'date', 'after:now'],
            'lokasi' => ['required', 'string', 'max:255'],
            'dokumen_diterima' => ['nullable', 'string', 'max:500'],
        ];
    }
}