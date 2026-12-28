<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['jantan', 'betina'])->nullable()->change();
            $table->enum('satuan', ['ekor', 'kg', 'polibag'])->change();
        });
    }

    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['jantan', 'betina'])->nullable(false)->change();
            $table->enum('satuan', ['ekor', 'kg'])->change();
        });
    }
};