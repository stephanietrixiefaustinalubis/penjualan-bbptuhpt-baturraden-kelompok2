git restore database/migrations/2026_12_09_151316_create_ekspedisi_table.php<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel utama: satu baris per permohonan
        Schema::create('permohonan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->nullable()->unique();

            // Penghubung ke tabel teman (tanpa foreign key dulu)
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('produk_id')->nullable()->index();
            $table->unsignedBigInteger('diajukan_ulang_dari')->nullable();

            // Isi permohonan (langkah 4 form)
            $table->string('jenis', 10)->index();            // bibit | hijauan
            $table->unsignedInteger('jumlah')->nullable();
            $table->string('satuan', 10)->nullable();        // ekor | kg | polibag
            $table->string('jenis_kelamin', 10)->nullable(); // betina | jantan
            $table->string('umur', 30)->nullable();
            $table->string('berat', 30)->nullable();
            $table->text('catatan')->nullable();

            // Data diri (langkah 2 form)
            $table->string('nama_pemohon')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();

            $table->string('status', 30)->default('draf')->index();

            // Tahap 2: surat balasan
            $table->dateTime('dikirim_at')->nullable();
            $table->date('batas_surat_balasan')->nullable();
            $table->dateTime('surat_balasan_at')->nullable();
            $table->string('surat_balasan_path')->nullable();
            $table->text('alasan_penolakan')->nullable();

            // Tahap 3: koordinasi petugas
            $table->date('batas_koordinasi')->nullable();
            $table->dateTime('dihubungi_at')->nullable();
            $table->unsignedInteger('stok_tersedia')->nullable();
            $table->dateTime('tanggal_pengambilan')->nullable();
            $table->text('catatan_koordinasi')->nullable();

            // Tahap 4: kontrak dan e-billing
            $table->unsignedBigInteger('nilai_kontrak')->nullable();
            $table->string('kontrak_path')->nullable();
            $table->dateTime('kontrak_ditandatangani_at')->nullable();
            $table->string('kode_ebilling', 20)->nullable()->unique();
            $table->dateTime('dibayar_at')->nullable();
            $table->string('metode_bayar', 20)->nullable(); // pos | bank | marketplace

            // Tahap 5: serah terima
            $table->dateTime('serah_terima_at')->nullable();
            $table->json('dokumen_diserahkan')->nullable();
            $table->dateTime('diterima_pemohon_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
        });

        // 2. Berkas unggahan: KTP, surat rekomendasi, surat perkumpulan, foto kandang
        Schema::create('permohonan_berkas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_id')
                ->constrained('permohonan')
                ->cascadeOnDelete();
            $table->string('tipe', 30);   // ktp | surat_rekomendasi | surat_perkumpulan | foto_kandang
            $table->string('path');
            $table->string('nama_asli');
            $table->unsignedInteger('ukuran')->default(0); // dalam byte
            $table->timestamps();

            $table->index(['permohonan_id', 'tipe']);
        });

        // 3. Log kejadian untuk kotak "Linimasa" di halaman admin
        Schema::create('permohonan_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_id')
                ->constrained('permohonan')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('aktor_id')->nullable()->index();
            $table->string('peristiwa', 60);
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        // Urutan terbalik: tabel anak dihapus lebih dulu
        Schema::dropIfExists('permohonan_log');
        Schema::dropIfExists('permohonan_berkas');
        Schema::dropIfExists('permohonan');
    }
};