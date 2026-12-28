<?php

namespace App\Http\Requests\Permohonan;

// Modul 4. Pesan validasi berbahasa Indonesia untuk form permohonan.
trait PesanIndonesia
{
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'alasan.required_if' => 'Alasan wajib diisi kalau permohonan ditolak.',
            'file_bukti.required_if' => 'Bukti transfer wajib diunggah.',
            'accepted' => ':Attribute wajib dicentang.',
            'in' => 'Pilihan :attribute tidak dikenal.',
            'exists' => ':Attribute tidak ditemukan.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'numeric' => ':Attribute harus berupa angka.',
            'date' => ':Attribute harus berupa tanggal.',
            'after' => ':Attribute harus setelah waktu sekarang.',
            'file' => ':Attribute harus berupa berkas.',
            'image' => ':Attribute harus berupa gambar.',
            'mimes' => ':Attribute harus berformat :values.',
            'uploaded' => ':Attribute gagal diunggah. Periksa ukurannya.',
            'array' => ':Attribute tidak valid.',
            'min.numeric' => ':Attribute minimal :min.',
            'max.numeric' => ':Attribute maksimal :max.',
            'max.string' => ':Attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'max.array' => ':Attribute maksimal :max berkas.',
        ];
    }
}