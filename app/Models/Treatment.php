<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Treatment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'category', 'icon', 'short_description',
        'description', 'price', 'duration_min', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public const CATEGORIES = [
        'termal' => 'Termal Havuzlar',
        'kur' => 'Kaplıca Kürleri',
        'spa' => 'Spa Terapileri',
        'masaj' => 'Masaj',
    ];

    protected static function booted(): void
    {
        static::saving(function (Treatment $treatment) {
            if (blank($treatment->slug)) {
                $treatment->slug = Str::slug($treatment->name);
            }
        });
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }
}
