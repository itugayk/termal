<?php

namespace Database\Seeders;

use App\Models\RoomType;
use App\Support\StockPhotos;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Termal Standart Oda',
                'short_description' => 'Doğal ahşap dokunuşları ve dinlendirici renklerle tasarlanmış konforlu konaklama.',
                'description' => 'Termal kürlerinizin ardından huzur bulacağınız, doğal malzemelerle döşenmiş sıcacık odamız. Yumuşak yatak, dinlendirici manzara ve mineral termal suya kolay erişim.',
                'base_price' => 2400, 'capacity' => 2, 'quantity' => 8, 'size_m2' => 28, 'bed_type' => 'Çift veya İki Tek Yatak',
                'features' => ['Termal su erişimi', 'Ücretsiz Wi-Fi', 'Mini bar', 'Klima', 'Bornoz & terlik', 'Doğa manzarası'],
            ],
            [
                'name' => 'Termal Deluxe Oda',
                'short_description' => 'Geniş balkonu ve termal vadi manzarasıyla ferah bir dinlenme alanı.',
                'description' => 'Daha geniş yaşam alanı, özel balkon ve termal vadiye bakan manzarasıyla rahatlamak isteyenler için. Wellness ritüellerinize huzurlu bir başlangıç.',
                'base_price' => 3200, 'capacity' => 3, 'quantity' => 6, 'size_m2' => 35, 'bed_type' => 'Çift Yatak + Divan',
                'features' => ['Özel balkon', 'Termal su erişimi', 'Yastık menüsü', 'Espresso makinesi', 'Bornoz & terlik', 'Vadi manzarası'],
            ],
            [
                'name' => 'Termal Süit',
                'short_description' => 'Özel jakuzili, ayrı oturma alanlı şifa odaklı süit.',
                'description' => 'Oturma alanı ve özel jakuzisiyle kendinizi şımartacağınız süitimiz; sakin tonlar, doğal taş detaylar ve mineral termal suyun dinginliği bir arada.',
                'base_price' => 4800, 'capacity' => 4, 'quantity' => 4, 'size_m2' => 55, 'bed_type' => 'King Yatak',
                'features' => ['Özel jakuzi', 'Ayrı oturma alanı', 'Termal su erişimi', 'Nespresso & çay seti', 'Lüks banyo ürünleri', 'Panoramik manzara'],
            ],
            [
                'name' => 'Aile Termal Suiti',
                'short_description' => 'İki ayrı odası ile aileler için ferah, huzurlu konaklama.',
                'description' => 'Tüm ailenin birlikte dinlenebileceği iki yatak odalı geniş suit. Çocuklar ve büyükler için konfor; termal kürler ve wellness aktiviteleri için ideal bir üs.',
                'base_price' => 5600, 'capacity' => 5, 'quantity' => 4, 'size_m2' => 65, 'bed_type' => '2 Yatak Odası',
                'features' => ['İki yatak odası', 'Termal su erişimi', 'Aile banyosu', 'Mini mutfak', 'Çocuk dostu', 'Geniş balkon'],
            ],
            [
                'name' => 'Wellness Süiti (Özel Termal Havuzlu)',
                'short_description' => 'Odaya özel iç termal havuz ile en mahrem şifa deneyimi.',
                'description' => 'Markamızın en özel odası: size ait kapalı termal havuz, dinlenme terası ve spa atmosferi. Tam bir yenilenme ve mahremiyet arayanlar için.',
                'base_price' => 7800, 'capacity' => 2, 'quantity' => 3, 'size_m2' => 70, 'bed_type' => 'King Yatak',
                'features' => ['Özel kapalı termal havuz', 'Dinlenme terası', 'Buhar duşu', 'Premium banyo ritüeli', 'Yastık & koku menüsü', 'Oda servisi 7/24'],
            ],
            [
                'name' => 'Engelsiz Konfor Odası',
                'short_description' => 'Erişilebilir tasarımıyla herkes için konforlu termal konaklama.',
                'description' => 'Tekerlekli sandalye erişimine uygun geniş kapılar, destek bariyerli banyo ve termal alanlara kolay ulaşım. Konfor ve bağımsızlık bir arada.',
                'base_price' => 2600, 'capacity' => 2, 'quantity' => 2, 'size_m2' => 32, 'bed_type' => 'Çift veya İki Tek Yatak',
                'features' => ['Engelsiz erişim', 'Destek bariyerli banyo', 'Termal su erişimi', 'Geniş kapılar', 'Acil çağrı sistemi', 'Zemin kat'],
            ],
        ];

        foreach ($rooms as $i => $data) {
            $room = RoomType::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($data['name'])],
                array_merge($data, ['is_active' => true, 'sort_order' => $i]),
            );

            if (! $room->getFirstMedia('cover')) {
                $this->attach($room, 'cover', StockPhotos::pick(StockPhotos::ROOMS, $i));
                // a couple of gallery shots
                $this->attach($room, 'gallery', StockPhotos::pick(StockPhotos::ROOMS, $i + 1));
                $this->attach($room, 'gallery', StockPhotos::pick(StockPhotos::SPA, $i));
            }
        }
    }

    protected function attach(RoomType $room, string $collection, string $url): void
    {
        try {
            $room->addMediaFromUrl($url)->toMediaCollection($collection);
        } catch (\Throwable $e) {
            $this->command?->warn("  Görsel indirilemedi ({$collection}): {$e->getMessage()}");
        }
    }
}
