<?php

namespace Database\Seeders;

use App\Models\Treatment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TreatmentSeeder extends Seeder
{
    public function run(): void
    {
        $treatments = [
            // Termal havuzlar
            ['name' => 'Açık Mineral Termal Havuz', 'category' => 'termal', 'icon' => 'heroicon-o-sun', 'duration_min' => null, 'price' => null,
                'short_description' => 'Doğal mineral suyuyla beslenen, yıl boyu açık ana termal havuz.',
                'description' => '36–38°C mineral açısından zengin termal suyumuz dolaşımı destekler, kasları gevşetir ve derin bir rahatlama sağlar.'],
            ['name' => 'Kapalı Termal Havuz', 'category' => 'termal', 'icon' => 'heroicon-o-home-modern', 'duration_min' => null, 'price' => null,
                'short_description' => 'Her mevsim kullanılabilen ısıtmalı kapalı termal havuz.',
                'description' => 'Mevsim koşullarından bağımsız olarak şifalı termal suyun keyfini çıkarabileceğiniz dingin kapalı havuz.'],
            ['name' => 'Sıcak Su Jakuzi & Hidromasaj', 'category' => 'termal', 'icon' => 'heroicon-o-sparkles', 'duration_min' => 30, 'price' => null,
                'short_description' => 'Hedefli su jetleriyle kas gevşetici hidromasaj.',
                'description' => 'Sırt, boyun ve bacaklara yönelen su jetleri ile gerginliği azaltan, dolaşımı canlandıran hidromasaj deneyimi.'],

            // Kaplıca kürleri
            ['name' => 'Klasik Kaplıca Kürü', 'category' => 'kur', 'icon' => 'heroicon-o-beaker', 'duration_min' => 20, 'price' => 850,
                'short_description' => 'Geleneksel balneoterapi temelli mineral su kürü.',
                'description' => 'Hekim önerisiyle planlanan, belirli sürelerde uygulanan mineral termal su banyosu. Romatizmal ve kas-iskelet rahatsızlıklarına destek.'],
            ['name' => 'Çamur (Peloid) Terapisi', 'category' => 'kur', 'icon' => 'heroicon-o-fire', 'duration_min' => 30, 'price' => 1200,
                'short_description' => 'Mineral çamurun ısıl ve kimyasal şifa etkisi.',
                'description' => 'Vücuda uygulanan ısıtılmış mineral çamur, eklem ağrılarını hafifletir ve cildi mineralize eder.'],
            ['name' => 'İçme Kürü', 'category' => 'kur', 'icon' => 'heroicon-o-beaker', 'duration_min' => null, 'price' => 450,
                'short_description' => 'Sindirim ve metabolizmaya destek mineral su içme kürü.',
                'description' => 'Hekim kontrolünde belirli dozlarda alınan maden suyu kürü; sindirim sistemine ve metabolizmaya destek olur.'],

            // Spa terapileri
            ['name' => 'Aromaterapi Masajı', 'category' => 'spa', 'icon' => 'heroicon-o-sparkles', 'duration_min' => 60, 'price' => 1900,
                'short_description' => 'Doğal yağlarla zihni ve bedeni dengeleyen masaj.',
                'description' => 'Lavanta, okaliptüs ve narenciye yağlarıyla uygulanan, stresi azaltan ve uykuyu düzenleyen rahatlatıcı masaj.'],
            ['name' => 'Sıcak Taş Masajı', 'category' => 'spa', 'icon' => 'heroicon-o-fire', 'duration_min' => 75, 'price' => 2300,
                'short_description' => 'Bazalt taşların derin ısısıyla kas gevşetme.',
                'description' => 'Isıtılmış bazalt taşları kas gerginliğini çözer, dolaşımı artırır ve derin bir gevşeme hissi sağlar.'],
            ['name' => 'Sauna & Buhar Ritüeli', 'category' => 'spa', 'icon' => 'heroicon-o-cloud', 'duration_min' => 45, 'price' => 700,
                'short_description' => 'Fin saunası ve buhar odasıyla arınma ritüeli.',
                'description' => 'Terleme ile arınmayı destekleyen, ardından serinletici duş ile tamamlanan klasik ısı ritüeli.'],
            ['name' => 'Yüz Bakımı & Cilt Yenileme', 'category' => 'spa', 'icon' => 'heroicon-o-face-smile', 'duration_min' => 50, 'price' => 1650,
                'short_description' => 'Mineral bazlı ürünlerle aydınlatıcı cilt bakımı.',
                'description' => 'Termal mineral içerikli ürünlerle yapılan temizleme, peeling ve nemlendirme adımlarıyla cildi canlandıran bakım.'],

            // Masaj
            ['name' => 'Klasik İsveç Masajı', 'category' => 'masaj', 'icon' => 'heroicon-o-hand-raised', 'duration_min' => 60, 'price' => 1700,
                'short_description' => 'Tüm vücuda yönelik dolaşım destekleyici masaj.',
                'description' => 'Uzun ve akıcı hareketlerle dolaşımı artıran, kas gerginliğini azaltan klasik tam vücut masajı.'],
            ['name' => 'Refleksoloji', 'category' => 'masaj', 'icon' => 'heroicon-o-hand-raised', 'duration_min' => 40, 'price' => 1300,
                'short_description' => 'Ayak refleks noktalarıyla bütünsel denge.',
                'description' => 'Ayak tabanındaki refleks noktalarına uygulanan baskıyla bedensel dengeyi ve rahatlamayı destekler.'],
            ['name' => 'Lenf Drenaj Masajı', 'category' => 'masaj', 'icon' => 'heroicon-o-arrow-path', 'duration_min' => 55, 'price' => 2100,
                'short_description' => 'Ödem ve toksin atımını destekleyen nazik masaj.',
                'description' => 'Lenf dolaşımını uyararak ödemi azaltan, detoks programlarını tamamlayan hafif tempolu terapi.'],
        ];

        foreach ($treatments as $i => $data) {
            Treatment::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, ['is_active' => true, 'sort_order' => $i]),
            );
        }
    }
}
