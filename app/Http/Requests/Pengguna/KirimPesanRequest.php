<?php

namespace App\Http\Requests\Pengguna;

use Illuminate\Foundation\Http\FormRequest;

// Modul 1.
class KirimPesanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'isi' => ['required', 'string', 'max:2000'],
            'id_pesanan' => ['nullable', 'exists:pesanan,id_pesanan'],
        ];
    }
}
