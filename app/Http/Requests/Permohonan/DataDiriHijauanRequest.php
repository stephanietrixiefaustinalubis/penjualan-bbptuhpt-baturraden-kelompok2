<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

class DataDiriHijauanRequest extends FormRequest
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
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            // KTP yang sudah diunggah tidak wajib diunggah ulang.
            'ktp' => [session('permohonan_hijauan.berkas.ktp') ? 'nullable' : 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }
}