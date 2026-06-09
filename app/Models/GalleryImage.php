<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class GalleryImage extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = [
        'title', 'category', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public const CATEGORIES = [
        'termal' => 'Termal & Havuzlar',
        'spa' => 'Spa & Wellness',
        'odalar' => 'Odalar',
        'doga' => 'Doğa & Çevre',
        'genel' => 'Genel',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->width(600)->height(600)->nonQueued();
        $this->addMediaConversion('large')->width(1600)->height(1200)->nonQueued();
    }

    public function imageUrl(string $conversion = 'large'): string
    {
        $media = $this->getFirstMedia('image');

        if ($media) {
            return $media->getUrl($conversion) ?: $media->getUrl();
        }

        return \App\Support\StockPhotos::pick(\App\Support\StockPhotos::THERMAL, (int) $this->id);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }
}
