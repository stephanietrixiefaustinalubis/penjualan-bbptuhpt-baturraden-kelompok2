<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 2 - tabel produk. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori');
            $table->string('sku');
            $table->string('nama_produk');
            $table->text('deskripsi')->nullable();
            $table->string('jenis_ras')->nullable();
            $table->string('satuan');
            $table->unsignedInteger('stok')->default(0);
            $table->enum('cara_jual', ['pesan', 'permohonan']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->boolean('status_aktif')->default(true);
            $table->unique('sku');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
