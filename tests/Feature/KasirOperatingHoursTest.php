<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KasirOperatingHoursTest extends TestCase
{
    use RefreshDatabase;

    private function loginAsKasirAndGetCookie(): string
    {
        User::create([
            'name' => 'Kasir Nucomu',
            'email' => 'kasir@nucomu.com',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);
        $loginResponse = $this->post(route('kasir.login.post'), [
            'email' => 'kasir@nucomu.com',
            'password' => 'password123',
        ]);
        $loginResponse->assertRedirect(route('kasir.index'));

        $cookieValue = $loginResponse->getCookie(KasirController::KASIR_COOKIE, false)->getValue();
        Auth::logout();

        return $cookieValue;
    }

    private function seedMenus(): array
    {
        $minuman = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        return [
            'latte' => Menu::create([
                'category_id' => $minuman->id,
                'name' => 'Kopi Susu Nucomu',
                'slug' => 'kopi-susu-nucomu',
                'price' => 25000,
                'stock' => 10,
                'is_available' => true,
            ]),
        ];
    }

    public function test_get_cafe_operating_status_during_open_hours(): void
    {
        // 2026-11-29 is Sunday (dayOfWeek 0: 11:00 - 22:00 WIB)
        $this->travelTo(Carbon::parse('2026-11-29 14:00:00', 'Asia/Jakarta'));

        $status = KasirController::getCafeOperatingStatus();

        $this->assertSame('open', $status['phase']);
        $this->assertTrue($status['is_open']);
        $this->assertFalse($status['is_grace_period']);
        $this->assertFalse($status['is_fully_closed']);
        $this->assertTrue($status['can_transact']);
        $this->assertTrue($status['can_update_order_status']);
        $this->assertSame('11:00', $status['open_time']);
        $this->assertSame('22:00', $status['close_time']);
        $this->assertSame('22:10', $status['grace_end_time']);
        $this->assertNotNull($status['seconds_until_close']);
        $this->assertGreaterThan(0, $status['seconds_until_close']);
    }

    public function test_get_cafe_operating_status_during_grace_period(): void
    {
        // 2026-11-29 22:05:00 WIB is 5 minutes past closing (22:00), within 10-min grace period
        $this->travelTo(Carbon::parse('2026-11-29 22:05:00', 'Asia/Jakarta'));

        $status = KasirController::getCafeOperatingStatus();

        $this->assertSame('grace_period', $status['phase']);
        $this->assertFalse($status['is_open']);
        $this->assertTrue($status['is_grace_period']);
        $this->assertFalse($status['is_fully_closed']);
        $this->assertFalse($status['can_transact']);
        $this->assertTrue($status['can_update_order_status']);
        $this->assertSame(10, $status['grace_minutes']);
        $this->assertSame('22:10', $status['grace_end_time']);
        $this->assertNotNull($status['seconds_until_grace_end']);
        $this->assertSame(300, $status['seconds_until_grace_end']); // exactly 5 minutes = 300s
        $this->assertSame(5, $status['minutes_until_grace_end']);
    }

    public function test_get_cafe_operating_status_after_grace_period(): void
    {
        // 2026-11-29 22:15:00 WIB is 15 minutes past closing (past 10-min grace period)
        $this->travelTo(Carbon::parse('2026-11-29 22:15:00', 'Asia/Jakarta'));

        $status = KasirController::getCafeOperatingStatus();

        $this->assertSame('closed_after_grace', $status['phase']);
        $this->assertFalse($status['is_open']);
        $this->assertFalse($status['is_grace_period']);
        $this->assertTrue($status['is_fully_closed']);
        $this->assertFalse($status['can_transact']);
        $this->assertFalse($status['can_update_order_status']);
    }

    public function test_get_cafe_operating_status_before_open_hours(): void
    {
        // 2026-11-29 08:00:00 WIB is before open (11:00)
        $this->travelTo(Carbon::parse('2026-11-29 08:00:00', 'Asia/Jakarta'));

        $status = KasirController::getCafeOperatingStatus();

        $this->assertSame('closed_before_open', $status['phase']);
        $this->assertFalse($status['is_open']);
        $this->assertFalse($status['is_grace_period']);
        $this->assertTrue($status['is_fully_closed']);
        $this->assertFalse($status['can_transact']);
        $this->assertFalse($status['can_update_order_status']);
        $this->assertStringContainsString('11:00', $status['next_open_label']);
    }

    public function test_kasir_index_renders_operating_hours_ui_elements(): void
    {
        $this->travelTo(Carbon::parse('2026-11-29 14:00:00', 'Asia/Jakarta'));
        $this->seedMenus();
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->get(route('kasir.index'));

        $response->assertOk();
        $response->assertViewHas('cafeOperatingStatus');

        // Check header clock pill & real-time operating banner
        $response->assertSee('id="kasirHeaderHoursPill"', false);
        $response->assertSee('id="kasirOperatingBanner"', false);
        $response->assertSee('id="desktopTransaksiLockNotice"', false);
        $response->assertSee('id="mobileTransaksiLockNotice"', false);
        $response->assertSee('id="pesananOperatingNotice"', false);

        // Check JS functions exist
        $response->assertSee('renderOperatingHoursUI', false);
        $response->assertSee('applyCafeOperatingStatus', false);
        $response->assertSee('tickCafeOperatingStatus', false);
        $response->assertSee('isCafeOpenForTransaction', false);
        $response->assertSee('canUpdateOrderStatusNow', false);
    }

    public function test_store_order_allowed_during_open_hours(): void
    {
        $this->travelTo(Carbon::parse('2026-11-29 14:00:00', 'Asia/Jakarta'));
        $menus = $this->seedMenus();
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        $payload = [
            'order_channel' => 'direct',
            'order_type' => 'dine_in',
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'cash_received' => 50000,
            'customer_name' => 'Pelanggan Siang',
            'items' => [
                [
                    'menu_id' => $menus['latte']->id,
                    'menu_name' => $menus['latte']->name,
                    'unit_price' => $menus['latte']->price,
                    'qty' => 1,
                ],
            ],
        ];

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), $payload);

        $response->assertOk();
        $json = $response->json();
        $this->assertTrue($json['success']);
        $this->assertArrayHasKey('cafe_status', $json);
        $this->assertSame('open', $json['cafe_status']['phase']);
    }

    public function test_store_order_blocked_during_grace_period(): void
    {
        $this->travelTo(Carbon::parse('2026-11-29 22:05:00', 'Asia/Jakarta'));
        $menus = $this->seedMenus();
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        $payload = [
            'order_channel' => 'direct',
            'order_type' => 'dine_in',
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'cash_received' => 50000,
            'customer_name' => 'Pelanggan Telat',
            'items' => [
                [
                    'menu_id' => $menus['latte']->id,
                    'menu_name' => $menus['latte']->name,
                    'unit_price' => $menus['latte']->price,
                    'qty' => 1,
                ],
            ],
        ];

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), $payload);

        $response->assertStatus(422);
        $json = $response->json();
        $this->assertFalse($json['success']);
        $this->assertSame('CAFE_CLOSED', $json['code']);
        $this->assertStringContainsString('toleransi', strtolower($json['message']));
        $this->assertArrayHasKey('cafe_status', $json);
        $this->assertSame('grace_period', $json['cafe_status']['phase']);
    }

    public function test_store_order_blocked_after_grace_period(): void
    {
        $this->travelTo(Carbon::parse('2026-11-29 22:15:00', 'Asia/Jakarta'));
        $menus = $this->seedMenus();
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        $payload = [
            'order_channel' => 'direct',
            'order_type' => 'dine_in',
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'cash_received' => 50000,
            'customer_name' => 'Pelanggan Malam',
            'items' => [
                [
                    'menu_id' => $menus['latte']->id,
                    'menu_name' => $menus['latte']->name,
                    'unit_price' => $menus['latte']->price,
                    'qty' => 1,
                ],
            ],
        ];

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), $payload);

        $response->assertStatus(422);
        $json = $response->json();
        $this->assertFalse($json['success']);
        $this->assertSame('CAFE_CLOSED', $json['code']);
        $this->assertSame('closed_after_grace', $json['cafe_status']['phase']);
    }

    public function test_update_order_status_allowed_during_grace_period(): void
    {
        // Order was made at 21:50 WIB
        $this->travelTo(Carbon::parse('2026-11-29 21:50:00', 'Asia/Jakarta'));
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        $order = Order::create([
            'code' => 'NCM-TEST-GRACE-01',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'status' => 'pending',
            'payment_status' => 'paid',
            'customer_name' => 'Pesanan Berjalan',
            'customer_phone' => '08123456789',
            'subtotal' => 25000,
            'total' => 25000,
            'payment_method' => 'cash',
        ]);

        // Advance time to 22:05 WIB (in grace period)
        $this->travelTo(Carbon::parse('2026-11-29 22:05:00', 'Asia/Jakarta'));

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.status', $order), [
                'status' => 'processing',
            ]);

        $response->assertOk();
        $json = $response->json();
        $this->assertTrue($json['success']);
        $this->assertSame('processing', $json['order']['status']);
        $this->assertSame('processing', $order->fresh()->status);
        $this->assertSame('grace_period', $json['cafe_status']['phase']);
    }

    public function test_update_order_status_blocked_after_grace_period(): void
    {
        // Order was made at 21:50 WIB
        $this->travelTo(Carbon::parse('2026-11-29 21:50:00', 'Asia/Jakarta'));
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        $order = Order::create([
            'code' => 'NCM-TEST-GRACE-02',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'status' => 'processing',
            'payment_status' => 'paid',
            'customer_name' => 'Pesanan Terlambat Selesai',
            'customer_phone' => '08123456789',
            'subtotal' => 25000,
            'total' => 25000,
            'payment_method' => 'cash',
        ]);

        // Advance time to 22:15 WIB (past grace period)
        $this->travelTo(Carbon::parse('2026-11-29 22:15:00', 'Asia/Jakarta'));

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.status', $order), [
                'status' => 'completed',
            ]);

        $response->assertStatus(422);
        $json = $response->json();
        $this->assertFalse($json['success']);
        $this->assertSame('CAFE_FULLY_CLOSED', $json['code']);
        $this->assertSame('processing', $order->fresh()->status); // unchanged
    }

    public function test_sync_data_returns_cafe_status_with_valid_structure(): void
    {
        $this->travelTo(Carbon::parse('2026-11-29 14:00:00', 'Asia/Jakarta'));
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->getJson(route('kasir.sync'));

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'cafe_status' => [
                'phase',
                'is_open',
                'is_grace_period',
                'is_fully_closed',
                'can_transact',
                'can_update_order_status',
                'grace_minutes',
                'timezone',
                'close_time',
                'grace_end_time',
                'server_timestamp',
                'current_time_wib',
            ],
        ]);

        $json = $response->json();
        $this->assertTrue($json['success']);
        $this->assertSame('open', $json['cafe_status']['phase']);
    }
}
