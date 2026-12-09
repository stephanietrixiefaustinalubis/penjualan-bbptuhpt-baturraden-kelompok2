<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 4 - tabel kontrak. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontrak', function (Blueprint $table) {
            $table->id('id_kontrak');
            $table->foreignId('id_permohonan')->constrained('permohonan', 'id_permohonan');
            $table->decimal('nilai_kontrak', 12, 2)->default(0);
            $table->string('nama_file')->nullable();
            $table->boolean('disetujui')->default(false);
            $table->date('tanggal_tanda_tangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontrak');
    }
};
