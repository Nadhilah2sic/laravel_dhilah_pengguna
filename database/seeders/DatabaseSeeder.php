<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Dokter + jadwal praktik
        $this->call(DoctorSeeder::class);

        // Pemilik contoh
        $owner = User::firstOrCreate(['email' => 'nadhila@khpvet.test'], [
            'name' => 'Nadhilah Putri',
            'phone' => '081234567890',
            'role' => 'owner',
            'password' => 'password',
        ]);

        // Data contoh booking hanya dibuat sekali.
        if (Booking::where('code', 'BK-2026-0001')->exists()) {
            return;
        }


        $milo = Pet::create(['user_id' => $owner->id, 'name' => 'Milo', 'species' => 'Kucing', 'breed' => 'Persia', 'gender' => 'Jantan', 'age' => '2 tahun']);
        Pet::create(['user_id' => $owner->id, 'name' => 'Bruno', 'species' => 'Anjing', 'breed' => 'Golden Retriever', 'gender' => 'Jantan', 'age' => '3 tahun']);

        // Kunjungan selesai (contoh untuk fitur penilaian)
        Booking::create([
            'code' => 'BK-2026-0001',
            'user_id' => $owner->id, 'pet_id' => $milo->id, 'doctor_id' => Doctor::orderBy('id')->value('id'),
            'booking_date' => now()->subDays(14)->toDateString(), 'booking_time' => '10:00',
            'complaint' => 'Milo kurang nafsu makan dan sering muntah.',
            'status' => 'completed', 'queue_number' => 'A-004',
            'doctor_notes' => 'Gangguan lambung ringan. Diberi obat lambung, makan porsi kecil tapi sering. Kontrol bila belum membaik dalam 3 hari.',
            'completed_at' => now()->subDays(14),
        ]);

        // Kunjungan yang akan datang (disetujui)
        $next = now()->next('Monday');
        Booking::create([
            'code' => 'BK-2026-0002',
            'user_id' => $owner->id, 'pet_id' => $milo->id, 'doctor_id' => Doctor::orderBy('id')->value('id'),
            'booking_date' => $next->toDateString(), 'booking_time' => '10:00',
            'complaint' => 'Kontrol lanjutan dan vaksin tahunan.',
            'status' => 'approved', 'queue_number' => 'A-012',
        ]);
    }
}
