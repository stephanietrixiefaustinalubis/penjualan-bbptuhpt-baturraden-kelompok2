<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 2 - tabel varian_harga. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('varian_harga', function (Blueprint $table) {
            $table->id('id_varian');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk');
            $table->enum('jenis_kelamin', ['jantan', 'betina']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->string('rentang_umur')->nullable();
            $table->string('rentang_berat')->nullable();
            $table->string('ukuran')->nullable();
            $table->string('rasa')->nullable();
            $table->decimal('harga', 12, 2)->default(0);
            $table->decimal('tambahan_harga', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varian_harga');
    }
};
