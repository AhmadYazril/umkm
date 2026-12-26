<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\NucomuController;
use App\Models\AboutMedia;
use App\Models\Setting;
use App\Support\FileUploadHelper;
use App\Support\StageMediaHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    public const CINEMATIC_MAX_UPLOAD_BYTES = StageMediaHelper::MAX_VIDEO_BYTES;

    public const CINEMATIC_MAX_UPLOAD_KB = StageMediaHelper::MAX_VIDEO_KB;

    public const CINEMATIC_MAX_UPLOAD_LABEL = StageMediaHelper::MAX_VIDEO_LABEL;

    public const CINEMATIC_POSTER_MAX_UPLOAD_BYTES = StageMediaHelper::MAX_POSTER_BYTES;

    public const CINEMATIC_POSTER_MAX_UPLOAD_KB = StageMediaHelper::MAX_POSTER_KB;

    public const CINEMATIC_POSTER_MAX_UPLOAD_LABEL = StageMediaHelper::MAX_POSTER_LABEL;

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

        $brandResolved = NucomuController::resolveBrandSettings();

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
            'cinematic_video_url' => $brandResolved['about_cinematic_video_url'],
            'cinematic_video_mime' => $brandResolved['about_cinematic_video_mime'],
            'cinematic_video_name' => $brandResolved['about_cinematic_video_name'],
            'cinematic_is_custom' => (bool) ($brandResolved['about_cinematic_is_custom'] ?? false),
            'cinematic_poster_url' => ($brandResolved['about_cinematic_poster_url'] ?? '') !== ''
                ? $brandResolved['about_cinematic_poster_url']
                : ($brandResolved['about_cinematic_fallback_url'] ?? ''),
            'cinematic_poster_name' => $brandResolved['about_cinematic_poster_name'] ?? null,
            'cinematic_has_custom_poster' => (bool) ($brandResolved['about_cinematic_has_custom_poster'] ?? false),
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

        $cinematicVideoLimits = FileUploadHelper::getEffectiveLimit(self::CINEMATIC_MAX_UPLOAD_BYTES, 'video cinematic About');
        $cinematicPosterLimits = FileUploadHelper::getEffectiveLimit(self::CINEMATIC_POSTER_MAX_UPLOAD_BYTES, 'poster cinematic About');
        $imageLimits = FileUploadHelper::getEffectiveLimit(AboutMedia::MAX_UPLOAD_SIZE_BYTES, 'foto Tentang Cafe');
        $videoLimits = FileUploadHelper::getEffectiveLimit(AboutMedia::MAX_VIDEO_UPLOAD_SIZE_BYTES, 'video Tentang Cafe');

        return view('admin.about.index', compact(
            'aboutData',
            'mediaSlots',
            'cinematicVideoLimits',
            'cinematicPosterLimits',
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

        $isSlotVideo = ($targetType === 'video');
        if ($request->hasFile('media_file')) {
            $mimes = $isSlotVideo ? 'mp4,webm' : 'jpeg,png,jpg,webp';
            $maxKb = $isSlotVideo ? AboutMedia::MAX_VIDEO_UPLOAD_SIZE_KB : AboutMedia::MAX_UPLOAD_SIZE_KB;
            $rules['media_file'] = [
                'required',
                'file',
                'mimes:'.$mimes,
                'max:'.$maxKb,
            ];
        }

        $maxLabel = $isSlotVideo ? AboutMedia::MAX_VIDEO_UPLOAD_SIZE_LABEL : AboutMedia::MAX_UPLOAD_SIZE_LABEL;
        $messages = [
            'type.in' => 'Pilihan jenis media hanya foto atau video.',
            'media_file.uploaded' => 'File media slot '.$slot.' gagal diunggah ke server.',
            'media_file.mimes' => $isSlotVideo
                ? 'Format video slot '.$slot.' tidak didukung. Harap gunakan format MP4 atau WebM.'
                : 'Format gambar slot '.$slot.' tidak didukung. Harap gunakan format JPG, PNG, atau WebP.',
            'media_file.max' => 'Ukuran file slot '.$slot.' melebihi batas maksimal '.$maxLabel.'.',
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
     * Receive and assemble chunked video uploads for the About cinematic stage.
     */
    public function uploadChunk(Request $request): JsonResponse
    {
        return StageMediaHelper::handleChunkUpload($request, ['cinematic_video_file']);
    }

    /**
     * Update the About section content and media.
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
            'cinematic_video_upload_id' => ['nullable', 'string', 'regex:/^[a-zA-Z0-9_-]{8,64}$/'],
            'cinematic_video_file' => [
                'nullable',
                'file',
                'mimes:mp4,webm,mov',
                'max:'.self::CINEMATIC_MAX_UPLOAD_KB,
            ],
            'cinematic_poster_file' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg,webp',
                'max:'.self::CINEMATIC_POSTER_MAX_UPLOAD_KB,
            ],
        ];

        // Legacy media_file rule (slot 3 fallback)
        if ($request->hasFile('media_file')) {
            $mediaRule = $mediaType === 'video'
                ? 'file|mimes:mp4,webm,mov|max:'.AboutMedia::MAX_VIDEO_UPLOAD_SIZE_KB
                : 'file|mimes:jpeg,png,jpg,webp,gif|max:'.AboutMedia::MAX_UPLOAD_SIZE_KB;
            $rules['media_file'] = ['nullable', $mediaRule];
        }

        $hasAnyLegacySlotPayload = $request->hasFile('media_file') || $request->has('media_type');
        for ($i = 1; $i <= 5; $i++) {
            if ($request->hasAny(['slot_'.$i.'_alt', 'slot_'.$i.'_label', 'slot_'.$i.'_type']) || $request->hasFile('slot_'.$i.'_file')) {
                $hasAnyLegacySlotPayload = true;
                break;
            }
        }

        // Only inspect legacy 5 media slots if slot inputs were submitted
        $existingSlots = $hasAnyLegacySlotPayload
            ? AboutMedia::orderedSlots(false)->keyBy('slot')
            : collect();
        $slotTargetTypes = [];

        if ($hasAnyLegacySlotPayload) {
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
                    $slotMaxKb = $isSlotVideo ? AboutMedia::MAX_VIDEO_UPLOAD_SIZE_KB : AboutMedia::MAX_UPLOAD_SIZE_KB;
                    $rules['slot_'.$i.'_file'] = [
                        'nullable',
                        'file',
                        'mimes:'.$mimes,
                        'max:'.$slotMaxKb,
                    ];
                }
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
            'media_file.max' => 'Ukuran file melebihi batas. Maksimal ukuran file adalah '.($mediaType === 'video' ? AboutMedia::MAX_VIDEO_UPLOAD_SIZE_LABEL : AboutMedia::MAX_UPLOAD_SIZE_LABEL).'.',
            'cinematic_video_file.uploaded' => 'File video cinematic About gagal diunggah ke server.',
            'cinematic_video_file.mimes' => 'Format video cinematic tidak didukung. Harap gunakan format MP4, WebM, atau MOV.',
            'cinematic_video_file.max' => 'Ukuran video cinematic melebihi batas maksimal '.self::CINEMATIC_MAX_UPLOAD_LABEL.'.',
            'cinematic_poster_file.uploaded' => 'File poster cadangan gagal diunggah ke server.',
            'cinematic_poster_file.mimes' => 'Format poster cadangan tidak didukung. Harap gunakan JPG, PNG, atau WebP.',
            'cinematic_poster_file.max' => 'Ukuran poster cadangan melebihi batas maksimal '.self::CINEMATIC_POSTER_MAX_UPLOAD_LABEL.'.',
        ];

        for ($i = 1; $i <= 5; $i++) {
            if (! isset($slotTargetTypes[$i])) {
                continue;
            }
            $messages['slot_'.$i.'_type.in'] = 'Pilihan jenis media slot '.$i.' hanya foto atau video.';
            $messages['slot_'.$i.'_file.uploaded'] = 'File media slot '.$i.' gagal diunggah ke server.';
            $messages['slot_'.$i.'_file.mimes'] = ($slotTargetTypes[$i] === 'video')
                ? 'Format video slot '.$i.' tidak didukung. Harap gunakan format MP4 atau WebM.'
                : 'Format gambar slot '.$i.' tidak didukung. Harap gunakan format JPG, PNG, atau WebP.';
            $messages['slot_'.$i.'_file.max'] = 'Ukuran file slot '.$i.' melebihi batas maksimal '.($slotTargetTypes[$i] === 'video' ? AboutMedia::MAX_VIDEO_UPLOAD_SIZE_LABEL : AboutMedia::MAX_UPLOAD_SIZE_LABEL).'.';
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
            ];

            if ($request->has('about_quote')) {
                $settingsToSave['about_quote'] = $validated['about_quote'] ?? '';
            }
            if ($request->has('about_button_text')) {
                $settingsToSave['about_button_text'] = ! empty($validated['about_button_text']) ? $validated['about_button_text'] : 'Jelajahi Pilihan Menu';
            }
            if ($request->has('about_button_link')) {
                $settingsToSave['about_button_link'] = ! empty($validated['about_button_link']) ? $validated['about_button_link'] : '#menu';
            }

            if ($request->has('media_type')) {
                $settingsToSave['about_media_type'] = $validated['media_type'];
            }

            // Process legacy 5 media slots only when slot payload was actually submitted
            if ($hasAnyLegacySlotPayload) {
                $mediaSlots = $existingSlots;

                for ($i = 1; $i <= 5; $i++) {
                    $slotItem = $mediaSlots->get($i);
                    if (! $slotItem) {
                        continue;
                    }

                    $slotChanged = false;

                    if ($request->has('slot_'.$i.'_alt')) {
                        $slotItem->alt_text = trim((string) $validated['slot_'.$i.'_alt']);
                        $slotChanged = true;
                    }

                    if ($request->has('slot_'.$i.'_label')) {
                        $slotItem->label = trim((string) $validated['slot_'.$i.'_label']);
                        $slotChanged = true;
                    }

                    if ($request->has('slot_'.$i.'_type')) {
                        $slotItem->type = in_array($request->input('slot_'.$i.'_type'), ['image', 'video'], true)
                            ? $request->input('slot_'.$i.'_type')
                            : $slotItem->type;
                        $slotChanged = true;
                    } elseif ($i === 3 && $request->has('media_type')) {
                        $slotItem->type = $validated['media_type'];
                        $slotChanged = true;
                    }

                    if ($request->hasFile('slot_'.$i.'_file')) {
                        $slotItem->deleteUploadedFile();

                        $file = $request->file('slot_'.$i.'_file');
                        $ext = strtolower($file->getClientOriginalExtension());
                        $fileName = 'about_slot'.$i.'_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
                        $file->move($uploadDir, $fileName);

                        $slotItem->file_path = $fileName;
                        $slotItem->is_custom = true;
                        $slotChanged = true;
                    }

                    if ($slotChanged) {
                        $slotItem->save();
                    }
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

                AboutMedia::clearCache();
            }

            if ($request->hasFile('cinematic_video_file')) {
                $oldCinematic = Setting::where('key', 'about_cinematic_video_path')->value('value');
                StageMediaHelper::deleteAboutUploadIfExists($oldCinematic);

                $storedCinematic = StageMediaHelper::storeUploadedFile(
                    $request->file('cinematic_video_file'),
                    'about_cinematic_',
                    $uploadDir,
                    'mp4'
                );
                $settingsToSave['about_cinematic_video_path'] = $storedCinematic;
                StageMediaHelper::dispatchVideoOptimizationAsync($storedCinematic);
            } elseif (! empty($validated['cinematic_video_upload_id'])) {
                $movedCinematicName = StageMediaHelper::consumeStagedChunkUpload(
                    $validated['cinematic_video_upload_id'],
                    'about_cinematic_',
                    $uploadDir
                );
                if ($movedCinematicName === null) {
                    return StageMediaHelper::respondError(
                        $request,
                        'Sesi potongan video cinematic About tidak ditemukan atau sudah kedaluwarsa. Silakan pilih ulang video dan simpan kembali.'
                    );
                }
                $oldCinematic = Setting::where('key', 'about_cinematic_video_path')->value('value');
                StageMediaHelper::deleteAboutUploadIfExists($oldCinematic);
                $settingsToSave['about_cinematic_video_path'] = $movedCinematicName;
                StageMediaHelper::dispatchVideoOptimizationAsync($movedCinematicName);
            }

            if ($request->hasFile('cinematic_poster_file')) {
                $oldPoster = Setting::where('key', 'about_cinematic_poster_path')->value('value');
                StageMediaHelper::deleteAboutUploadIfExists($oldPoster);

                $settingsToSave['about_cinematic_poster_path'] = StageMediaHelper::storeUploadedFile(
                    $request->file('cinematic_poster_file'),
                    'about_cinematic_poster_',
                    $uploadDir,
                    'jpg'
                );
            }

            StageMediaHelper::saveChangedSettings($settingsToSave);

            if ($request->wantsJson() || $request->ajax()) {
                $resolved = NucomuController::resolveBrandSettings();

                return response()->json([
                    'success' => true,
                    'message' => 'Konten About / Tentang Cafe berhasil diperbarui dan disinkronkan ke website!',
                    'video_url' => $resolved['about_cinematic_video_url'] ?? '',
                    'video_name' => $resolved['about_cinematic_video_name'] ?? 'nucomu_cafe_about_bg.mp4',
                    'is_custom' => (bool) ($resolved['about_cinematic_is_custom'] ?? false),
                    'poster_url' => $resolved['about_cinematic_poster_url'] ?? '',
                    'poster_name' => $resolved['about_cinematic_poster_name'] ?? null,
                    'has_custom_poster' => (bool) ($resolved['about_cinematic_has_custom_poster'] ?? false),
                    'cinematic_video_url' => $resolved['about_cinematic_video_url'] ?? '',
                    'cinematic_video_name' => $resolved['about_cinematic_video_name'] ?? 'nucomu_cafe_about_bg.mp4',
                    'cinematic_is_custom' => (bool) ($resolved['about_cinematic_is_custom'] ?? false),
                    'cinematic_poster_url' => $resolved['about_cinematic_poster_url'] ?? '',
                    'cinematic_poster_name' => $resolved['about_cinematic_poster_name'] ?? null,
                    'cinematic_has_custom_poster' => (bool) ($resolved['about_cinematic_has_custom_poster'] ?? false),
                ]);
            }

            return redirect()->route('admin.about.index')
                ->with('success', 'Konten About / Tentang Cafe berhasil diperbarui dan disinkronkan ke website!');
        } catch (\Throwable $e) {
            return StageMediaHelper::respondError($request, 'Gagal menyimpan perubahan: '.$e->getMessage(), 500);
        }
    }

    /**
     * Reset the primary fullscreen About cinematic video & optional poster back to default.
     */
    public function resetCinematicVideo(Request $request): JsonResponse|RedirectResponse
    {
        $oldVideo = Setting::where('key', 'about_cinematic_video_path')->value('value');
        $oldPoster = Setting::where('key', 'about_cinematic_poster_path')->value('value');

        StageMediaHelper::deleteAboutUploadIfExists($oldVideo);
        StageMediaHelper::deleteAboutUploadIfExists($oldPoster);

        Setting::whereIn('key', ['about_cinematic_video_path', 'about_cinematic_poster_path'])->delete();

        $defaultVideoRel = 'videos/nucomu_cafe_about_bg.mp4';
        $defaultPosterRel = 'images/nucomu/nucomu_about_poster.jpg';
        $defaultVideoUrl = file_exists(public_path($defaultVideoRel))
            ? asset($defaultVideoRel).'?v='.filemtime(public_path($defaultVideoRel))
            : asset($defaultVideoRel);
        $defaultPosterUrl = file_exists(public_path($defaultPosterRel))
            ? asset($defaultPosterRel).'?v='.filemtime(public_path($defaultPosterRel))
            : asset('images/nucomu/nucomu_story_1.png');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Video cinematic About berhasil dikembalikan ke bawaan.',
                'video_url' => $defaultVideoUrl,
                'poster_url' => $defaultPosterUrl,
                'file_name' => basename($defaultVideoRel),
                'poster_name' => basename($defaultPosterRel),
            ]);
        }

        return redirect()->route('admin.about.index')
            ->with('success', 'Video cinematic About berhasil dikembalikan ke bawaan.');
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
