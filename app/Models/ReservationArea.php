<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReservationArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'max_guests',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'max_guests' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope to fetch active areas in ascending display order.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Reservations linked to this area.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'reservation_area_id');
    }

    /**
     * Check whether this area is currently referenced by any non-cancelled reservation record.
     */
    public function isUsedInReservations(): bool
    {
        if ($this->reservations()->where('status', '!=', 'cancelled')->exists()) {
            return true;
        }

        if (Reservation::where('status', '!=', 'cancelled')->where('area_name', $this->name)->exists()) {
            return true;
        }

        return Reservation::where('status', '!=', 'cancelled')
            ->where('notes', 'like', "%Area: {$this->name}%")
            ->exists();
    }

    /**
     * Friendly human capacity summary label.
     */
    public function getCapacityLabelAttribute(): string
    {
        if ($this->max_guests !== null && $this->max_guests > 0) {
            return "Maksimal {$this->max_guests} orang per reservasi";
        }

        return 'Tanpa batas';
    }

    /**
     * Build dynamic capacity exceeded message referencing actual alternative active areas that fit.
     */
    public static function buildCapacityExceededMessage(self $selectedArea, int $requestedGuests): string
    {
        $max = (int) $selectedArea->max_guests;
        $areaTitle = str_starts_with(strtolower($selectedArea->name), 'area ')
            ? $selectedArea->name
            : "Area {$selectedArea->name}";

        $alternatives = static::active()
            ->where('id', '!=', $selectedArea->id)
            ->where(function (Builder $q) use ($requestedGuests): void {
                $q->whereNull('max_guests')
                    ->orWhere('max_guests', '>=', $requestedGuests);
            })
            ->pluck('name')
            ->all();

        if (! empty($alternatives)) {
            $altText = implode(' atau ', $alternatives);

            return "{$areaTitle} maksimal {$max} orang. Kurangi jumlah tamu atau pilih {$altText}.";
        }

        return "{$areaTitle} maksimal {$max} orang. Silakan kurangi jumlah tamu.";
    }
}
