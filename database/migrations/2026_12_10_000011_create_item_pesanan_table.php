<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 3 - tabel item_pesanan. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_pesanan', function (Blueprint $table) {
            $table->id('id_item');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk');
            $table->string('ukuran')->nullable();
            $table->string('rasa')->nullable();
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_pesanan');
    }
};
