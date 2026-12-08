<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class ReservationEventPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'code',
        'name',
        'price',
        'price_label',
        'badge',
        'description',
        'highlights',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'price' => 'integer',
        'highlights' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ReservationEventCategory::class, 'category_id');
    }

    /**
     * Compact price string (e.g. "35K" or "Rp 35.000").
     */
    public function getDisplayPriceAttribute(): string
    {
        if (filled($this->price_label)) {
            return trim((string) $this->price_label);
        }

        return static::formatShortPrice((int) $this->price);
    }

    /**
     * Full Rupiah display price (e.g. "Rp 35.000").
     */
    public function getFormattedPriceAttribute(): string
    {
        if ((int) $this->price <= 0) {
            return filled($this->price_label) ? (string) $this->price_label : 'Gratis';
        }

        return 'Rp '.number_format((int) $this->price, 0, ',', '.');
    }

    /**
     * Compute compact short price label from Rupiah integer.
     */
    public static function formatShortPrice(int $price): string
    {
        if ($price <= 0) {
            return 'Gratis';
        }

        if ($price >= 1000 && $price % 1000 === 0) {
            return ($price / 1000).'K';
        }

        return 'Rp '.number_format($price, 0, ',', '.');
    }

    /**
     * Normalized highlight tags list.
     *
     * @return array<int, string>
     */
    public function getHighlightListAttribute(): array
    {
        if (is_array($this->highlights) && count($this->highlights) > 0) {
            return array_values(array_filter(array_map('trim', $this->highlights)));
        }

        return [];
    }

    /**
     * Load active categories and their applicable active packages for public views.
     *
     * @return array{categories: Collection<int, ReservationEventCategory>, packages: Collection<int, self>}
     */
    public static function loadPublicBundle(): array
    {
        if (! Schema::hasTable('reservation_event_categories') || ! Schema::hasTable('reservation_event_packages')) {
            return [
                'categories' => collect(),
                'packages' => collect(),
            ];
        }

        /** @var Collection<int, ReservationEventCategory> $categories */
        $categories = ReservationEventCategory::active()->get();
        /** @var Collection<int, self> $packages */
        $packages = static::active()->with('category')->get();

        $categories->each(function (ReservationEventCategory $category) use ($packages): void {
            $category->setRelation('applicablePackages', $category->filterApplicablePackages($packages));
        });

        // Only surface categories that actually have at least one active package
        $visibleCategories = $categories->filter(
            fn (ReservationEventCategory $cat): bool => $cat->getRelation('applicablePackages')->isNotEmpty()
        )->values();

        return [
            'categories' => $visibleCategories,
            'packages' => $packages,
        ];
    }
}
