<?php

namespace App\Http\Requests\Pengguna;

use Illuminate\Foundation\Http\FormRequest;

class MasukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $id = trim((string) $this->input('identitas'));

        // Bukan email: anggap No. HP, buang spasi dan tanda "-" ("0812 3456 7890" jadi "081234567890")
        if (! str_contains($id, '@')) {
            $id = preg_replace('/\D+/', '', $id);
        }

        $this->merge(['identitas' => $id]);
    }

    public function rules(): array
    {
        return [
            'identitas'  => ['required', 'string', 'max:255'],
            'kata_sandi' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'identitas.required'  => 'No. HP atau email wajib diisi.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
        ];
    }
}