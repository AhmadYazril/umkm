<?php

namespace Database\Seeders;

use App\Models\AboutMedia;
use Illuminate\Database\Seeder;

class AboutMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = AboutMedia::defaultSlotDefinitions();

        foreach ($defaults as $slot => $def) {
            AboutMedia::updateOrCreate(
                ['slot' => $slot],
                [
                    'type' => $def['type'],
                    'file_path' => $def['file_path'],
                    'alt_text' => $def['alt_text'],
                    'label' => $def['label'],
                    'is_custom' => false,
                ]
            );
        }

        AboutMedia::clearCache();
    }
}
