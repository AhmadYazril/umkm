<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CategorySeeder::class,
            MenuSeeder::class,
            MenuOptionSeeder::class,
            TableSeeder::class,
            SettingSeeder::class,
            OperatingHourSeeder::class,
            FacilitySeeder::class,
            GallerySeeder::class,
            TestimonialSeeder::class,
            EventSeeder::class,
            AboutMediaSeeder::class,
            ReservationAreaSeeder::class,
            ReservationEventPackageSeeder::class,
        ]);
    }
}
