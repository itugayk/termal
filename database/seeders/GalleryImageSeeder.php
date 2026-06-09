<?php

namespace Database\Seeders;

use App\Models\GalleryImage;
use App\Support\StockPhotos;
use Illuminate\Database\Seeder;

class GalleryImageSeeder extends Seeder
{
    public function run(): void
    {
        $sets = [
            ['category' => 'termal', 'pool' => StockPhotos::THERMAL, 'titles' => ['Açık Termal Havuz', 'Mineral Su Terası', 'Gün Batımında Termal', 'Kapalı Termal Havuz']],
            ['category' => 'spa', 'pool' => StockPhotos::SPA, 'titles' => ['Spa Resepsiyon', 'Masaj Odası', 'Dinlenme Alanı', 'Aromaterapi']],
            ['category' => 'odalar', 'pool' => StockPhotos::ROOMS, 'titles' => ['Termal Süit', 'Deluxe Oda', 'Wellness Süiti', 'Aile Suiti']],
            ['category' => 'doga', 'pool' => StockPhotos::NATURE, 'titles' => ['Vadi Manzarası', 'Orman Patikası', 'Sabah Sisi', 'Doğal Çevre']],
        ];

        $order = 0;
        foreach ($sets as $set) {
            foreach ($set['titles'] as $i => $title) {
                $image = GalleryImage::updateOrCreate(
                    ['title' => $title, 'category' => $set['category']],
                    ['is_active' => true, 'sort_order' => $order++],
                );

                if (! $image->getFirstMedia('image')) {
                    try {
                        $image->addMediaFromUrl(StockPhotos::pick($set['pool'], $i, 1200, 1200))
                            ->toMediaCollection('image');
                    } catch (\Throwable $e) {
                        $this->command?->warn("  Galeri görseli indirilemedi: {$e->getMessage()}");
                    }
                }
            }
        }
    }
}
