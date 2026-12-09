<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 3 - tabel pembayaran. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->string('kode_transaksi');
            $table->foreignId('id_pesanan')->nullable()->constrained('pesanan', 'id_pesanan');
            $table->foreignId('id_permohonan')->nullable()->constrained('permohonan', 'id_permohonan');
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna');
            $table->foreignId('id_petugas')->nullable()->constrained('pengguna', 'id_pengguna');
            $table->enum('jenis', ['pesanan', 'permohonan']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->enum('metode', ['transfer', 'cod']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->decimal('jumlah', 12, 2)->default(0);
            $table->string('file_bukti')->nullable();
            $table->enum('status', ['menunggu', 'lunas', 'ditolak'])->default('menunggu'); // SESUAIKAN nilai enum dengan kebutuhan
            $table->dateTime('waktu_bayar')->nullable();
            $table->text('keterangan')->nullable();
            $table->unique('kode_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
