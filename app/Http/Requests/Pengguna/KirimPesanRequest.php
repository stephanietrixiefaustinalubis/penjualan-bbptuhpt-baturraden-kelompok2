<?php

namespace App\Http\Requests\Pengguna;

use Illuminate\Foundation\Http\FormRequest;

class KirimPesanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware auth dan PastikanPeran di route
    }

    public function rules(): array
    {
        return [
            'isi' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'isi.required' => 'Tulis pesan dulu sebelum mengirim.',
            'isi.max' => 'Pesan terlalu panjang (maksimal 2000 karakter).',
        ];
    }
}