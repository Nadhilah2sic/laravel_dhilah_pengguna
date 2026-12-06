<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = ['name', 'specialization', 'bio', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public const DAYS = [
        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
        5 => 'Jumat', 6 => 'Sabtu', 0 => 'Minggu',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(DoctorSchedule::class)->orderByRaw('CASE WHEN day_of_week = 0 THEN 7 ELSE day_of_week END');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getAverageRatingAttribute(): ?float
    {
        $avg = $this->ratings()->avg('stars');

        return $avg ? round($avg, 1) : null;
    }

    /**
     * Daftar jam yang masih kosong pada tanggal tertentu (format "H:i").
     * $ignoreBookingId dipakai saat mengubah booking agar jamnya sendiri tidak dianggap terisi.
     */
    public function availableSlots(string $date, ?int $ignoreBookingId = null): array
    {
        $carbon = \Carbon\Carbon::parse($date);
        $schedule = $this->schedules()->where('day_of_week', $carbon->dayOfWeek)->first();

        if (! $schedule) {
            return [];
        }

        $taken = $this->bookings()
            ->whereDate('booking_date', $carbon->toDateString())
            ->whereIn('status', ['pending', 'approved', 'completed'])
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->pluck('booking_time')
            ->map(fn ($t) => substr($t, 0, 5))
            ->all();

        $slots = [];
        $cursor = \Carbon\Carbon::parse($carbon->toDateString().' '.$schedule->start_time);
        $end = \Carbon\Carbon::parse($carbon->toDateString().' '.$schedule->end_time);

        while ($cursor->copy()->addMinutes($schedule->slot_minutes)->lte($end)) {
            $label = $cursor->format('H:i');

            // jam yang sudah lewat (hari ini) tidak ditampilkan
            $isPast = $carbon->isToday() && $cursor->lte(now());

            if (! in_array($label, $taken, true) && ! $isPast) {
                $slots[] = $label;
            }
            $cursor->addMinutes($schedule->slot_minutes);
        }

        return $slots;
    }
}
