<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class ReservationEventCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'title',
        'subtitle',
        'description',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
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

    public function packages(): HasMany
    {
        return $this->hasMany(ReservationEventPackage::class, 'category_id');
    }

    /**
     * Filter a collection of packages to those belonging to this category (or global packages with category_id = null).
     *
     * @param  Collection<int, ReservationEventPackage>  $packages
     * @return Collection<int, ReservationEventPackage>
     */
    public function filterApplicablePackages(Collection $packages): Collection
    {
        return $packages->filter(
            fn (ReservationEventPackage $pkg): bool => $pkg->category_id === null || (int) $pkg->category_id === (int) $this->id
        )->values();
    }
}
