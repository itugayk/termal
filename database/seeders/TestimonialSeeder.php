<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['guest_name' => 'Ayşe Yılmaz', 'location' => 'İstanbul', 'rating' => 5, 'experience' => 'Romatizma & Kür Programı', 'is_featured' => true,
                'comment' => 'Yıllardır süren diz ağrılarım için geldim, bir hafta sonunda kendimi çok daha hafif hissettim. Termal suyun şifası ve ekibin ilgisi gerçekten fark yaratıyor.'],
            ['guest_name' => 'Mehmet Demir', 'location' => 'Ankara', 'rating' => 5, 'experience' => 'Detoks & Arınma Programı', 'is_featured' => true,
                'comment' => 'Detoks programı beklentimin çok üzerindeydi. Hem bedenen hem ruhen yenilendim. Beslenme menüsü ve nefes atölyeleri muhteşemdi.'],
            ['guest_name' => 'Fatma Kaya', 'location' => 'İzmir', 'rating' => 5, 'experience' => 'Yenilenme & Spa Kaçamağı', 'is_featured' => true,
                'comment' => 'Hafta sonu kaçamağı için ideal. Termal havuzlar tertemiz, spa terapileri çok profesyonel. Huzur kelimesi tam da burayı anlatıyor.'],
            ['guest_name' => 'Hüseyin Çelik', 'location' => 'Bursa', 'rating' => 5, 'experience' => 'Huzur & Yaşlı Bakım Programı', 'is_featured' => false,
                'comment' => 'Annemle birlikte kaldık. Sakin temposu ve refakat hizmeti sayesinde annem kendini çok güvende hissetti. Teşekkürler.'],
            ['guest_name' => 'Zeynep Arslan', 'location' => 'Eskişehir', 'rating' => 4, 'experience' => 'Çift Yenilenme Paketi', 'is_featured' => false,
                'comment' => 'Eşimle çok güzel bir hafta sonu geçirdik. Özel termal havuz seansı ve çift masajı romantik bir deneyimdi.'],
            ['guest_name' => 'Ali Öztürk', 'location' => 'Konya', 'rating' => 5, 'experience' => 'Klasik Kaplıca Kürü', 'is_featured' => false,
                'comment' => 'Doktor kontrolünde uygulanan kür programı çok düzenliydi. Bel ağrılarım belirgin şekilde azaldı. Tekrar geleceğim.'],
        ];

        foreach ($items as $i => $data) {
            Testimonial::updateOrCreate(
                ['guest_name' => $data['guest_name'], 'experience' => $data['experience']],
                array_merge($data, ['is_active' => true, 'sort_order' => $i]),
            );
        }
    }
}
