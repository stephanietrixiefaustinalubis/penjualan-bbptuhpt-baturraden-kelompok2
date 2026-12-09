<?php

namespace App\Http\Requests\Pesanan;

use Illuminate\Foundation\Http\FormRequest;

// Modul 3.
class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'metode_pengiriman' => ['required', 'in:ekspedisi,ambil_sendiri'],
            'alamat_kirim' => ['required_if:metode_pengiriman,ekspedisi', 'nullable', 'string'],
            'id_ekspedisi' => ['required_if:metode_pengiriman,ekspedisi', 'nullable', 'exists:ekspedisi,id_ekspedisi'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }
}
