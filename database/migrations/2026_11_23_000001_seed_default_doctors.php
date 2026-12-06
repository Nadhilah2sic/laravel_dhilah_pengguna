<?php

use Database\Seeders\DoctorSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * PERBAIKAN #2 (dokter belum tersedia di form booking).
 *
 * Penyebab: tabel `doctors` kosong, karena database hanya di-migrate (tanpa `db:seed`),
 * sehingga halaman booking langkah 2 tidak punya dokter untuk dipilih.
 *
 * Migration ini mengisi 3 dokter + jadwal praktik secara otomatis HANYA jika tabel
 * `doctors` masih kosong. Cukup jalankan:  php artisan migrate
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('doctors')->count() === 0) {
            (new DoctorSeeder())->run();
        }
    }

    public function down(): void
    {
        // Sengaja kosong: data dokter tidak dihapus saat rollback.
    }
};
