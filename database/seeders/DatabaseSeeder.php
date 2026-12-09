<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PenggunaSeeder::class,     // Modul 1
            ProdukSeeder::class,       // Modul 2
            EkspedisiSeeder::class,    // Modul 3
        ]);
    }
}
