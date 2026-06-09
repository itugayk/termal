<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'room_type_id', 'wellness_package_id',
        'guest_name', 'guest_email', 'guest_phone',
        'check_in', 'check_out', 'guests', 'nights',
        'room_total', 'package_total', 'total_price',
        'status', 'notes',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
    ];

    public const STATUSES = [
        'pending' => 'Onay Bekliyor',
        'confirmed' => 'Onaylandı',
        'completed' => 'Tamamlandı',
        'cancelled' => 'İptal Edildi',
    ];

    protected static function booted(): void
    {
        static::creating(function (Reservation $reservation) {
            if (blank($reservation->reference)) {
                $reservation->reference = 'TRM-'.strtoupper(Str::random(8));
            }
        });
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function wellnessPackage(): BelongsTo
    {
        return $this->belongsTo(WellnessPackage::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }
}
