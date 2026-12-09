<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Modul 3. TODO: batasi authorize() sesuai peran setelah login selesai.
class UpdatePesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_ekspedisi' => ['nullable', 'exists:ekspedisi,id_ekspedisi'],
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:255'],
            'alamat_kirim' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
            'metode_pengiriman' => ['required', 'in:ekspedisi,ambil_sendiri'],
        ];
    }
}
