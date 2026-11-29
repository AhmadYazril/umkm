<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardRedesignTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_dashboard_calculates_today_aggregated_stats_excluding_cancelled_orders(): void
    {
        $admin = $this->createAdmin();
        $now = Carbon::now('Asia/Jakarta');

        // Order 1: Direct dine_in, paid (Rp 50.000)
        Order::create([
            'code' => 'NCM-TEST-001',
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_DINE_IN,
            'subtotal' => 50000,
            'total' => 50000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => $now,
        ]);

        // Order 2: Direct takeaway, paid (Rp 30.000)
        Order::create([
            'code' => 'NCM-TEST-002',
            'customer_name' => 'Siti',
            'customer_phone' => '081234567891',
            'order_type' => 'take_away',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_TAKEAWAY,
            'subtotal' => 30000,
            'total' => 30000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => $now,
        ]);

        // Order 3: Cancelled order (Rp 100.000) - MUST BE EXCLUDED
        Order::create([
            'code' => 'NCM-TEST-003',
            'customer_name' => 'Joko',
            'customer_phone' => '081234567892',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_DINE_IN,
            'subtotal' => 100000,
            'total' => 100000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'cancelled',
            'created_at' => $now,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard', ['period' => 'today']));

        $response->assertOk();
        $summary = $response->viewData('summaryCards');
        $this->assertSame(80000, $summary['revenue']);
        $this->assertSame(2, $summary['count']);
        $this->assertSame(40000, $summary['avg']);

        $response->assertSee('Rp 80.000');
        $response->assertSee('2');
        $response->assertSee('Rp 40.000');
    }

    public function test_dashboard_supports_7d_30d_and_custom_periods(): void
    {
        $admin = $this->createAdmin();
        $now = Carbon::now('Asia/Jakarta');

        // Order 3 days ago (Rp 40.000)
        Order::create([
            'code' => 'NCM-TEST-PAST',
            'customer_name' => 'Dewi',
            'customer_phone' => '081234567893',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_DINE_IN,
            'subtotal' => 40000,
            'total' => 40000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => $now->copy()->subDays(3),
        ]);

        // 7d test
        $res7d = $this->actingAs($admin)->get(route('admin.dashboard', ['period' => '7d']));
        $res7d->assertOk();
        $summary7d = $res7d->viewData('summaryCards');
        $this->assertGreaterThanOrEqual(40000, $summary7d['revenue']);

        // Custom period test
        $from = $now->copy()->subDays(5)->toDateString();
        $to = $now->copy()->toDateString();
        $resCustom = $this->actingAs($admin)->get(route('admin.dashboard', [
            'period' => 'custom',
            'from' => $from,
            'to' => $to,
        ]));
        $resCustom->assertOk();
        $resCustom->assertViewHas('period', 'custom');
    }

    public function test_dashboard_channel_and_payment_breakdowns(): void
    {
        $admin = $this->createAdmin();
        $now = Carbon::now('Asia/Jakarta');

        // Dine in cash
        Order::create([
            'code' => 'NCM-BREAK-01',
            'customer_name' => 'Ahmad',
            'customer_phone' => '081234567894',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_DINE_IN,
            'subtotal' => 25000,
            'total' => 25000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => $now,
        ]);

        // Takeaway QRIS
        Order::create([
            'code' => 'NCM-BREAK-02',
            'customer_name' => 'Bella',
            'customer_phone' => '081234567895',
            'order_type' => 'take_away',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_TAKEAWAY,
            'subtotal' => 35000,
            'total' => 35000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => $now,
        ]);

        // Zendo cash
        Order::create([
            'code' => 'NCM-BREAK-03',
            'customer_name' => 'Candra',
            'customer_phone' => '081234567896',
            'order_type' => 'take_away',
            'order_channel' => Order::CHANNEL_ZENDO,
            'subtotal' => 50000,
            'total' => 50000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => $now,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertOk();

        $channels = $response->viewData('channelBreakdown');
        $this->assertSame(25000, $channels['dine_in']['revenue']);
        $this->assertSame(35000, $channels['takeaway']['revenue']);
        $this->assertSame(50000, $channels['zendo']['revenue']);

        $payments = $response->viewData('paymentBreakdown');
        $this->assertSame(75000, $payments['cash']['revenue']);
        $this->assertSame(35000, $payments['qris']['revenue']);
    }

    public function test_dashboard_identifies_top_menus_and_stock_alerts(): void
    {
        $admin = $this->createAdmin();
        $now = Carbon::now('Asia/Jakarta');

        $category = Category::create([
            'name' => 'Kopi',
            'slug' => 'kopi',
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu Gula Aren',
            'slug' => 'kopi-susu-gula-aren',
            'price' => 18000,
            'stock' => 3, // almost out (< 5)
            'is_available' => true,
        ]);

        $order = Order::create([
            'code' => 'NCM-MENU-01',
            'customer_name' => 'Dini',
            'customer_phone' => '081234567897',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_DINE_IN,
            'subtotal' => 36000,
            'total' => 36000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => $now,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'unit_price' => 18000,
            'qty' => 2,
            'line_total' => 36000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertOk();

        $top = $response->viewData('topMenus');
        $this->assertCount(1, $top);
        $this->assertSame('Kopi Susu Gula Aren', $top[0]->menu_name);
        $this->assertSame('2', (string) $top[0]->total_qty);

        $alerts = $response->viewData('stockAlerts');
        $this->assertFalse($alerts['is_all_safe']);
        $this->assertTrue($alerts['low_stock']->contains('name', 'Kopi Susu Gula Aren'));
    }

    public function test_admin_warning_and_kasir_friendly_empty_state_when_all_modes_disabled(): void
    {
        $admin = $this->createAdmin();

        // Admin turns off all modes
        $response = $this->actingAs($admin)->post(route('admin.orders.updateSettings'), [
            'order_mode_dine_in' => '0',
            'order_mode_zendo_tracking' => '0',
            'order_mode_zendo_chat' => '0',
            'order_mode_grabfood' => '0',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('warning');

        // Kasir authenticated should show friendly empty state
        $kasirUser = User::factory()->create(['role' => 'kasir']);
        $kasirResponse = $this->actingAs($kasirUser)
            ->withSession(['kasir_authenticated' => true])
            ->get(route('kasir.index'));

        $kasirResponse->assertOk();
        $kasirResponse->assertSee('Belum ada metode transaksi aktif. Hubungi admin.');
    }
}
