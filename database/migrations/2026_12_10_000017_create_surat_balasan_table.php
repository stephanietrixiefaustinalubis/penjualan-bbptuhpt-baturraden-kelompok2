<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 4 - tabel surat_balasan. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_balasan', function (Blueprint $table) {
            $table->id('id_surat');
            $table->foreignId('id_permohonan')->constrained('permohonan', 'id_permohonan');
            $table->foreignId('id_petugas')->nullable()->constrained('pengguna', 'id_pengguna');
            $table->enum('keputusan', ['disetujui', 'ditolak']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->text('alasan')->nullable();
            $table->string('nama_file')->nullable();
            $table->date('tanggal_terbit')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_balasan');
    }
};
