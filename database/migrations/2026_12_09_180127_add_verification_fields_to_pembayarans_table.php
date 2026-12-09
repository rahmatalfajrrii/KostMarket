<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('bukti_pembayaran')->nullable()
                ->after('metode_pembayaran');

            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->after('status_pembayaran')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('tanggal_verifikasi')
                ->nullable()
                ->after('diverifikasi_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropForeign(['diverifikasi_oleh']);

            $table->dropColumn([
                'bukti_pembayaran',
                'diverifikasi_oleh',
                'tanggal_verifikasi',
            ]);
        });
    }
};
