<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Symfony\Component\Mime\MimeTypes;

class StageMediaHelper
{
    public const MAX_VIDEO_BYTES = 209715200; // 200 MB (200 * 1024 * 1024)

    public const MAX_VIDEO_KB = 204800;

    public const MAX_VIDEO_LABEL = '200 MB';

    public const MAX_POSTER_BYTES = 209715200; // 200 MB (200 * 1024 * 1024)

    public const MAX_POSTER_KB = 204800;

    public const MAX_POSTER_LABEL = '200 MB';

    /**
     * Receive and assemble chunked video uploads in small payloads for fast, resilient transfers.
     *
     * @param  array<int, string>  $allowedFields
     */
    public static function handleChunkUpload(Request $request, array $allowedFields): JsonResponse
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'string', 'regex:/^[a-zA-Z0-9_-]{8,64}$/'],
            'field' => ['required', Rule::in($allowedFields)],
            'chunk_index' => ['required', 'integer', 'min:0', 'max:499'],
            'total_chunks' => ['required', 'integer', 'min:1', 'max:500'],
            'total_size' => ['required', 'integer', 'min:1', 'max:'.self::MAX_VIDEO_BYTES],
            'original_name' => ['required', 'string', 'max:255'],
            'chunk' => ['required', 'file', 'max:'.self::MAX_VIDEO_KB],
        ], [
            'chunk.uploaded' => 'Potongan video gagal diterima oleh server.',
            'total_size.max' => 'Ukuran video melebihi batas maksimal '.self::MAX_VIDEO_LABEL.'.',
        ]);

        $chunkIndex = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];
        if ($chunkIndex >= $totalChunks) {
            return response()->json([
                'success' => false,
                'message' => 'Indeks potongan video tidak valid.',
            ], 422);
        }

        $ext = strtolower(pathinfo((string) $validated['original_name'], PATHINFO_EXTENSION));
        if (! in_array($ext, ['mp4', 'webm', 'mov'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Format video tidak didukung. Harap gunakan format MP4, WebM, atau MOV.',
            ], 422);
        }

        $safeId = $validated['upload_id'];
        $chunkRoot = storage_path('app/chunks/about');
        $sessionDir = $chunkRoot.'/'.$safeId;
        FileUploadHelper::ensureDirectoryWritable($chunkRoot, 'folder sementara upload video');
        FileUploadHelper::ensureDirectoryWritable($sessionDir, 'folder potongan upload video');

        if ($chunkIndex === 0) {
            self::cleanupStaleChunkUploads($chunkRoot);
        }

        $partPath = $sessionDir.'/part_'.str_pad((string) $chunkIndex, 5, '0', STR_PAD_LEFT);
        $request->file('chunk')->move($sessionDir, basename($partPath));

        $metaPath = $sessionDir.'/meta.json';
        if (! file_exists($metaPath)) {
            @file_put_contents($metaPath, json_encode([
                'field' => $validated['field'],
                'ext' => $ext,
                'total_chunks' => $totalChunks,
                'total_size' => (int) $validated['total_size'],
                'created_at' => time(),
            ]));
        }

        if ($chunkIndex < $totalChunks - 1) {
            $pct = (int) round((($chunkIndex + 1) / $totalChunks) * 100);

            return response()->json([
                'success' => true,
                'completed' => false,
                'upload_id' => $safeId,
                'chunk_index' => $chunkIndex,
                'progress' => min(99, $pct),
            ]);
        }

        for ($i = 0; $i < $totalChunks; $i++) {
            $expectedPart = $sessionDir.'/part_'.str_pad((string) $i, 5, '0', STR_PAD_LEFT);
            if (! is_file($expectedPart)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Potongan video ke-'.($i + 1).' belum diterima dengan lengkap.',
                ], 422);
            }
        }

        $assembledPath = $chunkRoot.'/'.$safeId.'.'.$ext;
        $out = @fopen($assembledPath, 'wb');
        if ($out === false) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menggabungkan potongan video di server.',
            ], 500);
        }

        try {
            $assembledSize = 0;
            for ($i = 0; $i < $totalChunks; $i++) {
                $expectedPart = $sessionDir.'/part_'.str_pad((string) $i, 5, '0', STR_PAD_LEFT);
                $in = @fopen($expectedPart, 'rb');
                if ($in === false) {
                    throw new \RuntimeException('Gagal membaca potongan video ke-'.($i + 1).'.');
                }
                while (! feof($in)) {
                    $buf = fread($in, 8388608); // 8 MB streaming buffer
                    if ($buf === false) {
                        fclose($in);
                        throw new \RuntimeException('Gagal membaca stream potongan video.');
                    }
                    if ($buf !== '') {
                        fwrite($out, $buf);
                        $assembledSize += strlen($buf);
                    }
                }
                fclose($in);
            }
        } finally {
            fclose($out);
        }

        File::deleteDirectory($sessionDir);

        if ($assembledSize <= 0 || $assembledSize > self::MAX_VIDEO_BYTES) {
            @unlink($assembledPath);

            return response()->json([
                'success' => false,
                'message' => 'Ukuran video gabungan melebihi batas maksimal '.self::MAX_VIDEO_LABEL.'.',
            ], 422);
        }

        if (! self::isSupportedVideoMime($assembledPath)) {
            @unlink($assembledPath);

            return response()->json([
                'success' => false,
                'message' => 'Isi berkas bukan video MP4, WebM, atau MOV yang valid.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'completed' => true,
            'upload_id' => $safeId,
            'field' => $validated['field'],
            'size' => $assembledSize,
            'progress' => 100,
        ]);
    }

    /**
     * Move a finalized staged chunked upload into the destination directory.
     */
    public static function consumeStagedChunkUpload(string $uploadId, string $targetPrefix, string $uploadDir): ?string
    {
        $chunkRoot = storage_path('app/chunks/about');
        $matches = glob($chunkRoot.'/'.$uploadId.'.*') ?: [];
        foreach ($matches as $stagedFile) {
            if (! is_file($stagedFile)) {
                continue;
            }
            $ext = strtolower(pathinfo($stagedFile, PATHINFO_EXTENSION) ?: 'mp4');
            if (! in_array($ext, ['mp4', 'webm', 'mov'], true)) {
                continue;
            }
            $size = @filesize($stagedFile);
            if ($size === false || $size <= 0 || $size > self::MAX_VIDEO_BYTES || ! self::isSupportedVideoMime($stagedFile)) {
                @unlink($stagedFile);

                return null;
            }

            $finalName = $targetPrefix.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
            $targetPath = $uploadDir.'/'.$finalName;
            if (! @rename($stagedFile, $targetPath)) {
                if (! @copy($stagedFile, $targetPath)) {
                    return null;
                }
                @unlink($stagedFile);
            }

            return $finalName;
        }

        return null;
    }

    /**
     * Store a directly uploaded media file with a unique prefixed filename.
     */
    public static function storeUploadedFile(UploadedFile $file, string $targetPrefix, string $uploadDir, string $fallbackExtension): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $fallbackExtension);
        $fileName = $targetPrefix.time().'_'.bin2hex(random_bytes(4)).'.'.$extension;
        $file->move($uploadDir, $fileName);

        return $fileName;
    }

    /**
     * Verify actual file MIME type matches MP4, WebM, or MOV video containers.
     */
    public static function isSupportedVideoMime(string $path): bool
    {
        $mime = strtolower((string) (MimeTypes::getDefault()->guessMimeType($path) ?? ''));

        return in_array($mime, [
            'video/mp4',
            'application/mp4',
            'video/webm',
            'video/quicktime',
            'video/x-m4v',
        ], true);
    }

    /**
     * Clean up stale unfinished upload chunks older than 2 hours.
     */
    public static function cleanupStaleChunkUploads(string $chunkRoot): void
    {
        if (! is_dir($chunkRoot)) {
            return;
        }

        $cutoff = time() - 7200;
        $entries = @scandir($chunkRoot) ?: [];
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $full = $chunkRoot.'/'.$entry;
            $mtime = @filemtime($full);
            if ($mtime !== false && $mtime < $cutoff) {
                if (is_dir($full)) {
                    File::deleteDirectory($full);
                } elseif (is_file($full)) {
                    @unlink($full);
                }
            }
        }
    }

    /**
     * Check whether a PHP function is available and not disabled via php.ini.
     */
    private static function isFunctionEnabled(string $function): bool
    {
        if (! function_exists($function)) {
            return false;
        }

        $disabled = (string) ini_get('disable_functions');
        if ($disabled === '') {
            return true;
        }

        $list = array_map('trim', explode(',', strtolower($disabled)));

        return ! in_array(strtolower($function), $list, true);
    }

    /**
     * Locate an executable ffmpeg binary on the host machine when available.
     */
    public static function resolveFfmpegBinary(): ?string
    {
        $shellDetected = '';
        if (self::isFunctionEnabled('shell_exec')) {
            $shellDetected = trim((string) @shell_exec(DIRECTORY_SEPARATOR === '\\' ? 'where.exe ffmpeg 2>NUL' : 'which ffmpeg 2>/dev/null'));
        }

        $candidates = array_filter([
            config('nucomu.ffmpeg_binary'),
            'C:\Users\ASUS\AppData\Local\Microsoft\WinGet\Packages\Gyan.FFmpeg_Microsoft.Winget.Source_8wekyb3d8bbwe\ffmpeg-9.1-full_build\bin\ffmpeg.exe',
            '/usr/bin/ffmpeg',
            '/usr/local/bin/ffmpeg',
            $shellDetected,
        ]);

        foreach ($candidates as $candidate) {
            $line = trim((string) strtok((string) $candidate, "\r\n"));
            if ($line !== '' && is_file($line)) {
                return $line;
            }
        }

        return null;
    }

    /**
     * Return derived mobile/web/poster filenames for a given uploaded filename.
     *
     * @return array{mobile: string, web: string, poster: string}
     */
    public static function derivedVideoFilenames(string $fileName): array
    {
        $clean = basename(trim($fileName));
        $stem = pathinfo($clean, PATHINFO_FILENAME);

        return [
            'mobile' => $stem.'_mobile.mp4',
            'web' => $stem.'_web.mp4',
            'poster' => $stem.'_poster.jpg',
        ];
    }

    /**
     * Generate faststart 720p mobile MP4, 1080p web MP4, and first-frame JPEG poster synchronously.
     */
    public static function optimizeStageVideoSync(string $fileName): bool
    {
        if (! self::isFunctionEnabled('exec')) {
            return false;
        }

        $ffmpeg = self::resolveFfmpegBinary();
        $clean = basename(trim($fileName));
        $sourcePath = public_path('uploads/about/'.$clean);
        if ($ffmpeg === null || $clean === '' || ! is_file($sourcePath)) {
            return false;
        }

        $derived = self::derivedVideoFilenames($clean);
        $dir = public_path('uploads/about');
        $mobilePath = $dir.'/'.$derived['mobile'];
        $webPath = $dir.'/'.$derived['web'];
        $posterPath = $dir.'/'.$derived['poster'];
        $mobileTmp = $dir.'/.tmp_'.$derived['mobile'];
        $webTmp = $dir.'/.tmp_'.$derived['web'];
        $posterTmp = $dir.'/.tmp_'.$derived['poster'];

        $cmd = sprintf(
            '%s -y -i %s -ss 00:00:00.5 -frames:v 1 -vf "scale=\'min(1280,iw)\':-2" -q:v 4 %s -vf "scale=\'min(1280,iw)\':-2" -c:v libx264 -profile:v main -level 3.1 -pix_fmt yuv420p -crf 24 -maxrate 2400k -bufsize 4800k -preset veryfast -g 48 -movflags +faststart -an %s -vf "scale=\'min(1920,iw)\':-2" -c:v libx264 -profile:v high -level 4.1 -pix_fmt yuv420p -crf 22 -maxrate 5200k -bufsize 10400k -preset veryfast -g 48 -movflags +faststart -an %s',
            escapeshellarg($ffmpeg),
            escapeshellarg($sourcePath),
            escapeshellarg($posterTmp),
            escapeshellarg($mobileTmp),
            escapeshellarg($webTmp)
        );

        if (DIRECTORY_SEPARATOR === '\\') {
            $cmd .= ' 2>NUL';
        } else {
            $cmd .= ' >/dev/null 2>&1';
        }

        @exec($cmd, $output, $exitCode);

        $movedAny = false;
        foreach ([
            [$posterTmp, $posterPath],
            [$mobileTmp, $mobilePath],
            [$webTmp, $webPath],
        ] as [$tmp, $dest]) {
            if (is_file($tmp) && filesize($tmp) > 0) {
                @rename($tmp, $dest);
                $movedAny = true;
            } elseif (is_file($tmp)) {
                @unlink($tmp);
            }
        }

        return $exitCode === 0 && $movedAny;
    }

    /**
     * Dispatch non-blocking background video optimization so admin uploads finish instantly
     * while mobile/web faststart streams and poster thumbnails compile asynchronously.
     */
    public static function dispatchVideoOptimizationAsync(string $fileName): void
    {
        if (app()->runningUnitTests() || self::resolveFfmpegBinary() === null) {
            return;
        }

        $clean = basename(trim($fileName));
        if ($clean === '') {
            return;
        }

        $phpCli = null;
        $phpCandidates = [
            'C:\Users\ASUS\.config\herd\bin\php84\php.exe',
            dirname(PHP_BINARY).DIRECTORY_SEPARATOR.'php.exe',
            dirname(PHP_BINARY).DIRECTORY_SEPARATOR.'php',
            PHP_BINARY,
        ];
        foreach ($phpCandidates as $candidate) {
            if ($candidate !== '' && is_file($candidate) && ! str_contains(strtolower(basename($candidate)), 'httpd')) {
                $phpCli = $candidate;
                break;
            }
        }
        if ($phpCli === null) {
            return;
        }

        $artisanPath = base_path('artisan');
        if (DIRECTORY_SEPARATOR === '\\') {
            if (! self::isFunctionEnabled('popen') || ! self::isFunctionEnabled('pclose')) {
                return;
            }
            $cmd = sprintf(
                'start /B "" %s %s nucomu:optimize-video %s >NUL 2>NUL',
                escapeshellarg($phpCli),
                escapeshellarg($artisanPath),
                escapeshellarg($clean)
            );
            $proc = @popen($cmd, 'r');
            if (is_resource($proc)) {
                @pclose($proc);
            }
        } else {
            if (! self::isFunctionEnabled('exec')) {
                return;
            }
            $cmd = sprintf(
                'nohup %s %s nucomu:optimize-video %s >/dev/null 2>&1 &',
                escapeshellarg($phpCli),
                escapeshellarg($artisanPath),
                escapeshellarg($clean)
            );
            @exec($cmd);
        }
    }

    /**
     * Safely delete an uploaded file in public/uploads/about/ and any derived optimization assets.
     */
    public static function deleteAboutUploadIfExists(?string $filePath): void
    {
        $clean = trim((string) $filePath);
        if ($clean === '' || str_contains($clean, '/') || str_contains($clean, '\\')) {
            return;
        }

        $targets = array_merge([$clean], array_values(self::derivedVideoFilenames($clean)));
        foreach ($targets as $name) {
            $target = public_path('uploads/about/'.$name);
            if (file_exists($target) && is_file($target)) {
                @unlink($target);
            }
        }
    }

    /**
     * Persist only changed Setting key-value pairs.
     *
     * @param  array<string, mixed>  $settingsToSave
     */
    public static function saveChangedSettings(array $settingsToSave): void
    {
        if ($settingsToSave === []) {
            return;
        }

        $existingSettings = Setting::whereIn('key', array_keys($settingsToSave))->pluck('value', 'key');
        foreach ($settingsToSave as $key => $value) {
            if ($existingSettings->has($key) && (string) $existingSettings->get($key) === (string) $value) {
                continue;
            }
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }

    /**
     * Return a consistent JSON or redirect validation/server error response.
     */
    public static function respondError(Request $request, string $message, int $status = 422): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        return back()->withInput()->with('error', $message);
    }
}
