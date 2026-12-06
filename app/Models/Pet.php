<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    protected $fillable = ['user_id', 'name', 'species', 'breed', 'gender', 'age'];

    public const SPECIES = ['Kucing', 'Anjing', 'Kelinci', 'Burung', 'Lainnya'];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** Contoh: "Kucing Persia · Jantan · 2 tahun" */
    public function getDescriptionAttribute(): string
    {
        return collect([
            trim($this->species.' '.$this->breed),
            $this->gender,
            $this->age,
        ])->filter()->implode(' · ');
    }

    public function getEmojiAttribute(): string
    {
        return match ($this->species) {
            'Kucing' => '🐱',
            'Anjing' => '🐶',
            'Kelinci' => '🐰',
            'Burung' => '🐦',
            default => '🐾',
        };
    }
}
