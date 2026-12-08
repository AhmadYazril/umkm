<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\OperatingHour;
use App\Models\ReservationArea;
use App\Models\ReservationField;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PageControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_gallery_page_renders_active_database_items_ordered_by_sort_order(): void
    {
        GalleryItem::create([
            'image' => 'https://example.com/hidden.jpg',
            'caption' => 'Sudut Tersembunyi',
            'category' => 'Interior',
            'sort_order' => 1,
            'is_active' => false,
        ]);

        GalleryItem::create([
            'image' => 'https://example.com/second.jpg',
            'caption' => 'Bar Espresso Malam',
            'category' => 'Coffee',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        GalleryItem::create([
            'image' => 'https://example.com/first.jpg',
            'caption' => 'Meja Kerja Pagi',
            'category' => 'Space',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get(route('gallery'));

        $response->assertOk();
        $response->assertDontSee('Sudut Tersembunyi');
        $response->assertSeeInOrder(['Meja Kerja Pagi', 'Bar Espresso Malam']);
    }

    public function test_gallery_page_falls_back_to_config_when_no_active_items_exist(): void
    {
        $response = $this->get(route('gallery'));

        $response->assertOk();
        $response->assertViewHas('gallery', fn ($gallery): bool => $gallery->isNotEmpty());
    }

    public function test_facilities_page_renders_only_active_facilities_in_order(): void
    {
        Facility::create([
            'slug' => 'hidden-room',
            'tab_name' => 'Hidden',
            'title' => 'Ruangan Nonaktif',
            'label' => 'Ruangan Nonaktif',
            'sort_order' => 1,
            'is_active' => false,
        ]);

        Facility::create([
            'slug' => 'outdoor-garden',
            'tab_name' => 'Outdoor',
            'title' => 'Taman Terbuka',
            'label' => 'Taman Terbuka',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Facility::create([
            'slug' => 'indoor-ac',
            'tab_name' => 'Indoor',
            'title' => 'Ruang Indoor AC',
            'label' => 'Ruang Indoor AC',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get(route('facilities'));

        $response->assertOk();
        $response->assertDontSee('Ruangan Nonaktif');
        $response->assertSeeInOrder(['Ruang Indoor AC', 'Taman Terbuka']);
    }

    public function test_reservation_page_renders_active_areas_fields_and_operating_hours(): void
    {
        OperatingHour::create([
            'day_of_week' => 1,
            'day_name' => 'Senin',
            'open_time' => '11:00',
            'close_time' => '21:00',
            'is_closed' => false,
        ]);

        ReservationArea::create([
            'name' => 'Indoor Lounge',
            'max_guests' => 20,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ReservationArea::create([
            'name' => 'Gudang Arsip',
            'max_guests' => 5,
            'is_active' => false,
            'sort_order' => 2,
        ]);

        ReservationField::create([
            'field_key' => 'company_name',
            'label' => 'Nama Instansi',
            'type' => 'text',
            'is_required' => false,
            'is_active' => true,
            'is_system' => false,
            'sort_order' => 1,
        ]);

        $response = $this->get(route('reservation'));

        $response->assertOk();
        $response->assertSee('Indoor Lounge');
        $response->assertDontSee('Gudang Arsip');
        $response->assertViewHas('fields', fn ($fields): bool => $fields->pluck('field_key')->contains('company_name'));
    }

    public function test_contact_and_services_pages_render_successfully(): void
    {
        $this->get(route('contact'))->assertOk();
        $this->get(route('services'))->assertOk();
    }

    public function test_events_page_renders_only_active_events_ordered_by_date(): void
    {
        Event::create([
            'title' => 'Event Arsip',
            'description' => 'Sudah tidak aktif',
            'date' => '2026-12-15 19:00:00',
            'is_active' => false,
        ]);

        Event::create([
            'title' => 'Acoustic Night Akhir Bulan',
            'description' => 'Live musik santai',
            'date' => '2026-12-28 19:00:00',
            'is_active' => true,
        ]);

        Event::create([
            'title' => 'Manual Brew Workshop',
            'description' => 'Belajar seduh V60',
            'date' => '2026-12-12 15:00:00',
            'is_active' => true,
        ]);

        $response = $this->get(route('events'));

        $response->assertOk();
        $response->assertDontSee('Event Arsip');
        $response->assertSeeInOrder(['Manual Brew Workshop', 'Acoustic Night Akhir Bulan']);
    }
}
