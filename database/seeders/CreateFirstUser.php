<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateFirstUser extends Seeder
{
    /**
     * Run the database seeds.
     *
     * updateOrCreate: aman dijalankan berulang kali (tidak error karena email duplikat).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'gatot@pcr.ac.id'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('gatotkaca'),
                'role'     => User::ROLE_SUPER_ADMIN,
            ]
        );

        // Akun contoh dengan role "mitra" untuk menguji pembatasan akses (403).
        User::updateOrCreate(
            ['email' => 'mitra@pcr.ac.id'],
            [
                'name'     => 'Mitra',
                'password' => Hash::make('mitra12345'),
                'role'     => User::ROLE_MITRA,
            ]
        );
    }
}
