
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
                'ALTER TABLE "permohonan"
                 ALTER COLUMN "jenis_kelamin" DROP NOT NULL'
            );

            DB::statement(
                'ALTER TABLE "permohonan"
                 DROP CONSTRAINT IF EXISTS "permohonan_satuan_check"'
            );

            DB::statement(
                'ALTER TABLE "permohonan"
                 ADD CONSTRAINT "permohonan_satuan_check"
                 CHECK ("satuan" IN (\'ekor\', \'kg\', \'polibag\'))'
            );

            return;
        }

        Schema::table('permohonan', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['jantan', 'betina'])
                ->nullable()
                ->change();

            $table->enum('satuan', ['ekor', 'kg', 'polibag'])
                ->change();
        });
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement(
                'ALTER TABLE "permohonan"
                 DROP CONSTRAINT IF EXISTS "permohonan_satuan_check"'
            );

            DB::statement(
                'ALTER TABLE "permohonan"
                 ADD CONSTRAINT "permohonan_satuan_check"
                 CHECK ("satuan" IN (\'ekor\', \'kg\'))'
            );

            DB::statement(
                'ALTER TABLE "permohonan"
                 ALTER COLUMN "jenis_kelamin" SET NOT NULL'
            );

            return;
        }

        Schema::table('permohonan', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['jantan', 'betina'])
                ->nullable(false)
                ->change();

            $table->enum('satuan', ['ekor', 'kg'])
                ->change();
        });
    }
};
