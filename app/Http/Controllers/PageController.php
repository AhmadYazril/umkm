<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\OperatingHour;
use App\Models\ReservationArea;
use App\Models\ReservationEventPackage;
use App\Models\ReservationField;
use App\Models\Setting;

class PageController extends Controller
{
    public function gallery()
    {
        $gallery = GalleryItem::where('is_active', true)->orderBy('sort_order')->get();

        if ($gallery->isEmpty()) {
            $configGallery = config('nucomu.gallery', []);
            $gallery = collect($configGallery)->map(function ($item) {
                return (object) [
                    'id' => $item['id'] ?? 1,
                    'image' => $item['image'] ?? '',
                    'image_url' => $item['image'] ?? '',
                    'caption' => $item['title'] ?? 'Nucomu Cafe',
                    'title' => $item['title'] ?? 'Nucomu Cafe',
                    'description' => $item['description'] ?? 'Detail sudut arsitektur monokrom dan suasana hangat di Nucomu Cafe Tulungagung.',
                    'category' => $item['category'] ?? 'Interior',
                    'category_badge' => strtoupper($item['category'] ?? 'Interior'),
                    'is_active' => true,
                ];
            });
        }

        return view('public.gallery', compact('gallery'));
    }

    public function facilities()
    {
        $facilities = Facility::where('is_active', true)->orderBy('sort_order')->get();

        return view('public.facilities', compact('facilities'));
    }

    public function reservation()
    {
        $hours = OperatingHour::orderBy('day_of_week')->get();
        $fields = ReservationField::active()->get();
        $areas = ReservationArea::active()->get();
        $eventBundle = ReservationEventPackage::loadPublicBundle();
        $eventCategories = $eventBundle['categories'];
        $eventPackages = $eventBundle['packages'];

        return view('public.reservation', compact('hours', 'fields', 'areas', 'eventCategories', 'eventPackages'));
    }

    public function contact()
    {
        $contact = NucomuController::getContactSettings();
        $settings = Setting::pluck('value', 'key');
        $operatingHours = OperatingHour::orderBy('day_of_week')->get();

        return view('public.contact', compact('contact', 'settings', 'operatingHours'));
    }

    public function events()
    {
        $events = Event::where('is_active', true)->orderBy('date')->get();

        return view('public.events', compact('events'));
    }

    public function services()
    {
        return view('public.services');
    }
}
