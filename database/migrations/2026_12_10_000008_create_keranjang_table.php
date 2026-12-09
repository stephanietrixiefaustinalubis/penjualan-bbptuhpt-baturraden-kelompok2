<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 3 - tabel keranjang. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjang', function (Blueprint $table) {
            $table->id('id_keranjang');
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang');
    }
};
