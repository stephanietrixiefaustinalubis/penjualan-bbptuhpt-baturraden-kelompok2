<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;

// Modul 3.
class UnggahBuktiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'metode' => ['required', 'in:transfer,cod'],
            'file_bukti' => ['required_if:metode,transfer', 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'metode.required' => 'Pilih cara bayar dulu.',
            'metode.in' => 'Cara bayar tidak dikenal.',
            'file_bukti.required_if' => 'Unggah bukti transfer dulu.',
            'file_bukti.file' => 'Bukti transfer harus berupa file.',
            'file_bukti.uploaded' => 'Bukti transfer gagal diunggah. Ukuran maksimal 2 MB.',
            'file_bukti.mimes' => 'Bukti transfer harus JPG, PNG, atau PDF.',
            'file_bukti.max' => 'Ukuran bukti transfer maksimal 2 MB.',
            'keterangan.max' => 'Keterangan maksimal 255 huruf.',
        ];
    }
}