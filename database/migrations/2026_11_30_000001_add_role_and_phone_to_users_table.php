<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel `users` versi lama (praktikum) belum punya kolom `phone` dan `role`.
 * Migrasi "create_users_table" sudah tercatat selesai di database lama, jadi
 * kolom baru itu tidak pernah ikut dibuat dan akun admin gagal dibuat oleh seeder.
 *
 * Migrasi ini menambahkan kolom tersebut hanya bila belum ada, sehingga aman
 * dijalankan di database lama maupun database baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->after('email');
            }

            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('owner')->after('phone'); // owner | admin
            }
        });
    }

    public function down(): void
    {
        // Sengaja kosong: pada database baru kolom ini berasal dari migrasi
        // create_users_table, jadi tidak boleh dihapus di sini.
    }
};
