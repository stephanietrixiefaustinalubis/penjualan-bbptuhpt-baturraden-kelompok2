<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 4 - tabel berkas_permohonan. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berkas_permohonan', function (Blueprint $table) {
            $table->id('id_berkas');
            $table->foreignId('id_permohonan')->constrained('permohonan', 'id_permohonan');
            $table->enum('jenis_berkas', ['surat_permohonan', 'identitas', 'lainnya']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->string('nama_file')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas_permohonan');
    }
};
