<?php

namespace Database\Seeders;

use App\Models\ReservationArea;
use Illuminate\Database\Seeder;

class ReservationAreaSeeder extends Seeder
{
    /**
     * Seed initial reservation areas from existing codebase definitions.
     * Note: max_guests is intentionally left null (unlimited) because no capacity
     * limit existed in the previous code; admin can configure it from the panel.
     */
    public function run(): void
    {
        $areas = [
            [
                'name' => 'Indoor (AC & Working Space)',
                'description' => 'Area dalam ruangan ber-AC dengan stopkontak dan Wi-Fi.',
                'max_guests' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Outdoor (Smoking Area & Garden)',
                'description' => 'Area terbuka garden yang asri dan smoking area.',
                'max_guests' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($areas as $area) {
            ReservationArea::firstOrCreate(
                ['name' => $area['name']],
                $area
            );
        }
    }
}
