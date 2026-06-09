<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class WellnessPackage extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = [
        'name', 'slug', 'category', 'short_description', 'description',
        'price', 'duration_nights', 'includes', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'includes' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public const CATEGORIES = [
        'detoks' => 'Detoks & Arınma',
        'romatizma' => 'Romatizma & Kür',
        'yenilenme' => 'Yenilenme & Spa',
        'aile' => 'Aile & Dinlenme',
    ];

    protected static function booted(): void
    {
        static::saving(function (WellnessPackage $package) {
            if (blank($package->slug)) {
                $package->slug = Str::slug($package->name);
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->width(600)->height(400)->nonQueued();
        $this->addMediaConversion('large')->width(1600)->height(1000)->nonQueued();
    }

    public function coverUrl(string $conversion = 'large'): string
    {
        $media = $this->getFirstMedia('cover');

        if ($media) {
            return $media->getUrl($conversion) ?: $media->getUrl();
        }

        $pool = $this->category === 'detoks'
            ? \App\Support\StockPhotos::WELLNESS
            : ($this->category === 'romatizma' ? \App\Support\StockPhotos::MASSAGE : \App\Support\StockPhotos::SPA);

        return \App\Support\StockPhotos::pick($pool, (int) $this->id);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }
}
