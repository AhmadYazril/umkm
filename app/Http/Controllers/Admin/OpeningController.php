<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\NucomuController;
use App\Models\Setting;
use App\Support\FileUploadHelper;
use App\Support\StageMediaHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OpeningController extends Controller
{
    /**
     * Display the dedicated Opening animation management form.
     */
    public function index(): View
    {
        $brandResolved = NucomuController::resolveBrandSettings();

        $openingData = [
            'opening_video_url' => $brandResolved['opening_video_url'],
            'opening_video_mime' => $brandResolved['opening_video_mime'],
            'opening_video_name' => $brandResolved['opening_video_name'],
            'opening_is_custom' => (bool) ($brandResolved['opening_is_custom'] ?? false),
            'opening_poster_url' => ($brandResolved['opening_poster_url'] ?? '') !== ''
                ? $brandResolved['opening_poster_url']
                : ($brandResolved['opening_fallback_url'] ?? ''),
            'opening_poster_name' => $brandResolved['opening_poster_name'] ?? null,
            'opening_has_custom_poster' => (bool) ($brandResolved['opening_has_custom_poster'] ?? false),
        ];

        $openingVideoLimits = FileUploadHelper::getEffectiveLimit(StageMediaHelper::MAX_VIDEO_BYTES, 'video animasi pembukaan');
        $openingPosterLimits = FileUploadHelper::getEffectiveLimit(StageMediaHelper::MAX_POSTER_BYTES, 'poster animasi pembukaan');

        return view('admin.opening.index', compact(
            'openingData',
            'openingVideoLimits',
            'openingPosterLimits'
        ));
    }

    /**
     * Receive and assemble chunked video uploads for the Opening stage.
     */
    public function uploadChunk(Request $request): JsonResponse
    {
        return StageMediaHelper::handleChunkUpload($request, ['opening_video_file']);
    }

    /**
     * Update the Opening stage video and optional fallback poster.
     */
    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'opening_video_upload_id' => ['nullable', 'string', 'regex:/^[a-zA-Z0-9_-]{8,64}$/'],
            'opening_video_file' => [
                'nullable',
                'file',
                'mimes:mp4,webm,mov',
                'max:'.StageMediaHelper::MAX_VIDEO_KB,
            ],
            'opening_poster_file' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg,webp',
                'max:'.StageMediaHelper::MAX_POSTER_KB,
            ],
        ], [
            'opening_video_file.uploaded' => 'File video animasi pembukaan gagal diunggah ke server.',
            'opening_video_file.mimes' => 'Format video pembukaan tidak didukung. Harap gunakan format MP4, WebM, atau MOV.',
            'opening_video_file.max' => 'Ukuran video pembukaan melebihi batas maksimal '.StageMediaHelper::MAX_VIDEO_LABEL.'.',
            'opening_poster_file.uploaded' => 'File poster animasi pembukaan gagal diunggah ke server.',
            'opening_poster_file.mimes' => 'Format poster animasi pembukaan tidak didukung. Harap gunakan JPG, PNG, atau WebP.',
            'opening_poster_file.max' => 'Ukuran poster animasi pembukaan melebihi batas maksimal '.StageMediaHelper::MAX_POSTER_LABEL.'.',
        ]);

        try {
            $uploadDir = public_path('uploads/about');
            FileUploadHelper::ensureDirectoryWritable($uploadDir, 'folder upload Animasi Pembukaan');

            $settingsToSave = [];

            if ($request->hasFile('opening_video_file')) {
                $oldOpening = Setting::where('key', 'opening_video_path')->value('value');
                StageMediaHelper::deleteAboutUploadIfExists($oldOpening);

                $storedOpening = StageMediaHelper::storeUploadedFile(
                    $request->file('opening_video_file'),
                    'opening_video_',
                    $uploadDir,
                    'mp4'
                );
                $settingsToSave['opening_video_path'] = $storedOpening;
                StageMediaHelper::dispatchVideoOptimizationAsync($storedOpening);
            } elseif (! empty($validated['opening_video_upload_id'])) {
                $movedOpeningName = StageMediaHelper::consumeStagedChunkUpload(
                    $validated['opening_video_upload_id'],
                    'opening_video_',
                    $uploadDir
                );
                if ($movedOpeningName === null) {
                    return StageMediaHelper::respondError(
                        $request,
                        'Sesi potongan video pembukaan tidak ditemukan atau sudah kedaluwarsa. Silakan pilih ulang video dan simpan kembali.'
                    );
                }

                $oldOpening = Setting::where('key', 'opening_video_path')->value('value');
                StageMediaHelper::deleteAboutUploadIfExists($oldOpening);
                $settingsToSave['opening_video_path'] = $movedOpeningName;
                StageMediaHelper::dispatchVideoOptimizationAsync($movedOpeningName);
            }

            if ($request->hasFile('opening_poster_file')) {
                $oldOpeningPoster = Setting::where('key', 'opening_poster_path')->value('value');
                StageMediaHelper::deleteAboutUploadIfExists($oldOpeningPoster);

                $settingsToSave['opening_poster_path'] = StageMediaHelper::storeUploadedFile(
                    $request->file('opening_poster_file'),
                    'opening_poster_',
                    $uploadDir,
                    'jpg'
                );
            }

            StageMediaHelper::saveChangedSettings($settingsToSave);

            if ($request->wantsJson() || $request->ajax()) {
                $resolved = NucomuController::resolveBrandSettings();

                return response()->json([
                    'success' => true,
                    'message' => 'Video Animasi Pembukaan berhasil diperbarui dan disinkronkan ke website!',
                    'video_url' => $resolved['opening_video_url'] ?? '',
                    'video_name' => $resolved['opening_video_name'] ?? 'nucomu_opening_motion.mp4',
                    'is_custom' => (bool) ($resolved['opening_is_custom'] ?? false),
                    'poster_url' => $resolved['opening_poster_url'] ?? '',
                    'poster_name' => $resolved['opening_poster_name'] ?? null,
                    'has_custom_poster' => (bool) ($resolved['opening_has_custom_poster'] ?? false),
                ]);
            }

            return redirect()->route('admin.opening.index')
                ->with('success', 'Video Animasi Pembukaan berhasil diperbarui dan disinkronkan ke website!');
        } catch (\Throwable $e) {
            return StageMediaHelper::respondError($request, 'Gagal menyimpan perubahan: '.$e->getMessage(), 500);
        }
    }

    /**
     * Reset the Opening animation video and optional poster back to default assets.
     */
    public function reset(Request $request): JsonResponse|RedirectResponse
    {
        $oldVideo = Setting::where('key', 'opening_video_path')->value('value');
        $oldPoster = Setting::where('key', 'opening_poster_path')->value('value');

        StageMediaHelper::deleteAboutUploadIfExists($oldVideo);
        StageMediaHelper::deleteAboutUploadIfExists($oldPoster);

        Setting::whereIn('key', ['opening_video_path', 'opening_poster_path'])->delete();

        $defaultVideoRel = 'videos/nucomu_opening_motion.mp4';
        $defaultPosterRel = 'images/nucomu/nucomu_opening_poster.jpg';
        $defaultVideoUrl = file_exists(public_path($defaultVideoRel))
            ? asset($defaultVideoRel).'?v='.filemtime(public_path($defaultVideoRel))
            : asset($defaultVideoRel);
        $defaultPosterUrl = file_exists(public_path($defaultPosterRel))
            ? asset($defaultPosterRel).'?v='.filemtime(public_path($defaultPosterRel))
            : asset('images/nucomu/nucomu_about_poster.jpg');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Video animasi pembukaan berhasil dikembalikan ke bawaan.',
                'video_url' => $defaultVideoUrl,
                'poster_url' => $defaultPosterUrl,
                'file_name' => basename($defaultVideoRel),
                'poster_name' => basename($defaultPosterRel),
            ]);
        }

        return redirect()->route('admin.opening.index')
            ->with('success', 'Video animasi pembukaan berhasil dikembalikan ke bawaan.');
    }
}
