<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'code', 'user_id', 'pet_id', 'doctor_id', 'booking_date', 'booking_time',
        'complaint', 'notes', 'status', 'queue_number', 'admin_message',
        'doctor_notes', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public const STATUS_LABELS = [
        'pending' => 'Menunggu konfirmasi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
        'completed' => 'Selesai',
    ];

    /** Status booking yang masih berjalan (belum final). */
    public const ACTIVE_STATUSES = ['pending', 'approved'];

    /** Status yang "menahan" jam praktik dokter. */
    public const SLOT_STATUSES = ['pending', 'approved', 'completed'];

    public const STATUS_COLORS = [
        'pending' => 'bg-amber-100 text-amber-700',
        'approved' => 'bg-blue-100 text-blue-700',
        'rejected' => 'bg-red-100 text-red-700',
        'cancelled' => 'bg-slate-200 text-slate-600',
        'completed' => 'bg-emerald-100 text-emerald-700',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function rating(): HasOne
    {
        return $this->hasOne(Rating::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'bg-slate-100 text-slate-600';
    }

    public function getTimeLabelAttribute(): string
    {
        return substr($this->booking_time, 0, 5).' WIB';
    }

    public function getDateLabelAttribute(): string
    {
        return $this->booking_date->locale('id')->translatedFormat('l, j F Y');
    }

    public function getIsActiveAttribute(): bool
    {
        return in_array($this->status, ['pending', 'approved'], true);
    }

    public function getCanCancelAttribute(): bool
    {
        return $this->is_active;
    }

    /** Pemilik hanya boleh mengubah booking yang belum diproses admin. */
    public function getCanEditAttribute(): bool
    {
        return $this->status === 'pending';
    }

    /** Pemilik hanya boleh menghapus booking yang sudah dibatalkan / ditolak. */
    public function getCanDeleteAttribute(): bool
    {
        return in_array($this->status, ['cancelled', 'rejected'], true);
    }

    /** Kode unik: BK-2026-0001 */
    public static function generateCode(): string
    {
        $year = now()->year;
        $count = static::whereYear('created_at', $year)->count() + 1;

        do {
            $code = sprintf('BK-%d-%04d', $year, $count++);
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /** Nomor antrian per hari: A-001, A-002, ... (nomor terbesar hari itu + 1, aman bila ada yang dihapus). */
    public static function generateQueueNumber(string $date): string
    {
        $max = static::whereDate('booking_date', $date)
            ->whereNotNull('queue_number')
            ->pluck('queue_number')
            ->map(fn ($q) => (int) substr($q, 2))
            ->max() ?? 0;

        return sprintf('A-%03d', $max + 1);
    }
}
