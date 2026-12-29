
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement(
                'ALTER TABLE "varian_harga"
                 ALTER COLUMN "jenis_kelamin" DROP NOT NULL'
            );

            return;
        }

        Schema::table('varian_harga', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['jantan', 'betina'])
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement(
                'ALTER TABLE "varian_harga"
                 ALTER COLUMN "jenis_kelamin" SET NOT NULL'
            );

            return;
        }

        Schema::table('varian_harga', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['jantan', 'betina'])
                ->nullable(false)
                ->change();
        });
    }
};
