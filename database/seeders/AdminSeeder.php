<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Membuat (atau memulihkan) akun admin klinik.
 *
 *   php artisan db:seed --class=AdminSeeder
 *
 * Aman dijalankan berulang kali. Bila akun sudah ada, perannya dikembalikan
 * menjadi admin dan kata sandinya disetel ulang ke "password" - berguna saat
 * admin tidak bisa login. Segera ganti kata sandinya setelah berhasil masuk.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@khpvet.test'],
            [
                'name' => 'Admin KHP Vet',
                'phone' => '081200000000',
                'role' => 'admin',
                'password' => 'password', // di-hash otomatis oleh cast "hashed"
            ]
        );
    }
}
