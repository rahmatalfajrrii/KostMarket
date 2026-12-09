<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Membuat tabel kos
        Schema::create('kos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nama_kos');
            $table->text('alamat')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();

            $table->timestamps();
        });

        // 2. Menambahkan relasi kos pada kamar
        Schema::table('kamars', function (Blueprint $table) {
            $table->foreignId('kos_id')
                ->nullable()
                ->constrained('kos')
                ->restrictOnDelete();
        });

        // 3. Menghubungkan kamar lama dengan admin
        $jumlahKamar = DB::table('kamars')->count();

        if ($jumlahKamar > 0) {

            $admin = DB::table('users')
                ->where('email', 'kosmarket@gmail.com')
                ->where('role', 'admin')
                ->first();

            if (!$admin) {
                throw new RuntimeException(
                    'Akun admin KostMarket tidak ditemukan.'
                );
            }

            // Membuat kos utama untuk data lama
            $kosId = DB::table('kos')->insertGetId([
                'user_id' => $admin->id,
                'nama_kos' => 'Kos Utama KostMarket',
                'alamat' => null,
                'deskripsi' => 'Kos utama untuk data kamar lama.',
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Menghubungkan seluruh kamar lama
            DB::table('kamars')->update([
                'kos_id' => $kosId
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('kamars', function (Blueprint $table) {
            $table->dropForeign(['kos_id']);
            $table->dropColumn('kos_id');
        });

        Schema::dropIfExists('kos');
    }
};
