<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'date',
        'time',
        'guests',
        'reservation_area_id',
        'area_name',
        'notes',
        'form_data',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'guests' => 'integer',
        'reservation_area_id' => 'integer',
        'form_data' => 'array',
    ];

    public function area(): BelongsTo
    {
        return $this->belongsTo(ReservationArea::class, 'reservation_area_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst((string) $this->status),
        };
    }

    /**
     * Get two-status display classification: 'baru' | 'sudah_dibalas' | 'dibatalkan'.
     */
    public function getDisplayStatusAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'baru',
            'confirmed', 'completed' => 'sudah_dibalas',
            'cancelled' => 'dibatalkan',
            default => 'baru',
        };
    }

    /**
     * Get friendly Indonesian display status label: 'Baru' | 'Sudah dibalas' | 'Dibatalkan'.
     */
    public function getDisplayStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Baru',
            'confirmed', 'completed' => 'Sudah dibalas',
            'cancelled' => 'Dibatalkan',
            default => 'Baru',
        };
    }

    /**
     * Normalize customer phone number to international WhatsApp format: 628...
     */
    public function getNormalizedPhoneAttribute(): string
    {
        $clean = preg_replace('/[^0-9]/', '', (string) ($this->phone ?? ''));
        if (str_starts_with($clean, '08')) {
            $clean = '628'.substr($clean, 2);
        } elseif (str_starts_with($clean, '8')) {
            $clean = '628'.substr($clean, 1);
        }

        return $clean;
    }

    /**
     * Check if phone is a valid WhatsApp number (at least 10 digits and starts with 628).
     */
    public function getIsPhoneValidAttribute(): bool
    {
        $clean = $this->normalized_phone;

        return strlen($clean) >= 10 && strlen($clean) <= 16 && str_starts_with($clean, '62');
    }

    /**
     * Format date in Indonesian: e.g. "Sabtu, 25 Okt 2026"
     */
    public function getFormattedDateAttribute(): string
    {
        if (! $this->date) {
            return '-';
        }

        $d = $this->date instanceof Carbon ? $this->date : Carbon::parse($this->date);
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $dayName = $days[$d->dayOfWeek] ?? '';
        $monthName = $months[$d->month] ?? $d->format('M');

        return "{$dayName}, {$d->format('d')} {$monthName} {$d->format('Y')}";
    }

    /**
     * Format arrival time: e.g. "16.00 WIB"
     */
    public function getFormattedTimeAttribute(): string
    {
        if (! $this->time) {
            return '-';
        }

        $timeStr = substr((string) $this->time, 0, 5);

        return str_replace(':', '.', $timeStr).' WIB';
    }

    /**
     * Combined schedule text: e.g. "Sabtu, 25 Okt 2026 · 16.00 WIB"
     */
    public function getScheduleTextAttribute(): string
    {
        return $this->formatted_date.' · '.$this->formatted_time;
    }

    /**
     * Time elapsed in friendly Indonesian text without English "ago", e.g. "Masuk 2 jam lalu"
     */
    public function getCreatedTimeHumanAttribute(): string
    {
        if (! $this->created_at) {
            return '';
        }

        $diff = $this->created_at->locale('id')->diffForHumans();
        $clean = str_replace(
            ['yang lalu', '1 hari lalu', '1 hari yang lalu'],
            ['lalu', 'kemarin', 'kemarin'],
            $diff
        );

        return 'Masuk '.trim($clean);
    }

    /**
     * Resolve area name from structured snapshot, form_data, or legacy notes fallback.
     */
    public function getResolvedAreaNameAttribute(): ?string
    {
        if (filled($this->area_name)) {
            return (string) $this->area_name;
        }

        if ($this->relationLoaded('area') && $this->area) {
            return (string) $this->area->name;
        }

        if (is_array($this->form_data)) {
            foreach ($this->form_data as $item) {
                $key = strtolower((string) ($item['key'] ?? ''));
                if (in_array($key, ['area', 'pilihan_area', 'lokasi'], true) && filled($item['value'] ?? null)) {
                    return is_array($item['value']) ? implode(', ', $item['value']) : (string) $item['value'];
                }
            }
        }

        if (filled($this->notes) && preg_match('/Area:\s*([^|]+)/i', (string) $this->notes, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }

    /**
     * Resolve event package name from form_data or legacy notes fallback.
     */
    public function getResolvedPackageNameAttribute(): ?string
    {
        if (is_array($this->form_data)) {
            $category = null;
            $package = null;
            foreach ($this->form_data as $item) {
                $key = strtolower((string) ($item['key'] ?? ''));
                $rawVal = $item['value'] ?? null;
                if (! filled($rawVal)) {
                    continue;
                }
                $strVal = is_array($rawVal) ? implode(', ', $rawVal) : trim((string) $rawVal);
                if ($key === 'servicetype') {
                    $category = $strVal;
                } elseif (in_array($key, ['eventpackage', 'paket'], true)) {
                    $package = $strVal;
                }
            }
            if ($category && $package) {
                return "{$category} - {$package}";
            }
            if ($package || $category) {
                return $package ?: $category;
            }
        }

        if (filled($this->notes) && preg_match('/Layanan:\s*([^|]+)/i', (string) $this->notes, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }

    /**
     * Build customer direct WhatsApp URL with greeting message.
     *
     * @return array{valid: bool, clean_phone: string, url: ?string, message: string}
     */
    public function buildCustomerWhatsAppUrl(?string $template = null): array
    {
        $cleanPhone = $this->normalized_phone;
        $isValid = $this->is_phone_valid;

        if (! $isValid) {
            return [
                'valid' => false,
                'clean_phone' => $cleanPhone,
                'url' => null,
                'message' => '',
            ];
        }

        $defaultTpl = 'Halo Kak {nama}, kami dari Nucomu Cafe. Terima kasih sudah reservasi untuk {tanggal} pukul {jam} untuk {jumlah} orang. Kami ingin mengonfirmasi reservasinya ya.';
        $tpl = $template ?: (Setting::get('reservation_whatsapp_template') ?: $defaultTpl);

        $nama = $this->name ?: 'Pelanggan';
        $hariTanggal = $this->formatted_date;
        $jam = $this->formatted_time;
        $jumlah = (int) ($this->guests ?: 1);
        $areaText = (string) ($this->resolved_area_name ?? '');
        $paketText = (string) ($this->resolved_package_name ?? '');

        $message = $tpl;

        if ($areaText !== '') {
            $message = str_replace('{area}', $areaText, $message);
        } else {
            // Strip awkward phrases around empty {area}
            $message = preg_replace('/\b(?:di\s+)?area\s*:\s*\{area\}/iu', '', $message);
            $message = preg_replace('/\b(?:di\s+)?area\s+\{area\}/iu', '', $message);
            $message = str_replace('{area}', '', $message);
        }

        if ($paketText !== '') {
            $message = str_replace('{paket}', $paketText, $message);
        } else {
            // Strip awkward phrases around empty {paket}
            $message = preg_replace('/\b(?:dengan\s+)?paket(?:\s+acara)?\s*:\s*\{paket\}/iu', '', $message);
            $message = preg_replace('/\b(?:dengan\s+)?paket(?:\s+acara)?\s+\{paket\}/iu', '', $message);
            $message = str_replace('{paket}', '', $message);
        }

        $message = str_replace(
            ['{nama}', '{hari, tanggal}', '{tanggal}', '{jam}', '{jumlah}'],
            [$nama, $hariTanggal, $hariTanggal, $jam, $jumlah],
            $message
        );

        // Clean up empty parentheses, dangling commas, and redundant spaces/lines
        $message = preg_replace('/\(\s*[,;\s]*\)/u', '', $message);
        $message = preg_replace('/\(\s*,\s*/u', '(', $message);
        $message = preg_replace('/\s*,\s*\)/u', ')', $message);
        $message = preg_replace('/,\s*,+/u', ',', $message);
        $message = preg_replace('/\s+([,.!?])/u', '$1', $message);
        $message = preg_replace("/[ \t]{2,}/u", ' ', $message);
        $message = preg_replace("/\n{3,}/u", "\n\n", $message);
        $message = trim((string) $message);

        $url = 'https://wa.me/'.$cleanPhone.'?text='.rawurlencode($message);

        return [
            'valid' => true,
            'clean_phone' => $cleanPhone,
            'url' => $url,
            'message' => $message,
        ];
    }

    /**
     * Delete any uploaded files attached to this reservation.
     */
    public function deleteUploadedFiles(): void
    {
        if (is_array($this->form_data)) {
            foreach ($this->form_data as $field) {
                if (is_array($field) && ($field['type'] ?? '') === 'photo') {
                    $rawPath = (string) ($field['path'] ?? $field['value'] ?? '');
                    if ($rawPath !== '') {
                        if (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
                            $parsed = parse_url($rawPath, PHP_URL_PATH);
                            $rawPath = ltrim((string) $parsed, '/');
                        }
                        $fullPath = public_path($rawPath);
                        if (file_exists($fullPath) && is_file($fullPath)) {
                            @unlink($fullPath);
                        }
                    }
                }
            }
        }
    }
}
