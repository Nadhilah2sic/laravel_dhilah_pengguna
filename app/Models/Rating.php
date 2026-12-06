<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rating extends Model
{
    protected $fillable = ['booking_id', 'doctor_id', 'user_id', 'stars', 'comment'];

    public const LABELS = [1 => 'Kurang', 2 => 'Cukup', 3 => 'Baik', 4 => 'Sangat Baik', 5 => 'Sangat Baik'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
