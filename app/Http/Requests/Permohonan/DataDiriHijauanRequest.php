<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

class DataDiriHijauanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // peran sudah dijaga middleware di routes/permohonan.php
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'id_produk' => ['required', 'integer'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }
}