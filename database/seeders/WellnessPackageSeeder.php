<?php

namespace Database\Seeders;

use App\Models\WellnessPackage;
use App\Support\StockPhotos;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WellnessPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Detoks & Arınma Programı',
                'category' => 'detoks',
                'short_description' => '5 gece boyunca bedeninizi toksinlerden arındıran bütüncül program.',
                'description' => 'Termal su terapisi, detoks beslenme menüsü, lenf drenaj masajı ve nefes atölyeleriyle bedeninizi ve zihninizi yeniliyoruz. Uzman eşliğinde kişiye özel arınma rotası.',
                'price' => 24500, 'duration_nights' => 5, 'is_featured' => true,
                'includes' => ['5 gece konaklama (tam pansiyon detoks menü)', 'Günlük termal havuz & kür', '3 lenf drenaj masajı', 'Detoks içecek seti', 'Nefes & meditasyon atölyesi', 'Başlangıç sağlık değerlendirmesi'],
            ],
            [
                'name' => 'Romatizma & Kür Programı',
                'category' => 'romatizma',
                'short_description' => 'Eklem ve kas ağrılarına yönelik mineral termal kür programı.',
                'description' => 'Mineral açısından zengin termal sularımızın şifasıyla, fizyoterapi desteği ve çamur uygulamalarını birleştiren, romatizmal şikâyetlere yönelik klasik kaplıca kürü.',
                'price' => 28900, 'duration_nights' => 7, 'is_featured' => true,
                'includes' => ['7 gece konaklama (yarım pansiyon)', 'Günlük termal kür banyosu', 'Çamur (peloid) terapisi', '4 fizyoterapi seansı', 'Sıcak taş masajı', 'Hekim kontrolü & program planı'],
            ],
            [
                'name' => 'Yenilenme & Spa Kaçamağı',
                'category' => 'yenilenme',
                'short_description' => 'Hafta sonu için tasarlanmış 2 gecelik dinlenme & spa molası.',
                'description' => 'Yoğun temponuza kısa ama etkili bir mola. Termal havuzlar, aromaterapi masajı ve spa ritüelleriyle yeniden enerji toplayın.',
                'price' => 11900, 'duration_nights' => 2, 'is_featured' => true,
                'includes' => ['2 gece konaklama (kahvaltı dahil)', 'Sınırsız termal havuz & sauna', 'Aromaterapi masajı', 'Yüz bakımı ritüeli', 'Akşam wellness çayı', 'Geç çıkış'],
            ],
            [
                'name' => 'Huzur & Yaşlı Bakım Programı',
                'category' => 'yenilenme',
                'short_description' => 'Sakin tempolu, refakatli ve yaşa uygun şifa programı.',
                'description' => 'Daha sakin bir tempoda dinlenmek isteyen misafirlerimiz için; ılık termal banyolar, hafif masaj ve dengeli beslenme ile huzurlu bir yenilenme.',
                'price' => 19500, 'duration_nights' => 4,
                'includes' => ['4 gece konaklama (tam pansiyon)', 'Ilık termal kür', 'Hafif terapötik masaj', 'Dengeli beslenme menüsü', 'Eşlik hizmeti', 'Doktor kontrolü'],
            ],
            [
                'name' => 'Çift Yenilenme Paketi',
                'category' => 'aile',
                'short_description' => 'İkili özel spa ritüelleriyle romantik wellness deneyimi.',
                'description' => 'Sevdiğinizle paylaşacağınız özel termal havuz seansı, çift masajı ve mum ışığında akşam yemeğiyle unutulmaz bir kaçamak.',
                'price' => 16800, 'duration_nights' => 3,
                'includes' => ['3 gece konaklama (kahvaltı dahil)', 'Özel termal havuz seansı', 'Çift aromaterapi masajı', 'Mum ışığında akşam yemeği', 'Şampanya & meyve servisi', 'Geç çıkış'],
            ],
        ];

        foreach ($packages as $i => $data) {
            $package = WellnessPackage::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, ['is_active' => true, 'sort_order' => $i]),
            );

            if (! $package->getFirstMedia('cover')) {
                $pool = $data['category'] === 'detoks' ? StockPhotos::WELLNESS
                    : ($data['category'] === 'romatizma' ? StockPhotos::MASSAGE : StockPhotos::SPA);
                try {
                    $package->addMediaFromUrl(StockPhotos::pick($pool, $i))->toMediaCollection('cover');
                } catch (\Throwable $e) {
                    $this->command?->warn("  Paket görseli indirilemedi: {$e->getMessage()}");
                }
            }
        }
    }
}
