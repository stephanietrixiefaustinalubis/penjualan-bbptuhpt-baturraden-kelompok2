<?php

namespace App\Http\Requests\Produk;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Modul 2. TODO: batasi authorize() sesuai peran setelah login selesai.
class UpdateProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'sku' => ['required', 'string', 'max:255', Rule::unique('produk', 'sku')->ignore($this->route('produk')?->getKey(), 'id_produk')],
            'nama_produk' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'jenis_ras' => ['nullable', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
            'cara_jual' => ['required', 'in:pesan,permohonan'],
            'status_aktif' => ['boolean'],
        ];
    }
}
