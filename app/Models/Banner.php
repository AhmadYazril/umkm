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
            'glace-coffee' => true,
            'iced-matcha' => true,
            'nasi-goreng' => true,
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
     * Interactive iced coffee variants shown inside the first built-in hero slide.
     *
     * @param  iterable<int|string, array<string, mixed>>  $allMenu
     * @return array<int, array<string, mixed>>
     */
    public static function getHeroCoffeeVariants(iterable $allMenu = []): array
    {
        $menuLookup = collect($allMenu)->keyBy('id');

        $rawVariants = [
            [
                'id' => 'nucomu-coffee',
                'name' => 'Nucomu Coffee',
                'title_html' => 'Nucomu Coffee<br>&amp; Signature Blend',
                'watermark' => 'Signature Blend',
                'description' => 'Espresso pilihan Sendang Tulungagung berpadu susu segar dingin dan racikan manis seimbang khas Nucomu Cafe.',
                'tagline' => 'Slow Brewed, Served Cold',
                'tagline_sub' => 'Racikan espresso pilihan di atas es kristal jernih. Lembut, segar, dan diracik langsung saat dipesan.',
                'fallback_price' => 25000,
                'image' => 'images/hero/drink.webp',
                'bg_color' => '#140E0A',
                'spotlight_color' => 'rgba(210, 145, 90, 0.25)',
            ],
            [
                'id' => 'butterscloud',
                'name' => 'Butterscloud',
                'title_html' => 'Butterscloud<br>Velvet Espresso',
                'watermark' => 'Butterscloud',
                'description' => 'Perpaduan espresso pekat, susu dingin creamy, dan lapisan butter cloud foam lembut dengan taburan kakao hangat.',
                'tagline' => 'Velvet Foam, Bold Shot',
                'tagline_sub' => 'Tekstur cloud foam gurih manis menyatu perlahan dengan double-shot espresso dingin yang kaya aroma.',
                'fallback_price' => 28000,
                'image' => 'images/hero/coffee-butterscloud.webp',
                'bg_color' => '#16100A',
                'spotlight_color' => 'rgba(232, 185, 110, 0.26)',
            ],
            [
                'id' => 'caramel-latte',
                'name' => 'Caramel Latte',
                'title_html' => 'Iced Caramel<br>&amp; Creamy Latte',
                'watermark' => 'Caramel Latte',
                'description' => 'Double espresso dingin berpadu susu lembut dan pita saus karamel keemasan yang manis beraroma panggang.',
                'tagline' => 'Golden Swirl, Silky Finish',
                'tagline_sub' => 'Aliran karamel hangat bertemu dinginnya susu segar dan espresso berkarakter lembut di setiap tegukan.',
                'fallback_price' => 26000,
                'image' => 'images/hero/coffee-caramel.webp',
                'bg_color' => '#150E09',
                'spotlight_color' => 'rgba(220, 155, 75, 0.25)',
            ],
            [
                'id' => 'cold-brew',
                'name' => 'Cold Brew',
                'title_html' => 'Cold Brew<br>Dark Reserve',
                'watermark' => 'Cold Brew',
                'description' => 'Seduhan dingin 12 jam biji kopi pilihan dengan rasa halus, rendah asam, dan kejernihan aroma dark chocolate.',
                'tagline' => 'Steeped Slow, Crisp Finish',
                'tagline_sub' => 'Ekstraksi perlahan tanpa panas di atas bongkahan es jernih untuk rasa kopi hitam yang bersih dan menyegarkan.',
                'fallback_price' => 27000,
                'image' => 'images/hero/coffee-coldbrew.webp',
                'bg_color' => '#110B08',
                'spotlight_color' => 'rgba(185, 115, 65, 0.24)',
            ],
        ];

        return array_map(function (array $variant) use ($menuLookup): array {
            $found = $menuLookup->get($variant['id']);
            $price = isset($found['price']) && is_numeric($found['price'])
                ? (int) $found['price']
                : $variant['fallback_price'];

            return array_merge($variant, [
                'price' => $price,
                'price_formatted' => 'Rp '.number_format($price, 0, ',', '.'),
                'image_url' => asset($variant['image']),
            ]);
        }, $rawVariants);
    }

    /**
     * Built-in Nucomu Cafe hero banner definitions shared between Admin and Home Hero.
     *
     * @param  iterable<int|string, array<string, mixed>>  $allMenu
     * @return array<int, array<string, mixed>>
     */
    public static function getBuiltInHeroSlides(?bool $isDarkTheme = null, bool $onlyEnabled = false, iterable $allMenu = []): array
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
        $coffeeVariants = self::getHeroCoffeeVariants($allMenu);
        $initialVariant = $coffeeVariants[0];

        $glaceBeans = [
            ['src' => 'images/hero/bean-5.webp', 'pos' => '-left-6 sm:-left-4 top-[14%]', 'size' => 'w-14 sm:w-20 lg:w-24', 'rot' => -28, 'blur' => 2.6, 'opacity' => 0.88, 'z' => 'z-25', 'anim' => 'hero-bean-anim-1', 'depth' => 26],
            ['src' => 'images/hero/bean-1.webp', 'pos' => 'left-[48%] -translate-x-1/2 top-[6%]', 'size' => 'w-8 sm:w-10 lg:w-11', 'rot' => 15, 'blur' => 1.2, 'opacity' => 0.78, 'z' => 'z-15', 'anim' => 'hero-bean-anim-3', 'depth' => 16],
            ['src' => 'images/hero/bean-2.webp', 'pos' => 'left-[31%] top-[28%] hidden md:block', 'size' => 'w-10 lg:w-12', 'rot' => -18, 'blur' => 0, 'opacity' => 0.95, 'z' => 'z-25', 'anim' => 'hero-bean-anim-2', 'depth' => 20],
            ['src' => 'images/hero/bean-4.webp', 'pos' => 'right-[27%] top-[27%] hidden md:block', 'size' => 'w-11 lg:w-14', 'rot' => 24, 'blur' => 0, 'opacity' => 0.95, 'z' => 'z-25', 'anim' => 'hero-bean-anim-4', 'depth' => 22],
            ['src' => 'images/hero/bean-3.webp', 'pos' => '-right-5 sm:-right-3 top-[11%]', 'size' => 'w-14 sm:w-18 lg:w-22', 'rot' => -16, 'blur' => 2.2, 'opacity' => 0.88, 'z' => 'z-25', 'anim' => 'hero-bean-anim-2', 'depth' => 30],
            ['src' => 'images/hero/bean-6.webp', 'pos' => 'left-[10%] sm:left-[12%] bottom-[6%] hidden sm:block', 'size' => 'w-14 sm:w-16 lg:w-20', 'rot' => 32, 'blur' => 2.8, 'opacity' => 0.82, 'z' => 'z-25', 'anim' => 'hero-bean-anim-4', 'depth' => 32],
        ];

        $rawSlides = [
            [
                'id' => 'glace-coffee',
                'type' => 'variants',
                'label' => '01 / SIGNATURE ICED COFFEE',
                'giant_headline' => $initialVariant['watermark'],
                'cta_primary' => [
                    'text' => 'Lihat Menu',
                    'url' => $menuUrl,
                ],
                'product_image' => $initialVariant['image'],
                'product_name' => $initialVariant['name'],
                'variants' => $coffeeVariants,
                'initial_variant' => $initialVariant,
                'glace_beans' => $glaceBeans,
                'bg_color' => $initialVariant['bg_color'],
                'theme' => 'dark',
                'is_enabled' => $statusMap['glace-coffee'] ?? true,
                'floaters' => [],
            ],
            [
                'id' => 'iced-matcha',
                'type' => 'product',
                'label' => '02 / SIGNATURE MATCHA',
                'admin_title' => 'Iced Matcha Whipped Top',
                'giant_headline' => 'Green Cream',
                'title_html' => 'Iced Matcha<br>Whipped Top',
                'description' => 'Iced matcha dengan topping whipped cream dan taburan bubuk matcha. Ditemani sedotan kaca ramah lingkungan.',
                'tagline' => 'Green, Creamy, Cold',
                'tagline_sub' => 'Cocok untuk menemani sore hari. Rasakan perpaduan pahit lembut matcha dan manisnya krim.',
                'cta_primary' => [
                    'text' => 'Pesan sekarang',
                    'url' => $menuUrl,
                ],
                'product_image' => 'images/hero/iced-matcha.webp',
                'product_name' => 'Iced Matcha Whipped Top',
                'img_width' => 200,
                'img_height' => 301,
                'bg_color' => '#0D1F13',
                'theme' => 'dark',
                'is_enabled' => $statusMap['iced-matcha'] ?? true,
                'floaters' => [],
            ],
            [
                'id' => 'nasi-goreng',
                'type' => 'product',
                'label' => "03 / CHEF'S SIGNATURE MEAL",
                'giant_headline' => 'NASI GORENG',
                'title_main' => 'Nasi Goreng',
                'title_italic' => 'Kampung Nucomu',
                'description' => 'Nasi goreng bumbu rempah klasik dengan potongan ayam gurih, kacang polong, jagung manis, dan sayuran segar pilihan.',
                'tagline' => 'Wok-Fired to Order',
                'notes' => [
                    'Bumbu Rempah Tradisional',
                    'Ayam Gurih & Sayuran Segar',
                    'Disajikan Hangat Setiap Pesanan',
                ],
                'cta_primary' => [
                    'text' => 'Lihat Menu',
                    'url' => $menuUrl,
                ],
                'product_image' => 'images/hero/nasi-goreng.webp',
                'product_name' => 'Nasi Goreng Signature Nucomu Cafe',
                'img_width' => 1024,
                'img_height' => 759,
                'bg_color' => '#FFFFFF',
                'theme' => 'light',
                'is_enabled' => $statusMap['nasi-goreng'] ?? true,
                'floaters' => [
                    [
                        'src' => 'images/hero/garnish-leaf.webp',
                        'wrapper_class' => 'absolute -left-10 sm:-left-16 lg:-left-20 -top-4 sm:-top-6 w-8 sm:w-10 lg:w-12 z-25 hero-bean-anim-1 opacity-90 blur-[1.2px] drop-shadow-[0_12px_18px_rgba(20,16,12,0.18)]',
                        'img_class' => 'w-full h-auto object-contain transform -rotate-25',
                        'depth' => 28,
                    ],
                    [
                        'src' => 'images/hero/garnish-chili.webp',
                        'wrapper_class' => 'absolute -left-4 sm:-left-10 lg:-left-12 top-16 sm:top-20 w-5 sm:w-6 lg:w-7 z-25 hero-bean-anim-3 drop-shadow-[0_8px_14px_rgba(20,16,12,0.18)]',
                        'img_class' => 'w-full h-auto object-contain transform rotate-18',
                        'depth' => 20,
                    ],
                    [
                        'src' => 'images/hero/garnish-scallion.webp',
                        'wrapper_class' => 'absolute right-6 sm:right-10 -top-6 sm:-top-8 w-5 sm:w-6 lg:w-7 z-25 hero-bean-anim-2 drop-shadow-[0_8px_14px_rgba(20,16,12,0.18)]',
                        'img_class' => 'w-full h-auto object-contain transform rotate-35',
                        'depth' => 22,
                    ],
                    [
                        'src' => 'images/hero/garnish-leaf.webp',
                        'wrapper_class' => 'absolute -right-6 sm:-right-12 lg:-right-16 top-14 sm:top-16 w-6 sm:w-7 lg:w-8 z-25 hero-bean-anim-4 drop-shadow-[0_8px_16px_rgba(20,16,12,0.18)]',
                        'img_class' => 'w-full h-auto object-contain transform rotate-45',
                        'depth' => 18,
                    ],
                    [
                        'src' => 'images/hero/garnish-chili.webp',
                        'wrapper_class' => 'absolute -right-8 sm:-right-14 lg:-right-18 -bottom-6 sm:-bottom-8 w-8 sm:w-9 lg:w-11 z-30 hero-bean-anim-1 opacity-90 blur-[1.4px] drop-shadow-[0_14px_20px_rgba(20,16,12,0.20)]',
                        'img_class' => 'w-full h-auto object-contain transform -rotate-20',
                        'depth' => 30,
                    ],
                    [
                        'src' => 'images/hero/garnish-scallion.webp',
                        'wrapper_class' => 'absolute left-4 sm:left-8 -bottom-5 sm:-bottom-7 w-5 sm:w-6 lg:w-7 z-25 hero-bean-anim-3 drop-shadow-[0_8px_14px_rgba(20,16,12,0.18)]',
                        'img_class' => 'w-full h-auto object-contain transform -rotate-18',
                        'depth' => 17,
                    ],
                ],
            ],
            [
                'id' => 'sweet-moment',
                'type' => 'product',
                'label' => '04 / ARTISANAL PASTRY',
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
                'label' => '05 / ARTISANAL PASTRY',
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
