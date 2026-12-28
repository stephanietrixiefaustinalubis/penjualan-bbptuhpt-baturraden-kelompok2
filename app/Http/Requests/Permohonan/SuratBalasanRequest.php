<?php

namespace App\Http\Requests\Permohonan;

use Illuminate\Foundation\Http\FormRequest;

// Modul 4.
class SuratBalasanRequest extends FormRequest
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
            'keputusan' => ['required', 'in:disetujui,ditolak'],
            'alasan' => ['required_if:keputusan,ditolak', 'nullable', 'string'],
            'berkas_surat' => ['nullable', 'file', 'mimes:pdf', 'max:4096'],
            'tanggal_terbit' => ['required', 'date'],
        ];
    }
}
