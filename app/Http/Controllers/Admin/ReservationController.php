<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\ReservationArea;
use App\Models\ReservationEventCategory;
use App\Models\ReservationEventPackage;
use App\Models\ReservationField;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReservationController extends Controller
{
    /**
     * Display a listing of reservations and form builder manager.
     */
    public function index(Request $request): View|JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        $status = strtolower(trim((string) $request->input('status', 'all')));
        $dateFilter = trim((string) $request->input('date_filter', 'all'));
        $rawTab = strtolower(trim((string) $request->input('tab', 'daftar')));
        $tab = in_array($rawTab, ['daftar', 'pengaturan'], true) ? $rawTab : 'daftar';

        $query = Reservation::query();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhere('notes', 'like', "%{$q}%");
            });
        }

        // Status filter mapping:
        // 'baru' / 'pending' => pending
        // 'sudah_dibalas' / 'confirmed' / 'completed' => confirmed or completed
        // 'all' / others => all reservations
        if (in_array($status, ['baru', 'pending'], true)) {
            $query->where('status', 'pending');
        } elseif (in_array($status, ['sudah_dibalas', 'confirmed', 'completed'], true)) {
            $query->whereIn('status', ['confirmed', 'completed']);
        } elseif ($status === 'cancelled') {
            $query->where('status', 'cancelled');
        }

        if ($dateFilter === 'today') {
            $query->whereDate('date', today());
        } elseif ($dateFilter === 'upcoming') {
            $query->whereDate('date', '>=', today());
        } elseif ($dateFilter === 'past') {
            $query->whereDate('date', '<', today());
        }

        // Sorting: Status "Baru" (pending) always on top, then nearest schedule date & time
        $todayStr = today()->toDateString();
        $reservations = $query->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByRaw('CASE WHEN date >= ? THEN 0 ELSE 1 END', [$todayStr])
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $totalCount = Reservation::count();
        $newCount = Reservation::where('status', 'pending')->count();
        $repliedCount = Reservation::whereIn('status', ['confirmed', 'completed'])->count();
        $cancelledCount = Reservation::where('status', 'cancelled')->count();

        // Compatibility aliases
        $pendingCount = $newCount;
        $confirmedCount = $repliedCount;
        $completedCount = 0;

        if ($request->wantsJson() || $request->ajax() || $request->has('poll')) {
            return response()->json([
                'success' => true,
                'total_count' => $totalCount,
                'new_count' => $newCount,
                'replied_count' => $repliedCount,
                'cancelled_count' => $cancelledCount,
                'latest_id' => (int) Reservation::max('id'),
            ]);
        }

        // Form builder fields
        $fields = ReservationField::orderBy('sort_order')->orderBy('id')->get();

        // Reservation areas
        $areas = ReservationArea::orderBy('sort_order')->orderBy('id')->get();

        // Event categories & decoration packages
        $eventCategories = Schema::hasTable('reservation_event_categories')
            ? ReservationEventCategory::orderBy('sort_order')->orderBy('id')->get()
            : collect();
        $eventPackages = Schema::hasTable('reservation_event_packages')
            ? ReservationEventPackage::with('category')->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        // Active WhatsApp destination number
        $destinationWhatsapp = Setting::get('reservation_whatsapp')
            ?: Setting::get('cafe_whatsapp', config('nucomu.contact.whatsapp_number', '081234567890'));

        // Customizable greeting message template for WhatsApp
        $defaultTemplate = 'Halo Kak {nama}, kami dari Nucomu Cafe. Terima kasih sudah reservasi untuk {tanggal} pukul {jam} untuk {jumlah} orang. Kami ingin mengonfirmasi reservasinya ya.';
        $waGreetingTemplate = Setting::get('reservation_whatsapp_template', $defaultTemplate) ?: $defaultTemplate;

        return view('admin.reservations.index', compact(
            'reservations',
            'fields',
            'areas',
            'eventCategories',
            'eventPackages',
            'destinationWhatsapp',
            'waGreetingTemplate',
            'totalCount',
            'newCount',
            'repliedCount',
            'pendingCount',
            'confirmedCount',
            'completedCount',
            'cancelledCount',
            'q',
            'status',
            'dateFilter',
            'tab'
        ));
    }

    /**
     * Update reservation status (supports both legacy statuses and new Baru/Sudah dibalas).
     */
    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse|JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled,baru,sudah_dibalas',
        ]);

        $statusInput = (string) $request->input('status');
        $newStatus = match ($statusInput) {
            'baru' => 'pending',
            'sudah_dibalas' => 'confirmed',
            default => $statusInput,
        };

        $reservation->update(['status' => $newStatus]);

        $displayLabel = match ($newStatus) {
            'pending' => 'Baru',
            'confirmed', 'completed' => 'Sudah dibalas',
            'cancelled' => 'Dibatalkan',
            default => $reservation->status_label,
        };
        $message = "Status reservasi untuk {$reservation->name} berhasil diubah menjadi: {$displayLabel}.";

        if ($request->wantsJson() || $request->ajax()) {
            $totalCount = Reservation::count();
            $newCount = Reservation::where('status', 'pending')->count();
            $repliedCount = Reservation::whereIn('status', ['confirmed', 'completed'])->count();

            return response()->json([
                'success' => true,
                'status' => $reservation->status,
                'status_label' => $displayLabel,
                'display_status' => $reservation->display_status,
                'new_count' => $newCount,
                'replied_count' => $repliedCount,
                'total_count' => $totalCount,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Delete reservation with confirmation and auto cleanup of attached uploaded files.
     */
    public function destroy(Reservation $reservation): RedirectResponse
    {
        $name = $reservation->name ?: 'Pelanggan';
        $reservation->deleteUploadedFiles();
        $reservation->delete();

        return back()->with('success', "Data reservasi dari {$name} berhasil dihapus.");
    }

    /**
     * Update admin target WhatsApp number & optional message template.
     */
    public function updateWhatsapp(Request $request): RedirectResponse
    {
        if ($request->boolean('reset_template')) {
            Setting::forget('reservation_whatsapp_template');

            return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
                ->with('success', 'Pesan awal WhatsApp berhasil dikembalikan ke format bawaan.');
        }

        if ($request->has('wa_template')) {
            $trimmedTemplate = trim((string) $request->input('wa_template', ''));
            if ($trimmedTemplate === '') {
                Setting::forget('reservation_whatsapp_template');
            } else {
                Setting::set('reservation_whatsapp_template', $trimmedTemplate);
            }
        }

        if ($request->has('whatsapp_number')) {
            $request->validate([
                'whatsapp_number' => ['required', 'string', 'min:9', 'max:25'],
            ], [
                'whatsapp_number.required' => 'Nomor WhatsApp tujuan wajib diisi.',
                'whatsapp_number.min' => 'Nomor WhatsApp minimal 9 digit angka.',
            ]);

            $raw = trim((string) $request->input('whatsapp_number'));
            $clean = preg_replace('/[^0-9]/', '', $raw);

            if (str_starts_with($clean, '08')) {
                $clean = '628'.substr($clean, 2);
            } elseif (str_starts_with($clean, '8')) {
                $clean = '628'.substr($clean, 1);
            }

            if (strlen($clean) < 10) {
                return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
                    ->withInput()
                    ->withErrors(['whatsapp_number' => 'Format nomor WhatsApp tidak valid (terlalu pendek, minimal 10 digit).']);
            }

            Setting::set('reservation_whatsapp', $clean);
            Setting::set('cafe_whatsapp', $clean);
        }

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', 'Pengaturan WhatsApp reservasi berhasil disimpan.');
    }

    /**
     * Store a new reservation area.
     */
    public function storeArea(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'max_guests' => 'nullable|integer|min:1|max:5000',
        ], [
            'name.required' => 'Nama area tempat wajib diisi.',
            'name.max' => 'Nama area maksimal 100 karakter.',
            'max_guests.integer' => 'Batas maksimal tamu harus berupa bilangan bulat.',
            'max_guests.min' => 'Batas maksimal tamu minimal 1 orang.',
        ]);

        $sortOrder = (int) ReservationArea::max('sort_order') + 1;

        ReservationArea::create([
            'name' => trim((string) $request->input('name')),
            'description' => $request->filled('description') ? trim((string) $request->input('description')) : null,
            'max_guests' => $request->filled('max_guests') ? (int) $request->input('max_guests') : null,
            'is_active' => true,
            'sort_order' => $sortOrder,
        ]);

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Area \"{$request->input('name')}\" berhasil ditambahkan.");
    }

    /**
     * Update an existing reservation area.
     */
    public function updateArea(Request $request, ReservationArea $area): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'max_guests' => 'nullable|integer|min:1|max:5000',
        ], [
            'name.required' => 'Nama area tempat wajib diisi.',
            'name.max' => 'Nama area maksimal 100 karakter.',
            'max_guests.integer' => 'Batas maksimal tamu harus berupa bilangan bulat.',
            'max_guests.min' => 'Batas maksimal tamu minimal 1 orang.',
        ]);

        $area->name = trim((string) $request->input('name'));
        $area->description = $request->filled('description') ? trim((string) $request->input('description')) : null;
        $area->max_guests = $request->filled('max_guests') ? (int) $request->input('max_guests') : null;
        $area->save();

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Area \"{$area->name}\" berhasil diperbarui.");
    }

    /**
     * Toggle active/inactive state of a reservation area (must keep at least 1 active area).
     */
    public function toggleArea(ReservationArea $area): RedirectResponse
    {
        if ($area->is_active && ReservationArea::where('is_active', true)->count() <= 1) {
            return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
                ->withErrors(['area' => 'Minimal satu area tempat harus tetap aktif agar pelanggan dapat memilih area saat reservasi.']);
        }

        $area->is_active = ! $area->is_active;
        $area->save();

        $statusText = $area->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Area \"{$area->name}\" berhasil {$statusText}.");
    }

    /**
     * Move reservation area up or down in display order.
     */
    public function moveArea(Request $request, ReservationArea $area): RedirectResponse
    {
        $request->validate([
            'direction' => 'required|in:up,down',
        ]);

        $all = ReservationArea::orderBy('sort_order')->orderBy('id')->get()->values();
        $index = $all->search(fn (ReservationArea $item) => $item->id === $area->id);

        if ($index !== false) {
            $direction = (string) $request->input('direction');
            $targetIndex = $direction === 'up' ? $index - 1 : $index + 1;

            if ($targetIndex >= 0 && $targetIndex < $all->count()) {
                $items = $all->all();
                $temp = $items[$index];
                $items[$index] = $items[$targetIndex];
                $items[$targetIndex] = $temp;

                foreach (array_values($items) as $idx => $item) {
                    $item->update(['sort_order' => $idx + 1]);
                }
            }
        }

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Urutan area \"{$area->name}\" diperbarui.");
    }

    /**
     * Delete an unused reservation area. Refuses deletion if used in any reservation or if last active.
     */
    public function destroyArea(ReservationArea $area): RedirectResponse
    {
        if ($area->isUsedInReservations()) {
            return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
                ->withErrors(['area' => "Area \"{$area->name}\" sudah pernah dipakai pada data reservasi sehingga tidak dapat dihapus. Nonaktifkan saja bila tidak ingin ditampilkan lagi."]);
        }

        if ($area->is_active && ReservationArea::where('is_active', true)->count() <= 1) {
            return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
                ->withErrors(['area' => 'Minimal satu area tempat harus tetap aktif.']);
        }

        $name = $area->name;
        $area->delete();

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Area \"{$name}\" berhasil dihapus.");
    }

    /**
     * Add a new dynamic field to the Reservation Form Builder.
     */
    public function storeField(Request $request): RedirectResponse
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'type' => 'required|in:text,tel,date,time,number,textarea,photo,checkbox',
            'placeholder' => 'nullable|string|max:255',
            'is_required' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'checkbox_options' => 'nullable|string',
        ], [
            'label.required' => 'Judul / Label kolom formulir tidak boleh kosong.',
            'label.max' => 'Judul kolom formulir maksimal 100 karakter.',
            'type.required' => 'Tipe kolom formulir wajib dipilih.',
        ]);

        $type = $request->input('type');
        $optionsArray = null;

        if ($type === 'checkbox') {
            $rawOptions = (string) $request->input('checkbox_options', '');
            $parsed = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", '', $rawOptions)))));
            if (count($parsed) < 2) {
                return back()->withInput()->withErrors([
                    'checkbox_options' => 'Kolom checkbox pilihan wajib memiliki minimal 2 pilihan opsi (pisahkan satu opsi per baris).',
                ]);
            }
            $optionsArray = $parsed;
        }

        // Generate clean unique key
        $baseKey = Str::slug($request->input('label'), '_');
        if (empty($baseKey)) {
            $baseKey = 'field_'.time();
        }
        $fieldKey = $baseKey;
        $counter = 1;
        while (ReservationField::where('field_key', $fieldKey)->exists()) {
            $fieldKey = $baseKey.'_'.$counter++;
        }

        $sortOrder = $request->filled('sort_order')
            ? (int) $request->input('sort_order')
            : ((int) ReservationField::max('sort_order') + 1);

        ReservationField::create([
            'label' => trim((string) $request->input('label')),
            'field_key' => $fieldKey,
            'type' => $type,
            'placeholder' => $request->filled('placeholder') ? trim((string) $request->input('placeholder')) : null,
            'options' => $optionsArray,
            'is_required' => $request->boolean('is_required', false),
            'sort_order' => $sortOrder,
            'is_active' => true,
        ]);

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Kolom formulir \"{$request->input('label')}\" berhasil ditambahkan.");
    }

    /**
     * Update an existing field in the Form Builder.
     */
    public function updateField(Request $request, ReservationField $field): RedirectResponse
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'type' => 'required|in:text,tel,date,time,number,textarea,photo,checkbox',
            'placeholder' => 'nullable|string|max:255',
            'is_required' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'checkbox_options' => 'nullable|string',
        ], [
            'label.required' => 'Judul / Label kolom formulir tidak boleh kosong.',
            'type.required' => 'Tipe kolom formulir wajib dipilih.',
        ]);

        $type = $request->input('type');
        $optionsArray = null;

        if ($type === 'checkbox') {
            $rawOptions = (string) $request->input('checkbox_options', '');
            $parsed = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", '', $rawOptions)))));
            if (count($parsed) < 2) {
                return back()->withInput()->withErrors([
                    'checkbox_options' => 'Kolom checkbox pilihan wajib memiliki minimal 2 pilihan opsi (pisahkan satu opsi per baris).',
                ]);
            }
            $optionsArray = $parsed;
        }

        $field->label = trim((string) $request->input('label'));
        $field->type = $type;
        $field->placeholder = $request->filled('placeholder') ? trim((string) $request->input('placeholder')) : null;
        $field->options = $optionsArray;
        $field->is_required = $request->boolean('is_required', false);

        if ($request->filled('sort_order')) {
            $field->sort_order = (int) $request->input('sort_order');
        }

        $field->save();

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Kolom formulir \"{$field->label}\" berhasil diperbarui.");
    }

    /**
     * Toggle active/inactive of a form field.
     */
    public function toggleField(ReservationField $field): RedirectResponse
    {
        $field->is_active = ! $field->is_active;
        $field->save();

        $status = $field->is_active ? 'ditampilkan' : 'disembunyikan';

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Kolom \"{$field->label}\" berhasil {$status} pada formulir.");
    }

    /**
     * Delete a field from the Form Builder.
     */
    public function destroyField(ReservationField $field): RedirectResponse
    {
        $label = $field->label;
        $field->delete();

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Kolom \"{$label}\" berhasil dihapus dari formulir. Data reservasi lama tetap tersimpan aman.");
    }

    /**
     * Store a new event category for reservation packages.
     */
    public function storeEventCategory(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'title' => 'nullable|string|max:150',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:60',
        ], [
            'name.required' => 'Nama kategori acara wajib diisi.',
            'name.max' => 'Nama kategori acara maksimal 100 karakter.',
        ]);

        $name = trim((string) $request->input('name'));
        $baseSlug = Str::slug($name);
        if ($baseSlug === '') {
            $baseSlug = 'kategori-'.time();
        }
        $slug = $baseSlug;
        $counter = 1;
        while (ReservationEventCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        $title = $request->filled('title')
            ? trim((string) $request->input('title'))
            : "Paket Acara {$name}";

        $sortOrder = (int) ReservationEventCategory::max('sort_order') + 1;

        ReservationEventCategory::create([
            'slug' => $slug,
            'name' => $name,
            'title' => $title,
            'subtitle' => $request->filled('subtitle') ? trim((string) $request->input('subtitle')) : null,
            'description' => $request->filled('description') ? trim((string) $request->input('description')) : null,
            'icon' => $request->filled('icon') ? trim((string) $request->input('icon')) : 'celebration',
            'is_active' => true,
            'sort_order' => $sortOrder,
        ]);

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Kategori acara \"{$name}\" berhasil ditambahkan.");
    }

    /**
     * Update an existing event category.
     */
    public function updateEventCategory(Request $request, ReservationEventCategory $category): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'title' => 'nullable|string|max:150',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:60',
        ], [
            'name.required' => 'Nama kategori acara wajib diisi.',
            'name.max' => 'Nama kategori acara maksimal 100 karakter.',
        ]);

        $name = trim((string) $request->input('name'));
        $category->name = $name;
        $category->title = $request->filled('title')
            ? trim((string) $request->input('title'))
            : "Paket Acara {$name}";
        $category->subtitle = $request->filled('subtitle') ? trim((string) $request->input('subtitle')) : null;
        $category->description = $request->filled('description') ? trim((string) $request->input('description')) : null;
        $category->icon = $request->filled('icon') ? trim((string) $request->input('icon')) : ($category->icon ?: 'celebration');
        $category->save();

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Kategori acara \"{$category->name}\" berhasil diperbarui.");
    }

    /**
     * Toggle active state of an event category.
     */
    public function toggleEventCategory(ReservationEventCategory $category): RedirectResponse
    {
        $category->is_active = ! $category->is_active;
        $category->save();

        $statusText = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Kategori acara \"{$category->name}\" berhasil {$statusText}.");
    }

    /**
     * Delete an event category.
     */
    public function destroyEventCategory(ReservationEventCategory $category): RedirectResponse
    {
        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Kategori acara \"{$name}\" berhasil dihapus.");
    }

    /**
     * Store a new decoration package.
     */
    public function storeEventPackage(Request $request): RedirectResponse
    {
        $request->validate([
            'category_id' => 'nullable|integer|exists:reservation_event_categories,id',
            'code' => 'nullable|string|max:20',
            'name' => 'required|string|max:150',
            'price' => 'required|integer|min:0|max:100000000',
            'price_label' => 'nullable|string|max:50',
            'badge' => 'nullable|string|max:60',
            'description' => 'nullable|string|max:500',
            'highlights_text' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama paket acara wajib diisi.',
            'name.max' => 'Nama paket acara maksimal 150 karakter.',
            'price.required' => 'Harga paket wajib diisi.',
            'price.integer' => 'Harga paket harus berupa angka bulat (Rupiah).',
            'price.min' => 'Harga paket tidak boleh negatif.',
            'category_id.exists' => 'Kategori acara yang dipilih tidak ditemukan.',
        ]);

        $price = (int) $request->input('price', 0);
        $priceLabel = $request->filled('price_label')
            ? trim((string) $request->input('price_label'))
            : ReservationEventPackage::formatShortPrice($price);

        $highlights = $this->parsePackageHighlights((string) $request->input('highlights_text', ''));
        $sortOrder = (int) ReservationEventPackage::max('sort_order') + 1;

        ReservationEventPackage::create([
            'category_id' => $request->filled('category_id') ? (int) $request->input('category_id') : null,
            'code' => $request->filled('code') ? strtoupper(trim((string) $request->input('code'))) : null,
            'name' => trim((string) $request->input('name')),
            'price' => $price,
            'price_label' => $priceLabel,
            'badge' => $request->filled('badge') ? trim((string) $request->input('badge')) : null,
            'description' => $request->filled('description') ? trim((string) $request->input('description')) : null,
            'highlights' => $highlights,
            'is_active' => true,
            'sort_order' => $sortOrder,
        ]);

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Paket \"{$request->input('name')}\" berhasil ditambahkan dan disinkronkan ke website.");
    }

    /**
     * Update an existing decoration package.
     */
    public function updateEventPackage(Request $request, ReservationEventPackage $package): RedirectResponse
    {
        $request->validate([
            'category_id' => 'nullable|integer|exists:reservation_event_categories,id',
            'code' => 'nullable|string|max:20',
            'name' => 'required|string|max:150',
            'price' => 'required|integer|min:0|max:100000000',
            'price_label' => 'nullable|string|max:50',
            'badge' => 'nullable|string|max:60',
            'description' => 'nullable|string|max:500',
            'highlights_text' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama paket acara wajib diisi.',
            'price.required' => 'Harga paket wajib diisi.',
            'price.integer' => 'Harga paket harus berupa angka bulat (Rupiah).',
            'price.min' => 'Harga paket tidak boleh negatif.',
            'category_id.exists' => 'Kategori acara yang dipilih tidak ditemukan.',
        ]);

        $price = (int) $request->input('price', 0);
        $priceLabel = $request->filled('price_label')
            ? trim((string) $request->input('price_label'))
            : ReservationEventPackage::formatShortPrice($price);

        $package->category_id = $request->filled('category_id') ? (int) $request->input('category_id') : null;
        $package->code = $request->filled('code') ? strtoupper(trim((string) $request->input('code'))) : null;
        $package->name = trim((string) $request->input('name'));
        $package->price = $price;
        $package->price_label = $priceLabel;
        $package->badge = $request->filled('badge') ? trim((string) $request->input('badge')) : null;
        $package->description = $request->filled('description') ? trim((string) $request->input('description')) : null;
        $package->highlights = $this->parsePackageHighlights((string) $request->input('highlights_text', ''));
        $package->save();

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Paket \"{$package->name}\" berhasil diperbarui dan disinkronkan ke website.");
    }

    /**
     * Toggle active state of a decoration package.
     */
    public function toggleEventPackage(ReservationEventPackage $package): RedirectResponse
    {
        $package->is_active = ! $package->is_active;
        $package->save();

        $statusText = $package->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Paket \"{$package->name}\" berhasil {$statusText}.");
    }

    /**
     * Move decoration package up or down in display order.
     */
    public function moveEventPackage(Request $request, ReservationEventPackage $package): RedirectResponse
    {
        $request->validate([
            'direction' => 'required|in:up,down',
        ]);

        $all = ReservationEventPackage::orderBy('sort_order')->orderBy('id')->get()->values();
        $index = $all->search(fn (ReservationEventPackage $item): bool => $item->id === $package->id);

        if ($index !== false) {
            $direction = (string) $request->input('direction');
            $targetIndex = $direction === 'up' ? $index - 1 : $index + 1;

            if ($targetIndex >= 0 && $targetIndex < $all->count()) {
                $items = $all->all();
                $temp = $items[$index];
                $items[$index] = $items[$targetIndex];
                $items[$targetIndex] = $temp;

                foreach (array_values($items) as $idx => $item) {
                    $item->update(['sort_order' => $idx + 1]);
                }
            }
        }

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Urutan paket \"{$package->name}\" diperbarui.");
    }

    /**
     * Delete a decoration package.
     */
    public function destroyEventPackage(ReservationEventPackage $package): RedirectResponse
    {
        $name = $package->name;
        $package->delete();

        return redirect()->route('admin.reservations.index', ['tab' => 'pengaturan'])
            ->with('success', "Paket \"{$name}\" berhasil dihapus.");
    }

    /**
     * Parse newline/comma separated package highlight tags.
     *
     * @return array<int, string>
     */
    protected function parsePackageHighlights(string $raw): array
    {
        $lines = preg_split('/[\r\n]+/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines), static fn (string $v): bool => $v !== ''));
    }
}
