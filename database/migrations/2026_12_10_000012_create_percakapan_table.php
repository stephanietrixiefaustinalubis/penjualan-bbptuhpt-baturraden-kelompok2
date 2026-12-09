<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 1 - tabel percakapan. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('percakapan', function (Blueprint $table) {
            $table->id('id_percakapan');
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna');
            $table->foreignId('id_pesanan')->nullable()->constrained('pesanan', 'id_pesanan');
            $table->dateTime('terakhir_diperbarui')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('percakapan');
    }
};
