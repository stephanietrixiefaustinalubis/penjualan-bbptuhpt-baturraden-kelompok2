<?php

namespace Tests\Concerns;

use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

trait BuatPengguna
{
    protected function buatPengguna(array $data = []): Pengguna
    {
        static $urut = 0;
        $urut++;

        // forceCreate: tidak bergantung pada $fillable. Kata sandi di-hash lebih dulu;
        // cast 'hashed' di model tidak menghash ulang nilai yang sudah berupa hash.
        return Pengguna::forceCreate(array_merge([
            'nama_lengkap' => 'Pengguna Tes '.$urut,
            'no_hp' => '08120000'.str_pad((string) $urut, 4, '0', STR_PAD_LEFT),
            'email' => "tes{$urut}@contoh.test",
            'kota_kabupaten' => 'Banyumas',
            'alamat' => 'Jalan Tes No. '.$urut,
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'pelanggan',
            'status_akun' => 'aktif',
        ], $data));
    }

    protected function buatPelanggan(array $data = []): Pengguna
    {
        return $this->buatPengguna(array_merge(['peran' => 'pelanggan'], $data));
    }

    protected function buatAdmin(array $data = []): Pengguna
    {
        return $this->buatPengguna(array_merge(['peran' => 'admin', 'bagian' => 'Pemasaran'], $data));
    }
}