<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 4 - tabel koordinasi_petugas. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koordinasi_petugas', function (Blueprint $table) {
            $table->id('id_koordinasi');
            $table->foreignId('id_permohonan')->constrained('permohonan', 'id_permohonan');
            $table->foreignId('id_petugas')->nullable()->constrained('pengguna', 'id_pengguna');
            $table->unsignedInteger('stok_tersedia')->nullable();
            $table->date('tanggal_pengambilan')->nullable();
            $table->dateTime('waktu_dihubungi')->nullable();
            $table->text('catatan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koordinasi_petugas');
    }
};
