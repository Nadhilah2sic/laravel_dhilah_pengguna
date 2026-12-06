<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeDoctor(): Doctor
    {
        $doctor = Doctor::create(['name' => 'drh. Uji', 'specialization' => 'Dokter Umum']);

        // Praktik setiap hari agar tanggal uji selalu valid.
        foreach (range(0, 6) as $day) {
            $doctor->schedules()->create([
                'day_of_week' => $day, 'start_time' => '09:00', 'end_time' => '12:00', 'slot_minutes' => 30,
            ]);
        }

        return $doctor;
    }

    public function test_pemilik_dapat_booking_sampai_selesai_dan_menilai(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner', 'phone' => '081234567890']);
        $date = now()->addDays(2)->toDateString();

        $this->actingAs($owner)->post(route('booking.store-pet'), [
            'name' => 'Milo', 'species' => 'Kucing', 'complaint' => 'Muntah-muntah',
        ])->assertRedirect(route('booking.schedule'));

        $this->post(route('booking.store-schedule'), [
            'doctor_id' => $doctor->id, 'booking_date' => $date, 'booking_time' => '10:00',
        ])->assertRedirect(route('booking.confirm'));

        $this->post(route('booking.store'))->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame('pending', $booking->status);
        $this->assertDatabaseHas('pets', ['name' => 'Milo', 'user_id' => $owner->id]);

        // Jam yang sama tidak boleh diambil dua kali.
        $this->assertNotContains('10:00', $doctor->availableSlots($date));

        // Klinik memproses booking (dilakukan di aplikasi admin, di sini disimulasikan lewat data).
        $booking->update(['status' => 'completed', 'queue_number' => 'A-001', 'doctor_notes' => 'Sehat', 'completed_at' => now()]);

        // Pemilik memberi penilaian.
        $this->actingAs($owner)->post(route('rating.store', $booking), ['stars' => 5, 'comment' => 'Mantap'])
            ->assertRedirect(route('rating.thanks', $booking));
        $this->assertDatabaseHas('ratings', ['booking_id' => $booking->id, 'stars' => 5]);
    }

    public function test_pemilik_tidak_bisa_membuka_booking_milik_orang_lain(): void
    {
        $doctor = $this->makeDoctor();
        $a = User::factory()->create();
        $b = User::factory()->create();
        $pet = $a->pets()->create(['name' => 'Bruno', 'species' => 'Anjing']);
        $booking = Booking::create([
            'code' => 'BK-TEST-0001', 'user_id' => $a->id, 'pet_id' => $pet->id, 'doctor_id' => $doctor->id,
            'booking_date' => now()->addDay()->toDateString(), 'booking_time' => '09:00', 'complaint' => 'Cek rutin',
        ]);

        $this->actingAs($b)->get(route('booking.show', $booking))->assertNotFound();
    }
}
