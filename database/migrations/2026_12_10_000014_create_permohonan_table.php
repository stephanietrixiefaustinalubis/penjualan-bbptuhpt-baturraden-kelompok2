<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 4 - tabel permohonan. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan', function (Blueprint $table) {
            $table->id('id_permohonan');
            $table->string('no_permohonan');
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk');
            $table->enum('jenis', ['bibit', 'hijauan']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->unsignedInteger('jumlah');
            $table->enum('satuan', ['ekor', 'kg']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->enum('jenis_kelamin', ['jantan', 'betina']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->string('umur')->nullable();
            $table->text('catatan')->nullable();
            $table->enum('tahap', ['pengajuan', 'surat_balasan', 'koordinasi', 'kontrak', 'pembayaran', 'serah_terima', 'selesai'])->default('pengajuan'); // SESUAIKAN nilai enum dengan kebutuhan
            $table->enum('status', ['diproses', 'disetujui', 'ditolak', 'dibatalkan', 'selesai'])->default('diproses'); // SESUAIKAN nilai enum dengan kebutuhan
            $table->dateTime('tanggal_kirim')->useCurrent();
            $table->date('batas_surat_balasan')->nullable();
            $table->unique('no_permohonan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan');
    }
};
