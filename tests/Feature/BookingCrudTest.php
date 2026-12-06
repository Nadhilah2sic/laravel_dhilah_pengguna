<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingCrudTest extends TestCase
{
    use RefreshDatabase;

    private function makeDoctor(): Doctor
    {
        $doctor = Doctor::create(['name' => 'drh. Uji', 'specialization' => 'Dokter Umum']);
        foreach (range(0, 6) as $day) {
            $doctor->schedules()->create(['day_of_week' => $day, 'start_time' => '09:00', 'end_time' => '12:00', 'slot_minutes' => 30]);
        }

        return $doctor;
    }

    private function makeBooking(User $owner, Doctor $doctor, string $status = 'pending', string $time = '10:00'): Booking
    {
        $pet = Pet::create(['user_id' => $owner->id, 'name' => 'Milo', 'species' => 'Kucing']);

        return Booking::create([
            'code' => Booking::generateCode(), 'user_id' => $owner->id, 'pet_id' => $pet->id,
            'doctor_id' => $doctor->id, 'booking_date' => now()->addDays(3)->toDateString(),
            'booking_time' => $time, 'complaint' => 'Muntah', 'status' => $status,
        ]);
    }

    /* ---------------- Pemilik ---------------- */

    public function test_pemilik_dapat_mengubah_booking_menunggu(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $b = $this->makeBooking($owner, $doctor, 'pending', '10:00');

        $this->actingAs($owner)->get(route('booking.edit', $b))->assertOk();

        $this->put(route('booking.update', $b), [
            'doctor_id' => $doctor->id, 'booking_date' => $b->booking_date->toDateString(),
            'booking_time' => '10:30', 'complaint' => 'Diare', 'notes' => 'Sejak kemarin',
        ])->assertRedirect(route('booking.show', $b));

        $b->refresh();
        $this->assertSame('10:30', substr($b->booking_time, 0, 5));
        $this->assertSame('Diare', $b->complaint);
        $this->assertSame('pending', $b->status);
    }

    public function test_pemilik_tidak_bisa_mengubah_booking_yang_sudah_disetujui(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $b = $this->makeBooking($owner, $doctor, 'approved');

        $this->actingAs($owner)->get(route('booking.edit', $b))->assertRedirect(route('booking.show', $b));
        $this->put(route('booking.update', $b), [
            'doctor_id' => $doctor->id, 'booking_date' => $b->booking_date->toDateString(),
            'booking_time' => '11:00', 'complaint' => 'X',
        ])->assertRedirect(route('booking.show', $b));
        $this->assertSame('10:00', substr($b->fresh()->booking_time, 0, 5));
    }

    public function test_pemilik_tidak_bisa_mengubah_booking_orang_lain(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $other = User::factory()->create(['role' => 'owner']);
        $b = $this->makeBooking($owner, $doctor);

        $this->actingAs($other)->get(route('booking.edit', $b))->assertNotFound();
        $this->delete(route('booking.destroy', $b))->assertNotFound();
    }

    public function test_pemilik_hanya_bisa_menghapus_booking_batal_atau_ditolak(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $active = $this->makeBooking($owner, $doctor, 'pending', '09:00');
        $cancelled = $this->makeBooking($owner, $doctor, 'cancelled', '09:30');

        $this->actingAs($owner)->delete(route('booking.destroy', $active))->assertSessionHas('error');
        $this->assertDatabaseHas('bookings', ['id' => $active->id]);

        $this->delete(route('booking.destroy', $cancelled))->assertRedirect(route('booking.history'));
        $this->assertDatabaseMissing('bookings', ['id' => $cancelled->id]);
    }

    public function test_halaman_riwayat_dan_detail_menampilkan_tombol(): void
    {
        $doctor = $this->makeDoctor();
        $owner = User::factory()->create(['role' => 'owner']);
        $this->makeBooking($owner, $doctor, 'pending', '09:00');
        $this->makeBooking($owner, $doctor, 'cancelled', '09:30');

        $this->actingAs($owner)->get(route('booking.history'))
            ->assertOk()->assertSee('Ubah')->assertSee('Hapus');
    }

    /* ---------------- Hewan ---------------- */

    public function test_crud_hewan_pemilik(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->post(route('pets.store'), ['name' => 'Kiko', 'species' => 'Burung'])->assertRedirect(route('pets.index'));
        $pet = Pet::firstOrFail();

        $this->put(route('pets.update', $pet), ['name' => 'Kiko Jr', 'species' => 'Burung'])->assertRedirect(route('pets.index'));
        $this->assertSame('Kiko Jr', $pet->fresh()->name);

        $this->delete(route('pets.destroy', $pet))->assertRedirect(route('pets.index'));
        $this->assertDatabaseMissing('pets', ['id' => $pet->id]);
    }
}
