<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@terma.com'],
            [
                'name' => 'Terma Admin',
                'password' => Hash::make('password'),
            ],
        );

        $this->call([
            RoomTypeSeeder::class,
            WellnessPackageSeeder::class,
            TreatmentSeeder::class,
            AmenitySeeder::class,
            TestimonialSeeder::class,
            GalleryImageSeeder::class,
            ReservationSeeder::class,
        ]);
    }
}
