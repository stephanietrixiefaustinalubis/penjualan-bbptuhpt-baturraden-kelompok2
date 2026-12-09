<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 2 - tabel riwayat_stok. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_stok', function (Blueprint $table) {
            $table->id('id_riwayat');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk');
            $table->foreignId('id_petugas')->nullable()->constrained('pengguna', 'id_pengguna');
            $table->enum('jenis', ['masuk', 'keluar', 'kembali']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->unsignedInteger('jumlah');
            $table->date('tanggal')->nullable();
            $table->string('referensi')->nullable();
            $table->text('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_stok');
    }
};
