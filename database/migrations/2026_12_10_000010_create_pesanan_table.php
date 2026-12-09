<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul 3 - tabel pesanan. Sumber skema: docs/db-schema.md (ERD).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->string('no_pesanan');
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna');
            $table->foreignId('id_ekspedisi')->nullable()->constrained('ekspedisi', 'id_ekspedisi');
            $table->string('nama_penerima');
            $table->string('no_hp');
            $table->text('alamat_kirim')->nullable();
            $table->text('catatan')->nullable();
            $table->enum('metode_pengiriman', ['ekspedisi', 'ambil_sendiri']); // SESUAIKAN nilai enum dengan kebutuhan
            $table->decimal('ongkos_kirim', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('status', ['Diproses', 'Disetujui', 'Dibayar', 'Disiapkan', 'Dikirim', 'Selesai', 'Ditolak', 'Dibatalkan'])->default('Diproses'); // SESUAIKAN nilai enum dengan kebutuhan
            $table->text('alasan_penolakan')->nullable();
            $table->string('no_antrean')->nullable();
            $table->string('no_resi')->nullable();
            $table->date('estimasi_tanggal')->nullable();
            $table->enum('jenis_estimasi', ['kirim', 'ambil'])->nullable(); // SESUAIKAN nilai enum dengan kebutuhan
            $table->dateTime('tanggal_pesan')->useCurrent();
            $table->dateTime('batas_bayar')->nullable();
            $table->unique('no_pesanan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
