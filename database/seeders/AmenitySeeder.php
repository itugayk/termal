<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        $amenities = [
            ['name' => 'Termal Havuzlar', 'icon' => 'heroicon-o-sun', 'description' => 'Açık ve kapalı mineral termal havuzlar, yıl boyu hizmette.'],
            ['name' => 'Spa & Wellness Merkezi', 'icon' => 'heroicon-o-sparkles', 'description' => 'Masaj, cilt bakımı ve terapi odalarıyla tam donanımlı spa.'],
            ['name' => 'Sauna & Buhar Odası', 'icon' => 'heroicon-o-cloud', 'description' => 'Fin saunası, buhar odası ve şok duşları.'],
            ['name' => 'Sağlıklı Beslenme Restoranı', 'icon' => 'heroicon-o-cake', 'description' => 'Dengeli, mevsiminde ve diyetisyen onaylı menüler.'],
            ['name' => 'Fizyoterapi Ünitesi', 'icon' => 'heroicon-o-heart', 'description' => 'Uzman fizyoterapist eşliğinde bireysel programlar.'],
            ['name' => 'Yoga & Meditasyon Alanı', 'icon' => 'heroicon-o-moon', 'description' => 'Doğayla iç içe nefes ve meditasyon atölyeleri.'],
            ['name' => 'Doğa Yürüyüş Parkurları', 'icon' => 'heroicon-o-map', 'description' => 'Çevredeki ormanlık alanda işaretli yürüyüş rotaları.'],
            ['name' => 'Ücretsiz Otopark', 'icon' => 'heroicon-o-truck', 'description' => 'Güvenli ve geniş misafir otoparkı.'],
            ['name' => 'Ücretsiz Wi-Fi', 'icon' => 'heroicon-o-wifi', 'description' => 'Tüm alanlarda yüksek hızlı internet.'],
            ['name' => 'Engelsiz Erişim', 'icon' => 'heroicon-o-user-group', 'description' => 'Erişilebilir odalar, rampalar ve destek hizmetleri.'],
            ['name' => '7/24 Resepsiyon', 'icon' => 'heroicon-o-clock', 'description' => 'Kesintisiz misafir hizmetleri ve danışma.'],
            ['name' => 'Çocuk Dinlenme Alanı', 'icon' => 'heroicon-o-face-smile', 'description' => 'Aileler için güvenli oyun ve dinlenme köşesi.'],
        ];

        foreach ($amenities as $i => $data) {
            Amenity::updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['is_active' => true, 'sort_order' => $i]),
            );
        }
    }
}
