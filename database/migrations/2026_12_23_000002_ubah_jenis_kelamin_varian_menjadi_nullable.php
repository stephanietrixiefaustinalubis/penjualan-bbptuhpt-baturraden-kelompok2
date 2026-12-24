<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Produk olahan dan hijauan tidak punya jenis kelamin, jadi kolomnya harus boleh kosong.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('varian_harga', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['jantan', 'betina'])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('varian_harga', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['jantan', 'betina'])->nullable(false)->change();
        });
    }
};