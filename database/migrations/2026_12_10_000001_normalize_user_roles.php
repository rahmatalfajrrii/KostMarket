<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menyamakan role lama "customer" dengan role aplikasi "pelanggan".
        DB::table('users')
            ->where('role', 'customer')
            ->update(['role' => 'pelanggan']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('pelanggan')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer')->change();
        });
    }
};
