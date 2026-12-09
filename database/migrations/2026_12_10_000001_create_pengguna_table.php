<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 1 - tabel pengguna. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->string('nama_lengkap');
            $table->string('no_hp');
            $table->string('email');
            $table->string('kota_kabupaten')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kata_sandi');
            $table->enum('peran', ['pelanggan', 'admin', 'petugas'])->default('pelanggan'); // SESUAIKAN nilai enum dengan kebutuhan
            $table->string('bagian')->nullable();
            $table->enum('status_akun', ['aktif', 'nonaktif'])->default('aktif'); // SESUAIKAN nilai enum dengan kebutuhan
            $table->dateTime('tanggal_daftar')->useCurrent();
            $table->unique('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
