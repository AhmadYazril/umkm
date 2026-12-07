<?php

namespace Tests\Feature;

use App\Http\Controllers\NucomuController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class OrderTahap8aTest extends TestCase
{
    use RefreshDatabase;

    private function getAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_view_orders_index_with_three_mode_toggles_and_metrics(): void
    {
        $admin = $this->getAdminUser();

        Order::create([
            'code' => 'NCM-20261102-001',
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'subtotal' => 50000,
            'total' => 50000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertSee('Transaksi');
        $response->assertSee('Makan di Cafe');
        $response->assertSee('Chat ke Zendo');
        $response->assertSee('GrabFood');
        $response->assertSee('Template Pesan WhatsApp ke Zendo');
        $response->assertSee('Reset ke Bawaan');
        $response->assertDontSee('Antar via Zendo');
        $response->assertSee('NCM-20261102-001');
        $response->assertSee('Budi Santoso');
    }

    public function test_admin_can_update_transaction_settings_for_dine_in_chat_zendo_and_grabfood(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->post(route('admin.orders.updateSettings'), [
            'order_mode_dine_in' => '1',
            'order_mode_zendo_chat' => '1',
            'order_mode_grabfood' => '1',
            'order_dine_in_cash' => '1',
            'order_dine_in_qris' => '1',
            'zendo_whatsapp' => '085707300240',
            'zendo_chat_template' => 'Halo Zendo {kode_pesanan} - {nama}',
            'grabfood_url' => 'https://food.grab.com/id/id/restaurant/nucomu-cafe-test',
        ]);

        $response->assertSessionHas('success');

        $this->assertEquals('1', Setting::get('order_mode_dine_in'));
        $this->assertEquals('1', Setting::get('order_mode_zendo_chat'));
        $this->assertEquals('1', Setting::get('order_mode_grabfood'));
        $this->assertEquals('0', Setting::get('order_mode_zendo_tracking'));
        $this->assertEquals('1', Setting::get('order_mode_zendo'));
        $this->assertEquals('6285707300240', Setting::get('zendo_whatsapp'));
        $this->assertEquals('Halo Zendo {kode_pesanan} - {nama}', Setting::get('zendo_chat_template'));
        $this->assertEquals('https://food.grab.com/id/id/restaurant/nucomu-cafe-test', Setting::get('grabfood_url'));

        $resetRes = $this->actingAs($admin)->post(route('admin.orders.resetTemplate'));
        $resetRes->assertSessionHas('success');
        $this->assertStringContainsString('{kode_pesanan}', (string) Setting::get('zendo_chat_template'));
    }

    public function test_admin_can_update_dine_in_payment_options_and_qris(): void
    {
        $admin = $this->getAdminUser();

        $fakeFile = UploadedFile::fake()->image('qris.png', 400, 400);

        $response = $this->actingAs($admin)->post(route('admin.orders.updateSettings'), [
            'order_mode_dine_in' => '1',
            'order_dine_in_cash' => '1',
            'order_dine_in_qris' => '1',
            'qris_image' => $fakeFile,
        ]);

        $response->assertSessionHas('success');

        $this->assertEquals('1', Setting::get('order_dine_in_cash'));
        $this->assertEquals('1', Setting::get('order_dine_in_qris'));
        $this->assertNotEmpty(Setting::get('qris_image'));
        $this->assertStringContainsString('uploads/qris/', Setting::get('qris_image'));
    }

    public function test_backward_compatibility_mapping_keeps_zendo_tracking_disabled(): void
    {
        Setting::set('transaction_mode', 'both');
        Setting::set('order_mode_dine_in', '1');
        Setting::set('order_mode_zendo_tracking', '1');
        Setting::set('order_mode_zendo', '1');

        $txSettings = (new NucomuController)->getTransactionSettings();

        $this->assertTrue($txSettings['order_mode_dine_in']);
        $this->assertFalse($txSettings['order_mode_zendo_tracking']);
        $this->assertTrue($txSettings['order_mode_zendo_chat']);
        $this->assertTrue($txSettings['order_mode_zendo']);
        $this->assertTrue($txSettings['is_any_mode_active']);

        Setting::set('order_mode_zendo_chat', '0');
        $txDisabled = (new NucomuController)->getTransactionSettings();
        $this->assertFalse($txDisabled['order_mode_zendo_tracking']);
        $this->assertFalse($txDisabled['order_mode_zendo_chat']);
        $this->assertFalse($txDisabled['order_mode_zendo']);
    }

    public function test_customer_chat_zendo_order_respects_toggle_and_uses_whatsapp_without_gps(): void
    {
        $category = Category::create([
            'name' => 'Signature Coffee',
            'slug' => 'signature-coffee',
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu Gula Aren',
            'slug' => 'kopi-susu-gula-aren',
            'price' => 18000,
            'stock' => 10,
            'is_available' => true,
        ]);

        $payload = [
            'customer_name' => 'Siti Aisyah',
            'customer_phone' => '081299887766',
            'process_method' => 'zendo',
            'delivery_address' => 'Jl. Pahlawan No. 12, Kedungwaru, Tulungagung',
            'distance_km' => 2.5,
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 1000,
                    'qty' => 2,
                ],
            ],
        ];

        // Rejected when Chat ke Zendo is off
        Setting::set('order_mode_zendo_chat', '0');
        $this->postJson(route('nucomu.order.store'), $payload)->assertStatus(422);
        $this->assertSame(0, Order::count());

        // Succeeds via WhatsApp when Chat ke Zendo is on (no GPS delivery_fee, server prices)
        Setting::set('order_mode_zendo_chat', '1');
        Setting::set('zendo_whatsapp', '085707300240');

        $response = $this->postJson(route('nucomu.order.store'), $payload);
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'process_method' => 'zendo',
            'order_channel' => Order::CHANNEL_ZENDO,
            'subtotal' => 36000,
            'delivery_fee' => 0,
            'grand_total' => 36000,
            'uses_barcode' => false,
        ]);
        $this->assertStringStartsWith('https://wa.me/6285707300240?text=', (string) $response->json('whatsapp_url'));
        $this->assertSame(1, Order::count());
    }

    public function test_kasir_order_is_blocked_when_dine_in_mode_is_off(): void
    {
        Setting::set('order_mode_dine_in', '0');
        Setting::set('order_mode_zendo_chat', '1');

        $payload = [
            'customer_name' => 'Agus',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_name' => 'Espresso',
                    'unit_price' => 15000,
                    'qty' => 1,
                    'line_total' => 15000,
                ],
            ],
            'total' => 15000,
        ];

        $response = $this->postJson(route('nucomu.order.store'), $payload);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
        $response->assertJsonFragment([
            'message' => 'Layanan pemesanan makan di kafe sedang dinonaktifkan sementara oleh admin.',
        ]);
    }

    public function test_customer_order_is_blocked_when_all_modes_are_off(): void
    {
        Setting::set('order_mode_dine_in', '0');
        Setting::set('order_mode_grabfood', '0');

        $payload = [
            'customer_name' => 'Agus',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_name' => 'Espresso',
                    'unit_price' => 15000,
                    'qty' => 1,
                    'line_total' => 15000,
                ],
            ],
            'total' => 15000,
        ];

        $response = $this->postJson(route('nucomu.order.store'), $payload);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
        $response->assertJsonFragment([
            'message' => 'Layanan pemesanan makan di kafe sedang dinonaktifkan sementara oleh admin.',
        ]);
    }

    public function test_menu_and_cart_do_not_display_grabfood_button(): void
    {
        Setting::set('grabfood_url', 'https://food.grab.com/id/id/restaurant/nucomu-cafe');

        $response = $this->get(route('menu.all'));

        $response->assertStatus(200);
        $response->assertDontSee('Pesan Menu via GrabFood');
    }

    public function test_all_modes_off_displays_neutral_catalog_notice(): void
    {
        Setting::set('order_mode_dine_in', '0');
        Setting::set('order_mode_zendo_tracking', '0');
        Setting::set('order_mode_zendo_chat', '0');

        $response = $this->get(route('menu.all'));

        $response->assertStatus(200);
        $response->assertSee('Pemesanan online sedang tidak tersedia saat ini');
        $response->assertDontSee('+ Add to Cart');
    }

    public function test_admin_can_filter_orders_by_kind_and_status(): void
    {
        $admin = $this->getAdminUser();

        // 1. Cafe Dine In Order – payment_status=paid so it appears in history
        Order::create([
            'code' => 'NCM-TEST-CAFE',
            'customer_name' => 'Pelanggan Cafe',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'subtotal' => 20000,
            'total' => 20000,
            'status' => 'pending',
            'payment_status' => 'paid',
            'notes' => '[Nomor Meja: 03]',
        ]);

        // 2. Zendo Tracking Order – payment_status=paid so it appears in history
        Order::create([
            'code' => 'NCM-TEST-TRACK',
            'customer_name' => 'Pelanggan Tracking',
            'customer_phone' => '081234567891',
            'order_type' => 'take_away',
            'delivery_address' => 'Jl. Wilis Tulungagung',
            'delivery_fee' => 10000,
            'subtotal' => 30000,
            'total' => 40000,
            'status' => 'processing',
            'payment_status' => 'paid',
            'notes' => '[KURIR ZENDO] Kurir: Kurir Zendo 1 | Tahap_Zendo: delivering | Pin: -8.07,111.92',
        ]);

        // 3. Zendo Chat WA Order – payment_status=unpaid (default); excluded from history
        // per the paid-only history rule. Counts in legacy-param assertions below are
        // adjusted accordingly (only the 2 paid orders above are visible).
        Order::create([
            'code' => 'NCM-TEST-CHAT',
            'customer_name' => 'Pelanggan Chat WA',
            'customer_phone' => '081234567892',
            'order_type' => 'take_away',
            'delivery_address' => 'Jl. Diponegoro Tulungagung',
            'delivery_fee' => 10000,
            'subtotal' => 25000,
            'total' => 35000,
            'status' => 'ready',
            'payment_status' => 'unpaid',
            'notes' => '[KURIR ZENDO] Alamat: Jl. Diponegoro Tulungagung',
        ]);

        // Test filter kind=dine_in (Makan di Cafe)
        $resDineIn = $this->actingAs($admin)->get(route('admin.orders.index', ['kind' => 'dine_in']));
        $resDineIn->assertStatus(200);
        $this->assertCount(1, $resDineIn->viewData('orders'));
        $this->assertEquals('NCM-TEST-CAFE', $resDineIn->viewData('orders')->first()->code);

        // Legacy parameter ?channel=zendo, ?kind=zendo_tracking & ?kind=zendo_chat diperlakukan sebagai "Semua" tanpa error
        // dan hanya menampilkan channel aktif (direct) pada riwayat default
        $resZendo = $this->actingAs($admin)->get(route('admin.orders.index', ['channel' => 'zendo']));
        $resZendo->assertStatus(200);
        $this->assertCount(1, $resZendo->viewData('orders'));
        $this->assertEquals('NCM-TEST-CAFE', $resZendo->viewData('orders')->first()->code);

        $resTrack = $this->actingAs($admin)->get(route('admin.orders.index', ['kind' => 'zendo_tracking']));
        $resTrack->assertStatus(200);
        $this->assertCount(1, $resTrack->viewData('orders'));

        $resChat = $this->actingAs($admin)->get(route('admin.orders.index', ['kind' => 'zendo_chat']));
        $resChat->assertStatus(200);
        $this->assertCount(1, $resChat->viewData('orders'));

        // Parameter status lama (?status=ready) diabaikan tanpa error sesuai spesifikasi redesain
        Order::create([
            'code' => 'NCM-TEST-READY',
            'customer_name' => 'Pelanggan Siap Saji',
            'customer_phone' => '081234567899',
            'order_type' => 'dine_in',
            'subtotal' => 25000,
            'total' => 25000,
            'status' => 'ready',
            'payment_status' => 'paid',
        ]);
        $resReady = $this->actingAs($admin)->get(route('admin.orders.index', ['status' => 'ready']));
        $resReady->assertStatus(200);
        $this->assertCount(2, $resReady->viewData('orders'));
        $this->assertTrue($resReady->viewData('orders')->contains('code', 'NCM-TEST-READY'));
    }

    public function test_admin_can_update_order_status_from_table_dropdown(): void
    {
        $admin = $this->getAdminUser();

        $order = Order::create([
            'code' => 'NCM-TEST-STATUS',
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'subtotal' => 15000,
            'total' => 15000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.orders.updateStatus', $order->id), [
            'status' => 'ready',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('ready', $order->fresh()->status);
    }

    public function test_server_strictly_recalculates_prices_and_ignores_client_tampering(): void
    {
        Setting::set('order_mode_dine_in', '1');
        Setting::set('order_mode_zendo_tracking', '1');
        Setting::set('order_mode_zendo_chat', '0');
        Setting::set('zendo_tier_0_3', '10000');

        $category = Category::create([
            'name' => 'Signature Blend',
            'slug' => 'signature-blend',
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Caramel Macchiato',
            'slug' => 'caramel-macchiato',
            'price' => 25000,
            'is_available' => true,
        ]);

        // Client tampers with unit_price: 500, line_total: 1000, total: 1000 (instead of real 25.000 x 2 = 50.000)
        $tamperedPayload = [
            'customer_name' => 'Hacker Tamper',
            'customer_phone' => '081299998888',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => 'Caramel Macchiato',
                    'unit_price' => 500, // Tampered!
                    'qty' => 2,
                    'line_total' => 1000, // Tampered!
                ],
            ],
            'total' => 1000, // Tampered!
        ];

        $response = $this->postJson(route('nucomu.order.store'), $tamperedPayload);

        $response->assertStatus(200);
        $json = $response->json();

        // Must be recalculated to real 50.000
        $this->assertEquals(50000, $json['subtotal']);
        $this->assertEquals(50000, $json['grand_total']);

        // Check database order record
        $order = Order::where('customer_name', 'Hacker Tamper')->first();
        $this->assertNotNull($order);
        $this->assertEquals(50000, $order->subtotal);
        $this->assertEquals(50000, $order->total);

        // Check database order item record
        $orderItem = $order->items()->first();
        $this->assertNotNull($orderItem);
        $this->assertEquals(25000, $orderItem->unit_price);
        $this->assertEquals(50000, $orderItem->line_total);

        // Client attempt to submit Zendo delivery must be rejected with 422
        $tamperedZendoPayload = [
            'customer_name' => 'Hacker Delivery',
            'customer_phone' => '081299997777',
            'process_method' => 'zendo',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => 'Caramel Macchiato',
                    'unit_price' => 10,
                    'qty' => 3,
                ],
            ],
        ];

        $this->postJson(route('nucomu.order.store'), $tamperedZendoPayload)->assertStatus(422);
    }

    public function test_tampering_and_menu_qty_are_strictly_validated(): void
    {
        Setting::set('order_mode_dine_in', '1');

        $category = Category::create([
            'name' => 'Pastry Test',
            'slug' => 'pastry-test',
            'is_active' => true,
        ]);

        $availableMenu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Croissant Almond',
            'slug' => 'croissant-almond',
            'price' => 30000,
            'stock' => 5,
            'is_available' => true,
        ]);

        $unavailableMenu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Cromboloni Pistachio',
            'slug' => 'cromboloni-pistachio',
            'price' => 35000,
            'stock' => 5,
            'is_available' => false,
        ]);

        // 1. Direct order ignores tampered price & delivery_fee
        $tamperedDirect = [
            'customer_name' => 'Tamper Harga',
            'customer_phone' => '081234500000',
            'process_method' => 'kasir',
            'delivery_fee' => 99999,
            'items' => [
                [
                    'menu_id' => $availableMenu->id,
                    'menu_name' => $availableMenu->name,
                    'unit_price' => 100,
                    'qty' => 2,
                    'line_total' => 200,
                ],
            ],
            'total' => 200,
        ];

        $resFee = $this->postJson(route('nucomu.order.store'), $tamperedDirect);
        $resFee->assertStatus(200);
        $this->assertEquals(0, $resFee->json('delivery_fee'));
        $this->assertEquals(60000, $resFee->json('grand_total'));

        // 2. Client passes invalid qty = 0
        $invalidQty0 = [
            'customer_name' => 'Invalid Qty 0',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_id' => $availableMenu->id,
                    'menu_name' => $availableMenu->name,
                    'qty' => 0,
                ],
            ],
        ];
        $resQty0 = $this->postJson(route('nucomu.order.store'), $invalidQty0);
        $resQty0->assertStatus(422);
        $this->assertStringContainsString('bilangan bulat minimal 1', $resQty0->json('message'));

        // 3. Client passes invalid qty = 1.5 (float)
        $invalidQtyFloat = [
            'customer_name' => 'Invalid Qty Float',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_id' => $availableMenu->id,
                    'menu_name' => $availableMenu->name,
                    'qty' => 1.5,
                ],
            ],
        ];
        $resQtyFloat = $this->postJson(route('nucomu.order.store'), $invalidQtyFloat);
        $resQtyFloat->assertStatus(422);
        $this->assertStringContainsString('bilangan bulat minimal 1', $resQtyFloat->json('message'));

        // 4. Client passes non-existent menu_id
        $nonExistentMenu = [
            'customer_name' => 'Ghost Menu',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_id' => 999999,
                    'menu_name' => 'Ghost Item',
                    'qty' => 1,
                ],
            ],
        ];
        $resGhost = $this->postJson(route('nucomu.order.store'), $nonExistentMenu);
        $resGhost->assertStatus(422);
        $this->assertStringContainsString('tidak ditemukan', $resGhost->json('message'));

        // 5. Client passes menu with is_available = false
        $unavailableReq = [
            'customer_name' => 'Unavailable Menu',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_id' => $unavailableMenu->id,
                    'menu_name' => $unavailableMenu->name,
                    'qty' => 1,
                ],
            ],
        ];
        $resUnavail = $this->postJson(route('nucomu.order.store'), $unavailableReq);
        $resUnavail->assertStatus(422);
        $this->assertStringContainsString('sedang tidak tersedia', $resUnavail->json('message'));
    }

    public function test_homepage_lays_out_reservasi_zendo_whatsapp_and_grabfood(): void
    {
        Setting::set('zendo_whatsapp', '6285707300240');

        $resDefault = $this->get(route('home'));
        $resDefault->assertStatus(200);
        $resDefault->assertSee('Delivery via WhatsApp (Zendo)');
        $resDefault->assertSee('https://wa.me/6285707300240', false);
        $resDefault->assertSee('Pesan Menu Favoritmu di GrabFood');
        $resDefault->assertSee('Reservasi Tempat & Acara');
        $resDefault->assertDontSee('setModalProcessMethod(\'zendo\')', false);
    }
}
