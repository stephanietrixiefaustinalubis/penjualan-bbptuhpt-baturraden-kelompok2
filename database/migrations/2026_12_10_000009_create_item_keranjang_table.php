<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 3 - tabel item_keranjang. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_keranjang', function (Blueprint $table) {
            $table->id('id_item');
            $table->foreignId('id_keranjang')->constrained('keranjang', 'id_keranjang');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk');
            $table->string('ukuran')->nullable();
            $table->string('rasa')->nullable();
            $table->unsignedInteger('jumlah');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_keranjang');
    }
};
