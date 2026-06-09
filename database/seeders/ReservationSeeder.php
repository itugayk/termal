<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\RoomType;
use App\Models\WellnessPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = RoomType::all()->keyBy('slug');
        $packages = WellnessPackage::all()->keyBy('slug');

        if ($rooms->isEmpty()) {
            return;
        }

        // Relative to "today" so the demo always has past, current and upcoming bookings.
        $today = Carbon::today();

        $samples = [
            ['room' => 'termal-standart-oda', 'package' => null, 'offset' => -20, 'nights' => 3, 'guests' => 2, 'status' => 'completed',
                'name' => 'Selin Aydın', 'email' => 'selin.aydin@example.com', 'phone' => '+90 532 111 22 33'],
            ['room' => 'termal-deluxe-oda', 'package' => 'yenilenme-spa-kacamagi', 'offset' => -5, 'nights' => 2, 'guests' => 2, 'status' => 'completed',
                'name' => 'Burak Şahin', 'email' => 'burak.sahin@example.com', 'phone' => '+90 533 222 33 44'],
            ['room' => 'termal-suit', 'package' => 'romatizma-kur-programi', 'offset' => 2, 'nights' => 7, 'guests' => 2, 'status' => 'confirmed',
                'name' => 'Gülnur Koç', 'email' => 'gulnur.koc@example.com', 'phone' => '+90 535 333 44 55'],
            ['room' => 'aile-termal-suiti', 'package' => null, 'offset' => 6, 'nights' => 4, 'guests' => 4, 'status' => 'confirmed',
                'name' => 'Emre Yıldız', 'email' => 'emre.yildiz@example.com', 'phone' => '+90 536 444 55 66'],
            ['room' => 'wellness-suiti-ozel-termal-havuzlu', 'package' => 'cift-yenilenme-paketi', 'offset' => 10, 'nights' => 3, 'guests' => 2, 'status' => 'pending',
                'name' => 'Deniz Acar', 'email' => 'deniz.acar@example.com', 'phone' => '+90 537 555 66 77'],
            ['room' => 'termal-standart-oda', 'package' => 'detoks-arinma-programi', 'offset' => 14, 'nights' => 5, 'guests' => 1, 'status' => 'confirmed',
                'name' => 'Hande Çetin', 'email' => 'hande.cetin@example.com', 'phone' => '+90 538 666 77 88'],
            ['room' => 'engelsiz-konfor-odasi', 'package' => 'huzur-yasli-bakim-programi', 'offset' => 18, 'nights' => 4, 'guests' => 2, 'status' => 'pending',
                'name' => 'Necla Aydın', 'email' => 'necla.aydin@example.com', 'phone' => '+90 539 777 88 99'],
            ['room' => 'termal-deluxe-oda', 'package' => null, 'offset' => 25, 'nights' => 2, 'guests' => 3, 'status' => 'cancelled',
                'name' => 'Kaan Polat', 'email' => 'kaan.polat@example.com', 'phone' => '+90 530 888 99 00'],
        ];

        foreach ($samples as $s) {
            $room = $rooms->get($s['room']);
            if (! $room) {
                continue;
            }

            $checkIn = $today->copy()->addDays($s['offset']);
            $checkOut = $checkIn->copy()->addDays($s['nights']);
            $package = $s['package'] ? $packages->get($s['package']) : null;

            $roomTotal = $room->base_price * $s['nights'];
            $packageTotal = $package?->price ?? 0;

            Reservation::updateOrCreate(
                ['guest_email' => $s['email'], 'check_in' => $checkIn->toDateString()],
                [
                    'room_type_id' => $room->id,
                    'wellness_package_id' => $package?->id,
                    'guest_name' => $s['name'],
                    'guest_phone' => $s['phone'],
                    'check_out' => $checkOut->toDateString(),
                    'guests' => $s['guests'],
                    'nights' => $s['nights'],
                    'room_total' => $roomTotal,
                    'package_total' => $packageTotal,
                    'total_price' => $roomTotal + $packageTotal,
                    'status' => $s['status'],
                ],
            );
        }
    }
}
