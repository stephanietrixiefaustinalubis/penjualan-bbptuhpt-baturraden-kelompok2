<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 1 - tabel pesan_chat. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesan_chat', function (Blueprint $table) {
            $table->id('id_pesan');
            $table->foreignId('id_percakapan')->constrained('percakapan', 'id_percakapan');
            $table->foreignId('id_pengirim')->constrained('pengguna', 'id_pengguna');
            $table->text('isi')->nullable();
            $table->dateTime('waktu')->useCurrent();
            $table->boolean('dibaca')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_chat');
    }
};
