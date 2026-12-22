<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// Akun contoh untuk testing: 1 admin, 1 pelanggan.
class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['email' => 'admin@bbptuhpt.test'],
            [
                'nama_lengkap' => 'Administrator',
                'no_hp'        => '081256340091',
                'kata_sandi'   => Hash::make('password123'),
                'peran'        => 'admin',
                'bagian'       => 'Administrator utama',
                'status_akun'  => 'aktif',
            ]
        );

        Pengguna::updateOrCreate(
            ['email' => 'budi@contoh.test'],
            [
                'nama_lengkap'   => 'Budi Santoso',
                'no_hp'          => '081345678901',
                'kota_kabupaten' => 'Kota Batu',
                'alamat'         => 'Jl. Raya Batu No. 45, Kota Batu',
                'kata_sandi'     => Hash::make('password123'),
                'peran'          => 'pelanggan',
                'status_akun'    => 'aktif',
            ]
        );
    }
}