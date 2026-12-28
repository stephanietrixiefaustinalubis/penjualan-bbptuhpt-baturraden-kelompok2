<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

class KontrakRequest extends FormRequest
{
    use PesanIndonesia;

    public function authorize(): bool
    {
        return true; // peran sudah dijaga middleware di routes/permohonan.php
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'nilai_kontrak' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'berkas' => ['required', 'file', 'mimes:pdf', 'max:4096'],
        ];
    }
}