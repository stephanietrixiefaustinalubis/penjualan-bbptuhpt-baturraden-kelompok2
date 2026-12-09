<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 3 - tabel ekspedisi. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ekspedisi', function (Blueprint $table) {
            $table->id('id_ekspedisi');
            $table->string('kurir');
            $table->string('layanan');
            $table->string('estimasi')->nullable();
            $table->decimal('biaya', 12, 2)->default(0);
            $table->boolean('status_aktif')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ekspedisi');
    }
};
