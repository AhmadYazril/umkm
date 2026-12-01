<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    public const TZ = 'Asia/Jakarta';

    public const SETTING_BUILTIN_STATUS = 'hero_builtin_slides_status';

    public const SETTING_COMBINE_BUILTIN = 'hero_combine_with_builtin';

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'media_type',
        'media_path',
        'layout_mode',
        'start_time',
        'end_time',
        'button_text',
        'button_link',
        'is_active',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Scope for banners currently visible to customers on the website.
     */
    public function scopeActiveNow(Builder $query): Builder
    {
        $now = Carbon::now();

        return $query->where('is_active', true)
            ->where('start_time', '<=', $now)
            ->where('end_time', '>=', $now);
    }

    /**
     * Scope for banners that will expire within the next 30 minutes.
     */
    public function scopeExpiringSoon(Builder $query): Builder
    {
        $now = Carbon::now();
        $threshold = Carbon::now()->addMinutes(30);

        return $query->where('is_active', true)
            ->where('start_time', '<=', $now)
            ->where('end_time', '>=', $now)
            ->where('end_time', '<=', $threshold);
    }

    /**
     * URL accessor for the uploaded banner media.
     */
    public function getMediaUrlAttribute(): string
    {
        if (empty($this->media_path)) {
            return asset('images/nucomu/nucomu_logo_brand.png');
        }

        if (str_starts_with($this->media_path, 'http://') || str_starts_with($this->media_path, 'https://')) {
            return $this->media_path;
        }

        if (file_exists(public_path('uploads/banners/'.$this->media_path))) {
            return asset('uploads/banners/'.$this->media_path);
        }

        if (file_exists(public_path($this->media_path))) {
            return asset($this->media_path);
        }

        return asset('storage/'.$this->media_path);
    }

    /**
     * Human-friendly label for layout mode.
     */
    public function getLayoutModeLabelAttribute(): string
    {
        return match ($this->layout_mode) {
            'overlay' => 'Teks di Atas Gambar',
            'split' => 'Terbagi',
            default => 'Poster',
        };
    }

    /**
     * Status of the banner: 'active', 'upcoming', 'expired', or 'inactive'.
     */
    public function getStatusAttribute(): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        $now = Carbon::now();

        if ($now->lt($this->start_time)) {
            return 'upcoming';
        }

        if ($now->gt($this->end_time)) {
            return 'expired';
        }

        return 'active';
    }

    /**
     * Check if banner expires within 30 minutes.
     */
    public function getIsExpiringSoonAttribute(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $remaining = Carbon::now()->diffInMinutes($this->end_time, false);

        return $remaining >= 0 && $remaining <= 30;
    }

    /**
     * Human-friendly Indonesian remaining time string.
     * Examples: 'Tersisa 4 hari', 'Tersisa 20 menit', 'Sudah berakhir 2 hari lalu'
     */
    public function getRemainingHumanAttribute(): string
    {
        $now = Carbon::now();

        if ($now->gt($this->end_time)) {
            $diffHours = (int) $this->end_time->diffInHours($now);
            $diffMinutes = (int) $this->end_time->diffInMinutes($now);

            if ($diffHours >= 24) {
                $diffDays = (int) round($diffHours / 24);

                return "Sudah berakhir {$diffDays} hari lalu";
            }
            if ($diffHours >= 1) {
                return "Sudah berakhir {$diffHours} jam lalu";
            }

            return "Sudah berakhir {$diffMinutes} menit lalu";
        }

        if ($now->lt($this->start_time)) {
            $diffHours = (int) $now->diffInHours($this->start_time);
            $diffMinutes = (int) $now->diffInMinutes($this->start_time);

            if ($diffHours >= 24) {
                $diffDays = (int) round($diffHours / 24);

                return "Akan tampil dalam {$diffDays} hari";
            }
            if ($diffHours >= 1) {
                return "Akan tampil dalam {$diffHours} jam";
            }

            return "Akan tampil dalam {$diffMinutes} menit";
        }

        $diffHours = (int) $now->diffInHours($this->end_time);
        $diffMinutes = (int) $now->diffInMinutes($this->end_time);

        if ($diffHours >= 24) {
            $diffDays = (int) round($diffHours / 24);

            return "Tersisa {$diffDays} hari";
        }
        if ($diffHours >= 1) {
            return "Tersisa {$diffHours} jam";
        }

        return "Tersisa {$diffMinutes} menit";
    }

    /**
     * Friendly schedule string.
     * Example: 'Tampil 2 Nov, 03.06 sampai 7 Nov, 05.31'
     */
    public function getScheduleHumanAttribute(): string
    {
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $startMonth = $months[(int) $this->start_time->format('n')] ?? $this->start_time->format('M');
        $endMonth = $months[(int) $this->end_time->format('n')] ?? $this->end_time->format('M');

        $startStr = $this->start_time->format('j ').$startMonth.', '.$this->start_time->format('H.i');
        $endStr = $this->end_time->format('j ').$endMonth.', '.$this->end_time->format('H.i');

        return "Tampil {$startStr} sampai {$endStr}";
    }

    /**
     * Friendly schedule string formatted explicitly in WIB (Asia/Jakarta).
     */
    public function getScheduleWibAttribute(): string
    {
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $startWib = $this->start_time->copy()->timezone(self::TZ);
        $endWib = $this->end_time->copy()->timezone(self::TZ);

        $startMonth = $months[(int) $startWib->format('n')] ?? $startWib->format('M');
        $endMonth = $months[(int) $endWib->format('n')] ?? $endWib->format('M');

        $startStr = $startWib->format('j ').$startMonth.', '.$startWib->format('H.i');
        $endStr = $endWib->format('j ').$endMonth.', '.$endWib->format('H.i');

        return "Tampil {$startStr} sampai {$endStr} WIB";
    }

    /**
     * Normalize CTA destination link into a safe anchor, internal path, or URL.
     */
    public static function normalizeButtonLink(?string $link): string
    {
        $trimmed = trim((string) $link);
        if ($trimmed === '') {
            return '#menu';
        }

        if (
            str_starts_with($trimmed, '#')
            || str_starts_with($trimmed, '/')
            || preg_match('/^https?:\/\//i', $trimmed)
        ) {
            return $trimmed;
        }

        return '#'.ltrim($trimmed, '#');
    }

    /**
     * Whether active scheduled banners should be combined with enabled built-in website hero banners.
     */
    public static function shouldCombineWithBuiltIn(): bool
    {
        try {
            $val = Setting::get(self::SETTING_COMBINE_BUILTIN, '1');

            return in_array((string) $val, ['1', 'true', 'yes', 'on'], true);
        } catch (\Throwable $e) {
            return true;
        }
    }

    /**
     * Saved enable/disable status map for the 4 built-in website hero slides.
     *
     * @return array<string, bool>
     */
    public static function getBuiltInStatusMap(): array
    {
        $defaults = [
            'fresh-beans' => true,
            'fresh-brew' => true,
            'sweet-moment' => true,
            'pistachio' => true,
        ];

        try {
            $raw = Setting::get(self::SETTING_BUILTIN_STATUS);
            if (empty($raw)) {
                return $defaults;
            }
            $decoded = json_decode((string) $raw, true);
            if (! is_array($decoded)) {
                return $defaults;
            }
            foreach ($defaults as $key => $defaultVal) {
                if (array_key_exists($key, $decoded)) {
                    $defaults[$key] = (bool) $decoded[$key];
                }
            }
        } catch (\Throwable $e) {
            // Safe fallback to all enabled
        }

        return $defaults;
    }

    /**
     * Built-in Nucomu Cafe hero banner definitions shared between Admin and Home Hero.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getBuiltInHeroSlides(?bool $isDarkTheme = null, bool $onlyEnabled = false): array
    {
        if ($isDarkTheme === null) {
            try {
                $isDarkTheme = Setting::getSiteTheme() === 'dark';
            } catch (\Throwable $e) {
                $isDarkTheme = false;
            }
        }

        $statusMap = self::getBuiltInStatusMap();
        $menuUrl = route('home').'#menu';
        $layananUrl = route('home').'#layanan';

        $rawSlides = [
            [
                'id' => 'fresh-beans',
                'type' => 'promo',
                'label' => '01 / PROMO PENGGUNA BARU',
                'giant_headline' => 'DISKON 20%',
                'title' => 'Pesan Pertamamu Lebih Hemat',
                'badge' => 'ONLINE ONLY',
                'price_old' => 'Rp 85.000',
                'price_new' => 'Rp 68.000',
                'promo_code' => 'NUCOMU20',
                'cta_primary' => [
                    'text' => 'Klaim Diskon',
                    'url' => $menuUrl,
                ],
                'cta_secondary' => [
                    'text' => 'Info Event & Reservasi',
                    'url' => $layananUrl,
                ],
                'product_image' => 'images/hero/coffee-pack.webp',
                'product_name' => 'Kemasan kopi Nucomu Cafe',
                'img_width' => 900,
                'img_height' => 1389,
                'aspect_ratio' => '2/3',
                'bg_color' => '#1B1A18',
                'theme' => 'dark',
                'is_enabled' => $statusMap['fresh-beans'] ?? true,
                'floaters' => [],
            ],
            [
                'id' => 'fresh-brew',
                'type' => 'product',
                'label' => '02 / DAILY SIGNATURE DRINK',
                'giant_headline' => 'FRESH BREW',
                'giant_headline_size' => 'text-[clamp(51.2px,11.5vw,156.8px)] tracking-tight',
                'giant_headline_class' => 'hero-giant-headline-text',
                'subtext' => null,
                'cta_primary' => [
                    'text' => 'Lihat Menu',
                    'url' => $menuUrl,
                ],
                'product_image' => 'images/hero/drink.webp',
                'product_name' => 'Signature Iced Coffee Drink with Whole Coffee Beans',
                'img_width' => 900,
                'img_height' => 1157,
                'aspect_ratio' => 'auto',
                'img_class' => 'w-auto max-h-[250px] sm:max-h-[340px] lg:max-h-[410px] xl:max-h-[430px] object-contain relative z-20 hero-float-idle',
                'bg_color' => $isDarkTheme ? '#141414' : '#EDEDED',
                'theme' => $isDarkTheme ? 'dark' : 'light',
                'has_ambient_glow' => false,
                'is_enabled' => $statusMap['fresh-brew'] ?? true,
                'floaters' => [
                    [
                        'src' => 'images/hero/bean-1.png',
                        'wrapper_class' => 'absolute -left-16 sm:-left-28 lg:-left-36 top-4 sm:top-8 w-9 sm:w-12 lg:w-14 z-25 hero-bean-anim-1 drop-shadow-[0_8px_16px_rgba(0,0,0,0.22)]',
                        'img_class' => 'w-full h-auto object-contain transform -rotate-35',
                        'depth' => 24,
                    ],
                    [
                        'src' => 'images/hero/bean-2.png',
                        'wrapper_class' => 'absolute -left-10 sm:-left-16 lg:-left-20 top-12 sm:top-16 w-8 sm:w-10 lg:w-12 z-25 hero-bean-anim-3 drop-shadow-[0_6px_12px_rgba(0,0,0,0.25)]',
                        'img_class' => 'w-full h-auto object-contain transform -rotate-20',
                        'depth' => 18,
                    ],
                    [
                        'src' => 'images/hero/bean-4.png',
                        'wrapper_class' => 'absolute -left-2 sm:-left-4 -top-6 sm:-top-8 w-6 sm:w-8 lg:w-9 z-30 hero-bean-anim-2 drop-shadow-[0_6px_10px_rgba(0,0,0,0.22)]',
                        'img_class' => 'w-full h-auto object-contain transform rotate-45',
                        'depth' => 28,
                    ],
                    [
                        'src' => 'images/hero/bean-5.png',
                        'wrapper_class' => 'absolute left-1/2 translate-x-8 sm:translate-x-12 -top-10 sm:-top-14 w-7 sm:w-9 lg:w-11 z-25 hero-bean-anim-4 drop-shadow-[0_8px_14px_rgba(0,0,0,0.2)]',
                        'img_class' => 'w-full h-auto object-contain transform -rotate-15',
                        'depth' => 22,
                    ],
                    [
                        'src' => 'images/hero/bean-2.png',
                        'wrapper_class' => 'absolute -right-8 sm:-right-14 lg:-right-18 top-16 sm:top-20 w-9 sm:w-11 lg:w-13 z-25 hero-bean-anim-1 drop-shadow-[0_8px_14px_rgba(0,0,0,0.25)]',
                        'img_class' => 'w-full h-auto object-contain transform rotate-35',
                        'depth' => 20,
                    ],
                    [
                        'src' => 'images/hero/bean-6.png',
                        'wrapper_class' => 'absolute -right-16 sm:-right-26 lg:-right-34 top-28 sm:top-36 w-8 sm:w-10 lg:w-12 z-25 hero-bean-anim-3 drop-shadow-[0_6px_12px_rgba(0,0,0,0.2)]',
                        'img_class' => 'w-full h-auto object-contain transform -rotate-25',
                        'depth' => 16,
                    ],
                    [
                        'src' => 'images/hero/bean-1.png',
                        'wrapper_class' => 'absolute -right-10 sm:-right-16 lg:-right-22 top-1/2 w-7 sm:w-9 lg:w-11 z-25 hero-bean-anim-2 drop-shadow-[0_6px_12px_rgba(0,0,0,0.22)]',
                        'img_class' => 'w-full h-auto object-contain transform rotate-60',
                        'depth' => 25,
                    ],
                    [
                        'src' => 'images/hero/bean-3.png',
                        'wrapper_class' => 'absolute right-2 sm:right-6 -bottom-3 sm:-bottom-5 w-8 sm:w-10 lg:w-12 z-25 hero-bean-anim-2 drop-shadow-[0_6px_10px_rgba(0,0,0,0.25)]',
                        'img_class' => 'w-full h-auto object-contain transform rotate-15',
                        'depth' => 14,
                    ],
                    [
                        'src' => 'images/hero/bean-4.png',
                        'wrapper_class' => 'absolute -right-12 sm:-right-20 lg:-right-28 -bottom-10 sm:-bottom-14 w-9 sm:w-12 lg:w-14 z-20 hero-bean-anim-4 drop-shadow-[0_8px_16px_rgba(0,0,0,0.22)]',
                        'img_class' => 'w-full h-auto object-contain transform rotate-40',
                        'depth' => 19,
                    ],
                    [
                        'src' => 'images/hero/bean-3.png',
                        'wrapper_class' => 'absolute -left-12 sm:-left-20 lg:-left-26 bottom-24 sm:bottom-32 w-8 sm:w-10 lg:w-12 z-25 hero-bean-anim-1 drop-shadow-[0_8px_14px_rgba(0,0,0,0.22)]',
                        'img_class' => 'w-full h-auto object-contain transform -rotate-50',
                        'depth' => 22,
                    ],
                    [
                        'src' => 'images/hero/bean-5.png',
                        'wrapper_class' => 'absolute -left-6 sm:-left-12 lg:-left-16 -bottom-4 sm:-bottom-7 w-7 sm:w-9 lg:w-11 z-25 hero-bean-anim-3 drop-shadow-[0_6px_12px_rgba(0,0,0,0.25)]',
                        'img_class' => 'w-full h-auto object-contain transform rotate-20',
                        'depth' => 17,
                    ],
                    [
                        'src' => 'images/hero/bean-6.png',
                        'wrapper_class' => 'absolute -left-20 sm:-left-36 lg:-left-44 bottom-6 sm:bottom-10 w-11 sm:w-14 lg:w-16 z-30 hero-bean-anim-4 drop-shadow-[0_12px_24px_rgba(0,0,0,0.3)] filter blur-[0.6px] opacity-90',
                        'img_class' => 'w-full h-auto object-contain transform -rotate-15',
                        'depth' => 32,
                    ],
                ],
                'has_float_rotate' => false,
            ],
            [
                'id' => 'sweet-moment',
                'type' => 'product',
                'label' => '03 / ARTISANAL PASTRY',
                'giant_headline' => 'SWEET MOMENT',
                'giant_headline_size' => 'text-[clamp(51.2px,11vw,156.8px)] tracking-tight',
                'giant_headline_class' => 'hero-giant-headline-text',
                'subtext' => null,
                'cta_primary' => [
                    'text' => 'Lihat Menu',
                    'url' => $menuUrl,
                ],
                'product_image' => 'images/hero/dessert.webp',
                'product_name' => 'Strawberry Basque Cheesecake',
                'img_width' => 730,
                'img_height' => 667,
                'aspect_ratio' => 'auto',
                'bg_color' => $isDarkTheme ? '#1E1B1C' : '#FAFAFA',
                'theme' => $isDarkTheme ? 'dark' : 'light',
                'is_enabled' => $statusMap['sweet-moment'] ?? true,
                'floaters' => [],
            ],
            [
                'id' => 'pistachio',
                'type' => 'product',
                'label' => '04 / ARTISANAL PASTRY',
                'giant_headline' => 'PISTACHIO',
                'giant_headline_size' => 'text-[clamp(3.8rem,15.5vw,15.2rem)] tracking-[-0.02em]',
                'giant_headline_class' => 'hero-giant-headline-text',
                'subtext' => null,
                'cta_primary' => [
                    'text' => 'Lihat Menu',
                    'url' => $menuUrl,
                ],
                'product_image' => 'images/hero/pistachio-donut.webp',
                'product_name' => 'Pistachio Donut',
                'img_width' => 585,
                'img_height' => 510,
                'aspect_ratio' => 'auto',
                'bg_color' => '#121212',
                'theme' => 'dark',
                'is_enabled' => $statusMap['pistachio'] ?? true,
                'floaters' => [],
            ],
        ];

        $filtered = array_filter($rawSlides, function (array $slide) use ($onlyEnabled): bool {
            if ($onlyEnabled && empty($slide['is_enabled'])) {
                return false;
            }
            if (! app()->isLocal() && ! file_exists(public_path($slide['product_image']))) {
                return false;
            }

            return true;
        });

        return array_values($filtered);
    }

    /**
     * Percentage of duration elapsed (0 to 100).
     */
    public function getProgressPercentageAttribute(): int
    {
        $now = Carbon::now();
        if ($now->lt($this->start_time)) {
            return 0;
        }
        if ($now->gt($this->end_time)) {
            return 100;
        }

        $totalSeconds = max(1, $this->end_time->timestamp - $this->start_time->timestamp);
        $elapsedSeconds = $now->timestamp - $this->start_time->timestamp;

        return (int) min(100, max(0, round(($elapsedSeconds / $totalSeconds) * 100)));
    }

    /**
     * Contextual progress text next to the progress bar.
     * Examples: 'Tersisa 4 hari', 'Mulai 5 Nov', 'Sudah berakhir 2 hari lalu'
     */
    public function getProgressLabelAttribute(): string
    {
        if ($this->status === 'upcoming') {
            $months = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
            ];
            $month = $months[(int) $this->start_time->format('n')] ?? $this->start_time->format('M');

            return "Mulai {$this->start_time->format('j')} {$month}";
        }

        if (! $this->is_active) {
            return 'Dinonaktifkan';
        }

        return $this->remaining_human;
    }
}
