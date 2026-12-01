<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutMedia;
use App\Models\Setting;
use App\Support\FileUploadHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Display the About section management form.
     */
    public function index(): View
    {
        $settings = collect();
        try {
            $settings = Setting::pluck('value', 'key');
        } catch (\Throwable $e) {
            // Fallback gracefully
        }

        // Retrieve the 5 media slots
        $mediaSlots = AboutMedia::orderedSlots();
        $slot3 = $mediaSlots->firstWhere('slot', 3);

        // Pre-filled defaults so admin never starts from a blank page
        $aboutData = [
            'about_label' => $settings['about_label'] ?? 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => $settings['cafe_story_headline'] ?? 'Berawal dari Rasa, Kembali karena Rindu.',
            'cafe_story_p1' => $settings['cafe_story_p1'] ?? 'Nucomu Cafe menghadirkan ruang yang tenang dan nyaman di Tulungagung untuk menikmati kopi, dessert, makanan, serta waktu bersama orang-orang terdekat.',
            'cafe_story_p2' => $settings['cafe_story_p2'] ?? 'Dengan paduan estetika monokrom hangat dan material alami, setiap sudut dirancang agar Anda dapat beristirahat sejenak dari kesibukan harian dan menikmati obrolan yang mengalir perlahan.',
            'cafe_story_p3' => $settings['cafe_story_p3'] ?? '',
            'about_tagline' => $settings['about_tagline'] ?? 'Find your favorite taste.',
            'about_quote' => $settings['about_quote'] ?? 'Ruang ramah di Tulungagung di mana aroma kopi yang baru diseduh menyapa hangat, dan setiap cangkir disajikan dengan ketulusan tangan.',
            'about_button_text' => $settings['about_button_text'] ?? 'Jelajahi Pilihan Menu',
            'about_button_link' => $settings['about_button_link'] ?? '#menu',
            'about_media_type' => $slot3 ? $slot3->type : ($settings['about_media_type'] ?? 'video'),
            'about_media_path' => $slot3 ? $slot3->file_path : ($settings['about_media_path'] ?? 'videos/nucomu_3d_map.mp4'),
        ];

        // Resolve absolute URL for media preview
        $aboutData['media_url'] = $slot3 ? $slot3->media_url : $this->resolveMediaUrl(
            $aboutData['about_media_path'],
            $aboutData['about_media_type']
        );

        // Upload limit calculation
        $serverLimits = FileUploadHelper::getServerUploadLimits();
        $effectiveLimitBytes = min(AboutMedia::MAX_UPLOAD_SIZE_BYTES, $serverLimits['effective_max_bytes']);
        $effectiveLimitFormatted = FileUploadHelper::formatBytes($effectiveLimitBytes);

        $imageLimits = FileUploadHelper::getEffectiveLimit(AboutMedia::MAX_UPLOAD_SIZE_BYTES, 'foto Tentang Cafe');
        $videoLimits = FileUploadHelper::getEffectiveLimit(AboutMedia::MAX_UPLOAD_SIZE_BYTES, 'video Tentang Cafe');

        return view('admin.about.index', compact(
            'aboutData',
            'mediaSlots',
            'imageLimits',
            'videoLimits',
            'effectiveLimitBytes',
            'effectiveLimitFormatted'
        ));
    }

    /**
     * Public API endpoint to get the 5 About media items.
     */
    public function getPublicMedia(): JsonResponse
    {
        $slots = AboutMedia::orderedSlots()->map(function (AboutMedia $item) {
            return [
                'id' => $item->id,
                'slot' => $item->slot,
                'type' => $item->type,
                'media_url' => $item->media_url,
                'poster_url' => $item->poster_url,
                'file_path' => $item->file_path,
                'alt_text' => $item->alt_text,
                'label' => $item->label,
                'is_custom' => $item->is_custom,
                'is_video' => $item->is_video,
                'updated_at' => $item->updated_at ? $item->updated_at->toIso8601String() : null,
            ];
        });

        return response()->json([
            'success' => true,
            'slots' => $slots,
        ]);
    }

    /**
     * Update a single media slot (via AJAX or form POST/PUT).
     */
    public function updateSlot(Request $request, int $slot): JsonResponse|RedirectResponse
    {
        if ($slot < 1 || $slot > 5) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor slot tidak valid (harus 1 sampai 5).',
                ], 422);
            }

            return back()->with('error', 'Nomor slot tidak valid.');
        }

        $media = AboutMedia::where('slot', $slot)->first();
        if (! $media) {
            $media = AboutMedia::orderedSlots(false)->firstWhere('slot', $slot);
        }

        $rules = [
            'alt_text' => ['nullable', 'string', 'max:255'],
            'label' => ['nullable', 'string', 'max:100'],
        ];

        $targetType = $request->input('type', $media->type);
        if ($request->has('type')) {
            $rules['type'] = ['required', 'in:video,image'];
        }

        if ($request->hasFile('media_file')) {
            $isSlotVideo = ($targetType === 'video');
            $mimes = $isSlotVideo ? 'mp4,webm' : 'jpeg,png,jpg,webp';
            $rules['media_file'] = [
                'required',
                'file',
                'mimes:'.$mimes,
                'max:'.AboutMedia::MAX_UPLOAD_SIZE_KB,
            ];
        }

        $messages = [
            'type.in' => 'Pilihan jenis media hanya foto atau video.',
            'media_file.uploaded' => 'File media slot '.$slot.' gagal diunggah ke server.',
            'media_file.mimes' => ($targetType === 'video')
                ? 'Format video slot '.$slot.' tidak didukung. Harap gunakan format MP4 atau WebM.'
                : 'Format gambar slot '.$slot.' tidak didukung. Harap gunakan format JPG, PNG, atau WebP.',
            'media_file.max' => 'Ukuran file slot '.$slot.' melebihi batas maksimal '.AboutMedia::MAX_UPLOAD_SIZE_LABEL.'.',
        ];

        $validated = $request->validate($rules, $messages);

        try {
            $uploadDir = public_path('uploads/about');
            FileUploadHelper::ensureDirectoryWritable($uploadDir, 'folder upload Tentang Cafe');

            if ($request->has('alt_text')) {
                $media->alt_text = trim((string) $validated['alt_text']);
            }

            if ($request->has('label')) {
                $media->label = trim((string) $validated['label']);
            }

            if (! empty($validated['type'])) {
                $media->type = $validated['type'];
            }

            if ($request->hasFile('media_file')) {
                // Delete previous custom file if present
                $media->deleteUploadedFile();

                $file = $request->file('media_file');
                $extension = strtolower($file->getClientOriginalExtension());
                $fileName = 'about_slot'.$slot.'_'.time().'_'.bin2hex(random_bytes(4)).'.'.$extension;
                $file->move($uploadDir, $fileName);

                $media->file_path = $fileName;
                $media->is_custom = true;
            }

            $media->save();
            AboutMedia::clearCache();

            // Synchronize slot 3 with Setting table for backward compatibility
            if ($slot === 3) {
                Setting::updateOrCreate(['key' => 'about_media_type'], ['value' => $media->type]);
                Setting::updateOrCreate(['key' => 'about_media_path'], ['value' => $media->file_path]);
            }

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Media slot '.$slot.' berhasil diperbarui!',
                    'media' => [
                        'slot' => $media->slot,
                        'type' => $media->type,
                        'file_path' => $media->file_path,
                        'media_url' => $media->media_url,
                        'poster_url' => $media->poster_url,
                        'alt_text' => $media->alt_text,
                        'label' => $media->label,
                        'is_custom' => $media->is_custom,
                        'is_video' => $media->is_video,
                    ],
                ]);
            }

            return redirect()->route('admin.about.index')
                ->with('success', 'Media slot '.$slot.' berhasil diperbarui!');
        } catch (\Throwable $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui slot '.$slot.': '.$e->getMessage(),
                ], 500);
            }

            return back()->withInput()->with('error', 'Gagal memperbarui slot '.$slot.': '.$e->getMessage());
        }
    }

    /**
     * Reset a single media slot back to its default asset.
     */
    public function resetSlot(Request $request, int $slot): JsonResponse|RedirectResponse
    {
        if ($slot < 1 || $slot > 5) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor slot tidak valid.',
                ], 422);
            }

            return back()->with('error', 'Nomor slot tidak valid.');
        }

        $media = AboutMedia::where('slot', $slot)->first();
        if (! $media) {
            $media = AboutMedia::orderedSlots(false)->firstWhere('slot', $slot);
        }

        if ($media) {
            $media->resetToDefault();

            // If slot 3, sync Setting as well
            if ($slot === 3) {
                $def = $media->getDefaultDefinition();
                Setting::updateOrCreate(['key' => 'about_media_type'], ['value' => $def['type'] ?? 'video']);
                Setting::updateOrCreate(['key' => 'about_media_path'], ['value' => $def['file_path'] ?? 'videos/nucomu_3d_map.mp4']);
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Media slot '.$slot.' berhasil dikembalikan ke bawaan.',
                'media' => [
                    'slot' => $media->slot,
                    'type' => $media->type,
                    'file_path' => $media->file_path,
                    'media_url' => $media->media_url,
                    'poster_url' => $media->poster_url,
                    'alt_text' => $media->alt_text,
                    'label' => $media->label,
                    'is_custom' => $media->is_custom,
                    'is_video' => $media->is_video,
                ],
            ]);
        }

        return redirect()->route('admin.about.index')
            ->with('success', 'Media slot '.$slot.' berhasil dikembalikan ke pilihan bawaan.');
    }

    /**
     * Update the About section content and all media slots.
     */
    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $mediaType = $request->input('media_type', 'video');

        // Validation rules for general about text settings
        $rules = [
            'about_label' => ['required', 'string', 'max:100'],
            'cafe_story_headline' => ['required', 'string', 'max:255'],
            'cafe_story_p1' => ['required', 'string', 'max:1500'],
            'cafe_story_p2' => ['nullable', 'string', 'max:1500'],
            'cafe_story_p3' => ['nullable', 'string', 'max:1500'],
            'about_tagline' => ['nullable', 'string', 'max:200'],
            'about_quote' => ['nullable', 'string', 'max:500'],
            'about_button_text' => ['nullable', 'string', 'max:100'],
            'about_button_link' => ['nullable', 'string', 'max:255'],
            'media_type' => ['nullable', 'in:image,video'],
        ];

        // Legacy media_file rule (slot 3 fallback)
        if ($request->hasFile('media_file')) {
            $mediaRule = $mediaType === 'video'
                ? 'file|mimes:mp4,webm,mov|max:'.AboutMedia::MAX_UPLOAD_SIZE_KB
                : 'file|mimes:jpeg,png,jpg,webp,gif|max:'.AboutMedia::MAX_UPLOAD_SIZE_KB;
            $rules['media_file'] = ['nullable', $mediaRule];
        }

        // Add rules for each of the 5 slots if submitted
        $existingSlots = AboutMedia::orderedSlots(false)->keyBy('slot');
        $slotTargetTypes = [];

        for ($i = 1; $i <= 5; $i++) {
            $rules['slot_'.$i.'_alt'] = ['nullable', 'string', 'max:255'];
            $rules['slot_'.$i.'_label'] = ['nullable', 'string', 'max:100'];
            $rules['slot_'.$i.'_type'] = ['nullable', 'in:image,video'];

            $defaultSlotType = $existingSlots->get($i)?->type ?? ($i === 3 ? 'video' : 'image');
            $slotTargetType = $request->input('slot_'.$i.'_type');
            if (! in_array($slotTargetType, ['image', 'video'], true)) {
                $slotTargetType = ($i === 3 && $request->has('media_type')) ? $mediaType : $defaultSlotType;
            }
            $slotTargetTypes[$i] = $slotTargetType;

            if ($request->hasFile('slot_'.$i.'_file')) {
                $isSlotVideo = ($slotTargetType === 'video');
                $mimes = $isSlotVideo ? 'mp4,webm' : 'jpeg,png,jpg,webp';
                $rules['slot_'.$i.'_file'] = [
                    'nullable',
                    'file',
                    'mimes:'.$mimes,
                    'max:'.AboutMedia::MAX_UPLOAD_SIZE_KB,
                ];
            }
        }

        $messages = [
            'about_label.required' => 'Judul kecil di atas judul (label) wajib diisi.',
            'cafe_story_headline.required' => 'Judul besar cerita cafe wajib diisi.',
            'cafe_story_p1.required' => 'Cerita cafe (paragraf 1) wajib diisi.',
            'media_type.in' => 'Pilih jenis media yang didukung (foto atau video).',
            'media_file.uploaded' => 'File media Tentang Cafe gagal diunggah ke server.',
            'media_file.mimes' => $mediaType === 'video'
                ? 'Format file video tidak didukung. Harap gunakan format MP4 atau WebM.'
                : 'Format file gambar tidak didukung. Harap gunakan format JPG, PNG, atau WebP.',
            'media_file.max' => 'Ukuran file melebihi batas. Maksimal ukuran file adalah '.AboutMedia::MAX_UPLOAD_SIZE_LABEL.'.',
        ];

        for ($i = 1; $i <= 5; $i++) {
            $messages['slot_'.$i.'_type.in'] = 'Pilihan jenis media slot '.$i.' hanya foto atau video.';
            $messages['slot_'.$i.'_file.uploaded'] = 'File media slot '.$i.' gagal diunggah ke server.';
            $messages['slot_'.$i.'_file.mimes'] = ($slotTargetTypes[$i] === 'video')
                ? 'Format video slot '.$i.' tidak didukung. Harap gunakan format MP4 atau WebM.'
                : 'Format gambar slot '.$i.' tidak didukung. Harap gunakan format JPG, PNG, atau WebP.';
            $messages['slot_'.$i.'_file.max'] = 'Ukuran file slot '.$i.' melebihi batas maksimal '.AboutMedia::MAX_UPLOAD_SIZE_LABEL.'.';
        }

        $validated = $request->validate($rules, $messages);

        try {
            $uploadDir = public_path('uploads/about');
            FileUploadHelper::ensureDirectoryWritable($uploadDir, 'folder upload Tentang Cafe');

            // Text settings mapping
            $settingsToSave = [
                'about_label' => $validated['about_label'],
                'cafe_story_headline' => $validated['cafe_story_headline'],
                'cafe_story_p1' => $validated['cafe_story_p1'],
                'cafe_story_p2' => $validated['cafe_story_p2'] ?? '',
                'cafe_story_p3' => $validated['cafe_story_p3'] ?? '',
                'about_tagline' => $validated['about_tagline'] ?? 'Find your favorite taste.',
                'about_quote' => $validated['about_quote'] ?? '',
                'about_button_text' => ! empty($validated['about_button_text']) ? $validated['about_button_text'] : 'Jelajahi Pilihan Menu',
                'about_button_link' => ! empty($validated['about_button_link']) ? $validated['about_button_link'] : '#menu',
            ];

            if ($request->has('media_type')) {
                $settingsToSave['about_media_type'] = $validated['media_type'];
            }

            // Ensure all 5 slots exist
            $mediaSlots = $existingSlots;

            // Process slots updates if provided
            for ($i = 1; $i <= 5; $i++) {
                $slotItem = $mediaSlots->get($i);
                if (! $slotItem) {
                    continue;
                }

                if ($request->has('slot_'.$i.'_alt')) {
                    $slotItem->alt_text = trim((string) $validated['slot_'.$i.'_alt']);
                }

                if ($request->has('slot_'.$i.'_label')) {
                    $slotItem->label = trim((string) $validated['slot_'.$i.'_label']);
                }

                if ($request->has('slot_'.$i.'_type')) {
                    $slotItem->type = in_array($request->input('slot_'.$i.'_type'), ['image', 'video'], true)
                        ? $request->input('slot_'.$i.'_type')
                        : $slotItem->type;
                } elseif ($i === 3 && $request->has('media_type')) {
                    $slotItem->type = $validated['media_type'];
                }

                if ($request->hasFile('slot_'.$i.'_file')) {
                    $slotItem->deleteUploadedFile();

                    $file = $request->file('slot_'.$i.'_file');
                    $ext = strtolower($file->getClientOriginalExtension());
                    $fileName = 'about_slot'.$i.'_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
                    $file->move($uploadDir, $fileName);

                    $slotItem->file_path = $fileName;
                    $slotItem->is_custom = true;
                }

                $slotItem->save();
            }

            // Legacy fallback: single media_file applies to slot 3
            if ($request->hasFile('media_file')) {
                $slot3Item = $mediaSlots->get(3);
                if ($slot3Item) {
                    $slot3Item->deleteUploadedFile();

                    $file = $request->file('media_file');
                    $extension = strtolower($file->getClientOriginalExtension());
                    $fileName = 'about_slot3_'.time().'_'.bin2hex(random_bytes(4)).'.'.$extension;
                    $file->move($uploadDir, $fileName);

                    $slot3Item->file_path = $fileName;
                    $slot3Item->type = $validated['media_type'] ?? 'video';
                    $slot3Item->is_custom = true;
                    $slot3Item->save();

                    $settingsToSave['about_media_path'] = $fileName;
                    $settingsToSave['about_media_type'] = $slot3Item->type;
                }
            } else {
                $slot3Item = $mediaSlots->get(3);
                if ($slot3Item) {
                    $settingsToSave['about_media_path'] = $slot3Item->file_path;
                    $settingsToSave['about_media_type'] = $slot3Item->type;
                }
            }

            // Save into settings table
            foreach ($settingsToSave as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }

            AboutMedia::clearCache();

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Konten About / Tentang Cafe berhasil diperbarui dan disinkronkan ke website!',
                    'slots' => AboutMedia::orderedSlots(false),
                ]);
            }

            return redirect()->route('admin.about.index')
                ->with('success', 'Konten About / Tentang Cafe berhasil diperbarui dan disinkronkan ke website!');
        } catch (\Throwable $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan perubahan: '.$e->getMessage(),
                ], 500);
            }

            return back()->withInput()->with('error', 'Gagal menyimpan perubahan: '.$e->getMessage());
        }
    }

    /**
     * Resolve media URL for display.
     */
    protected function resolveMediaUrl(?string $path, string $type): string
    {
        if (empty($path)) {
            return $type === 'video'
                ? asset('videos/nucomu_3d_map.mp4')
                : asset('images/nucomu/nucomu_story_1.png');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (file_exists(public_path('uploads/about/'.$path))) {
            return asset('uploads/about/'.$path).'?v='.filemtime(public_path('uploads/about/'.$path));
        }

        if (file_exists(public_path($path))) {
            return asset($path).'?v='.filemtime(public_path($path));
        }

        if (file_exists(public_path('videos/'.basename($path)))) {
            return asset('videos/'.basename($path));
        }

        return asset($path);
    }
}
