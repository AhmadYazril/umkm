<?php

namespace App\Console\Commands;

use App\Support\StageMediaHelper;
use Illuminate\Console\Command;

class OptimizeStageVideo extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'nucomu:optimize-video {filename : Basename of the uploaded video inside public/uploads/about}';

    /**
     * The console command description.
     */
    protected $description = 'Generate faststart mobile/web MP4 variants and poster thumbnail for an uploaded stage video.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $filename = basename(trim((string) $this->argument('filename')));
        if ($filename === '' || str_contains($filename, '..')) {
            $this->error('Nama berkas video tidak valid.');

            return self::FAILURE;
        }

        $sourcePath = public_path('uploads/about/'.$filename);
        if (! is_file($sourcePath)) {
            $this->error("Berkas video tidak ditemukan: {$sourcePath}");

            return self::FAILURE;
        }

        $result = StageMediaHelper::optimizeStageVideoSync($filename);
        if (! $result) {
            $this->warn('Optimasi dilewati atau ffmpeg tidak tersedia.');

            return self::SUCCESS;
        }

        $this->info("Optimasi video selesai untuk {$filename}.");

        return self::SUCCESS;
    }
}
