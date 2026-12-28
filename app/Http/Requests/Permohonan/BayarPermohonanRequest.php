<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;


class BayarPermohonanRequest extends FormRequest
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
            'metode' => ['required', 'in:transfer,cod'],
            'file_bukti' => ['required_if:metode,transfer', 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }
}