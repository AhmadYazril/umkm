<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * @method static Builder forChannels(array<int, string> $allowedChannels)
 * @method static Builder forChannel(string $channel)
 */
class Order extends Model
{
    use HasFactory;

    public const CHANNEL_DIRECT = 'direct';

    public const CHANNEL_ZENDO = 'zendo';

    public const CHANNEL_GRAB = 'grab';

    public const BARCODE_QR = 'qr';

    public const BARCODE_LINEAR = 'barcode';

    public const SERVICE_DINE_IN = 'dine_in';

    public const SERVICE_TAKEAWAY = 'takeaway';

    protected $fillable = [
        'code',
        'customer_name',
        'customer_phone',
        'order_type',
        'order_channel',
        'service_type',
        'barcode_type',
        'table_id',
        'notes',
        'delivery_address',
        'delivery_fee',
        'form_data',
        'subtotal',
        'total',
        'payment_method',
        'payment_status',
        'cash_received',
        'change_amount',
        'status',
        'pickup_at',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'delivery_fee' => 'integer',
        'total' => 'integer',
        'cash_received' => 'integer',
        'change_amount' => 'integer',
        'form_data' => 'array',
        'pickup_at' => 'datetime',
    ];

    /**
     * Ensure channel and barcode columns exist on older local databases that have not yet run migrations.
     */
    public static function ensureChannelColumnsExist(): bool
    {
        try {
            if (! Schema::hasTable('orders')) {
                return false;
            }

            $hasChannel = Schema::hasColumn('orders', 'order_channel');
            $hasBarcode = Schema::hasColumn('orders', 'barcode_type');
            $hasServiceType = Schema::hasColumn('orders', 'service_type');

            if (! $hasChannel || ! $hasBarcode || ! $hasServiceType) {
                Schema::table('orders', function (Blueprint $table) use ($hasChannel, $hasBarcode, $hasServiceType): void {
                    if (! $hasChannel) {
                        $table->string('order_channel', 30)->default(self::CHANNEL_DIRECT)->index()->after('order_type');
                    }
                    if (! $hasBarcode) {
                        $table->string('barcode_type', 20)->nullable()->after('order_channel');
                    }
                    if (! $hasServiceType) {
                        $table->string('service_type', 20)->nullable()->default(self::SERVICE_DINE_IN)->after('order_channel');
                    }
                });
            }

            if (Schema::hasColumn('orders', 'order_channel')) {
                DB::table('orders')
                    ->where(function ($q): void {
                        $q->whereNull('order_channel')
                            ->orWhere('order_channel', self::CHANNEL_DIRECT);
                    })
                    ->where(function ($q): void {
                        $q->where('notes', 'like', '%[KURIR ZENDO]%')
                            ->orWhereNotNull('delivery_address')
                            ->orWhere('form_data', 'like', '%"channel":"zendo"%');
                    })
                    ->update(['order_channel' => self::CHANNEL_ZENDO]);

                DB::table('orders')
                    ->where(function ($q): void {
                        $q->whereNull('order_channel')
                            ->orWhere('order_channel', self::CHANNEL_DIRECT);
                    })
                    ->where(function ($q): void {
                        $q->where('notes', 'like', '%[GRAB%')
                            ->orWhere('form_data', 'like', '%"channel":"grab"%');
                    })
                    ->update(['order_channel' => self::CHANNEL_GRAB]);
            }

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function zendoDelivery(): HasOne
    {
        return $this->hasOne(ZendoDelivery::class);
    }

    /**
     * Scope query to a specific transaction channel: 'direct', 'zendo', or 'grab'.
     */
    #[Scope]
    protected function forChannel(Builder $query, string $channel): Builder
    {
        $hasChannelCol = Schema::hasColumn($this->getTable(), 'order_channel');

        if ($channel === self::CHANNEL_GRAB) {
            return $query->where(function (Builder $q) use ($hasChannelCol): void {
                if ($hasChannelCol) {
                    $q->where('order_channel', self::CHANNEL_GRAB)
                        ->orWhere('notes', 'like', '%[GRAB%')
                        ->orWhere('form_data', 'like', '%"channel":"grab"%');
                } else {
                    $q->where('notes', 'like', '%[GRAB%')
                        ->orWhere('form_data', 'like', '%"channel":"grab"%');
                }
            });
        }

        if ($channel === self::CHANNEL_ZENDO) {
            return $query->where(function (Builder $q) use ($hasChannelCol): void {
                if ($hasChannelCol) {
                    $q->where('order_channel', self::CHANNEL_ZENDO)
                        ->orWhere('notes', 'like', '%[KURIR ZENDO]%')
                        ->orWhereNotNull('delivery_address')
                        ->orWhere('form_data', 'like', '%"channel":"zendo"%');
                } else {
                    $q->where('notes', 'like', '%[KURIR ZENDO]%')
                        ->orWhereNotNull('delivery_address')
                        ->orWhere('form_data', 'like', '%"channel":"zendo"%');
                }
            })->where(function (Builder $q) use ($hasChannelCol): void {
                if ($hasChannelCol) {
                    $q->whereNull('order_channel')
                        ->orWhere('order_channel', '!=', self::CHANNEL_GRAB);
                } else {
                    $q->whereNull('notes')
                        ->orWhere('notes', 'not like', '%[GRAB%');
                }
            });
        }

        // Default: direct (Di Tempat / Barcode)
        return $query->where(function (Builder $q) use ($hasChannelCol): void {
            if ($hasChannelCol) {
                $q->whereNull('order_channel')
                    ->orWhere('order_channel', self::CHANNEL_DIRECT);
            } else {
                $q->whereNotNull('id');
            }
        })->where(function (Builder $q) use ($hasChannelCol): void {
            if ($hasChannelCol) {
                $q->whereNull('order_channel')
                    ->orWhereNotIn('order_channel', [self::CHANNEL_ZENDO, self::CHANNEL_GRAB]);
            }
        })->whereNull('delivery_address')
            ->where(function (Builder $n): void {
                $n->whereNull('notes')
                    ->orWhere(function (Builder $n2): void {
                        $n2->where('notes', 'not like', '%[KURIR ZENDO]%')
                            ->where('notes', 'not like', '%[GRAB%');
                    });
            })
            ->where(function (Builder $f): void {
                $f->whereNull('form_data')
                    ->orWhere(function (Builder $f2): void {
                        $f2->where('form_data', 'not like', '%"channel":"zendo"%')
                            ->where('form_data', 'not like', '%"channel":"grab"%');
                    });
            });
    }

    /**
     * Scope query to only allowed transaction channels (e.g. direct, zendo, grab).
     * If $allowedChannels is empty, no orders will match.
     *
     * @param  array<int, string>  $allowedChannels
     */
    #[Scope]
    protected function forChannels(Builder $query, array $allowedChannels): Builder
    {
        $valid = array_values(array_unique(array_intersect($allowedChannels, [self::CHANNEL_DIRECT, self::CHANNEL_ZENDO, self::CHANNEL_GRAB])));
        if (empty($valid)) {
            return $query->whereRaw('1 = 0');
        }
        if (count($valid) === 3) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($valid): void {
            foreach ($valid as $index => $ch) {
                $method = $index === 0 ? 'where' : 'orWhere';
                $q->{$method}(function (Builder $sub) use ($ch): void {
                    $sub->forChannel($ch);
                });
            }
        });
    }

    /**
     * Resolve the list of transaction channels that are currently active (ON) in settings.
     *
     * @return array<int, string>
     */
    public static function getActiveChannels(): array
    {
        try {
            $dbSettings = Setting::pluck('value', 'key');
            $dineIn = in_array((string) ($dbSettings['order_mode_dine_in'] ?? '1'), ['1', 'true', 'yes'], true);

            $hasTrackingSetting = isset($dbSettings['order_mode_zendo_tracking']);
            $hasChatSetting = isset($dbSettings['order_mode_zendo_chat']);
            if ($hasTrackingSetting || $hasChatSetting) {
                $zendo = in_array((string) ($dbSettings['order_mode_zendo_tracking'] ?? '0'), ['1', 'true', 'yes'], true)
                    || in_array((string) ($dbSettings['order_mode_zendo_chat'] ?? '0'), ['1', 'true', 'yes'], true);
            } else {
                $zendo = in_array((string) ($dbSettings['order_mode_zendo'] ?? '1'), ['1', 'true', 'yes'], true);
            }

            $grab = in_array((string) ($dbSettings['order_mode_grabfood'] ?? '1'), ['1', 'true', 'yes'], true);

            $active = [];
            if ($dineIn) {
                $active[] = self::CHANNEL_DIRECT;
            }
            if ($zendo) {
                $active[] = self::CHANNEL_ZENDO;
            }
            if ($grab) {
                $active[] = self::CHANNEL_GRAB;
            }

            return $active;
        } catch (\Throwable $e) {
            return [self::CHANNEL_DIRECT, self::CHANNEL_ZENDO, self::CHANNEL_GRAB];
        }
    }

    /**
     * Resolve normalized transaction channel: 'direct', 'zendo', or 'grab'.
     */
    public function getChannelAttribute(): string
    {
        $rawChannel = strtolower(trim((string) ($this->attributes['order_channel'] ?? '')));
        if (in_array($rawChannel, [self::CHANNEL_GRAB, self::CHANNEL_ZENDO], true)) {
            return $rawChannel;
        }

        $formChannel = strtolower(trim((string) data_get($this->form_data, 'channel', '')));
        if (in_array($formChannel, [self::CHANNEL_GRAB, self::CHANNEL_ZENDO], true)) {
            return $formChannel;
        }

        $notes = (string) ($this->notes ?? '');
        if (str_contains(strtoupper($notes), '[GRAB')) {
            return self::CHANNEL_GRAB;
        }

        if (str_starts_with($notes, '[KURIR ZENDO]') || str_contains($notes, '[KURIR ZENDO]') || ! empty($this->delivery_address)) {
            return self::CHANNEL_ZENDO;
        }

        return self::CHANNEL_DIRECT;
    }

    public function getChannelLabelAttribute(): string
    {
        return match ($this->channel) {
            self::CHANNEL_ZENDO => 'Zendo',
            self::CHANNEL_GRAB => 'GrabFood',
            default => 'Di Tempat (Barcode)',
        };
    }

    public function getChannelLogoAttribute(): ?string
    {
        return match ($this->channel) {
            self::CHANNEL_ZENDO => asset('images/logos/zendo-courier.png'),
            self::CHANNEL_GRAB => asset('images/logos/grabfood.png'),
            default => null,
        };
    }

    /**
     * Only direct/on-site orders use QR/1D barcodes; Zendo & Grab transactions never use barcodes.
     */
    public function getUsesBarcodeAttribute(): bool
    {
        return $this->channel === self::CHANNEL_DIRECT;
    }

    public function getEffectiveBarcodeTypeAttribute(): ?string
    {
        if (! $this->uses_barcode) {
            return null;
        }

        $rawType = strtolower(trim((string) ($this->attributes['barcode_type'] ?? data_get($this->form_data, 'barcode_type', self::BARCODE_QR))));

        return $rawType === self::BARCODE_LINEAR ? self::BARCODE_LINEAR : self::BARCODE_QR;
    }

    /**
     * Determine granular transaction kind: 'dine_in', 'zendo_tracking', 'zendo_chat', 'zendo_kasir', or 'grab'.
     */
    public function getKindAttribute(): string
    {
        $channel = $this->channel;

        if ($channel === self::CHANNEL_GRAB) {
            return 'grab';
        }

        if ($channel !== self::CHANNEL_ZENDO) {
            return 'dine_in';
        }

        $notes = (string) ($this->notes ?? '');
        $hasTrackingMarkers = str_contains($notes, 'Pin:')
            || str_contains($notes, 'Tahap_Zendo:')
            || ! empty(data_get($this->form_data, 'customer_lat'))
            || ($this->relationLoaded('zendoDelivery') ? ($this->zendoDelivery !== null) : $this->zendoDelivery()->exists());

        if ($hasTrackingMarkers) {
            return 'zendo_tracking';
        }

        if (data_get($this->form_data, 'source') === 'kasir' || str_contains($notes, '[KASIR ZENDO]')) {
            return 'zendo_kasir';
        }

        return 'zendo_chat';
    }

    public function getKindLabelAttribute(): string
    {
        return match ($this->kind) {
            'grab' => 'GrabFood (Kasir)',
            'zendo_tracking' => 'Antar Zendo (Pelacakan)',
            'zendo_kasir' => 'Zendo (Kasir)',
            'zendo_chat' => 'Chat Zendo (WA)',
            default => 'Di Tempat (Barcode)',
        };
    }

    public function isZendo(): bool
    {
        return in_array($this->kind, ['zendo_tracking', 'zendo_chat'], true);
    }

    public function getServiceTypeAttribute(?string $value): ?string
    {
        if ($this->isZendo() || ($this->attributes['order_channel'] ?? null) === self::CHANNEL_ZENDO) {
            return null;
        }

        if ($value === self::SERVICE_TAKEAWAY || ($this->attributes['order_type'] ?? null) === 'take_away') {
            return self::SERVICE_TAKEAWAY;
        }

        return self::SERVICE_DINE_IN;
    }

    public function getServiceTypeLabelAttribute(): string
    {
        if ($this->isZendo()) {
            return 'Kurir Zendo';
        }

        return ($this->service_type === self::SERVICE_TAKEAWAY || ($this->attributes['order_type'] ?? null) === 'take_away')
            ? 'Bawa Pulang'
            : 'Makan di Sini';
    }

    public function canBeEditedAtKasir(): bool
    {
        return ! in_array($this->status, ['completed', 'cancelled'], true)
            && $this->payment_status !== 'paid';
    }

    public function getEffectiveSubtotalAttribute(): int
    {
        if ($this->relationLoaded('items') && $this->items->isNotEmpty()) {
            $itemsSum = (int) $this->items->sum('line_total');
            if ($itemsSum > 0) {
                return $itemsSum;
            }
        }

        return (int) $this->subtotal;
    }

    public function getEffectiveDeliveryFeeAttribute(): int
    {
        if ((int) ($this->delivery_fee ?? 0) > 0) {
            return (int) $this->delivery_fee;
        }

        if ($this->isZendo()) {
            return max(0, (int) $this->total - $this->effective_subtotal);
        }

        return 0;
    }

    public function getEffectiveDeliveryAddressAttribute(): ?string
    {
        $direct = trim((string) ($this->delivery_address ?? ''));
        if ($direct !== '') {
            return $direct;
        }

        if ($this->relationLoaded('zendoDelivery') && $this->zendoDelivery) {
            $zendoAddr = trim((string) ($this->zendoDelivery->delivery_address ?? ''));

            return $zendoAddr !== '' ? $zendoAddr : null;
        }

        return null;
    }

    public function getCafePayableAmountAttribute(): int
    {
        return $this->isZendo() ? $this->effective_subtotal : (int) $this->total;
    }

    public function getTotalItemQtyAttribute(): int
    {
        if ($this->relationLoaded('items')) {
            return (int) $this->items->sum('qty');
        }

        return (int) $this->items()->sum('qty');
    }

    public function getCashReceivedAmountAttribute(): int
    {
        $columnVal = $this->attributes['cash_received'] ?? null;
        if (is_numeric($columnVal) && (int) $columnVal > 0) {
            return (int) $columnVal;
        }

        $stored = data_get($this->form_data, 'cash_received');
        if (is_numeric($stored) && (int) $stored > 0) {
            return (int) $stored;
        }

        if ($this->payment_status === 'paid') {
            return $this->cafe_payable_amount;
        }

        return 0;
    }

    public function getChangeAmountAttribute(): int
    {
        $columnVal = $this->attributes['change_amount'] ?? null;
        if (is_numeric($columnVal) && (int) $columnVal >= 0) {
            return (int) $columnVal;
        }

        $stored = data_get($this->form_data, 'change_amount');
        if (is_numeric($stored) && (int) $stored >= 0) {
            return (int) $stored;
        }

        if ($this->payment_status === 'paid' && strtolower((string) $this->payment_method) === 'cash') {
            return max(0, $this->cash_received_amount - $this->cafe_payable_amount);
        }

        return 0;
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp '.number_format($this->total, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'processing' => 'Diproses',
            'ready' => 'Siap Saji',
            'completed' => 'Selesai',
            'cancelled' => 'Batal',
            default => ucfirst($this->status),
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match (strtolower((string) $this->payment_method)) {
            'qris' => 'QRIS',
            'transfer' => 'Transfer',
            default => 'Tunai',
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'Lunas',
            default => 'Belum Bayar',
        };
    }
}
