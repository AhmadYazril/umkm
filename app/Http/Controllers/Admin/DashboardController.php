<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\KasirController;
use App\Models\Menu;
use App\Models\OperatingHour;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * WIB timezone identifier used throughout all dashboard queries.
     */
    private const TZ = 'Asia/Jakarta';

    public function index(Request $request)
    {
        Order::ensureChannelColumnsExist();

        // ── Resolve period filter ──────────────────────────────────
        $period = $request->query('period', 'today');
        if (! in_array($period, ['today', '7d', '30d', 'custom'], true)) {
            $period = 'today';
        }

        $nowWib = Carbon::now(self::TZ);

        [$dateFrom, $dateTo] = $this->resolvePeriodRange($period, $nowWib, $request);
        [$prevFrom, $prevTo] = $this->resolvePreviousPeriodRange($period, $dateFrom, $dateTo);

        $periodLabel = $this->buildPeriodLabel($period, $dateFrom, $dateTo, $nowWib);
        $periodSmallLabel = $this->buildPeriodSmallLabel($period);
        $compareLabel = $this->buildCompareLabel($period);

        // ── 1. Summary cards (aggregated, paid & non-cancelled only) ──
        $current = $this->getAggregatedStats($dateFrom, $dateTo);
        $previous = $this->getAggregatedStats($prevFrom, $prevTo);

        $avgPerTransaction = $current['count'] > 0
            ? (int) round($current['revenue'] / $current['count'])
            : 0;
        $prevAvg = $previous['count'] > 0
            ? (int) round($previous['revenue'] / $previous['count'])
            : 0;

        $summarySentence = $this->buildSummarySentence($period, $current['revenue'], $current['count']);

        // Active orders (pesanan belum selesai) & old pending (> 1 day)
        $activeOrders = (int) Order::whereIn('status', ['pending', 'processing'])
            ->where('status', '!=', 'cancelled')
            ->count();

        $oldPendingThreshold = $nowWib->copy()->subDay()->utc();
        $oldPendingCount = (int) Order::whereIn('status', ['pending', 'processing'])
            ->where('status', '!=', 'cancelled')
            ->where('created_at', '<', $oldPendingThreshold)
            ->count();

        $summaryCards = [
            'revenue' => $current['revenue'],
            'revenue_change' => $this->calcComparison($current['revenue'], $previous['revenue'], $compareLabel, 'rp'),
            'count' => $current['count'],
            'count_change' => $this->calcComparison($current['count'], $previous['count'], $compareLabel, 'order'),
            'avg' => $avgPerTransaction,
            'avg_change' => $this->calcComparison($avgPerTransaction, $prevAvg, $compareLabel, 'avg'),
            'active_orders' => $activeOrders,
            'old_pending_count' => $oldPendingCount,
            'has_old_pending' => ($oldPendingCount > 0),
        ];

        // ── 2. Sales chart data (new responsive design) ──
        $chartData = $this->buildSalesChart($period, $dateFrom, $dateTo, $nowWib);

        // ── 3. Channel breakdown (Makan di Cafe Di Tempat, Bawa Pulang, Zendo) ──
        $channelBreakdown = $this->getChannelBreakdown($dateFrom, $dateTo);

        // ── 4. Payment method breakdown ──
        $paymentBreakdown = $this->getPaymentBreakdown($dateFrom, $dateTo);

        // ── 5. Top 5 menus ──
        $topMenus = $this->getTopMenus($dateFrom, $dateTo);

        // ── 6. Busy hours ──
        $busyHours = $this->getBusyHours($dateFrom, $dateTo);

        // ── 7. Stock alerts ──
        $stockAlerts = $this->getStockAlerts();

        // ── 8. Channel settings & dashboard lock state ──
        $channelSettings = $this->getChannelSettings();
        $allOrderModesDisabled = (bool) ($channelSettings['all_disabled'] ?? false);
        $isTxCurrentlyActive = $channelSettings['dine_in'] || $channelSettings['zendo'];
        $isDashboardLocked = $this->isPeriodLocked($period, $dateFrom, $dateTo, $nowWib, $isTxCurrentlyActive);

        // ── 9. Greeting ──
        $greeting = $this->buildGreeting($nowWib);
        $adminName = Auth::user()?->name ?? 'Admin';
        $currentDateFormatted = $this->formatIndonesianDate($nowWib, true);

        // ── 10. Backward compatibility variables for existing tests & views ──
        $todayWib = $nowWib->copy()->startOfDay();
        $todayOrders = $current['count'];
        $todayRevenue = $current['revenue'];
        $pendingOrders = (int) Order::where('status', 'pending')->count();
        $pendingReservations = (int) Reservation::where('status', 'pending')->count();
        $totalMenus = Menu::available()->count();
        $recentOrders = Order::latest()->take(10)->get();

        $stats = [
            'revenue_today' => $todayRevenue,
            'orders_today' => $todayOrders,
            'pending_orders' => $pendingOrders,
            'total_menus' => $totalMenus,
        ];

        $hideDashboardChart = in_array((string) Setting::get('hide_dashboard_chart', '0'), ['1', 'true', 'yes'], true)
            || in_array((string) Setting::get('show_dashboard_chart', '1'), ['0', 'false', 'no'], true);
        $showDashboardChart = ! $hideDashboardChart;

        $financialChart = $showDashboardChart
            ? $this->buildFinancialSalesChartData($nowWib)
            : null;

        return view('admin.dashboard', compact(
            'period',
            'periodLabel',
            'periodSmallLabel',
            'summarySentence',
            'dateFrom',
            'dateTo',
            'summaryCards',
            'activeOrders',
            'chartData',
            'channelBreakdown',
            'paymentBreakdown',
            'topMenus',
            'busyHours',
            'stockAlerts',
            'channelSettings',
            'allOrderModesDisabled',
            'isTxCurrentlyActive',
            'isDashboardLocked',
            'greeting',
            'adminName',
            'currentDateFormatted',
            // backward-compatibility:
            'todayOrders',
            'todayRevenue',
            'pendingOrders',
            'pendingReservations',
            'totalMenus',
            'recentOrders',
            'stats',
            'showDashboardChart',
            'hideDashboardChart',
            'financialChart'
        ));
    }

    /**
     * Record a timestamped transition whenever transaction modes are switched ON or OFF.
     */
    public static function recordTransactionModeHistory(bool $isActive, ?Carbon $at = null): void
    {
        try {
            $raw = Setting::get('transaction_mode_history', '[]');
            $history = json_decode((string) $raw, true);
            if (! is_array($history)) {
                $history = [];
            }

            $nowWib = ($at ?? Carbon::now(self::TZ))->copy()->timezone(self::TZ);

            if (! empty($history)) {
                usort($history, function (array $a, array $b): int {
                    return strcmp((string) ($a['at'] ?? ''), (string) ($b['at'] ?? ''));
                });
                $last = end($history);
                if (is_array($last) && (bool) ($last['active'] ?? false) === $isActive) {
                    return;
                }
            }

            $history[] = [
                'active' => $isActive,
                'date' => $nowWib->toDateString(),
                'at' => $nowWib->toIso8601String(),
            ];

            Setting::set('transaction_mode_history', json_encode(array_values($history)));
        } catch (\Throwable) {
            // Skip logging cleanly if settings table is unavailable
        }
    }

    /**
     * Determine whether dashboard cards should be locked for the selected period/date range.
     */
    protected function isPeriodLocked(
        string $period,
        Carbon $dateFrom,
        Carbon $dateTo,
        Carbon $nowWib,
        bool $isTxCurrentlyActive
    ): bool {
        $todayStr = $nowWib->toDateString();
        $fromWib = $dateFrom->copy()->timezone(self::TZ)->startOfDay();
        $toWib = $dateTo->copy()->timezone(self::TZ)->endOfDay();

        // Single view for "Hari Ini" directly reflects whether transaction modes are currently active
        if ($period === 'today' || ($fromWib->toDateString() === $todayStr && $toWib->toDateString() === $todayStr)) {
            return ! $isTxCurrentlyActive;
        }

        $raw = Setting::get('transaction_mode_history', '[]');
        $history = json_decode((string) $raw, true);
        if (! is_array($history)) {
            $history = [];
        }

        // Parse & sort transition events ascending by WIB timestamp
        $events = [];
        foreach ($history as $entry) {
            if (! is_array($entry) || empty($entry['at'])) {
                continue;
            }
            try {
                $events[] = [
                    'active' => (bool) ($entry['active'] ?? false),
                    'at' => Carbon::parse((string) $entry['at'], self::TZ)->timezone(self::TZ),
                ];
            } catch (\Throwable) {
            }
        }
        usort($events, fn (array $a, array $b): int => $a['at']->timestamp <=> $b['at']->timestamp);

        $firstEvent = $events[0] ?? null;
        $rangeEnd = $toWib->copy()->min($nowWib->copy()->endOfDay());
        if ($rangeEnd->lt($fromWib)) {
            return ! $isTxCurrentlyActive;
        }

        $uncoveredPastStart = null;
        $uncoveredPastEnd = null;
        $cursor = $fromWib->copy()->startOfDay();

        while ($cursor->lte($rangeEnd)) {
            $dayStart = $cursor->copy()->startOfDay();
            $dayEnd = $cursor->copy()->endOfDay();

            if ($cursor->toDateString() === $todayStr) {
                if ($isTxCurrentlyActive) {
                    return false;
                }
                $cursor->addDay();

                continue;
            }

            if ($firstEvent !== null && $dayEnd->gte($firstEvent['at'])) {
                // Determine state entering this day from the latest event at or before $dayStart
                $stateAtStart = null;
                $hadActiveDuringDay = false;
                foreach ($events as $ev) {
                    if ($ev['at']->lte($dayStart)) {
                        $stateAtStart = $ev['active'];
                    } elseif ($ev['at']->lte($dayEnd) && $ev['active']) {
                        $hadActiveDuringDay = true;
                    }
                }

                // If dayStart is before firstEvent while dayEnd >= firstEvent:
                // check if firstEvent was turning OFF a previously active day or turning ON
                if ($stateAtStart === null) {
                    if ($hadActiveDuringDay) {
                        return false;
                    }
                    // Feature was disabled starting during this day; check if this day had recorded orders
                    if ($uncoveredPastStart === null) {
                        $uncoveredPastStart = $dayStart->copy();
                    }
                    $uncoveredPastEnd = $dayEnd->copy();
                } elseif ($stateAtStart || $hadActiveDuringDay) {
                    return false;
                }
            } else {
                // Day strictly precedes the earliest logged transition (or no history exists yet)
                if ($isTxCurrentlyActive && ($firstEvent === null || ! $firstEvent['active'])) {
                    return false;
                }
                if ($uncoveredPastStart === null) {
                    $uncoveredPastStart = $dayStart->copy();
                }
                $uncoveredPastEnd = $dayEnd->copy();
            }

            $cursor->addDay();
        }

        // For historical dates prior to any logged OFF toggle, unlock if paid Cafe/Zendo orders existed then
        if ($uncoveredPastStart !== null && $uncoveredPastEnd !== null) {
            $hasHistoricalOrders = Order::query()
                ->where('created_at', '>=', $uncoveredPastStart->copy()->utc())
                ->where('created_at', '<=', $uncoveredPastEnd->copy()->utc())
                ->where('status', '!=', 'cancelled')
                ->where('payment_status', 'paid')
                ->where(function ($q): void {
                    $q->whereIn('order_channel', [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO])
                        ->orWhereNull('order_channel');
                })
                ->exists();

            if ($hasHistoricalOrders) {
                return false;
            }
        }

        return true;
    }

    // ════════════════════════════════════════════════════════════════
    //  PERIOD HELPERS
    // ════════════════════════════════════════════════════════════════

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolvePeriodRange(string $period, Carbon $nowWib, Request $request): array
    {
        return match ($period) {
            '7d' => [
                $nowWib->copy()->subDays(6)->startOfDay(),
                $nowWib->copy()->endOfDay(),
            ],
            '30d' => [
                $nowWib->copy()->subDays(29)->startOfDay(),
                $nowWib->copy()->endOfDay(),
            ],
            'custom' => $this->resolveCustomRange($request, $nowWib),
            default => [ // 'today'
                $nowWib->copy()->startOfDay(),
                $nowWib->copy()->endOfDay(),
            ],
        };
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolveCustomRange(Request $request, Carbon $nowWib): array
    {
        $fromStr = $request->query('from') ?? $request->query('start_date');
        $toStr = $request->query('to') ?? $request->query('end_date');

        try {
            $from = $fromStr ? Carbon::parse($fromStr, self::TZ)->startOfDay() : $nowWib->copy()->subDays(6)->startOfDay();
            $to = $toStr ? Carbon::parse($toStr, self::TZ)->endOfDay() : $nowWib->copy()->endOfDay();
        } catch (\Throwable) {
            $from = $nowWib->copy()->subDays(6)->startOfDay();
            $to = $nowWib->copy()->endOfDay();
        }

        if ($to->lt($from)) {
            $to = $from->copy()->endOfDay();
        }
        if ($from->diffInDays($to) > 365) {
            $from = $to->copy()->subDays(365)->startOfDay();
        }

        return [$from, $to];
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolvePreviousPeriodRange(string $period, Carbon $dateFrom, Carbon $dateTo): array
    {
        $spanDays = (int) $dateFrom->diffInDays($dateTo) + 1;

        return [
            $dateFrom->copy()->subDays($spanDays),
            $dateFrom->copy()->subSecond(),
        ];
    }

    private function formatIndonesianDate(Carbon $date, bool $includeDay = false): string
    {
        $fullDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $dayName = $includeDay ? ($fullDays[$date->dayOfWeek].', ') : '';
        $dayNum = $date->format('j');
        $monthName = $months[(int) $date->format('n')] ?? '';
        $year = $date->format('Y');

        return "{$dayName}{$dayNum} {$monthName} {$year}";
    }

    private function buildPeriodLabel(string $period, Carbon $from, Carbon $to, Carbon $nowWib): string
    {
        return match ($period) {
            'today' => 'Hari ini, '.$this->formatIndonesianDate($nowWib, true),
            '7d' => '7 hari terakhir ('.$from->format('j').' sampai '.$this->formatIndonesianDate($to, false).')',
            '30d' => '30 hari terakhir ('.$this->formatIndonesianDate($from, false).' sampai '.$this->formatIndonesianDate($to, false).')',
            'custom' => 'Rentang tanggal ('.$this->formatIndonesianDate($from, false).' sampai '.$this->formatIndonesianDate($to, false).')',
            default => 'Hari ini, '.$this->formatIndonesianDate($nowWib, true),
        };
    }

    private function buildPeriodSmallLabel(string $period): string
    {
        return match ($period) {
            'today' => 'hari ini',
            '7d' => '7 hari terakhir',
            '30d' => '30 hari terakhir',
            'custom' => 'rentang tanggal',
            default => 'hari ini',
        };
    }

    private function buildCompareLabel(string $period): string
    {
        return match ($period) {
            'today' => 'kemarin',
            '7d' => '7 hari sebelumnya',
            '30d' => '30 hari sebelumnya',
            default => 'periode sebelumnya',
        };
    }

    private function buildSummarySentence(string $period, int $revenue, int $count): string
    {
        if ($count <= 0) {
            return 'Belum ada pesanan pada periode ini.';
        }

        $revFormatted = 'Rp '.number_format($revenue, 0, ',', '.');
        $cntFormatted = number_format($count, 0, ',', '.').' pesanan';

        return match ($period) {
            'today' => "Hari ini uang masuk {$revFormatted} dari {$cntFormatted}.",
            '7d' => "Dalam 7 hari terakhir, uang masuk {$revFormatted} dari {$cntFormatted}.",
            '30d' => "Dalam 30 hari terakhir, uang masuk {$revFormatted} dari {$cntFormatted}.",
            default => "Pada rentang waktu ini, uang masuk {$revFormatted} dari {$cntFormatted}.",
        };
    }

    private function buildGreeting(Carbon $nowWib): string
    {
        $hour = (int) $nowWib->format('H');

        if ($hour < 11) {
            return 'Selamat pagi';
        }
        if ($hour < 15) {
            return 'Selamat siang';
        }
        if ($hour < 18) {
            return 'Selamat sore';
        }

        return 'Selamat malam';
    }

    // ════════════════════════════════════════════════════════════════
    //  AGGREGATION HELPERS (server-side queries, no loading all rows)
    // ════════════════════════════════════════════════════════════════

    /**
     * Returns paid revenue and count for a date range (WIB).
     * "Paid" = (payment_status = 'paid' OR status = 'completed') AND status != 'cancelled'.
     *
     * @return array{revenue: int, count: int}
     */
    private function getAggregatedStats(Carbon $from, Carbon $to): array
    {
        $fromUtc = $from->copy()->utc();
        $toUtc = $to->copy()->utc();

        $result = Order::query()
            ->where('created_at', '>=', $fromUtc)
            ->where('created_at', '<=', $toUtc)
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', 'paid')
            ->where(function ($q): void {
                $q->whereIn('order_channel', [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO])
                    ->orWhereNull('order_channel');
            })
            ->selectRaw('COALESCE(SUM(total), 0) as revenue, COUNT(*) as cnt')
            ->first();

        return [
            'revenue' => (int) ($result->revenue ?? 0),
            'count' => (int) ($result->cnt ?? 0),
        ];
    }

    /**
     * Calculate comparison, returning whether comparison exists and human-friendly Indonesian text.
     *
     * @return array{has_comparison: bool, label: string, direction: string, diff_pct: ?float, diff_value: int|float}
     */
    private function calcComparison(int|float $current, int|float $previous, string $compareLabel, string $unit = 'rp'): array
    {
        if ($previous <= 0) {
            return [
                'has_comparison' => false,
                'label' => '',
                'direction' => 'none',
                'diff_pct' => null,
                'diff_value' => 0,
            ];
        }

        $diff = $current - $previous;
        $pct = round(($diff / $previous) * 100, 1);

        if ($diff > 0) {
            $text = match ($unit) {
                'order' => 'Lebih banyak '.number_format($diff, 0, ',', '.')." pesanan dibanding {$compareLabel}",
                'avg' => 'Lebih tinggi Rp '.number_format($diff, 0, ',', '.')." dibanding {$compareLabel}",
                default => 'Lebih banyak Rp '.number_format($diff, 0, ',', '.')." dibanding {$compareLabel}",
            };

            return [
                'has_comparison' => true,
                'label' => $text,
                'direction' => 'up',
                'diff_pct' => $pct,
                'diff_value' => $diff,
            ];
        } elseif ($diff < 0) {
            $absDiff = abs($diff);
            $text = match ($unit) {
                'order' => 'Lebih sedikit '.number_format($absDiff, 0, ',', '.')." pesanan dibanding {$compareLabel}",
                'avg' => 'Lebih rendah Rp '.number_format($absDiff, 0, ',', '.')." dibanding {$compareLabel}",
                default => 'Lebih sedikit Rp '.number_format($absDiff, 0, ',', '.')." dibanding {$compareLabel}",
            };

            return [
                'has_comparison' => true,
                'label' => $text,
                'direction' => 'down',
                'diff_pct' => abs($pct),
                'diff_value' => $absDiff,
            ];
        }

        return [
            'has_comparison' => true,
            'label' => "Sama dengan {$compareLabel}",
            'direction' => 'neutral',
            'diff_pct' => 0.0,
            'diff_value' => 0,
        ];
    }

    private function calculateNiceScale(int $maxValue): array
    {
        if ($maxValue <= 0) {
            return [
                'max' => 100000,
                'ticks' => [
                    ['value' => 100000, 'label' => '100 rb'],
                    ['value' => 75000, 'label' => '75 rb'],
                    ['value' => 50000, 'label' => '50 rb'],
                    ['value' => 25000, 'label' => '25 rb'],
                    ['value' => 0, 'label' => 'Rp 0'],
                ],
            ];
        }

        $roughStep = $maxValue / 4;
        $magnitude = pow(10, max(0, floor(log10(max(1, $roughStep)))));
        $fraction = $roughStep / $magnitude;

        if ($fraction <= 1.2) {
            $niceStep = 1.0 * $magnitude;
        } elseif ($fraction <= 2.5) {
            $niceStep = 2.0 * $magnitude;
        } elseif ($fraction <= 3.5) {
            $niceStep = 2.5 * $magnitude;
        } elseif ($fraction <= 7.0) {
            $niceStep = 5.0 * $magnitude;
        } else {
            $niceStep = 10.0 * $magnitude;
        }

        $niceStep = max(10000, (int) $niceStep);
        $niceMax = (int) ceil($maxValue / $niceStep) * $niceStep;
        if ($niceMax <= $maxValue) {
            $niceMax += $niceStep;
        }

        $ticks = [];
        for ($v = $niceMax; $v >= 0; $v -= $niceStep) {
            $ticks[] = [
                'value' => $v,
                'label' => $this->formatShortRupiah($v),
            ];
        }

        return [
            'max' => $niceMax,
            'ticks' => $ticks,
        ];
    }

    private function formatShortRupiah(int $val): string
    {
        if ($val <= 0) {
            return 'Rp 0';
        }
        if ($val >= 1000000) {
            $jt = $val / 1000000;

            return (floor($jt) == $jt ? (int) $jt : number_format($jt, 1, ',', '')).' jt';
        }
        $rb = $val / 1000;

        return (floor($rb) == $rb ? (int) $rb : number_format($rb, 1, ',', '')).' rb';
    }

    // ════════════════════════════════════════════════════════════════
    //  SALES CHART
    // ════════════════════════════════════════════════════════════════

    private function buildSalesChart(string $period, Carbon $dateFrom, Carbon $dateTo, Carbon $nowWib): array
    {
        $fromUtc = $dateFrom->copy()->utc();
        $toUtc = $dateTo->copy()->utc();

        if ($period === 'today') {
            return $this->buildHourlyChart($fromUtc, $toUtc, $nowWib);
        }

        if ($period === '7d') {
            return $this->build7DaysChart($fromUtc, $toUtc, $dateFrom, $dateTo);
        }

        return $this->buildMultiDaysChart($fromUtc, $toUtc, $dateFrom, $dateTo);
    }

    private function buildHourlyChart(Carbon $fromUtc, Carbon $toUtc, Carbon $nowWib): array
    {
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';

        if ($isSqlite) {
            $hourExpr = "CAST(strftime('%H', created_at, '+7 hours') AS INTEGER)";
        } else {
            $hourExpr = "HOUR(CONVERT_TZ(created_at, '+00:00', '+07:00'))";
        }

        $rows = Order::query()
            ->where('created_at', '>=', $fromUtc)
            ->where('created_at', '<=', $toUtc)
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', 'paid')
            ->where(function ($q): void {
                $q->whereIn('order_channel', [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO])
                    ->orWhereNull('order_channel');
            })
            ->selectRaw("{$hourExpr} as hour_bucket, COALESCE(SUM(total), 0) as revenue, COUNT(*) as cnt")
            ->groupByRaw("{$hourExpr}")
            ->get()
            ->keyBy('hour_bucket');

        // Jam operasional kafe dari Pengaturan Kafe (OperatingHour) bila ada
        $opStart = 8;
        $opEnd = 22;
        try {
            $opHour = OperatingHour::where('day_of_week', $nowWib->dayOfWeek)->first();
            if ($opHour && ! $opHour->is_closed && $opHour->open_time && $opHour->close_time) {
                $opStart = (int) substr($opHour->open_time, 0, 2);
                $opEnd = (int) substr($opHour->close_time, 0, 2);
            }
        } catch (\Throwable) {
            // fallback to 8-22
        }

        // Cari jam transaksi pertama dan terakhir
        $saleHours = [];
        $totalOrdersToday = 0;
        foreach ($rows as $h => $r) {
            if ((int) $r->revenue > 0) {
                $saleHours[] = (int) $h;
                $totalOrdersToday += (int) $r->cnt;
            }
        }

        if (! empty($saleHours)) {
            $minSale = min($saleHours);
            $maxSale = max($saleHours);
            // 1 jam sebelum jam pertama dan 1 jam setelah jam terakhir
            $startHour = max($opStart, $minSale - 1);
            $endHour = min($opEnd, $maxSale + 1);

            // Minimal 6 jam ditampilkan
            while (($endHour - $startHour + 1) < 6) {
                if ($startHour > $opStart) {
                    $startHour--;
                } elseif ($endHour < $opEnd) {
                    $endHour++;
                } else {
                    break;
                }
            }
        } else {
            // Jika belum ada penjualan, tampilkan rentang awal operasional (minimal 6 jam)
            $currH = (int) $nowWib->format('H');
            $startHour = max($opStart, min($currH - 2, $opEnd - 5));
            $endHour = min($opEnd, $startHour + 5);
        }

        $peakValue = 0;
        $peakCount = 0;
        $peakHourLabel = '-';
        $activeDaysCount = 0;

        $totalBarsCount = ($endHour - $startHour + 1);
        $sparseLabel = ($totalBarsCount > 8);

        $rawBars = [];
        $idx = 0;
        for ($h = $startHour; $h <= $endHour; $h++) {
            $label = sprintf('%02d.00', $h);
            $val = (int) ($rows[$h]->revenue ?? 0);
            $cnt = (int) ($rows[$h]->cnt ?? 0);

            if ($val > 0) {
                $activeDaysCount++;
            }
            if ($val > $peakValue) {
                $peakValue = $val;
                $peakCount = $cnt;
                $peakHourLabel = $label;
            }

            // Label setiap jam jika <= 8 batang, selain itu setiap 2 jam
            $hasLabel = $sparseLabel ? ($idx % 2 === 0) : true;

            $rawBars[] = [
                'hour' => $h,
                'label' => $label,
                'has_label' => $hasLabel,
                'full_label' => "Pukul {$label} WIB",
                'value' => $val,
                'count' => $cnt,
                'value_short' => $this->formatShortRupiah($val),
            ];
            $idx++;
        }

        $scale = $this->calculateNiceScale($peakValue);

        $bars = [];
        foreach ($rawBars as $b) {
            $isPeak = ($peakValue > 0 && $b['value'] === $peakValue);
            $heightPct = $b['value'] > 0
                ? max(6, round(($b['value'] / $scale['max']) * 100, 1))
                : 0;

            $bars[] = array_merge($b, [
                'height_pct' => $heightPct,
                'is_peak' => $isPeak,
            ]);
        }

        $singleNotice = null;
        if ($totalOrdersToday >= 1 && $totalOrdersToday <= 2) {
            $singleNotice = "Baru ada {$totalOrdersToday} pesanan hari ini.";
        }

        $summaryCaption = $peakValue > 0
            ? "Pukul {$peakHourLabel}"
            : 'Belum ada pesanan pada periode ini.';

        return [
            'chart_type' => 'hourly',
            'title' => 'Uang masuk per jam',
            'subtitle' => 'Pergerakan uang masuk dari pesanan yang sudah lunas hari ini',
            'bars' => $bars,
            'scale' => $scale,
            'peak_label' => "Pukul {$peakHourLabel}",
            'peak_value' => $peakValue,
            'peak_count' => $peakCount,
            'single_day_notice' => $singleNotice,
            'summary_caption' => null, // Jangan ulang "Paling ramai" di bawah grafik
            'show_values_above' => ($totalBarsCount <= 8),
            // legacy compatibility keys:
            'labels' => array_column($bars, 'label'),
            'values' => array_column($bars, 'value'),
            'counts' => array_column($bars, 'count'),
            'is_hourly' => true,
        ];
    }

    private function build7DaysChart(Carbon $fromUtc, Carbon $toUtc, Carbon $dateFrom, Carbon $dateTo): array
    {
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';

        if ($isSqlite) {
            $dateExpr = "DATE(created_at, '+7 hours')";
        } else {
            $dateExpr = "DATE(CONVERT_TZ(created_at, '+00:00', '+07:00'))";
        }

        $rows = Order::query()
            ->where('created_at', '>=', $fromUtc)
            ->where('created_at', '<=', $toUtc)
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', 'paid')
            ->where(function ($q): void {
                $q->whereIn('order_channel', [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO])
                    ->orWhereNull('order_channel');
            })
            ->selectRaw("{$dateExpr} as date_bucket, COALESCE(SUM(total), 0) as revenue, COUNT(*) as cnt")
            ->groupByRaw("{$dateExpr}")
            ->get()
            ->keyBy('date_bucket');

        $dayNames3 = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $fullDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $monthNames = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $peakValue = 0;
        $peakCount = 0;
        $peakLabel = '-';
        $peakFullDate = '-';

        $daysWithSales = [];
        $rawBars = [];

        $cursor = $dateFrom->copy()->startOfDay();
        $end = $dateTo->copy()->startOfDay();

        while ($cursor->lte($end)) {
            $key = $cursor->format('Y-m-d');
            $val = (int) ($rows[$key]->revenue ?? 0);
            $cnt = (int) ($rows[$key]->cnt ?? 0);

            $day3 = $dayNames3[$cursor->dayOfWeek];
            $dateLabel = $cursor->format('j').' '.$monthNames[(int) $cursor->format('n')];
            $fullDate = $fullDays[$cursor->dayOfWeek].', '.$dateLabel.' '.$cursor->format('Y');

            if ($val > 0) {
                $daysWithSales[] = $dateLabel;
            }
            if ($val > $peakValue) {
                $peakValue = $val;
                $peakCount = $cnt;
                $peakLabel = "{$day3}, {$dateLabel}";
                $peakFullDate = $fullDate;
            }

            $rawBars[] = [
                'day_name' => $day3,
                'date_label' => $dateLabel,
                'label' => "{$day3}\n{$dateLabel}",
                'full_label' => $fullDate,
                'value' => $val,
                'count' => $cnt,
                'value_short' => $this->formatShortRupiah($val),
            ];

            $cursor->addDay();
        }

        $scale = $this->calculateNiceScale($peakValue);

        $bars = [];
        foreach ($rawBars as $b) {
            $isPeak = ($peakValue > 0 && $b['value'] === $peakValue);
            $heightPct = $b['value'] > 0
                ? max(6, round(($b['value'] / $scale['max']) * 100, 1))
                : 0;

            $bars[] = array_merge($b, [
                'height_pct' => $heightPct,
                'is_peak' => $isPeak,
            ]);
        }

        $singleDayNotice = null;
        if (count($daysWithSales) === 1) {
            $singleDayNotice = "Penjualan baru tercatat pada {$daysWithSales[0]}.";
        }

        $summaryCaption = $peakValue > 0
            ? "Paling ramai: {$peakFullDate}, uang masuk Rp ".number_format($peakValue, 0, ',', '.')." dari {$peakCount} pesanan."
            : 'Belum ada pesanan pada periode ini.';

        return [
            'chart_type' => 'daily_7d',
            'title' => 'Uang masuk per hari',
            'subtitle' => 'Pergerakan uang masuk dari pesanan yang sudah lunas 7 hari terakhir',
            'bars' => $bars,
            'scale' => $scale,
            'peak_label' => $peakLabel,
            'peak_value' => $peakValue,
            'peak_count' => $peakCount,
            'single_day_notice' => $singleDayNotice,
            'summary_caption' => $summaryCaption,
            'show_values_above' => true,
            // legacy compatibility keys:
            'labels' => array_column($bars, 'label'),
            'values' => array_column($bars, 'value'),
            'counts' => array_column($bars, 'count'),
            'is_hourly' => false,
        ];
    }

    private function buildMultiDaysChart(Carbon $fromUtc, Carbon $toUtc, Carbon $dateFrom, Carbon $dateTo): array
    {
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';

        if ($isSqlite) {
            $dateExpr = "DATE(created_at, '+7 hours')";
        } else {
            $dateExpr = "DATE(CONVERT_TZ(created_at, '+00:00', '+07:00'))";
        }

        $rows = Order::query()
            ->where('created_at', '>=', $fromUtc)
            ->where('created_at', '<=', $toUtc)
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', 'paid')
            ->where(function ($q): void {
                $q->whereIn('order_channel', [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO])
                    ->orWhereNull('order_channel');
            })
            ->selectRaw("{$dateExpr} as date_bucket, COALESCE(SUM(total), 0) as revenue, COUNT(*) as cnt")
            ->groupByRaw("{$dateExpr}")
            ->get()
            ->keyBy('date_bucket');

        $fullDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $monthNames = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // 1. Build all daily records
        $dailyRecords = [];
        $cursor = $dateFrom->copy()->startOfDay();
        $end = $dateTo->copy()->startOfDay();
        $daysWithSales = [];
        $peakDailyValue = 0;
        $peakDailyCount = 0;
        $peakDailyFull = '-';

        while ($cursor->lte($end)) {
            $key = $cursor->format('Y-m-d');
            $val = (int) ($rows[$key]->revenue ?? 0);
            $cnt = (int) ($rows[$key]->cnt ?? 0);

            $dateLabel = $cursor->format('j').' '.$monthNames[(int) $cursor->format('n')];
            $fullDate = $fullDays[$cursor->dayOfWeek].', '.$dateLabel.' '.$cursor->format('Y');

            if ($val > 0) {
                $daysWithSales[] = $dateLabel;
            }
            if ($val > $peakDailyValue) {
                $peakDailyValue = $val;
                $peakDailyCount = $cnt;
                $peakDailyFull = $fullDate;
            }

            $dailyRecords[] = [
                'date' => $cursor->copy(),
                'date_str' => $key,
                'date_label' => $dateLabel,
                'full_label' => $fullDate,
                'value' => $val,
                'count' => $cnt,
                'value_short' => $this->formatShortRupiah($val),
            ];

            $cursor->addDay();
        }

        $totalDays = count($dailyRecords);
        $dailyScale = $this->calculateNiceScale($peakDailyValue);

        // Daily bars: display label only every 5 days or at the very end
        $dailyBars = [];
        foreach ($dailyRecords as $idx => $d) {
            $showLabel = ($idx % 5 === 0) || ($idx === $totalDays - 1);
            $heightPct = $d['value'] > 0
                ? max(6, round(($d['value'] / $dailyScale['max']) * 100, 1))
                : 0;

            $dailyBars[] = array_merge($d, [
                'label' => $showLabel ? $d['date_label'] : '',
                'has_label' => $showLabel,
                'height_pct' => $heightPct,
                'is_peak' => ($peakDailyValue > 0 && $d['value'] === $peakDailyValue),
            ]);
        }

        // 2. Group into weekly chunks (chunks of 7 days, last chunk may have remaining days)
        $weeklyChunks = array_chunk($dailyRecords, 7);
        $weeklyRawBars = [];
        $peakWeeklyValue = 0;
        $peakWeeklyCount = 0;
        $peakWeeklyFull = '-';

        foreach ($weeklyChunks as $cIdx => $chunk) {
            $firstDay = $chunk[0]['date'];
            $lastDay = end($chunk)['date'];

            $chunkVal = array_sum(array_column($chunk, 'value'));
            $chunkCnt = array_sum(array_column($chunk, 'count'));

            $firstMonth = $monthNames[(int) $firstDay->format('n')];
            $lastMonth = $monthNames[(int) $lastDay->format('n')];

            if ($firstMonth === $lastMonth) {
                $label = $firstDay->format('j').' sampai '.$lastDay->format('j').' '.$firstMonth;
            } else {
                $label = $firstDay->format('j').' '.$firstMonth.' sampai '.$lastDay->format('j').' '.$lastMonth;
            }

            $fullLabel = 'Minggu '.($cIdx + 1).' ('.$label.')';

            if ($chunkVal > $peakWeeklyValue) {
                $peakWeeklyValue = $chunkVal;
                $peakWeeklyCount = $chunkCnt;
                $peakWeeklyFull = $label;
            }

            $weeklyRawBars[] = [
                'label' => $label,
                'full_label' => $fullLabel,
                'value' => $chunkVal,
                'count' => $chunkCnt,
                'value_short' => $this->formatShortRupiah($chunkVal),
            ];
        }

        $weeklyScale = $this->calculateNiceScale($peakWeeklyValue);
        $weeklyBars = [];
        foreach ($weeklyRawBars as $w) {
            $isPeak = ($peakWeeklyValue > 0 && $w['value'] === $peakWeeklyValue);
            $heightPct = $w['value'] > 0
                ? max(6, round(($w['value'] / $weeklyScale['max']) * 100, 1))
                : 0;

            $weeklyBars[] = array_merge($w, [
                'height_pct' => $heightPct,
                'is_peak' => $isPeak,
            ]);
        }

        $singleDayNotice = null;
        if (count($daysWithSales) === 1) {
            $singleDayNotice = "Penjualan baru tercatat pada {$daysWithSales[0]}.";
        }

        $summaryCaption = $peakDailyValue > 0
            ? "Paling ramai: {$peakDailyFull}, uang masuk Rp ".number_format($peakDailyValue, 0, ',', '.')." dari {$peakDailyCount} pesanan."
            : 'Belum ada pesanan pada periode ini.';

        return [
            'chart_type' => 'multi_30d',
            'title' => 'Uang masuk per minggu',
            'subtitle' => 'Dikelompokkan per minggu agar mudah dibaca pemilik kafe',
            'weekly' => [
                'bars' => $weeklyBars,
                'scale' => $weeklyScale,
                'show_values_above' => true,
            ],
            'daily' => [
                'bars' => $dailyBars,
                'scale' => $dailyScale,
                'show_values_above' => false,
            ],
            'bars' => $weeklyBars, // default for legacy
            'scale' => $weeklyScale,
            'peak_label' => $peakWeeklyFull,
            'peak_value' => $peakWeeklyValue,
            'peak_count' => $peakWeeklyCount,
            'single_day_notice' => $singleDayNotice,
            'summary_caption' => $summaryCaption,
            'show_values_above' => true,
            // legacy compatibility keys:
            'labels' => array_column($dailyBars, 'date_label'),
            'values' => array_column($dailyBars, 'value'),
            'counts' => array_column($dailyBars, 'count'),
            'is_hourly' => false,
        ];
    }

    // ════════════════════════════════════════════════════════════════
    //  BREAKDOWNS
    // ════════════════════════════════════════════════════════════════

    /**
     * Channel breakdown: Makan di Cafe (Di Tempat vs Bawa Pulang) and Zendo.
     *
     * @return array<string, array{label: string, count: int, revenue: int, is_active: bool, show_badge: bool, percentage: int}>
     */
    private function getChannelBreakdown(Carbon $from, Carbon $to): array
    {
        $fromUtc = $from->copy()->utc();
        $toUtc = $to->copy()->utc();

        $baseQuery = fn () => Order::query()
            ->where('created_at', '>=', $fromUtc)
            ->where('created_at', '<=', $toUtc)
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', 'paid');

        // Direct - Di Tempat
        $dineIn = $baseQuery()
            ->where(function ($q): void {
                $q->where('order_channel', Order::CHANNEL_DIRECT)
                    ->orWhereNull('order_channel');
            })
            ->where(function ($q): void {
                $q->whereNull('service_type')
                    ->orWhere('service_type', '!=', Order::SERVICE_TAKEAWAY);
            })
            ->where(function ($q): void {
                $q->whereNull('order_type')
                    ->orWhere('order_type', '!=', 'take_away');
            })
            ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(total), 0) as revenue')
            ->first();

        // Direct - Bawa Pulang
        $takeaway = $baseQuery()
            ->where(function ($q): void {
                $q->where('order_channel', Order::CHANNEL_DIRECT)
                    ->orWhereNull('order_channel');
            })
            ->where(function ($q): void {
                $q->where('service_type', Order::SERVICE_TAKEAWAY)
                    ->orWhere('order_type', 'take_away');
            })
            ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(total), 0) as revenue')
            ->first();

        // Zendo
        $zendo = $baseQuery()
            ->where('order_channel', Order::CHANNEL_ZENDO)
            ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(total), 0) as revenue')
            ->first();

        $dineInRev = (int) ($dineIn->revenue ?? 0);
        $takeawayRev = (int) ($takeaway->revenue ?? 0);
        $zendoRev = (int) ($zendo->revenue ?? 0);
        $totalRev = max(1, $dineInRev + $takeawayRev + $zendoRev);

        $dbSettings = Setting::pluck('value', 'key');
        $dineInActive = in_array((string) ($dbSettings['order_mode_dine_in'] ?? '1'), ['1', 'true', 'yes'], true);
        $zendoActive = in_array((string) ($dbSettings['order_mode_zendo_chat'] ?? '0'), ['1', 'true', 'yes'], true)
            || in_array((string) ($dbSettings['order_mode_zendo'] ?? '0'), ['1', 'true', 'yes'], true);

        return [
            'dine_in' => [
                'label' => 'Makan di Tempat',
                'count' => (int) ($dineIn->cnt ?? 0),
                'revenue' => $dineInRev,
                'is_active' => $dineInActive,
                'show_badge' => ! $dineInActive && ((int) ($dineIn->cnt ?? 0) > 0),
                'percentage' => (int) round(($dineInRev / $totalRev) * 100),
            ],
            'takeaway' => [
                'label' => 'Bawa Pulang',
                'count' => (int) ($takeaway->cnt ?? 0),
                'revenue' => $takeawayRev,
                'is_active' => $dineInActive,
                'show_badge' => ! $dineInActive && ((int) ($takeaway->cnt ?? 0) > 0),
                'percentage' => (int) round(($takeawayRev / $totalRev) * 100),
            ],
            'zendo' => [
                'label' => 'Kurir Zendo',
                'count' => (int) ($zendo->cnt ?? 0),
                'revenue' => $zendoRev,
                'is_active' => $zendoActive,
                'show_badge' => ! $zendoActive && ((int) ($zendo->cnt ?? 0) > 0),
                'percentage' => (int) round(($zendoRev / $totalRev) * 100),
            ],
        ];
    }

    /**
     * @return array<string, array{label: string, count: int, revenue: int, percentage: int}>
     */
    private function getPaymentBreakdown(Carbon $from, Carbon $to): array
    {
        $fromUtc = $from->copy()->utc();
        $toUtc = $to->copy()->utc();

        $rows = Order::query()
            ->where('created_at', '>=', $fromUtc)
            ->where('created_at', '<=', $toUtc)
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', 'paid')
            ->where(function ($q): void {
                $q->whereIn('order_channel', [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO])
                    ->orWhereNull('order_channel');
            })
            ->selectRaw("
                CASE WHEN LOWER(payment_method) = 'qris' THEN 'qris' ELSE 'cash' END as method,
                COUNT(*) as cnt,
                COALESCE(SUM(total), 0) as revenue
            ")
            ->groupByRaw("CASE WHEN LOWER(payment_method) = 'qris' THEN 'qris' ELSE 'cash' END")
            ->get()
            ->keyBy('method');

        $cashRev = (int) ($rows['cash']->revenue ?? 0);
        $qrisRev = (int) ($rows['qris']->revenue ?? 0);
        $totalRev = max(1, $cashRev + $qrisRev);

        return [
            'cash' => [
                'label' => 'Cash (Tunai)',
                'count' => (int) ($rows['cash']->cnt ?? 0),
                'revenue' => $cashRev,
                'percentage' => (int) round(($cashRev / $totalRev) * 100),
            ],
            'qris' => [
                'label' => 'QRIS',
                'count' => (int) ($rows['qris']->cnt ?? 0),
                'revenue' => $qrisRev,
                'percentage' => (int) round(($qrisRev / $totalRev) * 100),
            ],
        ];
    }

    /**
     * Top 5 best-selling menus in the period.
     *
     * @return Collection
     */
    private function getTopMenus(Carbon $from, Carbon $to)
    {
        $fromUtc = $from->copy()->utc();
        $toUtc = $to->copy()->utc();

        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('menus', 'order_items.menu_id', '=', 'menus.id')
            ->where('orders.created_at', '>=', $fromUtc)
            ->where('orders.created_at', '<=', $toUtc)
            ->where('orders.status', '!=', 'cancelled')
            ->where('orders.payment_status', 'paid')
            ->where(function ($q): void {
                $q->whereIn('orders.order_channel', [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO])
                    ->orWhereNull('orders.order_channel');
            })
            ->select(
                'order_items.menu_name',
                'menus.image as menu_image',
                DB::raw('SUM(order_items.qty) as total_qty'),
                DB::raw('SUM(order_items.line_total) as total_revenue')
            )
            ->groupBy('order_items.menu_name', 'menus.image')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();
    }

    /**
     * Transaction count per hour in the period (jam 06 sampai 23).
     *
     * @return array{labels: list<string>, values: list<int>, peak_hour: string, peak_count: int}
     */
    private function getBusyHours(Carbon $from, Carbon $to): array
    {
        $fromUtc = $from->copy()->utc();
        $toUtc = $to->copy()->utc();

        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        if ($isSqlite) {
            $hourExpr = "CAST(strftime('%H', orders.created_at, '+7 hours') AS INTEGER)";
        } else {
            $hourExpr = "HOUR(CONVERT_TZ(orders.created_at, '+00:00', '+07:00'))";
        }

        $rows = Order::query()
            ->where('created_at', '>=', $fromUtc)
            ->where('created_at', '<=', $toUtc)
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', 'paid')
            ->where(function ($q): void {
                $q->whereIn('order_channel', [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO])
                    ->orWhereNull('order_channel');
            })
            ->selectRaw("{$hourExpr} as hour_bucket, COUNT(*) as cnt")
            ->groupByRaw("{$hourExpr}")
            ->pluck('cnt', 'hour_bucket');

        $labels = [];
        $values = [];
        $peakCount = 0;
        $peakHour = '-';

        for ($h = 6; $h <= 23; $h++) {
            $label = str_pad((string) $h, 2, '0', STR_PAD_LEFT).':00';
            $labels[] = $label;
            $cnt = (int) ($rows[$h] ?? 0);
            $values[] = $cnt;
            if ($cnt > $peakCount) {
                $peakCount = $cnt;
                $peakHour = $label;
            }
        }

        return [
            'labels' => $labels,
            'values' => $values,
            'peak_hour' => $peakHour,
            'peak_count' => $peakCount,
        ];
    }

    // ════════════════════════════════════════════════════════════════
    //  STOCK ALERTS
    // ════════════════════════════════════════════════════════════════

    /**
     * @return array{out_of_stock: Collection, low_stock: Collection, is_all_safe: bool}
     */
    private function getStockAlerts(): array
    {
        $outOfStock = Menu::query()
            ->where(function ($q): void {
                $q->where('is_available', false)
                    ->orWhere('stock', '<=', 0);
            })
            ->select('id', 'name', 'stock', 'is_available')
            ->orderBy('name')
            ->get();

        $lowStock = Menu::query()
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->where('stock', '<=', 5)
            ->select('id', 'name', 'stock', 'is_available')
            ->orderBy('stock')
            ->get();

        return [
            'out_of_stock' => $outOfStock,
            'low_stock' => $lowStock,
            'is_all_safe' => $outOfStock->isEmpty() && $lowStock->isEmpty(),
        ];
    }

    // ════════════════════════════════════════════════════════════════
    //  CHANNEL SETTINGS
    // ════════════════════════════════════════════════════════════════

    /**
     * @return array{dine_in: bool, zendo: bool}
     */
    /**
     * @return array{dine_in: bool, zendo: bool, grabfood: bool, all_disabled: bool}
     */
    private function getChannelSettings(): array
    {
        $flags = KasirController::resolveOrderModeFlags();

        return [
            'dine_in' => $flags['dine_in'],
            'zendo' => $flags['zendo'],
            'grabfood' => $flags['grabfood'],
            'all_disabled' => $flags['all_disabled'],
        ];
    }

    // ════════════════════════════════════════════════════════════════
    //  BACKWARD COMPATIBILITY: Financial Sales Chart for Existing Tests
    // ════════════════════════════════════════════════════════════════

    /**
     * Build legacy financial sales chart data for Daily (7 days), Weekly (4 weeks), and Monthly (12 months).
     *
     * @return array<string, mixed>
     */
    protected function buildFinancialSalesChartData(Carbon $today): array
    {
        $earliestDate = $today->copy()->subMonths(11)->startOfMonth();

        $orders = Order::query()
            ->select(['id', 'total', 'subtotal', 'delivery_fee', 'status', 'payment_status', 'created_at'])
            ->where('created_at', '>=', $earliestDate)
            ->where('status', '!=', 'cancelled')
            ->orderBy('created_at')
            ->get();

        $monthNamesShort = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $dayNames = [
            0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu',
        ];

        // 1. Daily (7 Hari Terakhir)
        $dailyBuckets = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = $today->copy()->subDays($i);
            $key = $d->format('Y-m-d');
            $dailyBuckets[$key] = [
                'label' => $d->format('d').' '.($monthNamesShort[(int) $d->format('n')] ?? $d->format('M')),
                'full_label' => ($dayNames[$d->dayOfWeek] ?? '').', '.$d->format('d').' '.($monthNamesShort[(int) $d->format('n')] ?? '').' '.$d->format('Y'),
                'revenue' => 0,
                'gross_sales' => 0,
                'orders_count' => 0,
                'paid_count' => 0,
            ];
        }

        // 2. Weekly (4 Minggu Terakhir)
        $weeklyBuckets = [];
        for ($w = 3; $w >= 0; $w--) {
            $startW = $today->copy()->subWeeks($w)->startOfWeek(Carbon::MONDAY);
            $endW = $today->copy()->subWeeks($w)->endOfWeek(Carbon::SUNDAY);
            if ($endW->gt($today)) {
                $endW = $today->copy()->endOfDay();
            }
            $wKey = 'W_'.$w;
            $weeklyBuckets[$wKey] = [
                'start' => $startW->copy()->startOfDay(),
                'end' => $endW->copy()->endOfDay(),
                'label' => $startW->format('d').' '.($monthNamesShort[(int) $startW->format('n')] ?? '').' - '.$endW->format('d').' '.($monthNamesShort[(int) $endW->format('n')] ?? ''),
                'full_label' => 'Minggu ('.$startW->format('d/m/Y').' s/d '.$endW->format('d/m/Y').')',
                'revenue' => 0,
                'gross_sales' => 0,
                'orders_count' => 0,
                'paid_count' => 0,
            ];
        }

        // 3. Monthly (12 Bulan Terakhir)
        $monthlyBuckets = [];
        for ($m = 11; $m >= 0; $m--) {
            $mDate = $today->copy()->startOfMonth()->subMonths($m);
            $mKey = $mDate->format('Y-m');
            $mName = $monthNamesShort[(int) $mDate->format('n')] ?? $mDate->format('M');
            $monthlyBuckets[$mKey] = [
                'label' => $mName.' '.$mDate->format('y'),
                'full_label' => $mName.' '.$mDate->format('Y'),
                'revenue' => 0,
                'gross_sales' => 0,
                'orders_count' => 0,
                'paid_count' => 0,
            ];
        }

        foreach ($orders as $order) {
            if (! $order->created_at) {
                continue;
            }
            $createdAt = $order->created_at;
            $dateKey = $createdAt->format('Y-m-d');
            $monthKey = $createdAt->format('Y-m');
            $total = (int) $order->total;
            $isPaidOrCompleted = ($order->payment_status === 'paid' || $order->status === 'completed');

            if (isset($dailyBuckets[$dateKey])) {
                $dailyBuckets[$dateKey]['gross_sales'] += $total;
                $dailyBuckets[$dateKey]['orders_count']++;
                if ($isPaidOrCompleted) {
                    $dailyBuckets[$dateKey]['revenue'] += $total;
                    $dailyBuckets[$dateKey]['paid_count']++;
                }
            }

            foreach ($weeklyBuckets as $wKey => &$wBucket) {
                if ($createdAt->betweenIncluded($wBucket['start'], $wBucket['end'])) {
                    $wBucket['gross_sales'] += $total;
                    $wBucket['orders_count']++;
                    if ($isPaidOrCompleted) {
                        $wBucket['revenue'] += $total;
                        $wBucket['paid_count']++;
                    }
                    break;
                }
            }
            unset($wBucket);

            if (isset($monthlyBuckets[$monthKey])) {
                $monthlyBuckets[$monthKey]['gross_sales'] += $total;
                $monthlyBuckets[$monthKey]['orders_count']++;
                if ($isPaidOrCompleted) {
                    $monthlyBuckets[$monthKey]['revenue'] += $total;
                    $monthlyBuckets[$monthKey]['paid_count']++;
                }
            }
        }

        foreach ($weeklyBuckets as &$wb) {
            unset($wb['start'], $wb['end']);
        }
        unset($wb);

        return [
            'daily' => $this->compileChartSeries(array_values($dailyBuckets), '7 Hari Terakhir'),
            'weekly' => $this->compileChartSeries(array_values($weeklyBuckets), '4 Minggu Terakhir'),
            'monthly' => $this->compileChartSeries(array_values($monthlyBuckets), '12 Bulan Terakhir'),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $points
     * @return array<string, mixed>
     */
    protected function compileChartSeries(array $points, string $periodTitle): array
    {
        $totalRevenue = 0;
        $totalGrossSales = 0;
        $totalOrders = 0;
        $totalPaidOrders = 0;
        $peakRevenue = 0;
        $peakLabel = '-';

        foreach ($points as $pt) {
            $rev = (int) ($pt['revenue'] ?? 0);
            $gross = (int) ($pt['gross_sales'] ?? 0);
            $totalRevenue += $rev;
            $totalGrossSales += $gross;
            $totalOrders += (int) ($pt['orders_count'] ?? 0);
            $totalPaidOrders += (int) ($pt['paid_count'] ?? 0);

            $effectiveVal = $rev > 0 ? $rev : $gross;
            if ($effectiveVal > $peakRevenue) {
                $peakRevenue = $effectiveVal;
                $peakLabel = (string) ($pt['label'] ?? '-');
            }
        }

        $count = max(1, count($points));

        return [
            'title' => $periodTitle,
            'points' => $points,
            'labels' => array_column($points, 'label'),
            'revenues' => array_column($points, 'revenue'),
            'gross_sales' => array_column($points, 'gross_sales'),
            'orders_count' => array_column($points, 'orders_count'),
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_gross_sales' => $totalGrossSales,
                'total_orders' => $totalOrders,
                'total_paid_orders' => $totalPaidOrders,
                'avg_revenue' => (int) round($totalRevenue / $count),
                'peak_revenue' => $peakRevenue,
                'peak_label' => $peakLabel,
            ],
        ];
    }
}
