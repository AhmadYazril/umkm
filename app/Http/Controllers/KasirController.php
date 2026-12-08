<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KasirController extends Controller
{
    public const KASIR_COOKIE = 'nucomu_kasir_auth_v2';

    public const COOKIE_LIFETIME_MINUTES = 525600; // 365 days (1 year)

    public const OPERATING_TIMEZONE = 'Asia/Jakarta';

    public const CLOSING_GRACE_MINUTES = 10;

    /**
     * Resolve real-time cafe operating status in Asia/Jakarta (WIB) using the per-day `operating_hours` table
     * (with default fallback schedule when empty) plus the 10-minute grace period after closing time.
     *
     * @return array{
     *     phase: string,
     *     is_open: bool,
     *     is_grace_period: bool,
     *     is_fully_closed: bool,
     *     can_transact: bool,
     *     can_update_order_status: bool,
     *     grace_minutes: int,
     *     timezone: string,
     *     has_db_rows: bool,
     *     day_of_week: int,
     *     day_name: string,
     *     is_closed_day: bool,
     *     open_time: ?string,
     *     close_time: ?string,
     *     grace_end_time: ?string,
     *     open_at_timestamp: ?int,
     *     close_at_timestamp: ?int,
     *     grace_end_at_timestamp: ?int,
     *     seconds_until_close: ?int,
     *     minutes_until_close: ?int,
     *     seconds_until_grace_end: ?int,
     *     minutes_until_grace_end: ?int,
     *     next_open_label: string,
     *     status_message: string,
     *     server_timestamp: int,
     *     current_time_wib: string,
     *     days: array<int, array{day_of_week: int, day_name: string, open_time: ?string, close_time: ?string, is_closed: bool}>
     * }
     */
    public static function getCafeOperatingStatus(?Carbon $nowWib = null): array
    {
        $schedule = NucomuController::getOperatingHoursSchedule();
        /** @var array<int, array{day_of_week: int, day_name: string, open_time: ?string, close_time: ?string, is_closed: bool}> $days */
        $days = $schedule['days'] ?? [];

        $currentNow = $nowWib
            ? $nowWib->copy()->setTimezone(self::OPERATING_TIMEZONE)
            : Carbon::now(self::OPERATING_TIMEZONE);

        $todayDow = (int) $currentNow->dayOfWeek;
        $yesterdayDow = ($todayDow + 6) % 7;

        $defaultCfgForDow = static function (int $dow): array {
            $names = [
                0 => 'Minggu',
                1 => 'Senin',
                2 => 'Selasa',
                3 => 'Rabu',
                4 => 'Kamis',
                5 => 'Jumat',
                6 => 'Sabtu',
            ];

            return [
                'day_of_week' => $dow,
                'day_name' => $names[$dow] ?? 'Hari ini',
                'open_time' => '11:00',
                'close_time' => $dow === 0 ? '22:00' : '21:00',
                'is_closed' => false,
            ];
        };

        $todayCfg = $days[$todayDow] ?? $defaultCfgForDow($todayDow);
        $yesterdayCfg = $days[$yesterdayDow] ?? $defaultCfgForDow($yesterdayDow);

        $parseHourMinute = static function (?string $timeStr, int $fallbackHour, int $fallbackMinute): array {
            if (! $timeStr || ! str_contains($timeStr, ':')) {
                return [$fallbackHour, $fallbackMinute];
            }

            $parts = explode(':', substr(trim($timeStr), 0, 5), 2);
            $hour = max(0, min(23, (int) $parts[0]));
            $minute = max(0, min(59, (int) ($parts[1] ?? 0)));

            return [$hour, $minute];
        };

        $buildWindowForDate = static function (Carbon $dateStartWib, array $cfg) use ($parseHourMinute): ?array {
            if (! empty($cfg['is_closed'])) {
                return null;
            }

            $dow = (int) ($cfg['day_of_week'] ?? $dateStartWib->dayOfWeek);
            [$openH, $openM] = $parseHourMinute($cfg['open_time'] ?? null, 11, 0);
            [$closeH, $closeM] = $parseHourMinute($cfg['close_time'] ?? null, $dow === 0 ? 22 : 21, 0);

            $openAt = $dateStartWib->copy()->setTime($openH, $openM, 0);
            $closeAt = $dateStartWib->copy()->setTime($closeH, $closeM, 0);

            if ($closeAt->lessThanOrEqualTo($openAt)) {
                $closeAt->addDay();
            }

            $graceEndAt = $closeAt->copy()->addMinutes(self::CLOSING_GRACE_MINUTES);

            return [
                'dow' => $dow,
                'day_name' => (string) ($cfg['day_name'] ?? 'Hari ini'),
                'open_time' => sprintf('%02d:%02d', $openH, $openM),
                'close_time' => sprintf('%02d:%02d', $closeH, $closeM),
                'grace_end_time' => $graceEndAt->format('H:i'),
                'open_at' => $openAt,
                'close_at' => $closeAt,
                'grace_end_at' => $graceEndAt,
                'is_closed_day' => false,
            ];
        };

        $todayStart = $currentNow->copy()->startOfDay();
        $yesterdayStart = $todayStart->copy()->subDay();

        $todayWindow = $buildWindowForDate($todayStart, $todayCfg);
        $yesterdayWindow = $buildWindowForDate($yesterdayStart, $yesterdayCfg);

        $phase = 'closed_after_grace';
        $activeWindow = $todayWindow;

        if ($todayWindow !== null && $currentNow->greaterThanOrEqualTo($todayWindow['open_at']) && $currentNow->lessThan($todayWindow['close_at'])) {
            $phase = 'open';
            $activeWindow = $todayWindow;
        } elseif ($yesterdayWindow !== null && $currentNow->greaterThanOrEqualTo($yesterdayWindow['open_at']) && $currentNow->lessThan($yesterdayWindow['close_at'])) {
            $phase = 'open';
            $activeWindow = $yesterdayWindow;
        } elseif ($todayWindow !== null && $currentNow->greaterThanOrEqualTo($todayWindow['close_at']) && $currentNow->lessThan($todayWindow['grace_end_at'])) {
            $phase = 'grace_period';
            $activeWindow = $todayWindow;
        } elseif ($yesterdayWindow !== null && $currentNow->greaterThanOrEqualTo($yesterdayWindow['close_at']) && $currentNow->lessThan($yesterdayWindow['grace_end_at'])) {
            $phase = 'grace_period';
            $activeWindow = $yesterdayWindow;
        } elseif (! empty($todayCfg['is_closed']) || $todayWindow === null) {
            $phase = 'closed_holiday';
            $activeWindow = null;
        } elseif ($currentNow->lessThan($todayWindow['open_at'])) {
            $phase = 'closed_before_open';
            $activeWindow = $todayWindow;
        } else {
            $phase = 'closed_after_grace';
            $activeWindow = $todayWindow;
        }

        $isOpen = $phase === 'open';
        $isGracePeriod = $phase === 'grace_period';
        $isFullyClosed = ! $isOpen && ! $isGracePeriod;
        $canTransact = $isOpen;
        $canUpdateOrderStatus = $isOpen || $isGracePeriod;

        $activeDow = $activeWindow ? (int) $activeWindow['dow'] : $todayDow;
        $activeDayName = $activeWindow ? (string) $activeWindow['day_name'] : (string) ($todayCfg['day_name'] ?? 'Hari ini');
        $activeOpenTimeStr = $activeWindow ? (string) $activeWindow['open_time'] : null;
        $activeCloseTimeStr = $activeWindow ? (string) $activeWindow['close_time'] : null;
        $graceEndTimeStr = $activeWindow ? (string) $activeWindow['grace_end_time'] : null;

        $secondsUntilClose = $isOpen && $activeWindow
            ? max(0, $activeWindow['close_at']->timestamp - $currentNow->timestamp)
            : null;
        $minutesUntilClose = $secondsUntilClose !== null
            ? (int) ceil($secondsUntilClose / 60)
            : null;

        $secondsUntilGraceEnd = $isGracePeriod && $activeWindow
            ? max(0, $activeWindow['grace_end_at']->timestamp - $currentNow->timestamp)
            : null;
        $minutesUntilGraceEnd = $secondsUntilGraceEnd !== null
            ? (int) ceil($secondsUntilGraceEnd / 60)
            : null;

        $nextOpenLabel = 'jadwal buka berikutnya';
        if ($phase === 'closed_before_open' && $activeOpenTimeStr) {
            $nextOpenLabel = "buka hari ini {$activeOpenTimeStr} WIB";
        } else {
            $nextOpen = null;
            for ($offset = 1; $offset <= 7; $offset++) {
                $nextDow = ($todayDow + $offset) % 7;
                $nextCfg = $days[$nextDow] ?? $defaultCfgForDow($nextDow);
                if (empty($nextCfg['is_closed'])) {
                    $nextTime = $nextCfg['open_time'] ?? '11:00';
                    $nextDayName = $nextCfg['day_name'] ?? '';
                    $nextOpen = $offset === 1
                        ? "buka besok {$nextTime} WIB"
                        : "buka {$nextDayName} {$nextTime} WIB";
                    break;
                }
            }
            if ($nextOpen !== null) {
                $nextOpenLabel = $nextOpen;
            } elseif ($phase === 'closed_holiday') {
                $nextOpenLabel = 'libur sementara';
            }
        }

        $graceMinutes = self::CLOSING_GRACE_MINUTES;
        if ($isOpen) {
            $statusMessage = "Kafe sedang buka • Tutup pukul {$activeCloseTimeStr} WIB (toleransi {$graceMinutes} menit s.d. {$graceEndTimeStr} WIB)";
        } elseif ($isGracePeriod) {
            $statusMessage = "Kafe sudah tutup pukul {$activeCloseTimeStr} WIB. Transaksi baru dikunci. Masa toleransi {$graceMinutes} menit tersisa s.d. {$graceEndTimeStr} WIB untuk menyelesaikan pesanan aktif.";
        } elseif ($phase === 'closed_before_open') {
            $statusMessage = "Kafe belum buka ({$nextOpenLabel}). Transaksi dan perubahan status pesanan dikunci hingga jam buka.";
        } elseif ($phase === 'closed_holiday') {
            $statusMessage = "Kafe libur / tutup hari ini ({$activeDayName}). Semua transaksi dan perubahan status pesanan dikunci hingga {$nextOpenLabel}.";
        } else {
            $statusMessage = "Kafe sudah tutup (tutup {$activeCloseTimeStr} WIB, toleransi {$graceMinutes} menit habis {$graceEndTimeStr} WIB). Semua transaksi dan status pesanan dikunci hingga {$nextOpenLabel}.";
        }

        if ($nowWib === null && (bool) config('nucomu.kasir_bypass_operating_hours', false)) {
            return [
                'phase' => 'open',
                'is_open' => true,
                'is_grace_period' => false,
                'is_fully_closed' => false,
                'can_transact' => true,
                'can_update_order_status' => true,
                'grace_minutes' => self::CLOSING_GRACE_MINUTES,
                'timezone' => self::OPERATING_TIMEZONE,
                'has_db_rows' => (bool) ($schedule['has_db_rows'] ?? false),
                'day_of_week' => $activeDow,
                'day_name' => $activeDayName,
                'is_closed_day' => false,
                'open_time' => $activeOpenTimeStr ?: '11:00',
                'close_time' => $activeCloseTimeStr ?: '21:00',
                'grace_end_time' => $graceEndTimeStr,
                'open_at_timestamp' => null,
                'close_at_timestamp' => null,
                'grace_end_at_timestamp' => null,
                'seconds_until_close' => null,
                'minutes_until_close' => null,
                'seconds_until_grace_end' => null,
                'minutes_until_grace_end' => null,
                'next_open_label' => $nextOpenLabel,
                'status_message' => 'Kafe sedang buka • Mode fleksibel aktif (pembatasan jam tutup kasir dimatikan sementara).',
                'server_timestamp' => $currentNow->timestamp,
                'current_time_wib' => $currentNow->format('H:i:s'),
                'days' => $days,
            ];
        }

        return [
            'phase' => $phase,
            'is_open' => $isOpen,
            'is_grace_period' => $isGracePeriod,
            'is_fully_closed' => $isFullyClosed,
            'can_transact' => $canTransact,
            'can_update_order_status' => $canUpdateOrderStatus,
            'grace_minutes' => self::CLOSING_GRACE_MINUTES,
            'timezone' => self::OPERATING_TIMEZONE,
            'has_db_rows' => (bool) ($schedule['has_db_rows'] ?? false),
            'day_of_week' => $activeDow,
            'day_name' => $activeDayName,
            'is_closed_day' => ! empty($todayCfg['is_closed']),
            'open_time' => $activeOpenTimeStr,
            'close_time' => $activeCloseTimeStr,
            'grace_end_time' => $graceEndTimeStr,
            'open_at_timestamp' => $activeWindow ? $activeWindow['open_at']->timestamp : null,
            'close_at_timestamp' => $activeWindow ? $activeWindow['close_at']->timestamp : null,
            'grace_end_at_timestamp' => $activeWindow ? $activeWindow['grace_end_at']->timestamp : null,
            'seconds_until_close' => $secondsUntilClose,
            'minutes_until_close' => $minutesUntilClose,
            'seconds_until_grace_end' => $secondsUntilGraceEnd,
            'minutes_until_grace_end' => $minutesUntilGraceEnd,
            'next_open_label' => $nextOpenLabel,
            'status_message' => $statusMessage,
            'server_timestamp' => $currentNow->timestamp,
            'current_time_wib' => $currentNow->format('H:i:s'),
            'days' => $days,
        ];
    }

    /**
     * Ensure default Kasir account exists in the database so login works out of the box.
     */
    public static function ensureDefaultKasirUser(): void
    {
        try {
            if (! User::where('email', 'kasir@nucomu.com')->exists()) {
                User::create([
                    'name' => 'Kasir Nucomu',
                    'email' => 'kasir@nucomu.com',
                    'password' => Hash::make('password123'),
                    'role' => 'kasir',
                ]);
            }
        } catch (\Throwable $e) {
            // Gracefully ignore if database table is not ready
        }
    }

    /**
     * Generate a deterministic HMAC token for the persistent Kasir login cookie.
     */
    public static function generateCookieToken(User $user): string
    {
        $secret = (string) config('app.key', 'nucomu-kasir-secret');

        return hash_hmac('sha256', $user->id.'|'.$user->email.'|'.$user->password, $secret);
    }

    /**
     * Queue the persistent Kasir authentication cookie (1 year) so returning users do not need to log in again.
     */
    public static function queueAuthCookie(User $user): string
    {
        $cookieValue = $user->id.'|'.self::generateCookieToken($user);

        Cookie::queue(
            Cookie::make(
                self::KASIR_COOKIE,
                $cookieValue,
                self::COOKIE_LIFETIME_MINUTES,
                '/',
                null,
                request()->isSecure(),
                true,
                false,
                'lax'
            )
        );

        return $cookieValue;
    }

    /**
     * Check if the user has logged in through Kasir (/kasir/login) or restore from the persistent Kasir cookie.
     * Being logged in to /admin alone without the Kasir cookie/session flag will still require /kasir/login first.
     */
    public static function checkOrRestoreKasirAuth(Request $request): bool
    {
        $cookieValue = (string) ($request->cookie(self::KASIR_COOKIE) ?? '');
        if ($cookieValue !== '' && str_contains($cookieValue, '|')) {
            [$userId, $token] = explode('|', $cookieValue, 2);
            if (is_numeric($userId) && $token !== '') {
                try {
                    $user = User::find((int) $userId);
                    if ($user && $user->isKasir() && hash_equals(self::generateCookieToken($user), $token)) {
                        // Do not overwrite an active Admin session when Kasir background sync runs
                        if (! Auth::check()) {
                            Auth::login($user, false);
                        }
                        $request->session()->put('kasir_authenticated', true);

                        return true;
                    }
                } catch (\Throwable $e) {
                    return false;
                }
            }
        }

        if ($request->session()->get('kasir_authenticated') === true && Auth::check()) {
            /** @var User $currentUser */
            $currentUser = Auth::user();
            if ($currentUser->isKasir()) {
                return true;
            }
        }

        return false;
    }

    /**
     * Display the Kasir login page, or redirect straight to /kasir if already authenticated via session/cookie.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (app()->environment(['local', 'testing'])) {
            self::ensureDefaultKasirUser();
        }

        if (self::checkOrRestoreKasirAuth($request)) {
            return redirect()->route('kasir.index');
        }

        $kasirAccount = null;
        try {
            $kasirAccount = User::where('email', 'kasir@nucomu.com')->first()
                ?? User::whereIn('role', ['kasir', 'admin'])->first();
        } catch (\Throwable $e) {
            $kasirAccount = null;
        }

        return view('kasir.login', compact('kasirAccount'));
    }

    /**
     * Handle Kasir login (password-only with automatic Kasir account) and create the persistent authentication cookie.
     */
    public function login(Request $request): RedirectResponse
    {
        if (app()->environment(['local', 'testing'])) {
            self::ensureDefaultKasirUser();
        }

        $throttleKey = 'kasir-login:'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'password' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $validated = $request->validate([
            'email' => ['nullable', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = trim((string) ($validated['email'] ?? '')) ?: 'kasir@nucomu.com';
        $password = (string) $validated['password'];

        $authenticated = Auth::attempt([
            'email' => $email,
            'password' => $password,
        ], false);

        if (! $authenticated) {
            try {
                $fallbackUser = User::whereIn('role', ['kasir', 'admin'])
                    ->get()
                    ->first(fn (User $u) => Hash::check($password, $u->password));

                if ($fallbackUser) {
                    Auth::login($fallbackUser, false);
                    $authenticated = true;
                }
            } catch (\Throwable $e) {
                $authenticated = false;
            }
        }

        if ($authenticated) {
            /** @var User $user */
            $user = Auth::user();

            if (! $user->isKasir()) {
                Auth::logout();
                RateLimiter::hit($throttleKey, 60);

                return back()->withErrors([
                    'password' => 'Akun Anda tidak memiliki akses ke halaman Kasir.',
                ]);
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            $request->session()->put('kasir_authenticated', true);
            self::queueAuthCookie($user);

            return redirect()->route('kasir.index');
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'password' => 'Kata sandi kasir yang Anda masukkan salah.',
        ]);
    }

    /**
     * Log out from Kasir and clear the persistent cookie.
     */
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('kasir_authenticated');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Cookie::queue(Cookie::forget(self::KASIR_COOKIE));
        Cookie::queue(Cookie::forget('nucomu_kasir_session'));

        return redirect()->route('kasir.login');
    }

    /**
     * Ensure database schema (menus.stock column) and menu records are synchronized between DB, Admin, and Kasir.
     */
    public static function ensureDatabaseSchemaAndSync(): void
    {
        try {
            Order::ensureChannelColumnsExist();

            if (Schema::hasTable('menus') && ! Schema::hasColumn('menus', 'stock')) {
                Schema::table('menus', function (Blueprint $table) {
                    $table->integer('stock')->default(25)->after('price');
                });
            }

            if (Schema::hasTable('order_items') && ! Schema::hasColumn('order_items', 'notes')) {
                Schema::table('order_items', function (Blueprint $table) {
                    $table->string('notes', 100)->nullable()->after('options');
                });
            }

            $instance = app(self::class);
            $stockMap = $instance->getStockMap();
            $configMenu = collect(config('nucomu.all_menu', []));
            $configImageMap = [];
            foreach ($configMenu as $cm) {
                if (! empty($cm['image'])) {
                    $configImageMap[strtolower((string) ($cm['id'] ?? ''))] = $cm['image'];
                    $configImageMap[strtolower((string) ($cm['name'] ?? ''))] = $cm['image'];
                }
            }

            /** @var \Illuminate\Database\Eloquent\Collection<int, Menu> $dbMenus */
            $dbMenus = Menu::with('category')->get();
            $mapChanged = false;

            foreach ($dbMenus as $m) {
                $idKey = (string) $m->id;
                $rawCatName = $m->category?->name ?? 'Minuman';
                $rawCatSlug = strtolower($m->category?->slug ?? $rawCatName);
                $categorization = $instance->mapCategoryGroup($rawCatSlug, $rawCatName, $m->name);

                $updates = [];

                if (empty($m->image)) {
                    $updates['image'] = $instance->resolveMenuImage(null, $m->slug, $m->name, $categorization['group_key'], $configImageMap);
                }

                $dbStock = $m->stock !== null ? (int) $m->stock : ($m->is_available ? 25 : 0);
                if (! $m->is_available && $dbStock > 0 && ! array_key_exists($idKey, $stockMap)) {
                    $dbStock = 0;
                    $updates['stock'] = 0;
                } elseif (array_key_exists($idKey, $stockMap) && $m->stock === 25 && (int) $stockMap[$idKey] !== 25) {
                    $dbStock = max(0, (int) $stockMap[$idKey]);
                    $updates['stock'] = $dbStock;
                    $updates['is_available'] = $dbStock > 0;
                }

                if (! empty($updates)) {
                    $m->update($updates);
                }

                if (! array_key_exists($idKey, $stockMap) || (int) $stockMap[$idKey] !== $dbStock) {
                    $stockMap[$idKey] = $dbStock;
                    $mapChanged = true;
                }
            }

            if ($mapChanged) {
                $instance->saveStockMap($stockMap);
            }
        } catch (\Throwable $e) {
            // Gracefully ignore if database table is not ready
        }
    }

    /**
     * Synchronize a single Menu model's stock and availability across both the database and Kasir settings.
     */
    public static function syncSingleMenuStock(Menu $menu, ?int $explicitStock = null): int
    {
        try {
            self::ensureDatabaseSchemaAndSync();
        } catch (\Throwable $e) {
        }

        if ($explicitStock !== null) {
            $newStock = max(0, $explicitStock);
        } elseif (! $menu->is_available) {
            $newStock = 0;
        } else {
            $newStock = ($menu->stock !== null && (int) $menu->stock > 0) ? (int) $menu->stock : 25;
        }

        $isAvailable = $newStock > 0;

        try {
            $menu->update([
                'stock' => $newStock,
                'is_available' => $isAvailable,
            ]);
        } catch (\Throwable $e) {
        }

        try {
            $instance = app(self::class);
            $stockMap = $instance->getStockMap();
            $stockMap[(string) $menu->id] = $newStock;
            $instance->saveStockMap($stockMap);
        } catch (\Throwable $e) {
        }

        return $newStock;
    }

    /**
     * Deduct ordered quantities from both the database Menu table and Kasir stock map.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<string, int>
     */
    public static function deductStockForOrderItems(array $items): array
    {
        return self::adjustStockForOrderItems($items, -1);
    }

    /**
     * Restore ordered quantities back to both the database Menu table and Kasir stock map
     * (used when editing pending order items or cancelling an order).
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<string, int>
     */
    public static function restoreStockForOrderItems(array $items): array
    {
        return self::adjustStockForOrderItems($items, 1);
    }

    /**
     * Shared atomic stock adjustment helper for order items.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<string, int>
     */
    private static function adjustStockForOrderItems(array $items, int $direction): array
    {
        $instance = app(self::class);
        $stockMap = $instance->getStockMap();
        $updatedStocks = [];
        $sign = $direction >= 0 ? 1 : -1;

        foreach ($items as $item) {
            $midRaw = $item['menu_id'] ?? null;
            $menuName = trim((string) ($item['menu_name'] ?? ''));
            $qty = max(1, (int) ($item['qty'] ?? 1)) * $sign;

            /** @var Menu|null $menuModel */
            $menuModel = null;
            try {
                if (is_numeric($midRaw)) {
                    $menuModel = Menu::whereKey((int) $midRaw)->lockForUpdate()->first();
                }
                if (! $menuModel && is_string($midRaw) && $midRaw !== '') {
                    $menuModel = Menu::where('slug', $midRaw)->lockForUpdate()->first();
                }
                if (! $menuModel && $menuName !== '') {
                    $menuModel = Menu::whereRaw('LOWER(name) = ?', [strtolower($menuName)])->lockForUpdate()->first();
                }
            } catch (\Throwable $e) {
                /** @var Menu|null $menuModel */
                $menuModel = null;
            }

            if ($menuModel) {
                $idKey = (string) $menuModel->id;
                $currentStock = $menuModel->stock !== null
                    ? (int) $menuModel->stock
                    : (isset($stockMap[$idKey]) ? (int) $stockMap[$idKey] : ($menuModel->is_available ? 25 : 0));

                $newStock = max(0, $currentStock + $qty);
                $isAvailable = $newStock > 0;

                $stockMap[$idKey] = $newStock;
                $updatedStocks[$idKey] = $newStock;

                try {
                    $menuModel->update([
                        'stock' => $newStock,
                        'is_available' => $isAvailable,
                    ]);
                } catch (\Throwable $e) {
                }
            } elseif ($midRaw !== null && (string) $midRaw !== '') {
                $mid = (string) $midRaw;
                $currentStock = isset($stockMap[$mid]) ? (int) $stockMap[$mid] : 25;
                $newStock = max(0, $currentStock + $qty);

                $stockMap[$mid] = $newStock;
                $updatedStocks[$mid] = $newStock;
            }
        }

        $instance->saveStockMap($stockMap);

        return $updatedStocks;
    }

    /**
     * Synchronize the Kasir settings stock map from current Menu records.
     */
    public function syncStockMapFromMenus(): void
    {
        try {
            $stockMap = $this->getStockMap();
            foreach (Menu::all(['id', 'stock', 'is_available']) as $menu) {
                $stockMap[(string) $menu->id] = $menu->stock !== null
                    ? max(0, (int) $menu->stock)
                    : ($menu->is_available ? 25 : 0);
            }
            $this->saveStockMap($stockMap);
        } catch (\Throwable $e) {
        }
    }

    /**
     * Main Kasir POS, QR Scanner, and Order Workspace (/kasir).
     */
    public function index(Request $request): View
    {
        self::ensureDatabaseSchemaAndSync();

        $catalogItems = $this->resolveKasirCatalog();
        $groupedCategories = $this->groupCatalogByCategory($catalogItems);
        $bestSellerItems = $catalogItems
            ->filter(fn (array $item): bool => (bool) ($item['is_best_seller'] ?? false))
            ->values();

        // Menu paling sering dipesan dihilangkan dari tampilan kasir sesuai permintaan
        $popularItems = collect();

        $qrisImageUrl = null;
        try {
            $rawQris = Setting::get('qris_image');
            if (! empty($rawQris) && file_exists(public_path(ltrim($rawQris, '/')))) {
                $qrisImageUrl = asset(ltrim($rawQris, '/'));
            }
        } catch (\Throwable $e) {
            // Fallback cleanly when settings table is unavailable
        }

        $scannedOrder = null;
        $scannedOrderPayload = null;
        $rawCode = trim((string) $request->query('code', ''));
        if ($rawCode !== '') {
            $cleanCode = $this->extractOrderCode($rawCode);
            $scannedOrder = Order::where('code', $cleanCode)->with(['items', 'table'])->first();
            if ($scannedOrder) {
                $scannedOrderPayload = $this->formatOrderForKasir($scannedOrder);
            }
        }

        $recentOrders = collect();
        $recentOrdersPayload = [];
        $tables = collect();
        $todayOrdersCount = 0;
        $todayRevenue = 0;
        $pendingOrdersCount = 0;

        $dbSettings = Setting::pluck('value', 'key');
        $orderModeDineIn = in_array((string) ($dbSettings['order_mode_dine_in'] ?? '1'), ['1', 'true', 'yes'], true);
        if (isset($dbSettings['order_mode_zendo_chat'])) {
            $orderModeZendo = in_array((string) $dbSettings['order_mode_zendo_chat'], ['1', 'true', 'yes'], true);
        } elseif (isset($dbSettings['order_mode_zendo'])) {
            $orderModeZendo = in_array((string) $dbSettings['order_mode_zendo'], ['1', 'true', 'yes'], true);
        } elseif (isset($dbSettings['transaction_mode'])) {
            $orderModeZendo = in_array((string) $dbSettings['transaction_mode'], ['zendo', 'both'], true);
        } else {
            $orderModeZendo = true;
        }
        $orderModeGrabfood = false;

        // Kasir menangani transaksi Makan di Cafe (direct) dan Kurir Zendo (zendo)
        $kasirChannels = [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO];
        $newOrdersCount = 0;

        try {
            $wibTodayRange = $this->getJakartaDayRangeUtc();
            $recentOrders = $this->getRecentOrdersForKasir($kasirChannels);
            $recentOrdersPayload = $recentOrders->map(fn (Order $o): array => $this->formatOrderForKasir($o))->values()->all();
            $tables = Table::orderBy('number')->get();
            $todayOrdersCount = Order::forChannels($kasirChannels)
                ->whereBetween('created_at', $wibTodayRange)
                ->where('status', '!=', 'cancelled')
                ->count();
            $todayRevenue = (int) Order::forChannels($kasirChannels)
                ->whereBetween('created_at', $wibTodayRange)
                ->where('status', '!=', 'cancelled')
                ->sum('total');
            $pendingOrdersCount = $this->countUnpaidOrders($kasirChannels);
            $newOrdersCount = Order::forChannels($kasirChannels)
                ->where('status', 'pending')
                ->whereBetween('created_at', $wibTodayRange)
                ->count();
        } catch (\Throwable $e) {
            // Fallback gracefully if tables are empty
        }

        $host = $request->getHost();
        $port = $request->getPort();
        $scheme = $request->getScheme();

        if (in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            $detectedLanIp = $this->detectLocalNetworkIp();
            if ($detectedLanIp) {
                $host = $detectedLanIp;
            }
        }

        $portSuffix = ($port && ! in_array($port, [80, 443], true)) ? ":{$port}" : '';
        $baseQrUrl = "{$scheme}://{$host}{$portSuffix}/qr/pesanan/";

        $requestedTab = strtolower(trim((string) $request->query('tab', '')));
        $activeTab = match ($requestedTab) {
            'stok', 'stock' => 'stok',
            'pesanan', 'orders' => 'pesanan',
            'riwayat', 'history', 'rekap' => 'riwayat',
            default => 'transaksi',
        };

        $cafeOperatingStatus = self::getCafeOperatingStatus();

        return view('kasir.index', compact(
            'catalogItems',
            'groupedCategories',
            'bestSellerItems',
            'popularItems',
            'qrisImageUrl',
            'scannedOrder',
            'scannedOrderPayload',
            'recentOrders',
            'recentOrdersPayload',
            'tables',
            'todayOrdersCount',
            'todayRevenue',
            'pendingOrdersCount',
            'newOrdersCount',
            'host',
            'portSuffix',
            'scheme',
            'baseQrUrl',
            'activeTab',
            'orderModeDineIn',
            'orderModeZendo',
            'orderModeGrabfood',
            'cafeOperatingStatus'
        ));
    }

    /**
     * Store or settle an order from the Kasir Transaksi workspace with strict server-side validation.
     */
    public function storeOrder(Request $request): JsonResponse
    {
        self::ensureDatabaseSchemaAndSync();

        $cafeStatus = self::getCafeOperatingStatus();
        if (! $cafeStatus['can_transact']) {
            $closedMessage = $cafeStatus['is_grace_period']
                ? "Kafe sudah tutup pukul {$cafeStatus['close_time']} WIB. Transaksi baru dikunci; masa toleransi {$cafeStatus['grace_minutes']} menit hanya untuk menyelesaikan pesanan aktif di Tab Pesanan hingga {$cafeStatus['grace_end_time']} WIB."
                : $cafeStatus['status_message'];

            return response()->json([
                'success' => false,
                'code' => 'CAFE_CLOSED',
                'message' => $closedMessage,
                'cafe_status' => $cafeStatus,
            ], 422);
        }

        $validated = $request->validate([
            'source_order_id' => ['nullable', 'integer'],
            'customer_name' => ['nullable', 'string', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'order_type' => ['nullable', 'string', 'in:dine_in,take_away'],
            'order_channel' => ['nullable', 'string', 'in:direct,zendo'],
            'service_type' => ['nullable', 'string', 'in:dine_in,takeaway'],
            'barcode_type' => ['nullable', 'string', 'in:qr,barcode'],
            'table_no' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', 'string', 'in:cash,qris'],
            'payment_status' => ['nullable', 'string', 'in:paid,unpaid'],
            'cash_received' => ['nullable', 'integer', 'min:0'],
            'qris_verified' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['nullable'],
            'items.*.menu_name' => ['required', 'string', 'max:255'],
            'items.*.unit_price' => ['required', 'integer', 'min:0'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
            'items.*.options' => ['nullable', 'array'],
            'items.*.notes' => ['nullable', 'string', 'max:100'],
            'items.*.item_notes' => ['nullable', 'string', 'max:255'],
        ], [
            'order_channel.in' => 'Jenis transaksi hanya mendukung Makan di Cafe atau Zendo.',
            'service_type.in' => 'Pilihan layanan hanya mendukung Makan di Tempat atau Bawa Pulang.',
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'payment_method.in' => 'Metode pembayaran hanya mendukung Cash atau QRIS.',
            'items.required' => 'Keranjang masih kosong. Pilih minimal 1 menu.',
            'items.min' => 'Keranjang masih kosong. Pilih minimal 1 menu.',
            'items.*.qty.min' => 'Jumlah menu minimal 1.',
            'items.*.qty.integer' => 'Jumlah menu harus berupa angka bulat.',
            'items.*.notes.max' => 'Catatan item maksimal 100 karakter.',
        ]);

        $orderChannel = strtolower((string) ($validated['order_channel'] ?? Order::CHANNEL_DIRECT));
        if (! in_array($orderChannel, [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis transaksi hanya mendukung Makan di Cafe atau Zendo.',
            ], 422);
        }

        $paymentMethod = strtolower((string) $validated['payment_method']);
        $paymentStatus = strtolower((string) ($validated['payment_status'] ?? 'paid'));

        if ($paymentMethod === 'qris' && $paymentStatus === 'paid' && $request->has('qris_verified') && ! $request->boolean('qris_verified')) {
            return response()->json([
                'success' => false,
                'message' => 'Centang "Saya sudah cek pembayaran masuk" terlebih dahulu.',
            ], 422);
        }

        $barcodeType = $orderChannel === Order::CHANNEL_DIRECT
            ? (($validated['barcode_type'] ?? Order::BARCODE_QR) === Order::BARCODE_LINEAR ? Order::BARCODE_LINEAR : Order::BARCODE_QR)
            : null;

        $defaultCustomerName = $orderChannel === Order::CHANNEL_ZENDO ? 'Kurir Zendo' : 'Pelanggan Cafe';
        $customerName = trim((string) ($validated['customer_name'] ?? '')) ?: $defaultCustomerName;
        $customerPhone = trim((string) ($validated['customer_phone'] ?? '')) ?: '-';
        $orderType = $orderChannel === Order::CHANNEL_DIRECT
            ? (string) ($validated['order_type'] ?? 'dine_in')
            : 'take_away';
        $serviceType = null;
        if ($orderChannel === Order::CHANNEL_DIRECT) {
            $serviceType = (string) ($validated['service_type'] ?? Order::SERVICE_DINE_IN);
            if (! in_array($serviceType, [Order::SERVICE_DINE_IN, Order::SERVICE_TAKEAWAY], true)) {
                $serviceType = Order::SERVICE_DINE_IN;
            }
        }
        $tableNo = ($orderChannel === Order::CHANNEL_DIRECT && $serviceType !== Order::SERVICE_TAKEAWAY)
            ? trim((string) ($validated['table_no'] ?? ''))
            : '';
        $rawNotes = trim((string) ($validated['notes'] ?? ''));
        $sourceOrderId = ! empty($validated['source_order_id']) ? (int) $validated['source_order_id'] : null;

        $stockMap = $this->getStockMap();
        $hasCashColumns = Schema::hasColumn('orders', 'cash_received') && Schema::hasColumn('orders', 'change_amount');
        $hasChannelColumn = Schema::hasColumn('orders', 'order_channel');
        $hasBarcodeColumn = Schema::hasColumn('orders', 'barcode_type');
        $hasServiceTypeColumn = Schema::hasColumn('orders', 'service_type');

        try {
            $txResult = DB::transaction(function () use (
                $validated,
                $sourceOrderId,
                $defaultCustomerName,
                $customerName,
                $customerPhone,
                $orderType,
                $orderChannel,
                $serviceType,
                $barcodeType,
                $tableNo,
                $rawNotes,
                $paymentMethod,
                $paymentStatus,
                $stockMap,
                $hasCashColumns,
                $hasChannelColumn,
                $hasBarcodeColumn,
                $hasServiceTypeColumn
            ): array {
                /** @var Order|null $existingOrder */
                $existingOrder = null;
                $oldQtyByMenuId = [];
                $oldQtyByFallbackKey = [];

                if ($sourceOrderId !== null) {
                    $existingOrder = Order::with('items')->lockForUpdate()->find($sourceOrderId);
                    if (! $existingOrder) {
                        return [
                            'error' => true,
                            'status' => 404,
                            'message' => 'Pesanan dari barcode tidak ditemukan.',
                        ];
                    }
                    if ($existingOrder->payment_status === 'paid') {
                        return [
                            'error' => true,
                            'status' => 422,
                            'message' => "Pesanan #{$existingOrder->code} sudah dibayar sebelumnya.",
                        ];
                    }
                    if ($existingOrder->status === 'cancelled') {
                        return [
                            'error' => true,
                            'status' => 422,
                            'message' => "Pesanan #{$existingOrder->code} sudah dibatalkan.",
                        ];
                    }

                    foreach ($existingOrder->items as $oldItem) {
                        if ($oldItem->menu_id !== null) {
                            $oldQtyByMenuId[(int) $oldItem->menu_id] = ($oldQtyByMenuId[(int) $oldItem->menu_id] ?? 0) + (int) $oldItem->qty;
                        }
                    }
                }

                // Step 1: Resolve & lock every referenced DB Menu and aggregate requested quantities
                $lockedMenus = [];
                $requestedQtyByMenuId = [];
                $requestedQtyByFallbackKey = [];
                $resolvedRows = [];

                foreach ($validated['items'] as $item) {
                    $midRaw = $item['menu_id'] ?? null;
                    $menuName = trim((string) $item['menu_name']);
                    $qty = (int) $item['qty'];
                    $submittedUnitPrice = (int) $item['unit_price'];
                    $rawOptions = is_array($item['options'] ?? null) ? $item['options'] : [];

                    /** @var Menu|null $menuModel */
                    $menuModel = null;
                    if (is_numeric($midRaw)) {
                        $midInt = (int) $midRaw;
                        if (array_key_exists($midInt, $lockedMenus)) {
                            $menuModel = $lockedMenus[$midInt];
                        } else {
                            $menuModel = Menu::whereKey($midInt)->lockForUpdate()->first();
                            if ($menuModel) {
                                $lockedMenus[$menuModel->id] = $menuModel;
                            }
                        }
                    }
                    if (! $menuModel && is_string($midRaw) && $midRaw !== '') {
                        $foundBySlug = Menu::where('slug', $midRaw)->lockForUpdate()->first();
                        if ($foundBySlug) {
                            $menuModel = $lockedMenus[$foundBySlug->id] ?? $foundBySlug;
                            $lockedMenus[$menuModel->id] = $menuModel;
                        }
                    }
                    if (! $menuModel && $menuName !== '') {
                        $foundByName = Menu::whereRaw('LOWER(name) = ?', [strtolower($menuName)])->lockForUpdate()->first();
                        if ($foundByName) {
                            $menuModel = $lockedMenus[$foundByName->id] ?? $foundByName;
                            $lockedMenus[$menuModel->id] = $menuModel;
                        }
                    }

                    $optionsExtra = 0;
                    foreach ($rawOptions as $opt) {
                        if (is_array($opt) && isset($opt['price']) && is_numeric($opt['price'])) {
                            $optionsExtra += max(0, (int) $opt['price']);
                        }
                    }

                    if ($menuModel) {
                        $requestedQtyByMenuId[$menuModel->id] = ($requestedQtyByMenuId[$menuModel->id] ?? 0) + $qty;
                        $unitPrice = (int) $menuModel->price > 0
                            ? ((int) $menuModel->price + $optionsExtra)
                            : $submittedUnitPrice;
                        $resolvedName = $menuModel->name;
                    } else {
                        $fallbackKey = ($midRaw !== null && (string) $midRaw !== '') ? (string) $midRaw : null;
                        if ($fallbackKey !== null) {
                            $requestedQtyByFallbackKey[$fallbackKey] = ($requestedQtyByFallbackKey[$fallbackKey] ?? 0) + $qty;
                        }
                        $unitPrice = $submittedUnitPrice;
                        $resolvedName = $menuName;
                    }

                    $rawItemNote = (string) ($item['notes'] ?? ($item['item_notes'] ?? ''));
                    $cleanItemNote = mb_substr(strip_tags(trim($rawItemNote)), 0, 100);
                    $storedItemNote = $cleanItemNote !== '' ? $cleanItemNote : null;
                    $storedOptions = $this->normalizeOrderItemOptions($rawOptions, $cleanItemNote);

                    $resolvedRows[] = [
                        'menu_id' => $menuModel?->id,
                        'fallback_key' => $menuModel ? null : (($midRaw !== null && (string) $midRaw !== '') ? (string) $midRaw : null),
                        'menu_name' => $resolvedName,
                        'unit_price' => $unitPrice,
                        'qty' => $qty,
                        'options' => $storedOptions,
                        'notes' => $storedItemNote,
                        'line_total' => $unitPrice * $qty,
                    ];
                }

                // Step 2: Validate stock strictly on server before writing anything
                foreach ($requestedQtyByMenuId as $midInt => $totalRequestedQty) {
                    $menuModel = $lockedMenus[$midInt];
                    $idKey = (string) $midInt;
                    $currentStock = $menuModel->stock !== null
                        ? (int) $menuModel->stock
                        : (array_key_exists($idKey, $stockMap) ? (int) $stockMap[$idKey] : ($menuModel->is_available ? 25 : 0));
                    $previouslyHeldQty = $oldQtyByMenuId[$midInt] ?? 0;
                    $availableStock = $currentStock + $previouslyHeldQty;

                    if ((! $menuModel->is_available && $previouslyHeldQty === 0) || $availableStock <= 0) {
                        return [
                            'error' => true,
                            'status' => 422,
                            'message' => "{$menuModel->name} sedang habis.",
                        ];
                    }

                    if ($totalRequestedQty > $availableStock) {
                        return [
                            'error' => true,
                            'status' => 422,
                            'message' => "Stok {$menuModel->name} tersisa {$availableStock}, tidak cukup untuk {$totalRequestedQty} pesanan.",
                        ];
                    }
                }

                foreach ($requestedQtyByFallbackKey as $fbKey => $totalRequestedQty) {
                    if (array_key_exists($fbKey, $stockMap)) {
                        $availableStock = (int) $stockMap[$fbKey] + ($oldQtyByFallbackKey[$fbKey] ?? 0);
                        if ($availableStock <= 0) {
                            return [
                                'error' => true,
                                'status' => 422,
                                'message' => 'Menu yang dipilih sedang habis.',
                            ];
                        }
                        if ($totalRequestedQty > $availableStock) {
                            return [
                                'error' => true,
                                'status' => 422,
                                'message' => "Stok menu tersisa {$availableStock}, tidak cukup untuk {$totalRequestedQty} pesanan.",
                            ];
                        }
                    }
                }

                // Step 3: Calculate total and validate cash_received strictly on server
                $subtotal = (int) collect($resolvedRows)->sum('line_total');
                $deliveryFee = $existingOrder ? $existingOrder->effective_delivery_fee : 0;
                $grandTotal = $subtotal + $deliveryFee;
                $payableTotal = ($existingOrder && $existingOrder->isZendo()) ? $subtotal : $grandTotal;

                if ($paymentMethod === 'cash' && $paymentStatus === 'paid') {
                    if (! array_key_exists('cash_received', $validated) || $validated['cash_received'] === null) {
                        return [
                            'error' => true,
                            'status' => 422,
                            'message' => 'Masukkan jumlah uang diterima terlebih dahulu.',
                        ];
                    }

                    $cashReceived = (int) $validated['cash_received'];
                    if ($cashReceived < $payableTotal) {
                        $shortfall = number_format($payableTotal - $cashReceived, 0, ',', '.');

                        return [
                            'error' => true,
                            'status' => 422,
                            'message' => "Uang kurang Rp {$shortfall}.",
                        ];
                    }

                    $changeAmount = $cashReceived - $payableTotal;
                } else {
                    $cashReceived = $paymentStatus === 'paid' ? $payableTotal : 0;
                    $changeAmount = 0;
                }

                // Step 4: Resolve table_id if table number was provided
                if ($serviceType === Order::SERVICE_TAKEAWAY) {
                    $tableId = null;
                    $resolvedTableNo = '';
                } else {
                    $tableId = $existingOrder?->table_id;
                    $resolvedTableNo = $tableNo !== '' ? $tableNo : ($existingOrder?->table?->number ?? (string) data_get($existingOrder?->form_data, 'table_no', ''));
                    if ($orderChannel === Order::CHANNEL_DIRECT && $resolvedTableNo !== '') {
                        $matchedTable = Table::where('number', $resolvedTableNo)->first();
                        if ($matchedTable) {
                            $tableId = $matchedTable->id;
                        }
                    }
                }

                // Step 5: Persist Order (update existing scanned barcode order OR create new order)
                if ($existingOrder) {
                    $existingFormData = is_array($existingOrder->form_data) ? $existingOrder->form_data : [];
                    $existingFormData['channel'] = $existingOrder->channel;
                    $existingFormData['source'] = $existingFormData['source'] ?? 'barcode_kasir';
                    $existingFormData['service_type'] = $serviceType;
                    if ($serviceType === Order::SERVICE_TAKEAWAY) {
                        $existingFormData['table_no'] = null;
                    } elseif ($resolvedTableNo !== '') {
                        $existingFormData['table_no'] = $resolvedTableNo;
                    }
                    if ($paymentStatus === 'paid') {
                        $existingFormData['cash_received'] = $cashReceived;
                        $existingFormData['change_amount'] = $changeAmount;
                    }

                    $orderUpdates = [
                        'customer_name' => $customerName !== $defaultCustomerName ? $customerName : $existingOrder->customer_name,
                        'table_id' => $tableId,
                        'subtotal' => $subtotal,
                        'delivery_fee' => $deliveryFee,
                        'total' => $grandTotal,
                        'payment_method' => $paymentMethod,
                        'payment_status' => $paymentStatus,
                        'status' => 'pending',
                        'form_data' => $existingFormData,
                    ];

                    if ($hasServiceTypeColumn) {
                        $orderUpdates['service_type'] = $serviceType;
                    }
                    if ($hasCashColumns) {
                        $orderUpdates['cash_received'] = $paymentStatus === 'paid' ? $cashReceived : null;
                        $orderUpdates['change_amount'] = $paymentStatus === 'paid' ? $changeAmount : null;
                    }

                    $existingOrder->update($orderUpdates);
                    $existingOrder->items()->delete();

                    foreach ($resolvedRows as $row) {
                        OrderItem::create([
                            'order_id' => $existingOrder->id,
                            'menu_id' => $row['menu_id'],
                            'menu_name' => $row['menu_name'],
                            'unit_price' => $row['unit_price'],
                            'qty' => $row['qty'],
                            'options' => $row['options'],
                            'notes' => $row['notes'] ?? null,
                            'line_total' => $row['line_total'],
                        ]);
                    }

                    $existingOrder->refresh();
                    $order = $existingOrder->load(['items', 'table']);
                } else {
                    $noteParts = [];
                    if ($orderChannel === Order::CHANNEL_ZENDO) {
                        $noteParts[] = '[KURIR ZENDO] [KASIR ZENDO]';
                    } elseif ($serviceType === Order::SERVICE_TAKEAWAY) {
                        $noteParts[] = '[Bawa Pulang / Take Away]';
                    } elseif ($resolvedTableNo !== '') {
                        $noteParts[] = "[Nomor Meja: {$resolvedTableNo}]";
                    }
                    if ($rawNotes !== '') {
                        $noteParts[] = $rawNotes;
                    }
                    $storedNotes = count($noteParts) > 0 ? implode(' | ', $noteParts) : null;

                    $date = Carbon::now()->format('Ymd');
                    $count = Order::whereDate('created_at', today())->count() + 1;
                    $code = 'NCM-'.$date.'-'.str_pad((string) $count, 3, '0', STR_PAD_LEFT);

                    while (Order::where('code', $code)->exists()) {
                        $count++;
                        $code = 'NCM-'.$date.'-'.str_pad((string) $count, 3, '0', STR_PAD_LEFT);
                    }

                    $formData = array_filter([
                        'channel' => $orderChannel,
                        'service_type' => $serviceType,
                        'barcode_type' => $barcodeType,
                        'source' => 'kasir',
                        'table_no' => $orderChannel === Order::CHANNEL_DIRECT && $serviceType !== Order::SERVICE_TAKEAWAY && $resolvedTableNo !== '' ? $resolvedTableNo : null,
                        'cash_received' => $paymentStatus === 'paid' ? $cashReceived : null,
                        'change_amount' => $paymentStatus === 'paid' ? $changeAmount : null,
                    ], static fn (mixed $v): bool => $v !== null);

                    $orderPayload = [
                        'code' => $code,
                        'customer_name' => $customerName,
                        'customer_phone' => $customerPhone,
                        'order_type' => $orderType,
                        'table_id' => $tableId,
                        'notes' => $storedNotes,
                        'form_data' => $formData !== [] ? $formData : null,
                        'subtotal' => $subtotal,
                        'total' => $grandTotal,
                        'payment_method' => $paymentMethod,
                        'payment_status' => $paymentStatus,
                        // Pesanan baru yang sudah dibayar masuk ke menu Pesanan dengan status "Baru" (pending)
                        'status' => 'pending',
                    ];

                    if ($hasServiceTypeColumn) {
                        $orderPayload['service_type'] = $serviceType;
                    }
                    if ($hasChannelColumn) {
                        $orderPayload['order_channel'] = $orderChannel;
                    }
                    if ($hasBarcodeColumn) {
                        $orderPayload['barcode_type'] = $barcodeType;
                    }
                    if ($hasCashColumns) {
                        $orderPayload['cash_received'] = $paymentStatus === 'paid' ? $cashReceived : null;
                        $orderPayload['change_amount'] = $paymentStatus === 'paid' ? $changeAmount : null;
                    }

                    $order = Order::create($orderPayload);

                    foreach ($resolvedRows as $row) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'menu_id' => $row['menu_id'],
                            'menu_name' => $row['menu_name'],
                            'unit_price' => $row['unit_price'],
                            'qty' => $row['qty'],
                            'options' => $row['options'],
                            'notes' => $row['notes'] ?? null,
                            'line_total' => $row['line_total'],
                        ]);
                    }

                    $order->refresh();
                    $order->load(['items', 'table']);
                }

                // Step 6: Atomically update stock on locked Menu rows (applying exact delta for scanned orders)
                $updatedStocks = [];
                $allAffectedMenuIds = array_unique(array_merge(array_keys($oldQtyByMenuId), array_keys($requestedQtyByMenuId)));

                foreach ($allAffectedMenuIds as $midInt) {
                    $menuModel = $lockedMenus[$midInt] ?? Menu::whereKey($midInt)->lockForUpdate()->first();
                    if (! $menuModel) {
                        continue;
                    }

                    $idKey = (string) $midInt;
                    $currentStock = $menuModel->stock !== null
                        ? (int) $menuModel->stock
                        : (array_key_exists($idKey, $stockMap) ? (int) $stockMap[$idKey] : ($menuModel->is_available ? 25 : 0));

                    $oldQty = $oldQtyByMenuId[$midInt] ?? 0;
                    $newQty = $requestedQtyByMenuId[$midInt] ?? 0;
                    $newStock = max(0, $currentStock + $oldQty - $newQty);
                    $isAvailable = $newStock > 0;

                    $menuModel->update([
                        'stock' => $newStock,
                        'is_available' => $isAvailable,
                    ]);

                    $stockMap[$idKey] = $newStock;
                    $updatedStocks[$idKey] = $newStock;
                }

                foreach ($requestedQtyByFallbackKey as $fbKey => $newQty) {
                    $currentStock = array_key_exists($fbKey, $stockMap) ? (int) $stockMap[$fbKey] : 25;
                    $newStock = max(0, $currentStock - $newQty);
                    $stockMap[$fbKey] = $newStock;
                    $updatedStocks[$fbKey] = $newStock;
                }

                $this->saveStockMap($stockMap);

                return [
                    'error' => false,
                    'order' => $order,
                    'table_no' => $resolvedTableNo,
                    'cash_received' => $cashReceived,
                    'change_amount' => $changeAmount,
                    'updated_stocks' => $updatedStocks,
                ];
            });
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi gagal disimpan. Silakan coba lagi.',
            ], 500);
        }

        if (! empty($txResult['error'])) {
            return response()->json([
                'success' => false,
                'message' => (string) $txResult['message'],
            ], (int) ($txResult['status'] ?? 422));
        }

        /** @var Order $order */
        $order = $txResult['order'];
        $resolvedTableNo = (string) $txResult['table_no'];
        $cashReceived = (int) $txResult['cash_received'];
        $changeAmount = (int) $txResult['change_amount'];
        $updatedStocks = (array) $txResult['updated_stocks'];

        $kasirChannels = [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO];
        $wibTodayRange = $this->getJakartaDayRangeUtc();
        $todayOrdersCount = Order::forChannels($kasirChannels)->whereBetween('created_at', $wibTodayRange)->where('status', '!=', 'cancelled')->count();
        $todayRevenue = (int) Order::forChannels($kasirChannels)->whereBetween('created_at', $wibTodayRange)->where('status', '!=', 'cancelled')->sum('total');
        $pendingOrdersCount = $this->countUnpaidOrders($kasirChannels);
        $newOrdersCount = Order::forChannels($kasirChannels)->where('status', 'pending')->whereBetween('created_at', $wibTodayRange)->count();

        $host = $request->getHost();
        $port = $request->getPort();
        $scheme = $request->getScheme();
        if (in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            $detectedLanIp = $this->detectLocalNetworkIp();
            if ($detectedLanIp) {
                $host = $detectedLanIp;
            }
        }
        $portSuffix = ($port && ! in_array($port, [80, 443], true)) ? ":{$port}" : '';
        $qrUrl = $order->uses_barcode ? "{$scheme}://{$host}{$portSuffix}/qr/pesanan/{$order->code}" : null;

        $formattedOrder = $this->formatOrderForKasir($order);
        $formattedOrder['table_no'] = $order->service_type === Order::SERVICE_TAKEAWAY ? null : ($resolvedTableNo ?: null);
        $formattedOrder['cash_received'] = $cashReceived;
        $formattedOrder['change_amount'] = $changeAmount;

        return response()->json([
            'success' => true,
            'message' => "Berhasil! Pesanan #{$order->code} masuk ke menu Pesanan",
            'order' => $formattedOrder,
            'qr_url' => $qrUrl,
            'slip_url' => $order->uses_barcode
                ? route('nucomu.order.slip', [
                    'code' => $order->code,
                    'method' => 'kasir',
                    'barcode_mode' => $order->effective_barcode_type ?? Order::BARCODE_QR,
                ])
                : null,
            'receipt_url' => route('kasir.orders.receipt', $order->id),
            'stocks' => $updatedStocks,
            'cafe_status' => $cafeStatus,
            'stats' => [
                'today_orders_count' => $todayOrdersCount,
                'today_revenue' => $todayRevenue,
                'pending_orders_count' => $pendingOrdersCount,
                'new_orders_count' => $newOrdersCount,
            ],
        ]);
    }

    /**
     * Control and update menu item stock & availability directly from Kasir (/kasir/stok) and sync to DB + Admin.
     */
    public function updateStock(Request $request): JsonResponse
    {
        self::ensureDatabaseSchemaAndSync();

        $validated = $request->validate([
            'menu_id' => ['required'],
            'stock' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'delta' => ['nullable', 'integer', 'min:-999', 'max:999'],
            'is_available' => ['nullable', 'boolean'],
            'toggle' => ['nullable', 'boolean'],
        ], [
            'menu_id.required' => 'Menu belum dipilih.',
            'stock.integer' => 'Jumlah stok harus angka bulat.',
            'stock.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'stock.max' => 'Jumlah stok paling banyak 9999.',
            'delta.integer' => 'Perubahan stok harus angka bulat.',
        ]);

        $menuId = (string) $validated['menu_id'];
        $stockMap = $this->getStockMap();
        $menuModel = is_numeric($menuId)
            ? Menu::find((int) $menuId)
            : Menu::where('slug', $menuId)->first();

        $currentAvailable = $menuModel
            ? (bool) $menuModel->is_available
            : ((int) ($stockMap[$menuId] ?? 25) > 0);

        if (array_key_exists('stock', $validated) && $validated['stock'] !== null) {
            $newStock = max(0, (int) $validated['stock']);
            $isAvailable = $newStock > 0;
        } elseif (! empty($validated['toggle'])) {
            $isAvailable = ! $currentAvailable;
            $newStock = $isAvailable ? 25 : 0;
        } elseif (array_key_exists('is_available', $validated) && $validated['is_available'] !== null) {
            $isAvailable = (bool) $validated['is_available'];
            $newStock = $isAvailable ? 25 : 0;
        } elseif (array_key_exists('delta', $validated) && $validated['delta'] !== null) {
            $currentStock = $menuModel && $menuModel->stock !== null
                ? (int) $menuModel->stock
                : (int) ($stockMap[$menuId] ?? ($currentAvailable ? 25 : 0));
            $newStock = max(0, $currentStock + (int) $validated['delta']);
            $isAvailable = $newStock > 0;
        } else {
            $isAvailable = $currentAvailable;
            $newStock = $isAvailable ? 25 : 0;
        }

        $stockMap[$menuId] = $newStock;
        $this->saveStockMap($stockMap);

        $menuName = 'Menu';
        if ($menuModel) {
            $menuModel->update([
                'stock' => $newStock,
                'is_available' => $isAvailable,
            ]);
            $menuName = $menuModel->name;
        }

        return response()->json([
            'success' => true,
            'message' => $isAvailable
                ? "Status {$menuName} diubah menjadi TERSEDIA (Tersinkron ke DB & Admin)."
                : "Status {$menuName} diubah menjadi HABIS (Tersinkron ke DB & Admin).",
            'name' => $menuName,
            'menu_id' => is_numeric($menuId) ? (int) $menuId : $menuId,
            'stock' => $newStock,
            'is_available' => $isAvailable,
        ]);
    }

    /**
     * Live DB synchronization endpoint (/kasir/sinkron) so Kasir stays 100% synced with Admin & Customer Web orders.
     */
    public function syncData(): JsonResponse
    {
        self::ensureDatabaseSchemaAndSync();

        $catalogItems = $this->resolveKasirCatalog();
        $stocks = [];
        foreach ($catalogItems as $item) {
            $isAvail = (bool) $item['is_available'] && (int) $item['stock'] > 0;
            $stocks[(string) $item['id']] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'stock' => (int) $item['stock'],
                'is_available' => $isAvail,
            ];
        }

        $kasirChannels = [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO];
        $todayOrdersCount = 0;
        $todayRevenue = 0;
        $pendingOrdersCount = 0;
        $newOrdersCount = 0;
        $recentOrders = [];

        try {
            $wibTodayRange = $this->getJakartaDayRangeUtc();
            $todayOrdersCount = Order::forChannels($kasirChannels)->whereBetween('created_at', $wibTodayRange)->where('status', '!=', 'cancelled')->count();
            $todayRevenue = (int) Order::forChannels($kasirChannels)->whereBetween('created_at', $wibTodayRange)
                ->where('status', '!=', 'cancelled')
                ->sum('total');
            $pendingOrdersCount = $this->countUnpaidOrders($kasirChannels);
            $newOrdersCount = Order::forChannels($kasirChannels)->where('status', 'pending')->whereBetween('created_at', $wibTodayRange)->count();

            $recentOrderModels = $this->getRecentOrdersForKasir($kasirChannels);

            /** @var array<int, array<string, mixed>> $recentOrders */
            $recentOrders = $recentOrderModels
                ->map(fn (Order $o): array => $this->formatOrderForKasir($o))
                ->values()
                ->all();
        } catch (\Throwable $e) {
        }

        return response()->json([
            'success' => true,
            'stats' => [
                'today_orders_count' => $todayOrdersCount,
                'today_revenue' => $todayRevenue,
                'pending_orders_count' => $pendingOrdersCount,
                'new_orders_count' => $newOrdersCount,
            ],
            'stocks' => $stocks,
            'recent_orders' => $recentOrders,
            'cafe_status' => self::getCafeOperatingStatus(),
            'channel_config' => [
                'direct' => true,
                'zendo' => true,
                'grab' => false,
            ],
        ]);
    }

    /**
     * Lookup an order by QR code string or order code (AJAX or GET redirect).
     */
    public function lookupOrder(Request $request): JsonResponse|RedirectResponse
    {
        $rawCode = trim((string) $request->input('code', ''));
        $cleanCode = $this->extractOrderCode($rawCode);

        if ($cleanCode === '') {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Masukkan atau scan kode pesanan terlebih dahulu.',
                ], 422);
            }

            return redirect()->route('kasir.index', ['tab' => 'transaksi']);
        }

        $order = Order::where('code', $cleanCode)->with(['items', 'table'])->first();

        if (! $order) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "Pesanan dengan kode {$cleanCode} tidak ditemukan.",
                ], 404);
            }

            return redirect()->route('kasir.index', ['tab' => 'transaksi', 'code' => $cleanCode]);
        }

        if ($request->expectsJson()) {
            $host = $request->getHost();
            $port = $request->getPort();
            $scheme = $request->getScheme();
            $portSuffix = ($port && ! in_array($port, [80, 443], true)) ? ":{$port}" : '';

            return response()->json([
                'success' => true,
                'order' => $this->formatOrderForKasir($order),
                'qr_url' => $order->uses_barcode ? "{$scheme}://{$host}{$portSuffix}/qr/pesanan/{$order->code}" : null,
                'receipt_url' => route('kasir.orders.receipt', $order->id),
                'status_url' => route('kasir.orders.status', $order->id),
                'update_items_url' => route('kasir.orders.updateItems', $order->id),
            ]);
        }

        return redirect()->route('kasir.index', ['tab' => 'transaksi', 'code' => $order->code]);
    }

    /**
     * Edit items of a pending, unpaid order directly from Kasir (e.g., when a Zendo courier arrives with customer revisions).
     */
    public function updateOrderItems(Request $request, Order $order): JsonResponse
    {
        self::ensureDatabaseSchemaAndSync();

        $cafeStatus = self::getCafeOperatingStatus();
        if (! $cafeStatus['can_update_order_status']) {
            return response()->json([
                'success' => false,
                'code' => 'CAFE_FULLY_CLOSED',
                'message' => $cafeStatus['status_message'],
                'cafe_status' => $cafeStatus,
            ], 422);
        }

        $order->load(['items', 'table']);

        if (! $order->canBeEditedAtKasir()) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan yang sudah dibayar, selesai, atau dibatalkan tidak dapat diubah.',
            ], 422);
        }

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['nullable'],
            'items.*.menu_name' => ['required', 'string', 'max:255'],
            'items.*.unit_price' => ['required', 'integer', 'min:0'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
            'items.*.options' => ['nullable', 'array'],
            'items.*.notes' => ['nullable', 'string', 'max:100'],
            'items.*.item_notes' => ['nullable', 'string', 'max:255'],
            'mark_completed_paid' => ['nullable', 'boolean'],
            'mark_processing_paid' => ['nullable', 'boolean'],
            'payment_method' => ['nullable', 'string', 'in:cash,qris,transfer'],
        ], [
            'items.required' => 'Pesanan harus memiliki minimal 1 item menu.',
            'items.min' => 'Pesanan harus memiliki minimal 1 item menu.',
            'items.*.notes.max' => 'Catatan item maksimal 100 karakter.',
        ]);

        $markCompletedPaid = $request->boolean('mark_completed_paid') || $request->boolean('mark_processing_paid');

        $txEditResult = DB::transaction(function () use ($order, $validated, $markCompletedPaid): array {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::with(['items', 'table'])->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! $lockedOrder->canBeEditedAtKasir()) {
                return [
                    'error' => true,
                    'status' => 422,
                    'message' => 'Pesanan yang sudah dibayar, selesai, atau dibatalkan tidak dapat diubah.',
                ];
            }

            $oldQtyByMenuId = [];
            $oldItemsPayload = [];
            $lockedMenus = [];

            foreach ($lockedOrder->items as $existingItem) {
                if ($existingItem->menu_id !== null) {
                    $midInt = (int) $existingItem->menu_id;
                    $oldQtyByMenuId[$midInt] = ($oldQtyByMenuId[$midInt] ?? 0) + (int) $existingItem->qty;
                    if (! isset($lockedMenus[$midInt])) {
                        $m = Menu::whereKey($midInt)->lockForUpdate()->first();
                        if ($m) {
                            $lockedMenus[$midInt] = $m;
                        }
                    }
                }
                $oldItemsPayload[] = [
                    'menu_id' => $existingItem->menu_id,
                    'menu_name' => $existingItem->menu_name,
                    'qty' => (int) $existingItem->qty,
                ];
            }

            $subtotal = 0;
            $normalizedItems = [];
            $newQtyByMenuId = [];

            foreach ($validated['items'] as $item) {
                $menuIdVal = $item['menu_id'] ?? null;
                $menuName = trim((string) $item['menu_name']);
                $qty = (int) $item['qty'];
                $unitPrice = (int) $item['unit_price'];

                /** @var Menu|null $menuModel */
                $menuModel = null;
                if (is_numeric($menuIdVal)) {
                    $midInt = (int) $menuIdVal;
                    $menuModel = $lockedMenus[$midInt] ?? Menu::whereKey($midInt)->lockForUpdate()->first();
                    if ($menuModel) {
                        $lockedMenus[$menuModel->id] = $menuModel;
                    }
                }
                if (! $menuModel && $menuName !== '') {
                    $menuModel = Menu::whereRaw('LOWER(name) = ?', [strtolower($menuName)])->lockForUpdate()->first();
                    if ($menuModel) {
                        $lockedMenus[$menuModel->id] = $menuModel;
                    }
                }

                if ($menuModel) {
                    $oldQtyForMenu = $oldQtyByMenuId[$menuModel->id] ?? 0;
                    $currentStock = $menuModel->stock !== null ? (int) $menuModel->stock : ($menuModel->is_available ? 25 : 0);

                    if ($oldQtyForMenu === 0 && (! $menuModel->is_available || $currentStock <= 0)) {
                        return [
                            'error' => true,
                            'status' => 422,
                            'message' => "Menu '{$menuModel->name}' sedang habis dan tidak dapat ditambahkan.",
                        ];
                    }

                    $newQtyByMenuId[$menuModel->id] = ($newQtyByMenuId[$menuModel->id] ?? 0) + $qty;
                    if ($newQtyByMenuId[$menuModel->id] > ($currentStock + $oldQtyForMenu)) {
                        return [
                            'error' => true,
                            'status' => 422,
                            'message' => "Stok '{$menuModel->name}' tidak mencukupi.",
                        ];
                    }

                    $validMenuId = $menuModel->id;
                    $menuName = $menuModel->name;
                    if ($unitPrice <= 0 && (int) $menuModel->price > 0) {
                        $unitPrice = (int) $menuModel->price;
                    }
                } else {
                    $validMenuId = null;
                }

                $rawItemNote = (string) ($item['notes'] ?? ($item['item_notes'] ?? ''));
                $cleanItemNote = mb_substr(strip_tags(trim($rawItemNote)), 0, 100);
                $storedItemNote = $cleanItemNote !== '' ? $cleanItemNote : null;

                $storedOptions = $this->normalizeOrderItemOptions(
                    is_array($item['options'] ?? null) ? $item['options'] : [],
                    $cleanItemNote
                );

                $lineTotal = $unitPrice * $qty;
                $subtotal += $lineTotal;

                $normalizedItems[] = [
                    'menu_id' => $validMenuId,
                    'menu_name' => $menuName,
                    'unit_price' => $unitPrice,
                    'qty' => $qty,
                    'options' => $storedOptions,
                    'notes' => $storedItemNote,
                    'line_total' => $lineTotal,
                ];
            }

            $deliveryFee = $lockedOrder->effective_delivery_fee;
            $grandTotal = $subtotal + $deliveryFee;

            $lockedOrder->items()->delete();

            foreach ($normalizedItems as $item) {
                OrderItem::create([
                    'order_id' => $lockedOrder->id,
                    'menu_id' => $item['menu_id'],
                    'menu_name' => $item['menu_name'],
                    'unit_price' => $item['unit_price'],
                    'qty' => $item['qty'],
                    'options' => $item['options'],
                    'notes' => $item['notes'] ?? null,
                    'line_total' => $item['line_total'],
                ]);
            }

            $orderUpdates = [
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $grandTotal,
            ];

            if ($markCompletedPaid) {
                $payableAfterEdit = $lockedOrder->isZendo() ? $subtotal : $grandTotal;
                $existingFormData = is_array($lockedOrder->form_data) ? $lockedOrder->form_data : [];
                $existingFormData['cash_received'] = $payableAfterEdit;
                $existingFormData['change_amount'] = 0;

                $orderUpdates['status'] = 'completed';
                $orderUpdates['payment_status'] = 'paid';
                $orderUpdates['form_data'] = $existingFormData;
                if (! empty($validated['payment_method'])) {
                    $orderUpdates['payment_method'] = $validated['payment_method'];
                }
            }

            $lockedOrder->update($orderUpdates);

            $allMenuIds = array_unique(array_merge(array_keys($oldQtyByMenuId), array_keys($newQtyByMenuId)));
            foreach ($allMenuIds as $midInt) {
                $menuModel = $lockedMenus[$midInt] ?? null;
                if (! $menuModel) {
                    continue;
                }
                $currentStock = $menuModel->stock !== null ? (int) $menuModel->stock : ($menuModel->is_available ? 25 : 0);
                $delta = ($oldQtyByMenuId[$midInt] ?? 0) - ($newQtyByMenuId[$midInt] ?? 0);
                $newStock = max(0, $currentStock + $delta);
                $menuModel->update([
                    'stock' => $newStock,
                    'is_available' => $newStock > 0,
                ]);
            }

            return [
                'error' => false,
                'old_items' => $oldItemsPayload,
                'new_items' => $normalizedItems,
            ];
        });

        if (! empty($txEditResult['error'])) {
            return response()->json([
                'success' => false,
                'message' => $txEditResult['message'],
            ], (int) ($txEditResult['status'] ?? 422));
        }

        $this->syncStockMapFromMenus();
        $updatedStocks = $this->getStockMap();

        $order->refresh();
        $order->load(['items', 'table']);

        $todayOrdersCount = Order::whereDate('created_at', today())->where('status', '!=', 'cancelled')->count();
        $todayRevenue = (int) Order::whereDate('created_at', today())->where('status', '!=', 'cancelled')->sum('total');
        $pendingOrdersCount = $this->countUnpaidOrders();

        return response()->json([
            'success' => true,
            'message' => $markCompletedPaid
                ? "Pesanan #{$order->code} berhasil diubah & diselesaikan (Lunas)."
                : "Pesanan #{$order->code} berhasil diperbarui.",
            'order' => $this->formatOrderForKasir($order),
            'stocks' => $updatedStocks,
            'cafe_status' => $cafeStatus,
            'stats' => [
                'today_orders_count' => $todayOrdersCount,
                'today_revenue' => $todayRevenue,
                'pending_orders_count' => $pendingOrdersCount,
            ],
        ]);
    }

    /**
     * Update an order's status and payment_status from the Kasir workspace.
     */
    public function updateOrderStatus(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $cafeStatus = self::getCafeOperatingStatus();
        if (! $cafeStatus['can_update_order_status']) {
            $closedMsg = $cafeStatus['phase'] === 'closed_after_grace'
                ? "Waktu toleransi {$cafeStatus['grace_minutes']} menit setelah tutup ({$cafeStatus['close_time']} WIB) sudah berakhir pukul {$cafeStatus['grace_end_time']} WIB. Status pesanan dikunci hingga {$cafeStatus['next_open_label']}."
                : $cafeStatus['status_message'];

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'code' => 'CAFE_FULLY_CLOSED',
                    'message' => $closedMsg,
                    'cafe_status' => $cafeStatus,
                ], 422);
            }

            return back()->withErrors(['status' => $closedMsg]);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,processing,ready,completed,cancelled'],
            'payment_status' => ['nullable', 'string', 'in:unpaid,paid'],
            'payment_method' => ['nullable', 'string', 'in:cash,qris,transfer'],
            'cash_received' => ['nullable', 'integer', 'min:0'],
        ]);

        $hasCashCols = Schema::hasColumn('orders', 'cash_received') && Schema::hasColumn('orders', 'change_amount');

        $txStatusResult = DB::transaction(function () use ($order, $validated, $hasCashCols): array {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::with(['items', 'table'])->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $previousStatus = $lockedOrder->status;
            $targetStatus = $validated['status'];

            if ($previousStatus !== $targetStatus && ! in_array($previousStatus, ['cancelled'], true) && $targetStatus !== 'cancelled') {
                if ($previousStatus === 'pending' && $targetStatus === 'completed' && empty($validated['payment_status'])) {
                    return [
                        'error' => true,
                        'field' => 'status',
                        'message' => 'Pesanan harus diproses terlebih dahulu sebelum ditandai selesai.',
                    ];
                }

                if ($previousStatus === 'completed' && in_array($targetStatus, ['pending', 'processing', 'ready'], true)) {
                    return [
                        'error' => true,
                        'field' => 'status',
                        'message' => 'Pesanan yang sudah selesai tidak dapat diubah mundur.',
                    ];
                }

                if (in_array($previousStatus, ['processing', 'ready'], true) && $targetStatus === 'pending') {
                    return [
                        'error' => true,
                        'field' => 'status',
                        'message' => 'Status pesanan tidak dapat diubah mundur.',
                    ];
                }
            }

            $effectivePaymentMethod = ! empty($validated['payment_method'])
                ? $validated['payment_method']
                : ($lockedOrder->payment_method ?? 'cash');
            $effectivePaymentStatus = ! empty($validated['payment_status'])
                ? $validated['payment_status']
                : ($lockedOrder->payment_status ?? 'unpaid');

            $payableAmount = $lockedOrder->isZendo() ? $lockedOrder->effective_subtotal : (int) $lockedOrder->total;
            $cashReceived = isset($validated['cash_received']) ? (int) $validated['cash_received'] : null;

            if ($effectivePaymentMethod === 'cash' && $effectivePaymentStatus === 'paid' && $cashReceived !== null && $cashReceived > 0 && $cashReceived < $payableAmount) {
                return [
                    'error' => true,
                    'field' => 'cash_received',
                    'message' => 'Uang yang diterima kurang dari total tagihan.',
                ];
            }

            $recordedCash = $effectivePaymentMethod === 'cash' && $cashReceived !== null && $cashReceived > 0
                ? $cashReceived
                : $payableAmount;
            $changeAmount = $effectivePaymentMethod === 'cash'
                ? max(0, $recordedCash - $payableAmount)
                : 0;

            $updateData = ['status' => $targetStatus];
            if (! empty($validated['payment_status'])) {
                $updateData['payment_status'] = $validated['payment_status'];
            }
            if (! empty($validated['payment_method'])) {
                $updateData['payment_method'] = $validated['payment_method'];
            }

            if ($effectivePaymentStatus === 'paid' && $targetStatus !== 'cancelled') {
                $existingFormData = is_array($lockedOrder->form_data) ? $lockedOrder->form_data : [];
                $existingFormData['cash_received'] = $recordedCash;
                $existingFormData['change_amount'] = $changeAmount;
                $updateData['form_data'] = $existingFormData;

                if ($hasCashCols) {
                    $updateData['cash_received'] = $recordedCash;
                    $updateData['change_amount'] = $changeAmount;
                }
            }

            $lockedOrder->update($updateData);

            $itemsPayload = $lockedOrder->items->map(fn (OrderItem $i): array => [
                'menu_id' => $i->menu_id,
                'menu_name' => $i->menu_name,
                'qty' => (int) $i->qty,
            ])->all();

            $updatedStocks = [];
            if ($previousStatus !== 'cancelled' && $lockedOrder->status === 'cancelled') {
                $updatedStocks = self::restoreStockForOrderItems($itemsPayload);
            } elseif ($previousStatus === 'cancelled' && $lockedOrder->status !== 'cancelled') {
                $updatedStocks = self::deductStockForOrderItems($itemsPayload);
            }

            return [
                'error' => false,
                'payable_amount' => $payableAmount,
                'cash_received' => $recordedCash,
                'change_amount' => $changeAmount,
                'stocks' => $updatedStocks,
            ];
        });

        if (! empty($txStatusResult['error'])) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $txStatusResult['message'],
                ], 422);
            }

            return back()->withErrors([$txStatusResult['field'] => $txStatusResult['message']]);
        }

        $payableAmount = (int) $txStatusResult['payable_amount'];
        $recordedCash = (int) $txStatusResult['cash_received'];
        $changeAmount = (int) $txStatusResult['change_amount'];
        $updatedStocks = (array) $txStatusResult['stocks'];

        $order->refresh();
        $order->load(['items', 'table']);

        if ($request->expectsJson()) {
            $kasirChannels = [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO];
            $wibTodayRange = $this->getJakartaDayRangeUtc();
            $todayOrdersCount = Order::forChannels($kasirChannels)->whereBetween('created_at', $wibTodayRange)->where('status', '!=', 'cancelled')->count();
            $todayRevenue = (int) Order::forChannels($kasirChannels)->whereBetween('created_at', $wibTodayRange)->where('status', '!=', 'cancelled')->sum('total');
            $pendingOrdersCount = $this->countUnpaidOrders($kasirChannels);

            $message = match ($order->status) {
                'processing' => "Pesanan #{$order->code} sedang diproses",
                'completed' => "Pesanan #{$order->code} selesai",
                'cancelled' => "Pesanan #{$order->code} dibatalkan dan stok dikembalikan.",
                default => "Status pesanan #{$order->code} berhasil diperbarui di Database & Admin.",
            };

            return response()->json([
                'success' => true,
                'message' => $message,
                'order' => $this->formatOrderForKasir($order),
                'payable_amount' => $payableAmount,
                'cash_received' => $recordedCash,
                'change_amount' => $changeAmount,
                'receipt_url' => route('kasir.orders.receipt', $order->id),
                'stocks' => $updatedStocks,
                'cafe_status' => $cafeStatus,
                'stats' => [
                    'today_orders_count' => $todayOrdersCount,
                    'today_revenue' => $todayRevenue,
                    'pending_orders_count' => $pendingOrdersCount,
                ],
            ]);
        }

        return back()->with('success', "Status pesanan #{$order->code} berhasil diperbarui.");
    }

    /**
     * Render thermal 80mm printable receipt for Kasir.
     */
    public function receipt(Order $order): View
    {
        $order->load(['table', 'items']);

        return view('admin.orders.receipt', compact('order'));
    }

    /**
     * Export filtered order history and recap report as Excel-compatible CSV for Kasir.
     */
    public function exportRecap(Request $request): StreamedResponse
    {
        self::ensureDatabaseSchemaAndSync();

        $kasirChannels = [Order::CHANNEL_DIRECT, Order::CHANNEL_ZENDO];
        $query = Order::forChannels($kasirChannels)
            ->where('status', '!=', 'cancelled')
            ->with(['items', 'table']);

        $period = strtolower(trim((string) $request->query('period', 'semua')));
        if ($period === 'hari_ini') {
            $query->whereBetween('created_at', $this->getJakartaDayRangeUtc());
        } elseif ($period === 'kemarin') {
            $query->whereBetween('created_at', $this->getJakartaDayRangeUtc(Carbon::now('Asia/Jakarta')->subDay()));
        } elseif ($period === '7_hari') {
            $query->where('created_at', '>=', Carbon::now('Asia/Jakarta')->subDays(6)->startOfDay()->utc());
        } elseif ($period === '30_hari') {
            $query->where('created_at', '>=', Carbon::now('Asia/Jakarta')->subDays(29)->startOfDay()->utc());
        }

        $statusFilter = strtolower(trim((string) $request->query('status', 'semua')));
        if ($statusFilter === 'selesai') {
            $query->where('status', 'completed');
        } elseif ($statusFilter === 'diproses') {
            $query->whereIn('status', ['pending', 'processing', 'ready']);
        }

        $channelFilter = strtolower(trim((string) $request->query('channel', 'semua')));
        if ($channelFilter === 'zendo') {
            $query->forChannel(Order::CHANNEL_ZENDO);
        } elseif ($channelFilter === 'takeaway') {
            $query->forChannel(Order::CHANNEL_DIRECT)->where(function ($q): void {
                $q->where('service_type', Order::SERVICE_TAKEAWAY)
                    ->orWhere('order_type', 'take_away');
            });
        } elseif ($channelFilter === 'direct') {
            $query->forChannel(Order::CHANNEL_DIRECT)
                ->where(function ($q): void {
                    $q->whereNull('service_type')
                        ->orWhere('service_type', Order::SERVICE_DINE_IN);
                })
                ->where(function ($q): void {
                    $q->whereNull('order_type')
                        ->orWhere('order_type', '!=', 'take_away');
                });
        }

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('code', 'like', '%'.$search.'%')
                    ->orWhere('customer_name', 'like', '%'.$search.'%')
                    ->orWhere('notes', 'like', '%Nomor Meja: '.$search.'%')
                    ->orWhereHas('table', function ($tq) use ($search): void {
                        $tq->where('number', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('items', function ($iq) use ($search): void {
                        $iq->where('menu_name', 'like', '%'.$search.'%');
                    });
            });
        }

        $orders = $query->latest()->get();

        $paidOrCompleted = $orders->filter(function (Order $o): bool {
            return $o->status !== 'cancelled' && ($o->status === 'completed' || $o->payment_status === 'paid');
        });
        $totalOmset = (int) $paidOrCompleted->sum('total');

        $periodLabels = [
            'semua' => 'Semua Periode',
            'hari_ini' => 'Hari Ini',
            'kemarin' => 'Kemarin',
            '7_hari' => '7 Hari Terakhir',
            '30_hari' => '30 Hari Terakhir',
        ];
        $periodLabel = $periodLabels[$period] ?? 'Semua Periode';
        $filename = 'rekap-pesanan-kasir-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($orders, $periodLabel, $totalOmset): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['NUCOMU CAFE - REKAP RIWAYAT PESANAN KASIR']);
            fputcsv($out, ['Periode', $periodLabel, 'Total Pesanan', $orders->count(), 'Total Omset (Rp)', $totalOmset]);
            fputcsv($out, ['Dicetak Pada', now()->format('d/m/Y H:i')]);
            fputcsv($out, []);
            fputcsv($out, [
                'No',
                'Kode Pesanan',
                'Tanggal & Waktu',
                'Nama Pelanggan',
                'Layanan / Meja',
                'Menu Dipesan',
                'Status Pesanan',
                'Metode Bayar',
                'Status Bayar',
                'Total (Rp)',
            ]);

            foreach ($orders->values() as $idx => $order) {
                $formatted = $this->formatOrderForKasir($order);
                $serviceText = $formatted['is_zendo']
                    ? 'Zendo'
                    : ($formatted['service_type'] === Order::SERVICE_TAKEAWAY
                        ? 'Take Away / Bawa Pulang'
                        : ('Makan di Cafe'.(! empty($formatted['table_number']) ? ' (Meja '.$formatted['table_number'].')' : '')));

                $itemsSummary = collect($formatted['items'] ?? [])
                    ->map(fn (array $item): string => $item['menu_name'].' x'.$item['qty'])
                    ->implode('; ');

                fputcsv($out, [
                    $idx + 1,
                    $order->code,
                    $order->created_at ? $order->created_at->format('Y-m-d H:i:s') : '-',
                    $formatted['customer_name'],
                    $serviceText,
                    $itemsSummary !== '' ? $itemsSummary : '-',
                    $formatted['kasir_status_key'] === 'selesai' ? 'Selesai' : 'Diproses',
                    strtoupper((string) ($formatted['payment_method'] ?? 'cash')),
                    ($formatted['payment_status'] ?? 'unpaid') === 'paid' ? 'Lunas' : 'Belum Bayar',
                    (int) $order->total,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Resolve UTC start and end timestamps corresponding to a full day in Asia/Jakarta (WIB).
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    protected function getJakartaDayRangeUtc(?Carbon $jakartaDate = null): array
    {
        $target = ($jakartaDate ?? Carbon::now('Asia/Jakarta'))->copy()->timezone('Asia/Jakarta');

        return [
            $target->copy()->startOfDay()->utc(),
            $target->copy()->endOfDay()->utc(),
        ];
    }

    /**
     * Load all non-cancelled orders for Kasir: guaranteed all of today's WIB orders plus latest historical records.
     *
     * @param  array<int, string>  $kasirChannels
     * @return \Illuminate\Database\Eloquent\Collection<int, Order>
     */
    protected function getRecentOrdersForKasir(array $kasirChannels): \Illuminate\Database\Eloquent\Collection
    {
        $wibTodayRange = $this->getJakartaDayRangeUtc();

        /** @var \Illuminate\Database\Eloquent\Collection<int, Order> $todayOrders */
        $todayOrders = Order::forChannels($kasirChannels)
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', $wibTodayRange)
            ->with(['items', 'table'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        /** @var \Illuminate\Database\Eloquent\Collection<int, Order> $latestOrders */
        $latestOrders = Order::forChannels($kasirChannels)
            ->where('status', '!=', 'cancelled')
            ->with(['items', 'table'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(200)
            ->get();

        return $todayOrders->merge($latestOrders);
    }

    /**
     * Count all orders currently awaiting payment in the Kasir workspace for active channels.
     *
     * @param  array<int, string>|null  $activeChannels
     */
    protected function countUnpaidOrders(?array $activeChannels = null): int
    {
        $activeChannels ??= Order::getActiveChannels();

        return Order::forChannels($activeChannels)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->where(function ($query): void {
                $query->where('payment_status', '!=', 'paid')
                    ->orWhereNull('payment_status');
            })
            ->count();
    }

    /**
     * Format an Order model consistently for Kasir JSON & Blade payloads, including Zendo metadata.
     *
     * @return array<string, mixed>
     */
    protected function formatOrderForKasir(Order $order): array
    {
        $isZendo = $order->isZendo();
        $serviceType = $order->service_type;
        $serviceTypeKey = $isZendo ? 'zendo' : ($serviceType === 'takeaway' || $order->order_type === 'take_away' ? 'take_away' : 'dine_in');
        $effectiveSubtotal = $order->effective_subtotal;
        $effectiveDeliveryFee = $order->effective_delivery_fee;
        $kasirBucket = match (true) {
            $order->status === 'cancelled' => 'cancelled',
            $order->status === 'completed' || (in_array($order->status, ['processing', 'ready'], true) && $order->payment_status === 'paid') => 'completed',
            default => 'unpaid',
        };

        $kasirStatusKey = match ($order->status) {
            'processing', 'ready' => 'diproses',
            'completed' => 'selesai',
            'cancelled' => 'batal',
            default => 'baru',
        };
        $kasirStatusLabel = match ($kasirStatusKey) {
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'batal' => 'Batal',
            default => 'Baru',
        };
        $channelDisplayLabel = $order->channel === Order::CHANNEL_ZENDO ? 'Zendo' : 'Makan di Cafe';

        $createdWib = $order->created_at?->copy()->timezone('Asia/Jakarta');
        $isTodayWib = $createdWib ? $createdWib->isSameDay(Carbon::now('Asia/Jakarta')) : false;

        return [
            'id' => $order->id,
            'code' => $order->code,
            'customer_name' => $order->customer_name ?: 'Pelanggan Cafe',
            'customer_phone' => $order->customer_phone,
            'order_type' => $order->order_type,
            'order_channel' => $order->channel,
            'service_type' => $serviceType,
            'channel_label' => $order->channel_label,
            'channel_display_label' => $channelDisplayLabel,
            'channel_logo' => $order->channel_logo,
            'uses_barcode' => $order->uses_barcode,
            'barcode_type' => $order->effective_barcode_type,
            'kind' => $order->kind,
            'kind_label' => $order->kind_label,
            'is_zendo' => $isZendo,
            'service_type_key' => $serviceTypeKey,
            'service_type_label' => $order->service_type_label,
            'table_number' => $serviceType === Order::SERVICE_TAKEAWAY ? null : ($order->table?->number ?? data_get($order->form_data, 'table_no')),
            'delivery_address' => $order->effective_delivery_address,
            'delivery_fee' => $effectiveDeliveryFee,
            'subtotal' => $effectiveSubtotal,
            'total' => (int) $order->total,
            'payable_amount' => $isZendo ? $effectiveSubtotal : (int) $order->total,
            'cash_received' => $order->cash_received_amount,
            'change_amount' => $order->change_amount,
            'status' => $order->status,
            'status_label' => $order->status_label,
            'kasir_status_key' => $kasirStatusKey,
            'kasir_status_label' => $kasirStatusLabel,
            'kasir_bucket' => $kasirBucket,
            'payment_method' => $order->payment_method ?? 'cash',
            'payment_method_label' => $order->payment_method_label,
            'payment_status' => $order->payment_status ?? 'unpaid',
            'can_edit' => $order->canBeEditedAtKasir(),
            'notes' => $order->notes,
            'is_today' => $isTodayWib,
            'created_date' => $createdWib?->toDateString(),
            'created_date_formatted' => $createdWib?->translatedFormat('d M Y'),
            'created_at' => $createdWib?->format('d M Y, H:i'),
            'created_at_short' => $createdWib?->format('d M H:i'),
            'created_at_display' => $createdWib?->format('d M H:i'),
            'created_at_time' => $createdWib ? $createdWib->format('H:i').' WIB' : '',
            'created_at_time_plain' => $createdWib?->format('H:i'),
            'created_at_timestamp' => $order->created_at?->timestamp ?? 0,
            'created_at_iso' => $order->created_at?->toIso8601String(),
            'receipt_url' => route('kasir.orders.receipt', $order->id),
            'status_url' => route('kasir.orders.status', $order->id),
            'update_items_url' => route('kasir.orders.updateItems', $order->id),
            'items' => $order->items->map(fn (OrderItem $i): array => [
                'id' => $i->id,
                'menu_id' => $i->menu_id,
                'menu_name' => $i->menu_name,
                'qty' => (int) $i->qty,
                'unit_price' => (int) $i->unit_price,
                'options' => $i->options ?? [],
                'notes' => $this->extractItemNotes($i),
                'line_total' => (int) $i->line_total,
            ])->values()->all(),
        ];
    }

    /**
     * Extract clean item notes from order item, falling back to options array if needed.
     */
    protected function extractItemNotes(OrderItem $i): ?string
    {
        if (! empty($i->notes)) {
            return (string) $i->notes;
        }

        if (is_array($i->options) && count($i->options) > 0) {
            $notes = [];
            foreach ($i->options as $opt) {
                if (is_string($opt) && trim($opt) !== '') {
                    $optStr = trim($opt);
                    if (str_starts_with($optStr, 'Catatan: ')) {
                        $optStr = trim(substr($optStr, 9));
                    }
                    if ($optStr !== '') {
                        $notes[] = $optStr;
                    }
                } elseif (is_array($opt) && ! empty($opt['name'])) {
                    $notes[] = trim((string) $opt['name']);
                }
            }
            if (count($notes) > 0) {
                return implode(', ', $notes);
            }
        }

        return null;
    }

    /**
     * Extract clean order code (e.g. NCM-20261102-001) from raw input or scanned QR URL.
     */
    protected function extractOrderCode(string $raw): string
    {
        $trimmed = trim($raw);
        if ($trimmed === '') {
            return '';
        }

        if (preg_match('/(NCM-\d{8}-\d+)/i', $trimmed, $matches)) {
            return strtoupper($matches[1]);
        }

        if (str_contains($trimmed, '/')) {
            $segments = array_values(array_filter(explode('/', parse_url($trimmed, PHP_URL_PATH) ?: $trimmed)));
            $last = end($segments);
            if (is_string($last) && $last !== '') {
                return strtoupper($last);
            }
        }

        return strtoupper($trimmed);
    }

    /**
     * Load persistent menu stock map from settings.
     *
     * @return array<string, int>
     */
    protected function getStockMap(): array
    {
        try {
            $raw = Setting::get('kasir_menu_stocks');
            if ($raw) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    return array_map('intval', $decoded);
                }
            }
        } catch (\Throwable $e) {
            // Fallback to empty array
        }

        return [];
    }

    /**
     * Save persistent menu stock map to settings.
     *
     * @param  array<string, int>  $stockMap
     */
    protected function saveStockMap(array $stockMap): void
    {
        try {
            Setting::set('kasir_menu_stocks', json_encode($stockMap));
        } catch (\Throwable $e) {
            // Gracefully ignore if settings table is not ready
        }
    }

    /**
     * Resolve all menus with stock numbers, high-clarity images, and normalized category grouping.
     *
     * @return Collection<int, array<string, mixed>>
     */
    protected function resolveKasirCatalog(): Collection
    {
        $configMenu = collect(config('nucomu.all_menu', []));
        $configImageMap = [];
        foreach ($configMenu as $cm) {
            if (! empty($cm['image'])) {
                $configImageMap[strtolower((string) ($cm['id'] ?? ''))] = $cm['image'];
                $configImageMap[strtolower((string) ($cm['name'] ?? ''))] = $cm['image'];
            }
        }

        $stockMap = $this->getStockMap();
        $items = collect();

        try {
            /** @var \Illuminate\Database\Eloquent\Collection<int, Menu> $dbMenus */
            $dbMenus = Menu::with(['category', 'options'])
                ->orderBy('sort_order')
                ->get();
            if ($dbMenus->isNotEmpty()) {
                $items = $dbMenus->map(function (Menu $m) use ($configImageMap, $stockMap) {
                    $rawCatName = $m->category?->name ?? 'Minuman';
                    $rawCatSlug = strtolower($m->category?->slug ?? $rawCatName);
                    $categorization = $this->mapCategoryGroup($rawCatSlug, $rawCatName, $m->name);

                    $idKey = (string) $m->id;
                    $defaultStock = $m->is_available ? 25 : 0;
                    $stock = $m->stock !== null
                        ? (int) $m->stock
                        : (array_key_exists($idKey, $stockMap) ? (int) $stockMap[$idKey] : $defaultStock);
                    if (! $m->is_available) {
                        $stock = 0;
                    }
                    $isAvailable = $stock > 0 && (bool) $m->is_available;

                    return [
                        'id' => $m->id,
                        'name' => $m->name,
                        'slug' => $m->slug ?: 'menu-'.$m->id,
                        'price' => (int) $m->price,
                        'price_formatted' => 'Rp '.number_format((int) $m->price, 0, ',', '.'),
                        'description' => $m->description ?: 'Racikan pilihan Nucomu Cafe.',
                        'image' => $this->resolveMenuImage($m->image, $m->slug, $m->name, $categorization['group_key'], $configImageMap),
                        'group_key' => $categorization['group_key'],
                        'group_label' => $categorization['group_label'],
                        'sub_category' => $categorization['sub_category'],
                        'stock' => $stock,
                        'is_available' => $isAvailable,
                        'is_best_seller' => (bool) $m->is_best_seller,
                        'options' => $m->options->map(fn ($opt): array => [
                            'id' => $opt->id,
                            'name' => (string) $opt->name,
                            'price' => (int) $opt->price,
                            'type' => (string) ($opt->type ?: 'variant'),
                        ])->values()->all(),
                    ];
                });
            }
        } catch (\Throwable $e) {
            // Fallback to config menu below
        }

        if ($items->isEmpty()) {
            $items = $configMenu->values()->map(function (array $m, int $index) use ($configImageMap, $stockMap) {
                $rawCatSlug = strtolower((string) ($m['category'] ?? 'coffee'));
                $rawCatName = (string) ($m['category_label'] ?? ucfirst($rawCatSlug));
                $name = (string) ($m['name'] ?? 'Menu Nucomu');
                $slug = (string) ($m['id'] ?? 'menu-'.($index + 1));
                $categorization = $this->mapCategoryGroup($rawCatSlug, $rawCatName, $name);
                $id = $index + 1;
                $idKey = (string) $id;
                $stock = array_key_exists($idKey, $stockMap) ? (int) $stockMap[$idKey] : 25;

                return [
                    'id' => $id,
                    'name' => $name,
                    'slug' => $slug,
                    'price' => (int) ($m['price'] ?? 0),
                    'price_formatted' => 'Rp '.number_format((int) ($m['price'] ?? 0), 0, ',', '.'),
                    'description' => (string) ($m['short_info'] ?? 'Racikan pilihan Nucomu Cafe.'),
                    'image' => $this->resolveMenuImage($m['image'] ?? null, $slug, $name, $categorization['group_key'], $configImageMap),
                    'group_key' => $categorization['group_key'],
                    'group_label' => $categorization['group_label'],
                    'sub_category' => $categorization['sub_category'],
                    'stock' => $stock,
                    'is_available' => $stock > 0,
                    'is_best_seller' => (bool) ($m['is_best_seller'] ?? false),
                    'options' => [],
                ];
            });
        }

        return $items;
    }

    /**
     * Normalize optional item variants and per-item notes into OrderItem options array format.
     *
     * @param  array<int, mixed>  $rawOptions
     * @return array<int, string|array{name: string, price: int}>|null
     */
    protected function normalizeOrderItemOptions(array $rawOptions, string $itemNote = ''): ?array
    {
        $normalized = [];
        foreach ($rawOptions as $opt) {
            if (is_array($opt) && ! empty($opt['name'])) {
                $name = mb_substr(trim((string) $opt['name']), 0, 100);
                if ($name !== '') {
                    $normalized[] = [
                        'name' => $name,
                        'price' => max(0, (int) ($opt['price'] ?? 0)),
                    ];
                }
            } elseif (is_string($opt)) {
                $name = mb_substr(trim($opt), 0, 100);
                if ($name !== '') {
                    $normalized[] = $name;
                }
            }
        }

        $cleanNote = mb_substr(trim($itemNote), 0, 200);
        if ($cleanNote !== '') {
            $normalized[] = 'Catatan: '.$cleanNote;
        }

        return count($normalized) > 0 ? $normalized : null;
    }

    /**
     * Map any category slug/name into clean, consistent Kasir categories.
     * Example: Kopi, Non-Kopi, Coffee, Beverages -> grouped under "Minuman" so all drinks are in Minuman.
     *
     * @return array{group_key: string, group_label: string, sub_category: string}
     */
    protected function mapCategoryGroup(string $catSlug, string $catName, string $menuName = ''): array
    {
        $slug = strtolower(trim($catSlug));
        $nameLower = strtolower(trim($catName));
        $menuLower = strtolower(trim($menuName));

        // 1. Minuman (Kopi, Non-Kopi, Coffee, Non-Coffee, Tea, Matcha, Milk, Beverage, Minuman)
        if (
            str_contains($slug, 'kopi') ||
            str_contains($slug, 'coffee') ||
            str_contains($slug, 'minum') ||
            str_contains($slug, 'beverage') ||
            str_contains($slug, 'drink') ||
            str_contains($slug, 'tea') ||
            str_contains($nameLower, 'kopi') ||
            str_contains($nameLower, 'coffee') ||
            str_contains($nameLower, 'minum') ||
            str_contains($nameLower, 'beverage')
        ) {
            $isNonKopi = str_contains($slug, 'non') || str_contains($nameLower, 'non') || str_contains($menuLower, 'tea') || str_contains($menuLower, 'matcha') || str_contains($menuLower, 'smoothie') || str_contains($menuLower, 'taro') || str_contains($menuLower, 'chocolate milk');

            return [
                'group_key' => 'minuman',
                'group_label' => 'Minuman',
                'sub_category' => $isNonKopi ? 'Non-Kopi' : 'Kopi',
            ];
        }

        // 2. Makanan Berat (Makanan, Meals, Main Course, Rice, Pasta)
        if (
            str_contains($slug, 'makan') ||
            str_contains($slug, 'meal') ||
            str_contains($slug, 'main') ||
            str_contains($nameLower, 'makan') ||
            str_contains($nameLower, 'meal') ||
            str_contains($menuLower, 'spaghetti') ||
            str_contains($menuLower, 'aglio') ||
            str_contains($menuLower, 'pasta') ||
            str_contains($menuLower, 'nasi') ||
            str_contains($menuLower, 'rice') ||
            str_contains($menuLower, 'steak')
        ) {
            return [
                'group_key' => 'makanan',
                'group_label' => 'Makanan',
                'sub_category' => 'Makanan Utama',
            ];
        }

        // 3. Snack / Kudapan
        if (
            str_contains($slug, 'snack') ||
            str_contains($slug, 'bite') ||
            str_contains($slug, 'toast') ||
            str_contains($nameLower, 'snack')
        ) {
            return [
                'group_key' => 'snack',
                'group_label' => 'Snack',
                'sub_category' => 'Snack & Camilan',
            ];
        }

        // 4. Dessert / Pastry
        if (
            str_contains($slug, 'dessert') ||
            str_contains($slug, 'pastry') ||
            str_contains($slug, 'cake') ||
            str_contains($slug, 'sweet') ||
            str_contains($nameLower, 'dessert')
        ) {
            return [
                'group_key' => 'dessert',
                'group_label' => 'Dessert',
                'sub_category' => 'Artisanal Dessert',
            ];
        }

        return [
            'group_key' => $slug !== '' ? $slug : 'lainnya',
            'group_label' => $catName !== '' ? $catName : 'Lainnya',
            'sub_category' => $catName !== '' ? $catName : 'Menu',
        ];
    }

    /**
     * Group catalog items by category in logical cashier order (Minuman, Makanan, Snack, Dessert, ...).
     *
     * @param  Collection<int, array<string, mixed>>  $catalogItems
     * @return Collection<int, array{key: string, label: string, icon: string, description: string, items: Collection<int, array<string, mixed>>}>
     */
    protected function groupCatalogByCategory(Collection $catalogItems): Collection
    {
        $categoryMeta = [
            'minuman' => [
                'label' => 'Minuman',
                'icon' => 'fa-mug-hot',
                'description' => 'Kopi Signature, Espresso Base, Matcha, Teh & Minuman Segar',
                'order' => 1,
            ],
            'makanan' => [
                'label' => 'Makanan',
                'icon' => 'fa-bowl-food',
                'description' => 'Hidangan Utama, Rice Bowl, Nasi & Pasta',
                'order' => 2,
            ],
            'snack' => [
                'label' => 'Snack',
                'icon' => 'fa-cookie-bite',
                'description' => 'Camilan Hangat, Kentang Goreng, Roti Bakar & Light Bites',
                'order' => 3,
            ],
            'dessert' => [
                'label' => 'Dessert',
                'icon' => 'fa-cake-candles',
                'description' => 'Artisanal Cake, Tiramisu, Cheesecake & Sweet Treats',
                'order' => 4,
            ],
        ];

        return $catalogItems
            ->groupBy('group_key')
            ->map(function (Collection $groupItems, string $key) use ($categoryMeta) {
                $first = $groupItems->first();
                $meta = $categoryMeta[$key] ?? [
                    'label' => $first['group_label'] ?? ucfirst($key),
                    'icon' => 'fa-utensils',
                    'description' => 'Katalog sajian '.($first['group_label'] ?? ucfirst($key)),
                    'order' => 99,
                ];

                return [
                    'key' => $key,
                    'label' => $meta['label'],
                    'icon' => $meta['icon'],
                    'description' => $meta['description'],
                    'order' => $meta['order'],
                    'items' => $groupItems->values(),
                ];
            })
            ->sortBy('order')
            ->values();
    }

    /**
     * Resolve menu image with curated fallback photos so every menu box in /kasir has a clear photo.
     *
     * @param  array<string, string>  $configImageMap
     */
    protected function resolveMenuImage(?string $rawImage, ?string $slug, string $name, string $groupKey, array $configImageMap): string
    {
        if ($rawImage) {
            if (file_exists(public_path('storage/'.$rawImage))) {
                return asset('storage/'.$rawImage);
            }
            if (str_starts_with($rawImage, 'http://') || str_starts_with($rawImage, 'https://')) {
                return $rawImage;
            }
            if (file_exists(public_path(ltrim($rawImage, '/')))) {
                return asset(ltrim($rawImage, '/'));
            }
        }

        $slugKey = strtolower(trim((string) $slug));
        $nameKey = strtolower(trim($name));

        if (isset($configImageMap[$slugKey])) {
            return $configImageMap[$slugKey];
        }
        if (isset($configImageMap[$nameKey])) {
            return $configImageMap[$nameKey];
        }

        $curatedPhotos = [
            'banoffee' => 'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=600&q=80',
            'cheesecake' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=600&q=80',
            'tiramisu' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=600&q=80',
            'donut-choco-pistachio' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=600&q=80',
            'brownies-fudge' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=600&q=80',
            'pudding-matcha' => 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=600&q=80',
            'crepe-cake-berry' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=600&q=80',
            'nasi-cakalang-suwir' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=600&q=80',
            'rice-bowl-ayam-cabe-garam' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80',
            'nasi-goreng-kampung' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=600&q=80',
            'sandwich-club' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=600&q=80',
            'pasta-aglio-olio' => 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&w=600&q=80',
            'kentang-goreng-crispy' => 'https://images.unsplash.com/photo-1576107232684-1279f3908594?auto=format&fit=crop&w=600&q=80',
            'roti-bakar-cokelat-keju' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=600&q=80',
            'pisang-goreng-kremes' => 'https://images.unsplash.com/photo-1621996346565-e3d5d6281298?auto=format&fit=crop&w=600&q=80',
            'chicken-nugget' => 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=600&q=80',
            'nucomu-coffee' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80',
            'butterscloud' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=600&q=80',
            'americano' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=600&q=80',
            'cappuccino' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=600&q=80',
            'caramel-latte' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?auto=format&fit=crop&w=600&q=80',
            'cold-brew' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=600&q=80',
            'lychee-tea' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=600&q=80',
            'matcha' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=600&q=80',
            'chocolate-milk' => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?auto=format&fit=crop&w=600&q=80',
            'strawberry-smoothie' => 'https://images.unsplash.com/photo-1553530666-ba11a7da3888?auto=format&fit=crop&w=600&q=80',
            'taro-milk' => 'https://images.unsplash.com/photo-1558857563-b371033873b8?auto=format&fit=crop&w=600&q=80',
            'brown-sugar-milk' => 'https://images.unsplash.com/photo-1541658016709-82535e94bc69?auto=format&fit=crop&w=600&q=80',
        ];

        foreach ($curatedPhotos as $key => $url) {
            if ($slugKey === $key || str_starts_with($slugKey, $key.'-') || str_contains($nameKey, str_replace('-', ' ', $key))) {
                return $url;
            }
        }

        return match ($groupKey) {
            'minuman' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80',
            'makanan' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80',
            'snack' => 'https://images.unsplash.com/photo-1576107232684-1279f3908594?auto=format&fit=crop&w=600&q=80',
            'dessert' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=600&q=80',
            default => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=600&q=80',
        };
    }

    /**
     * Detect local network IP safely without shell command execution for mobile QR scanning.
     */
    protected function detectLocalNetworkIp(): ?string
    {
        try {
            $hostName = gethostname();
            if ($hostName === false || $hostName === '') {
                return null;
            }

            $ip = gethostbyname($hostName);
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                return null;
            }

            if ($ip === '127.0.0.1' || str_starts_with($ip, '169.254.')) {
                return null;
            }

            return $ip;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
