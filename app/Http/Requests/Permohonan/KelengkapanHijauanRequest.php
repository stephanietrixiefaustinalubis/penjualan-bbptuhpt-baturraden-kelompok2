<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

// Modul 4. Langkah 3 alur hijauan.
class KelengkapanHijauanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // peran sudah dijaga middleware di routes/permohonan.php
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        // Berkas yang sudah pernah diunggah tidak wajib diunggah ulang.
        $wajib = fn (string $nama) => session("permohonan_hijauan.berkas.{$nama}") ? 'nullable' : 'required';

        return [
            'surat_permohonan' => [$wajib('surat_permohonan'), 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'ktp' => [$wajib('ktp'), 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'perkumpulan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'kandang' => [$wajib('kandang'), 'array', 'max:5'],
            'kandang.*' => ['file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}