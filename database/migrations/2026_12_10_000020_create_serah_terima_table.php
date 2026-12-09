<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 4 - tabel serah_terima. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('serah_terima', function (Blueprint $table) {
            $table->id('id_serah_terima');
            $table->foreignId('id_permohonan')->constrained('permohonan', 'id_permohonan');
            $table->dateTime('jadwal')->nullable();
            $table->string('lokasi')->nullable();
            $table->text('dokumen_diterima')->nullable();
            $table->boolean('dikonfirmasi')->default(false);
            $table->date('tanggal_selesai')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serah_terima');
    }
};
