<?php

namespace App\Http\Requests\Produk;

use App\Models\VarianHarga;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

// Modul 2.
class SimpanVarianHargaRequest extends FormRequest
{
    private const KUNCI = ['jenis_kelamin', 'rentang_umur', 'rentang_berat', 'ukuran', 'rasa'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'harga' => $this->filled('harga') ? $this->input('harga') : 0,
            'tambahan_harga' => $this->filled('tambahan_harga') ? $this->input('tambahan_harga') : 0,
        ]);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        // Baris tambahan berat (hanya rentang_berat) boleh berharga 0.
        $hanyaBerat = filled($this->input('rentang_berat'))
            && collect(['jenis_kelamin', 'rentang_umur', 'ukuran', 'rasa'])
                ->every(fn ($k) => blank($this->input($k)));

        return [
            'id_produk' => ['required', 'exists:produk,id_produk'],
            'jenis_kelamin' => ['nullable', 'in:jantan,betina'],
            'rentang_umur' => ['nullable', 'string', 'max:100'],
            'rentang_berat' => ['nullable', 'string', 'max:100'],
            'ukuran' => ['nullable', 'string', 'max:100'],
            'rasa' => ['nullable', 'string', 'max:100'],
            'harga' => ['required', 'numeric', $hanyaBerat ? 'min:0' : 'gt:0'],
            'tambahan_harga' => ['numeric', 'min:0'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $query = VarianHarga::where('id_produk', $this->input('id_produk'));

            foreach (self::KUNCI as $kolom) {
                $nilai = $this->input($kolom);
                blank($nilai) ? $query->whereNull($kolom) : $query->where($kolom, $nilai);
            }

            if ($this->route('harga')) {
                $query->whereKeyNot($this->route('harga')->getKey());
            }

            if ($query->exists()) {
                $validator->errors()->add('harga', 'Kombinasi varian ini sudah ada untuk produk tersebut.');
            }
        }];
    }
}