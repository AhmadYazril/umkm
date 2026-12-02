<?php

namespace Database\Seeders;

use App\Models\ReservationEventCategory;
use App\Models\ReservationEventPackage;
use Illuminate\Database\Seeder;

class ReservationEventPackageSeeder extends Seeder
{
    /**
     * Seed default event categories and decoration packages.
     */
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'bridal',
                'name' => 'Bridal',
                'title' => 'Paket Acara Bridal',
                'subtitle' => 'Bridal Shower & Intimate Party',
                'description' => 'Momen manis bersama sahabat menjelang hari bahagia. Tersedia opsi penataan meja khusus, lilin perayaan, serta sajian personal hangat.',
                'icon' => 'favorite',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'birthday',
                'name' => 'Birthday',
                'title' => 'Paket Acara Birthday',
                'subtitle' => 'Birthday Celebration & Treats',
                'description' => 'Perayaan ulang tahun intim dan berkesan di Nucomu. Tersedia penataan meja perayaan, lilin kejutan, hingga sajian cake artisanal spesial.',
                'icon' => 'cake',
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($categories as $cat) {
            ReservationEventCategory::firstOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $packages = [
            [
                'category_id' => null,
                'code' => 'A',
                'name' => 'Paket Dekorasi A',
                'price' => 35000,
                'price_label' => '35K',
                'badge' => 'Essential',
                'description' => 'Dekorasi meja, lilin, dipinjami korek, lettering ucapan',
                'highlights' => ['Dekorasi Meja', 'Lilin & Korek', 'Lettering Ucapan'],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => null,
                'code' => 'B',
                'name' => 'Paket Dekorasi B',
                'price' => 60000,
                'price_label' => '60K',
                'badge' => 'Populer',
                'description' => 'Paket 35K + cheesecake slice 1',
                'highlights' => ['Semua Paket 35K', '+ 1 Cheesecake Slice'],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => null,
                'code' => 'C',
                'name' => 'Paket Dekorasi C',
                'price' => 100000,
                'price_label' => '100K',
                'badge' => 'Best Value',
                'description' => 'Paket 35K + 1 whole cheesecake diameter 10cm + 1 minuman nucomu coffee',
                'highlights' => ['Semua Paket 35K', '+ 1 Whole Cheesecake Ø 10cm', '+ 1 Minuman Nucomu Coffee'],
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($packages as $pkg) {
            ReservationEventPackage::firstOrCreate(
                ['name' => $pkg['name']],
                $pkg
            );
        }
    }
}
