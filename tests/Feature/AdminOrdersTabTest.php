<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrdersTabTest extends TestCase
{
    use RefreshDatabase;

    protected function getAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_default_tab_is_riwayat_pesanan(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertSee('Riwayat Pesanan');
        $response->assertSee('Pengaturan Metode');
        $response->assertSee('id="tab-panel-riwayat"', false);
        $response->assertSee('id="tab-panel-pengaturan"', false);
        $this->assertSame('riwayat', $response->viewData('activeTab'));
    }

    public function test_tab_pengaturan_metode_can_be_selected_via_query_param(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.orders.index', ['tab' => 'pengaturan']));

        $response->assertStatus(200);
        $this->assertSame('pengaturan', $response->viewData('activeTab'));
        $response->assertSee('id="orderSettingsForm"', false);
        $response->assertSee('Makan di Cafe');
        $response->assertSee('Antar via Zendo');
    }

    public function test_unknown_tab_param_safely_defaults_to_riwayat(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.orders.index', ['tab' => 'invalid_random_tab']));

        $response->assertStatus(200);
        $this->assertSame('riwayat', $response->viewData('activeTab'));
    }

    public function test_legacy_parameters_are_handled_as_semua_without_error(): void
    {
        $admin = $this->getAdminUser();

        Order::create([
            'code' => 'NCM-TEST-DIRECT',
            'customer_name' => 'Budi Cafe',
            'customer_phone' => '081234567891',
            'order_type' => 'dine_in',
            'subtotal' => 20000,
            'total' => 20000,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        // Legacy ?channel=grab
        $resGrab = $this->actingAs($admin)->get(route('admin.orders.index', ['channel' => 'grab']));
        $resGrab->assertStatus(200);
        $this->assertCount(1, $resGrab->viewData('orders'));

        // Legacy ?kind=zendo_chat
        $resChat = $this->actingAs($admin)->get(route('admin.orders.index', ['kind' => 'zendo_chat']));
        $resChat->assertStatus(200);
        $this->assertCount(1, $resChat->viewData('orders'));

        // Legacy ?kind=zendo_tracking
        $resTrack = $this->actingAs($admin)->get(route('admin.orders.index', ['kind' => 'zendo_tracking']));
        $resTrack->assertStatus(200);
        $this->assertCount(1, $resTrack->viewData('orders'));
    }

    public function test_deprecated_orders_are_not_shown_in_riwayat_and_note_is_displayed(): void
    {
        $admin = $this->getAdminUser();

        // Active order
        Order::create([
            'code' => 'NCM-ACTIVE-01',
            'customer_name' => 'Pembeli Aktif',
            'customer_phone' => '081234567891',
            'order_type' => 'dine_in',
            'subtotal' => 30000,
            'total' => 30000,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        // Deprecated GrabFood order
        Order::factory()->grab()->create([
            'code' => 'NCM-GRAB-OLD',
            'customer_name' => 'Pembeli Grab Lama',
            'customer_phone' => '081234567892',
            'subtotal' => 50000,
            'total' => 50000,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        // Deprecated Chat Zendo order (no tracking GPS, no kasir markers)
        Order::create([
            'code' => 'NCM-CHAT-OLD',
            'customer_name' => 'Pembeli Chat Lama',
            'customer_phone' => '081234567893',
            'order_type' => 'take_away',
            'order_channel' => Order::CHANNEL_ZENDO,
            'delivery_address' => 'Jl. Pahlawan',
            'notes' => '[KURIR ZENDO] Alamat: Jl. Pahlawan',
            'subtotal' => 40000,
            'total' => 40000,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);
        // Only active order is in the orders collection
        $this->assertCount(1, $response->viewData('orders'));
        $this->assertSame('NCM-ACTIVE-01', $response->viewData('orders')->first()->code);

        // Deprecated orders count should be 2
        $this->assertSame(2, $response->viewData('deprecatedOrdersCount'));
        $response->assertSee('2 pesanan lama dari metode yang sudah tidak dipakai tidak ditampilkan');
        $response->assertDontSee('NCM-GRAB-OLD');
        $response->assertDontSee('NCM-CHAT-OLD');
    }

    public function test_banner_metode_nonaktif_displayed_when_channel_is_disabled(): void
    {
        $admin = $this->getAdminUser();

        // Matikan Makan di Cafe
        Setting::set('order_mode_dine_in', '0');
        Setting::set('order_mode_zendo_tracking', '1');

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertSee('Metode nonaktif:');
        $response->assertSee('Makan di Cafe');
        $response->assertSee('tab Pengaturan Metode');
    }
}
