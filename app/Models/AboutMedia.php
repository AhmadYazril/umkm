<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AboutMedia extends Model
{
    use HasFactory;

    public const MAX_UPLOAD_SIZE_BYTES = 2097152; // 2 MB (2 * 1024 * 1024)

    public const MAX_UPLOAD_SIZE_KB = 2048;

    public const MAX_UPLOAD_SIZE_LABEL = '2 MB';

    public const CACHE_KEY = 'about_media_slots';

    protected $table = 'about_media';

    protected $fillable = [
        'slot',
        'type',
        'file_path',
        'alt_text',
        'label',
        'is_custom',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'slot' => 'integer',
        'is_custom' => 'boolean',
    ];

    /**
     * @var array<string>
     */
    protected $appends = [
        'media_url',
        'default_url',
        'poster_url',
        'is_video',
    ];

    /**
     * Specification of the 5 default media slots.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultSlotDefinitions(): array
    {
        return [
            1 => [
                'slot' => 1,
                'type' => 'image',
                'file_path' => 'images/nucomu/nucomu_story_2.png',
                'alt_text' => 'Area Indoor Lounge Nucomu Cafe',
                'label' => 'Area Indoor Lounge',
                'poster' => null,
            ],
            2 => [
                'slot' => 2,
                'type' => 'image',
                'file_path' => 'images/nucomu/latte_grabfood.jpg',
                'alt_text' => 'Kopi Pilihan Nucomu Cafe',
                'label' => 'Kopi Pilihan',
                'poster' => null,
            ],
            3 => [
                'slot' => 3,
                'type' => 'video',
                'file_path' => 'videos/nucomu_3d_map.mp4',
                'alt_text' => 'Room Tour 3D Nucomu Cafe',
                'label' => 'ROOM TOUR 3D',
                'poster' => 'images/nucomu/nucomu_3d_map_poster.jpg',
            ],
            4 => [
                'slot' => 4,
                'type' => 'image',
                'file_path' => 'images/nucomu/nucomu_story_1.png',
                'alt_text' => 'Bar Espresso Nucomu Cafe',
                'label' => 'Bar Espresso',
                'poster' => null,
            ],
            5 => [
                'slot' => 5,
                'type' => 'image',
                'file_path' => 'images/reviews/febry-1.jpg',
                'alt_text' => 'Dessert Artisanal Nucomu Cafe',
                'label' => 'Dessert Artisanal',
                'poster' => null,
            ],
        ];
    }

    /**
     * Clear cached media slots.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Retrieve all 5 slots ordered 1..5, automatically creating missing slots with defaults.
     *
     * @return Collection<int, AboutMedia>
     */
    public static function orderedSlots(bool $useCache = true): Collection
    {
        $buildDefaults = static function (): Collection {
            $defaults = static::defaultSlotDefinitions();
            $slots = collect();

            for ($slot = 1; $slot <= 5; $slot++) {
                $def = $defaults[$slot];
                $slots->push(new static([
                    'slot' => $slot,
                    'type' => $def['type'],
                    'file_path' => $def['file_path'],
                    'alt_text' => $def['alt_text'],
                    'label' => $def['label'],
                    'is_custom' => false,
                ]));
            }

            return $slots;
        };

        try {
            if (! Schema::hasTable((new static)->getTable())) {
                return $buildDefaults();
            }
        } catch (\Throwable $e) {
            return $buildDefaults();
        }

        $fetcher = function (): Collection {
            $existing = static::orderBy('slot')->get()->keyBy('slot');
            $defaults = static::defaultSlotDefinitions();
            $slots = collect();

            for ($slot = 1; $slot <= 5; $slot++) {
                if ($existing->has($slot)) {
                    $item = $existing->get($slot);
                } else {
                    $def = $defaults[$slot];
                    $item = static::create([
                        'slot' => $slot,
                        'type' => $def['type'],
                        'file_path' => $def['file_path'],
                        'alt_text' => $def['alt_text'],
                        'label' => $def['label'],
                        'is_custom' => false,
                    ]);
                }
                $slots->push($item);
            }

            return $slots;
        };

        if ($useCache) {
            $cachedRows = Cache::get(self::CACHE_KEY);

            if (is_array($cachedRows) && count($cachedRows) === 5 && is_array($cachedRows[0] ?? null)) {
                return static::hydrate($cachedRows);
            }

            // Self-heal stale or non-array cache entries (e.g. __PHP_Incomplete_Class when serializable_classes=false)
            Cache::forget(self::CACHE_KEY);

            $slots = $fetcher();
            $rowsToCache = $slots->map(fn (self $item): array => $item->getAttributes())->values()->all();
            Cache::put(self::CACHE_KEY, $rowsToCache, 3600);

            return $slots;
        }

        return $fetcher();
    }

    /**
     * Get default definition for this model's slot.
     *
     * @return array<string, mixed>|null
     */
    public function getDefaultDefinition(): ?array
    {
        $defs = static::defaultSlotDefinitions();

        return $defs[$this->slot] ?? null;
    }

    /**
     * Attribute to check if media is a video.
     */
    public function getIsVideoAttribute(): bool
    {
        return $this->type === 'video';
    }

    /**
     * Resolve public absolute URL for this media item with cache busting.
     */
    public function getMediaUrlAttribute(): string
    {
        $path = (string) $this->file_path;

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if ($this->is_custom && ! empty($path)) {
            $uploadPath = public_path('uploads/about/'.$path);
            if (file_exists($uploadPath)) {
                return asset('uploads/about/'.$path).'?v='.filemtime($uploadPath);
            }
        }

        if (! empty($path) && file_exists(public_path($path))) {
            return asset($path).'?v='.filemtime(public_path($path));
        }

        if (! empty($path) && file_exists(public_path('uploads/about/'.$path))) {
            $uploadPath = public_path('uploads/about/'.$path);

            return asset('uploads/about/'.$path).'?v='.filemtime($uploadPath);
        }

        // Fallback to default
        $def = $this->getDefaultDefinition();
        if ($def && ! empty($def['file_path'])) {
            $defPath = $def['file_path'];
            if (file_exists(public_path($defPath))) {
                return asset($defPath).'?v='.filemtime(public_path($defPath));
            }

            return asset($defPath);
        }

        return $this->type === 'video'
            ? asset('videos/nucomu_3d_map.mp4')
            : asset('images/nucomu/nucomu_story_1.png');
    }

    /**
     * Alias for media_url.
     */
    public function getUrlAttribute(): string
    {
        return $this->getMediaUrlAttribute();
    }

    /**
     * Get the default URL for this slot.
     */
    public function getDefaultUrlAttribute(): string
    {
        $def = $this->getDefaultDefinition();
        if ($def && ! empty($def['file_path'])) {
            return asset($def['file_path']);
        }

        return $this->type === 'video'
            ? asset('videos/nucomu_3d_map.mp4')
            : asset('images/nucomu/nucomu_story_1.png');
    }

    /**
     * Get poster image URL for videos.
     */
    public function getPosterUrlAttribute(): string
    {
        $def = $this->getDefaultDefinition();
        $posterRel = $def['poster'] ?? 'images/nucomu/nucomu_3d_map_poster.jpg';

        if (file_exists(public_path($posterRel))) {
            return asset($posterRel);
        }

        if (file_exists(public_path('images/nucomu/nucomu_story_1.png'))) {
            return asset('images/nucomu/nucomu_story_1.png');
        }

        return asset('images/nucomu/nucomu_logo_brand.png');
    }

    /**
     * Reset this slot to its initial default state and remove old uploaded file.
     */
    public function resetToDefault(): bool
    {
        $def = $this->getDefaultDefinition();
        if (! $def) {
            return false;
        }

        $this->deleteUploadedFile();

        $this->type = $def['type'];
        $this->file_path = $def['file_path'];
        $this->alt_text = $def['alt_text'];
        $this->label = $def['label'];
        $this->is_custom = false;

        $saved = $this->save();
        if ($saved) {
            self::clearCache();
        }

        return $saved;
    }

    /**
     * Remove physical file if located in uploads/about/.
     */
    public function deleteUploadedFile(): void
    {
        if ($this->is_custom && ! empty($this->file_path)) {
            $filePath = public_path('uploads/about/'.$this->file_path);
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
        }
    }
}
