<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

/**
 * Mengisi dokter + jadwal praktik. Aman dijalankan berulang kali
 * (tidak membuat duplikat): php artisan db:seed --class=DoctorSeeder
 */
class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['drh. Bunga Putri', 'Dokter Umum', 'Berpengalaman menangani kucing dan anjing, fokus pada pemeriksaan rutin dan penyakit kulit.', [1, 2, 3, 4, 5], '09:00', '15:00'],
            ['drh. Rizky Mahavan', 'Dokter Umum', 'Menangani kasus pencernaan, infeksi, dan perawatan hewan senior.', [1, 3, 5, 6], '10:00', '17:00'],
            ['drh. Sari Anggraini', 'Vaksinasi & Grooming', 'Spesialis program vaksinasi dan perawatan bulu serta kuku.', [2, 4, 6], '08:00', '14:00'],
        ];

        foreach ($doctors as [$name, $spec, $bio, $days, $start, $end]) {
            $doctor = Doctor::updateOrCreate(
                ['name' => $name],
                ['specialization' => $spec, 'bio' => $bio, 'is_active' => true]
            );

            foreach ($days as $day) {
                $doctor->schedules()->updateOrCreate(
                    ['day_of_week' => $day],
                    ['start_time' => $start, 'end_time' => $end, 'slot_minutes' => 30]
                );
            }
        }
    }
}
