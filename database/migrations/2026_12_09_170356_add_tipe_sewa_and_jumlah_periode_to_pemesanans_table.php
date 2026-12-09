<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->enum('tipe_sewa', ['harian', 'bulanan'])
                ->nullable()
                ->after('kamar_id');

            $table->unsignedInteger('jumlah_periode')
                ->nullable()
                ->after('tipe_sewa');
        });
    }

    public function down(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->dropColumn(['tipe_sewa', 'jumlah_periode']);
        });
    }
};
