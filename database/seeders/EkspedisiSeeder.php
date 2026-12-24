<?php

namespace Database\Seeders;

use App\Models\Ekspedisi;
use Illuminate\Database\Seeder;

// Modul 3. Ongkir diisi manual, tidak ada API kurir.
class EkspedisiSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['JNE', 'REG', '2-4 hari', 25000],
            ['J&T', 'EZ', '2-4 hari', 27000],
            ['Pos Indonesia', 'Kilat Khusus', '3-5 hari', 22000],
        ];

        foreach ($daftar as [$kurir, $layanan, $estimasi, $biaya]) {
            Ekspedisi::firstOrCreate(compact('kurir', 'layanan'), compact('estimasi', 'biaya'));
        }
    }
}