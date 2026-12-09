<?php

namespace App\Http\Requests\Produk;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Modul 2.
class SimpanProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'sku' => ['required', 'string', 'max:50', Rule::unique('produk', 'sku')->ignore($this->route('produk')?->getKey(), 'id_produk')],
            'nama_produk' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'jenis_ras' => ['nullable', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:50'],
            'cara_jual' => ['required', 'in:pesan,permohonan'],
            'status_aktif' => ['boolean'],
            'foto' => ['nullable', 'array', 'max:5'],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
