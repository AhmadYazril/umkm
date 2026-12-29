<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\NucomuController;
use App\Models\Event;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\OperatingHour;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Support\FileUploadHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function index()
    {
        $settings = collect();
        $hours = collect();
        $facilities = collect();

        try {
            $settings = Setting::pluck('value', 'key');
            $hours = OperatingHour::orderBy('day_of_week')->get();
            $facilities = Facility::orderBy('sort_order')->get();
        } catch (\Throwable $e) {
            // Keep empty collections if DB is unavailable
        }

        $operatingHours = $hours;
        $operatingSchedule = NucomuController::getOperatingHoursSchedule();
        $cafeOperatingStatus = KasirController::getCafeOperatingStatus();

        return view('admin.settings.index', compact(
            'settings',
            'hours',
            'operatingHours',
            'operatingSchedule',
            'cafeOperatingStatus',
            'facilities'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'cafe_name' => 'nullable|string|max:100',
            'cafe_tagline' => 'nullable|string|max:200',
            'cafe_logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'cafe_favicon' => 'nullable|mimes:ico,png,webp,jpg,jpeg|max:1024',
            'transaction_mode' => 'nullable|in:kasir,zendo,both',
            'order_mode_zendo' => 'nullable|in:0,1',
            'hide_dashboard_chart' => 'nullable|in:0,1',
            'show_dashboard_chart' => 'nullable|in:0,1',
            'zendo_whatsapp' => 'nullable|string|max:30',
            'zendo_courier_count' => 'nullable|integer|min:1|max:50',
            'zendo_couriers' => 'nullable|array',
            'zendo_couriers.*.name' => 'nullable|string|max:100',
            'zendo_couriers.*.phone' => 'nullable|string|max:30',
            'zendo_send_mode' => 'nullable|in:auto_direct,wa_redirect',
            'zendo_wa_api_url' => 'nullable|string|max:255',
            'zendo_wa_api_token' => 'nullable|string|max:255',
            'cafe_lat' => 'nullable|numeric',
            'cafe_lng' => 'nullable|numeric',
            'zendo_tier_0_3' => 'nullable|integer|min:0',
            'zendo_tier_3_4' => 'nullable|integer|min:0',
            'zendo_tier_4_5' => 'nullable|integer|min:0',
            'zendo_tier_5_6' => 'nullable|integer|min:0',
            'zendo_tier_6_7' => 'nullable|integer|min:0',
            'zendo_extra_per_km' => 'nullable|integer|min:0',
            'theme' => 'nullable|string|in:light,dark',
        ], [
            'cafe_logo.uploaded' => 'File logo resmi kafe gagal diunggah ke server.',
            'cafe_logo.image' => 'Berkas logo harus berupa gambar valid.',
            'cafe_logo.max' => 'Ukuran logo maksimal 2 MB (2048 KB).',
            'cafe_favicon.uploaded' => 'File favicon kafe gagal diunggah ke server.',
            'cafe_favicon.max' => 'Ukuran favicon maksimal 1 MB (1024 KB).',
        ]);

        try {
            $brandingDir = public_path('uploads/branding');
            if ($request->hasFile('cafe_logo') || $request->hasFile('cafe_favicon')) {
                FileUploadHelper::ensureDirectoryWritable($brandingDir, 'folder upload Branding');
            }

            // Upload logo if provided
            if ($request->hasFile('cafe_logo')) {
                $logoFile = $request->file('cafe_logo');
                $logoExt = FileUploadHelper::safeExtension($logoFile, ['png', 'jpg', 'jpeg', 'webp'], 'png');
                $logoName = 'logo_'.time().'_'.bin2hex(random_bytes(3)).'.'.$logoExt;
                $logoFile->move($brandingDir, $logoName);
                Setting::set('cafe_logo', $logoName);
            }

            // Upload favicon if provided
            if ($request->hasFile('cafe_favicon')) {
                $favFile = $request->file('cafe_favicon');
                $favExt = FileUploadHelper::safeExtension($favFile, ['ico', 'png', 'webp', 'jpg', 'jpeg'], 'png');
                $favName = 'favicon_'.time().'_'.bin2hex(random_bytes(3)).'.'.$favExt;
                $favFile->move($brandingDir, $favName);
                Setting::set('cafe_favicon', $favName);
            }
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal mengunggah berkas branding: '.$e->getMessage());
        }

        $keys = [
            'store_name', 'phone', 'address', 'instagram', 'tagline',
            'cafe_name', 'cafe_tagline', 'cafe_subtitle', 'cafe_story', 'cafe_history',
            'cafe_concept', 'cafe_address', 'cafe_landmark', 'cafe_maps_url', 'cafe_whatsapp',
            'cafe_email', 'cafe_instagram', 'cafe_tiktok',
            'hero_title', 'hero_subtitle', 'hero_badge',
            'cafe_story_headline', 'cafe_story_p1', 'cafe_story_p2', 'cafe_story_p3',
            'cafe_badge_tag1', 'cafe_badge_tag2', 'cafe_badge_tag3',
            'services_reservasi_desc', 'services_delivery_desc', 'services_online_desc',
            'google_places_api_key', 'google_place_id',
            'transaction_mode', 'zendo_whatsapp', 'zendo_send_mode',
            'zendo_wa_api_url', 'zendo_wa_api_token',
            'cafe_lat', 'cafe_lng',
            'zendo_tier_0_3', 'zendo_tier_3_4', 'zendo_tier_4_5',
            'zendo_tier_5_6', 'zendo_tier_6_7', 'zendo_extra_per_km',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        if ($request->filled('theme')) {
            Setting::setSiteTheme((string) $request->input('theme'));
        }

        // Synchronize transaction_mode with order_mode_* keys when updated from General Settings
        if ($request->has('transaction_mode') || $request->has('order_mode_zendo')) {
            $txMode = (string) ($request->input('transaction_mode') ?? Setting::get('transaction_mode', 'both'));
            if ($request->has('order_mode_zendo')) {
                $zendoOn = in_array((string) $request->input('order_mode_zendo'), ['1', 'true', 'yes'], true);
                $txMode = $zendoOn ? 'both' : 'kasir';
                Setting::set('transaction_mode', $txMode);
            }
            $dineInOn = in_array($txMode, ['kasir', 'both'], true);
            $zendoOn = in_array($txMode, ['zendo', 'both'], true);
            Setting::set('order_mode_dine_in', $dineInOn ? '1' : '0');
            Setting::set('order_mode_zendo', $zendoOn ? '1' : '0');
            Setting::set('order_mode_zendo_chat', $zendoOn ? '1' : '0');
            DashboardController::recordTransactionModeHistory($dineInOn || $zendoOn);
        }

        // Synchronize dashboard financial chart visibility settings (hide_dashboard_chart & show_dashboard_chart)
        if ($request->has('hide_dashboard_chart')) {
            $isHidden = in_array((string) $request->input('hide_dashboard_chart'), ['1', 'true', 'yes'], true);
            Setting::set('hide_dashboard_chart', $isHidden ? '1' : '0');
            Setting::set('show_dashboard_chart', $isHidden ? '0' : '1');
        } elseif ($request->has('show_dashboard_chart')) {
            $isShown = in_array((string) $request->input('show_dashboard_chart'), ['1', 'true', 'yes'], true);
            Setting::set('show_dashboard_chart', $isShown ? '1' : '0');
            Setting::set('hide_dashboard_chart', $isShown ? '0' : '1');
        }

        // Save multi-courier Zendo configuration (count + list of couriers & WhatsApp numbers)
        if ($request->has('zendo_couriers') || $request->has('zendo_courier_count')) {
            $submittedCouriers = array_values((array) $request->input('zendo_couriers', []));
            $requestedCount = (int) $request->input('zendo_courier_count', count($submittedCouriers) ?: 1);
            $courierCount = max(1, min(50, $requestedCount));

            $fallbackPhone = trim((string) $request->input('zendo_whatsapp', config('nucomu.contact.zendo_whatsapp', '6281234567890')));
            $normalizedCouriers = [];

            for ($i = 0; $i < $courierCount; $i++) {
                $idx = $i + 1;
                $raw = $submittedCouriers[$i] ?? [];
                $name = trim((string) ($raw['name'] ?? '')) ?: "Kurir Zendo {$idx}";
                $phone = trim((string) ($raw['phone'] ?? ''));
                if ($phone === '') {
                    $phone = (string) Setting::get("zendo_courier_{$idx}_phone", $idx === 1 ? $fallbackPhone : '');
                }

                $existingStatus = (string) Setting::get("zendo_courier_{$idx}_status", 'idle');
                $status = in_array($raw['status'] ?? '', ['idle', 'delivering', 'almost_done'], true)
                    ? $raw['status']
                    : (in_array($existingStatus, ['idle', 'delivering', 'almost_done'], true) ? $existingStatus : 'idle');

                $cleanPhone = $phone !== '' ? $this->normalizeWhatsappNumber($phone) : '';

                Setting::set("zendo_courier_{$idx}_name", $name);
                Setting::set("zendo_courier_{$idx}_phone", $phone);
                Setting::set("zendo_courier_{$idx}_status", $status);

                $normalizedCouriers[] = [
                    'index' => $idx,
                    'name' => $name,
                    'phone' => $phone,
                    'clean_phone' => $cleanPhone,
                    'status' => $status,
                ];
            }

            Setting::set('zendo_courier_count', (string) $courierCount);
            Setting::set('zendo_couriers', json_encode($normalizedCouriers, JSON_UNESCAPED_UNICODE));

            if (! empty($normalizedCouriers[0]['phone'])) {
                Setting::set('zendo_whatsapp', $normalizedCouriers[0]['phone']);
            }
        }

        // Keep legacy and current setting keys synchronized
        if ($request->has('store_name') && ! $request->has('cafe_name')) {
            Setting::set('cafe_name', $request->input('store_name'));
        }
        if ($request->has('phone') && ! $request->has('cafe_whatsapp')) {
            Setting::set('cafe_whatsapp', $request->input('phone'));
        }
        if ($request->has('address') && ! $request->has('cafe_address')) {
            Setting::set('cafe_address', $request->input('address'));
        }
        if ($request->has('instagram') && ! $request->has('cafe_instagram')) {
            Setting::set('cafe_instagram', $request->input('instagram'));
        }
        if ($request->has('tagline') && ! $request->has('cafe_tagline')) {
            Setting::set('cafe_tagline', $request->input('tagline'));
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengaturan berhasil disimpan.',
            ]);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    /**
     * Toggle or update visibility of the Financial Sales Chart on Admin Dashboard.
     */
    public function toggleDashboardChart(Request $request)
    {
        $request->validate([
            'hide_dashboard_chart' => 'nullable|in:0,1',
            'show_dashboard_chart' => 'nullable|in:0,1',
        ]);

        if ($request->has('hide_dashboard_chart')) {
            $isHidden = in_array((string) $request->input('hide_dashboard_chart'), ['1', 'true', 'yes'], true);
        } elseif ($request->has('show_dashboard_chart')) {
            $isHidden = ! in_array((string) $request->input('show_dashboard_chart'), ['1', 'true', 'yes'], true);
        } else {
            $currentHidden = in_array((string) Setting::get('hide_dashboard_chart', '0'), ['1', 'true', 'yes'], true)
                || in_array((string) Setting::get('show_dashboard_chart', '1'), ['0', 'false', 'no'], true);
            $isHidden = ! $currentHidden;
        }

        Setting::set('hide_dashboard_chart', $isHidden ? '1' : '0');
        Setting::set('show_dashboard_chart', $isHidden ? '0' : '1');

        $msg = $isHidden
            ? 'Grafik keuangan penjualan di Dashboard berhasil disembunyikan (Hide) dan dinonaktifkan.'
            : 'Grafik keuangan penjualan di Dashboard berhasil ditampilkan kembali dan diaktifkan.';

        return back()->with('success', $msg);
    }

    /**
     * Test automatic WhatsApp Gateway message delivery to a Zendo courier.
     */
    public function testZendoWhatsapp(Request $request)
    {
        $phone = trim((string) $request->input('phone', ''));
        $apiUrl = trim((string) $request->input('api_url', Setting::get('zendo_wa_api_url', 'https://api.fonnte.com/send')));
        $apiToken = trim((string) $request->input('api_token', Setting::get('zendo_wa_api_token', '')));

        $resolvedUrl = $apiUrl !== '' ? $apiUrl : 'https://api.fonnte.com/send';
        $parsedUrl = parse_url($resolvedUrl);
        $urlScheme = strtolower((string) ($parsedUrl['scheme'] ?? ''));
        $urlHost = strtolower((string) ($parsedUrl['host'] ?? ''));

        if (! filter_var($resolvedUrl, FILTER_VALIDATE_URL) || $urlScheme !== 'https' || $urlHost === '') {
            return response()->json([
                'success' => false,
                'message' => 'URL API WhatsApp Gateway tidak valid. Wajib menggunakan alamat HTTPS yang valid.',
            ], 422);
        }

        $resolvedIp = gethostbyname($urlHost);
        if (
            in_array($urlHost, ['localhost', '127.0.0.1', '::1'], true)
            || ($resolvedIp !== $urlHost && filter_var($resolvedIp, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'URL API WhatsApp Gateway tidak boleh mengarah ke jaringan lokal atau privat.',
            ], 422);
        }

        if ($phone === '') {
            $phone = (string) Setting::get('zendo_whatsapp', config('nucomu.contact.zendo_whatsapp', '6281234567890'));
        }
        $cleanPhone = $this->normalizeWhatsappNumber($phone);

        if ($apiToken === '') {
            return response()->json([
                'success' => false,
                'message' => 'Token API WhatsApp Gateway masih kosong. Silakan isi Token API (misal dari fonnte.com) terlebih dahulu agar sistem dapat mengirim pesan WhatsApp secara otomatis di background tanpa klik manual.',
            ], 422);
        }

        try {
            $testMessage = "✅ *[TES SISTEM NUCOMU CAFE]*\nKoneksi Auto-Send WhatsApp Kurir Zendo berhasil terhubung! Pesanan pelanggan akan langsung masuk ke nomor ini secara otomatis.";

            $response = Http::connectTimeout(4)
                ->timeout(8)
                ->withHeaders([
                    'Authorization' => $apiToken,
                ])
                ->asForm()
                ->post($resolvedUrl, [
                    'target' => $cleanPhone,
                    'phone' => $cleanPhone,
                    'message' => $testMessage,
                    'countryCode' => '62',
                ]);

            $json = $response->json();
            $isOk = $response->successful() && (($json['status'] ?? true) !== false);

            if ($isOk) {
                return response()->json([
                    'success' => true,
                    'message' => "Pesan tes berhasil dikirim otomatis ke nomor WhatsApp Kurir (+{$cleanPhone})!",
                ]);
            }

            $reason = $json['reason'] ?? $json['message'] ?? ('HTTP '.$response->status());

            return response()->json([
                'success' => false,
                'message' => "Gateway menolak pengiriman: {$reason}. Pastikan Token API aktif dan perangkat WhatsApp sudah terhubung.",
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghubungi server WhatsApp Gateway: '.$e->getMessage(),
            ], 500);
        }
    }

    protected function normalizeWhatsappNumber(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }
        if ($digits === '') {
            $digits = '6281234567890';
        }

        return $digits;
    }

    /**
     * Update weekly 7-day cafe and cashier operating hours.
     */
    public function updateHours(Request $request): RedirectResponse
    {
        $dayNames = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        $rawDays = $request->input('hours', []);
        if (! is_array($rawDays) || $rawDays === []) {
            return back()->withErrors(['hours' => 'Data jam operasional tidak valid.']);
        }

        $validator = Validator::make($request->all(), [
            'hours' => ['required', 'array'],
            'hours.*.open_time' => ['nullable', 'regex:/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/'],
            'hours.*.close_time' => ['nullable', 'regex:/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/'],
            'hours.*.is_closed' => ['nullable'],
        ], [
            'hours.*.open_time.regex' => 'Format jam buka harus HH:MM (contoh: 11:00).',
            'hours.*.close_time.regex' => 'Format jam tutup harus HH:MM (contoh: 21:00).',
        ]);

        $validator->after(function ($validator) use ($rawDays, $dayNames): void {
            foreach ($rawDays as $dayOfWeek => $data) {
                $dow = is_numeric($dayOfWeek) ? (int) $dayOfWeek : -1;
                if (! array_key_exists($dow, $dayNames) || ! is_array($data)) {
                    $validator->errors()->add('hours', 'Hari operasional tidak dikenali.');

                    continue;
                }

                $isClosed = in_array((string) ($data['is_closed'] ?? '0'), ['1', 'true', 'on', 'yes'], true);
                if (! $isClosed) {
                    if (empty($data['open_time'])) {
                        $validator->errors()->add("hours.{$dow}.open_time", "Jam buka hari {$dayNames[$dow]} wajib diisi jika tidak libur.");
                    }
                    if (empty($data['close_time'])) {
                        $validator->errors()->add("hours.{$dow}.close_time", "Jam tutup hari {$dayNames[$dow]} wajib diisi jika tidak libur.");
                    }
                }
            }
        });

        $validator->validate();

        foreach ($rawDays as $dayOfWeek => $data) {
            $dow = (int) $dayOfWeek;
            if (! array_key_exists($dow, $dayNames)) {
                continue;
            }

            $isClosed = in_array((string) ($data['is_closed'] ?? '0'), ['1', 'true', 'on', 'yes'], true);
            $openTime = $isClosed ? null : substr(trim((string) $data['open_time']), 0, 5);
            $closeTime = $isClosed ? null : substr(trim((string) $data['close_time']), 0, 5);

            OperatingHour::updateOrCreate(
                ['day_of_week' => $dow],
                [
                    'day_name' => $dayNames[$dow],
                    'open_time' => $openTime,
                    'close_time' => $closeTime,
                    'is_closed' => $isClosed,
                ]
            );
        }

        return back()->with('success', 'Jam operasional kafe & kasir berhasil diperbarui.');
    }

    // ── Reservasi ──────────────────────────────────────
    public function reservations(Request $request)
    {
        $query = Reservation::query();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $reservations = $query->latest()->paginate(20);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function updateReservation(Request $request, Reservation $reservation)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,cancelled']);
        $reservation->update(['status' => $request->status]);

        return back()->with('success', 'Status reservasi diperbarui.');
    }

    // ── Galeri ─────────────────────────────────────────
    public function gallery()
    {
        $items = GalleryItem::orderBy('sort_order')->get();

        return view('admin.gallery.index', compact('items'));
    }

    public function storeGallery(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:4096',
            'caption' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'author' => 'nullable|string|max:100',
            'time_label' => 'nullable|string|max:50',
            'category_badge' => 'nullable|string|max:50',
            'avatar_url' => 'nullable|url|max:500',
            'description' => 'nullable|string|max:500',
        ]);
        $path = $request->file('image')->store('gallery', 'public');
        GalleryItem::create([
            'image' => $path,
            'caption' => $request->caption,
            'category' => $request->category ?? 'ambience',
            'sort_order' => GalleryItem::max('sort_order') + 1,
            'author' => $request->author,
            'time_label' => $request->time_label,
            'category_badge' => $request->category_badge,
            'avatar_url' => $request->avatar_url,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Foto berhasil ditambahkan.');
    }

    public function destroyGallery(GalleryItem $galleryItem)
    {
        Storage::disk('public')->delete($galleryItem->image);
        $galleryItem->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    // ── Testimoni ──────────────────────────────────────
    public function testimonials()
    {
        $testimonials = Testimonial::latest()->paginate(20);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        $testimonial->deleteReviewImageFile();
        $testimonial->delete();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }

    public function deleteSampleTestimonials()
    {
        $samples = Testimonial::where('is_sample', true)->get();
        $count = $samples->count();
        foreach ($samples as $sample) {
            $sample->deleteReviewImageFile();
            $sample->delete();
        }

        return back()->with('success', "$count testimoni data contoh berhasil dihapus.");
    }

    public function toggleTestimonial(Testimonial $testimonial)
    {
        $testimonial->update(['is_active' => ! $testimonial->is_active]);

        return back()->with('success', 'Status ulasan diperbarui.');
    }

    // ── Events ─────────────────────────────────────────
    public function events()
    {
        $events = Event::latest()->paginate(20);

        return view('admin.events.index', compact('events'));
    }

    public function storeEvent(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string|max:2000',
            'date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $data = $request->only(['title', 'description', 'date']);
        $data['is_active'] = true;
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }
        Event::create($data);

        return back()->with('success', 'Event berhasil ditambahkan.');
    }

    public function destroyEvent(Event $event)
    {
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }
        $event->delete();

        return back()->with('success', 'Event berhasil dihapus.');
    }
}
