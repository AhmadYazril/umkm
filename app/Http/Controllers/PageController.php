<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\OperatingHour;
use App\Models\Reservation;
use App\Models\ReservationArea;
use App\Models\ReservationEventPackage;
use App\Models\ReservationField;
use App\Models\Setting;
use Illuminate\Http\Request;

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

    public function storeReservation(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'date' => 'required|date|after:today',
            'time' => 'required',
            'guests' => 'required|integer|min:1|max:50',
            'notes' => 'nullable|string|max:500',
        ]);

        Reservation::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'date' => $request->date,
            'time' => $request->time,
            'guests' => $request->guests,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        $whatsapp = Setting::get('cafe_whatsapp', '');
        $message = urlencode("Halo Nucomu Cafe, saya {$request->name} ingin konfirmasi reservasi untuk {$request->guests} orang pada {$request->date} pukul {$request->time}. Terima kasih!");
        $waUrl = $whatsapp ? "https://wa.me/{$whatsapp}?text={$message}" : null;

        return view('public.reservation-success', compact('waUrl'));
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
