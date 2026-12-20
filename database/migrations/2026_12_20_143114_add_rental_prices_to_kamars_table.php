<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kamars', function (Blueprint $table) {
            $table->decimal('harga_harian', 12, 2)
                ->default(0)->after('harga');

            $table->decimal('harga_mingguan', 12, 2)
                ->default(0)->after('harga_harian');

            $table->decimal('harga_bulanan', 12, 2)
                ->default(0)->after('harga_mingguan');
        });

        // Mempertahankan harga kamar yang sudah ada.
        DB::statement("
            UPDATE kamars
            SET
                harga_harian = CASE
                    WHEN tipe_sewa = 'harian' THEN harga
                    ELSE 0
                END,
                harga_mingguan = 0,
                harga_bulanan = CASE
                    WHEN tipe_sewa = 'bulanan' THEN harga
                    ELSE 0
                END
        ");
    }

    public function down(): void
    {
        Schema::table('kamars', function (Blueprint $table) {
            $table->dropColumn([
                'harga_harian',
                'harga_mingguan',
                'harga_bulanan',
            ]);
        });
    }
};
