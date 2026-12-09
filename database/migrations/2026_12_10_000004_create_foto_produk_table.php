<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 2 - tabel foto_produk. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_produk', function (Blueprint $table) {
            $table->id('id_foto');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk');
            $table->string('nama_file')->nullable();
            $table->unsignedInteger('urutan')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_produk');
    }
};
