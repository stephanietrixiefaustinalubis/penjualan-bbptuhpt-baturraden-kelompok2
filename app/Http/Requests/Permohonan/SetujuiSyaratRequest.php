<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

class SetujuiSyaratRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'setuju' => ['accepted'],
        ];
    }
}