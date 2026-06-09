<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class RoomType extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = [
        'name', 'slug', 'short_description', 'description',
        'base_price', 'capacity', 'quantity', 'size_m2',
        'bed_type', 'features', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (RoomType $room) {
            if (blank($room->slug)) {
                $room->slug = Str::slug($room->name);
            }
        });
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->width(600)->height(400)->nonQueued();
        $this->addMediaConversion('large')->width(1600)->height(1000)->nonQueued();
    }

    public function coverUrl(string $conversion = 'large'): string
    {
        $media = $this->getFirstMedia('cover') ?? $this->getFirstMedia('gallery');

        if ($media) {
            return $media->getUrl($conversion) ?: $media->getUrl();
        }

        return \App\Support\StockPhotos::pick(\App\Support\StockPhotos::ROOMS, (int) $this->id);
    }

    /** @return array<int, string> */
    public function galleryUrls(string $conversion = 'large'): array
    {
        $urls = $this->getMedia('gallery')->map(fn ($m) => $m->getUrl($conversion) ?: $m->getUrl())->all();

        return $urls ?: [$this->coverUrl($conversion)];
    }

    /**
     * Number of rooms of this type reserved (overlapping) on a given date range.
     */
    public function isAvailable(string $checkIn, string $checkOut): bool
    {
        $overlapping = $this->reservations()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->count();

        return $overlapping < $this->quantity;
    }
}
