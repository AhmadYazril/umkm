<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class TransactionChannelAndBarcodeTest extends TestCase
{
    use RefreshDatabase;

    private function createKasirCookie(): string
    {
        KasirController::ensureDefaultKasirUser();
        $loginResponse = $this->post(route('kasir.login.post'), [
            'password' => 'password123',
        ]);
        $cookie = $loginResponse->getCookie(KasirController::KASIR_COOKIE, false)->getValue();
        Auth::logout();

        return $cookie;
    }

    private function createSampleMenu(): Menu
    {
        $category = Category::create([
            'name' => 'Kopi Signature',
            'slug' => 'kopi',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        return Menu::create([
            'category_id' => $category->id,
            'name' => 'Nucomu Signature Latte',
            'slug' => 'nucomu-signature-latte',
            'price' => 25000,
            'stock' => 20,
            'is_available' => true,
        ]);
    }

    public function test_customer_direct_order_supports_linear_barcode_and_slip_mode_switcher(): void
    {
        Setting::set('order_mode_dine_in', '1');
        $menu = $this->createSampleMenu();

        $response = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Raka Pratama',
            'customer_phone' => '081234567890',
            'process_method' => 'kasir',
            'barcode_type' => 'barcode',
            'dine_type' => 'dine_in',
            'table_no' => '05',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 25000,
                    'qty' => 2,
                    'line_total' => 50000,
                ],
            ],
            'total' => 50000,
        ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'process_method' => 'kasir',
            'order_channel' => Order::CHANNEL_DIRECT,
            'barcode_type' => Order::BARCODE_LINEAR,
            'uses_barcode' => true,
        ]);

        $orderCode = $response->json('order_code');
        $slipUrl = $response->json('slip_url');
        $this->assertNotEmpty($slipUrl);
        $this->assertStringContainsString('barcode_mode=barcode', $slipUrl);

        $order = Order::where('code', $orderCode)->firstOrFail();
        $this->assertSame(Order::CHANNEL_DIRECT, $order->channel);
        $this->assertSame(Order::BARCODE_LINEAR, $order->effective_barcode_type);
        $this->assertTrue($order->uses_barcode);

        $slipResponse = $this->get($slipUrl);
        $slipResponse->assertOk();
        $slipResponse->assertSee('Barcode Garis');
        $slipResponse->assertSee('QR Code');
        $slipResponse->assertSee('nucomu-barcode.js');
        $slipResponse->assertSee($orderCode);
    }

    public function test_zendo_creation_respects_toggle_and_zendo_and_grab_orders_have_no_barcode_slip(): void
    {
        $menu = $this->createSampleMenu();

        // Disabled Chat ke Zendo & Grab via public web must be rejected (422)
        Setting::set('order_mode_zendo_chat', '0');
        $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Nadia Zendo',
            'customer_phone' => '081234567899',
            'process_method' => 'zendo',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'qty' => 1,
                ],
            ],
        ])->assertStatus(422);

        // Enabled Chat ke Zendo creates CHANNEL_ZENDO WA order without barcode slip
        Setting::set('order_mode_zendo_chat', '1');
        $chatZendoRes = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Nadia Zendo Chat',
            'customer_phone' => '081234567899',
            'delivery_address' => 'Jl. Pahlawan Tulungagung',
            'process_method' => 'zendo',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'qty' => 1,
                ],
            ],
        ]);
        $chatZendoRes->assertOk();
        $chatZendoRes->assertJson([
            'success' => true,
            'order_channel' => Order::CHANNEL_ZENDO,
            'uses_barcode' => false,
            'slip_url' => null,
        ]);
        $this->assertNotEmpty($chatZendoRes->json('whatsapp_url'));

        $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Nadia Grab',
            'process_method' => 'grab',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'qty' => 1,
                ],
            ],
        ])->assertStatus(422);

        // Historical Zendo & Grab DB orders have no barcode and redirect away from slip URL
        $zendoOrder = Order::factory()->zendo()->create([
            'code' => 'NCM-20261126-776',
            'customer_name' => 'Kurir Zendo Arsip',
        ]);
        $this->assertFalse($zendoOrder->uses_barcode);
        $this->assertNull($zendoOrder->effective_barcode_type);
        $this->get(route('nucomu.order.slip', ['code' => $zendoOrder->code]))
            ->assertRedirect(route('home', ['#menu' => true]));

        $grabOrder = Order::factory()->grab()->create([
            'code' => 'NCM-20261126-777',
            'customer_name' => 'Driver Grab',
        ]);

        $this->assertFalse($grabOrder->uses_barcode);
        $this->assertNull($grabOrder->effective_barcode_type);
        $this->get(route('nucomu.order.slip', ['code' => $grabOrder->code]))
            ->assertRedirect(route('home', ['#menu' => true]));
    }

    public function test_kasir_pos_supports_direct_and_zendo_channels_and_rejects_grabfood(): void
    {
        $this->travelTo(Carbon::parse(now('Asia/Jakarta')->toDateString().' 14:00:00', 'Asia/Jakarta'));
        $kasirCookie = $this->createKasirCookie();
        $menu = $this->createSampleMenu();

        // 1. Kasir workspace displays Makan di Cafe and Zendo (GrabFood & legacy logo remain removed)
        $kasirPage = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->get(route('kasir.index'));
        $kasirPage->assertOk();
        $kasirPage->assertSee('Pilih jenis transaksi');
        $kasirPage->assertSee('Makan di Cafe');
        $kasirPage->assertSee('txTypeCard-zendo', false);
        $kasirPage->assertDontSee('images/logos/zendo-courier.png');
        $kasirPage->assertDontSee('images/logos/grabfood.png');
        $kasirPage->assertDontSee('GrabFood');
        $kasirPage->assertSee('nucomu-barcode.js');
        $kasirPage->assertSee('Scan Barcode');

        // 2. Create Direct (Barcode Garis) order in Kasir
        $directRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'customer_name' => 'Tamu Cafe',
                'order_type' => 'dine_in',
                'order_channel' => Order::CHANNEL_DIRECT,
                'barcode_type' => Order::BARCODE_LINEAR,
                'table_no' => '02',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 30000,
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'unit_price' => 25000,
                        'qty' => 1,
                    ],
                ],
            ]);

        $directRes->assertOk();
        $directRes->assertJsonPath('order.order_channel', Order::CHANNEL_DIRECT);
        $directRes->assertJsonPath('order.uses_barcode', true);
        $directRes->assertJsonPath('order.barcode_type', Order::BARCODE_LINEAR);
        $directRes->assertJsonPath('order.change_amount', 5000);
        $this->assertNotNull($directRes->json('qr_url'));
        $this->assertNotNull($directRes->json('slip_url'));

        // Direct receipt displays switchable barcode & QR
        $directReceipt = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->get(route('kasir.orders.receipt', $directRes->json('order.id')));
        $directReceipt->assertOk();
        $directReceipt->assertSee('receiptBarcodeTarget', false);
        $directReceipt->assertSee('Barcode Garis');

        // 3. Zendo channel succeeds on Kasir POS store endpoint without barcode slip and renders Zendo receipt safely
        $zendoRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'customer_name' => 'Kurir Zendo Anton',
                'order_type' => 'take_away',
                'order_channel' => Order::CHANNEL_ZENDO,
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 50000,
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'unit_price' => 25000,
                        'qty' => 2,
                    ],
                ],
            ]);

        $zendoRes->assertOk();
        $zendoRes->assertJsonPath('order.order_channel', Order::CHANNEL_ZENDO);
        $zendoRes->assertJsonPath('order.uses_barcode', false);
        $zendoRes->assertJsonPath('qr_url', null);
        $zendoRes->assertJsonPath('slip_url', null);

        $zendoReceipt = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->get(route('kasir.orders.receipt', $zendoRes->json('order.id')));
        $zendoReceipt->assertOk();
        $zendoReceipt->assertDontSee('receiptBarcodeTarget', false);

        // 4. GrabFood is rejected on Kasir POS store endpoint, while existing Grab orders still render receipt cleanly
        $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'customer_name' => 'GF-8821 Andi',
                'order_type' => 'take_away',
                'order_channel' => Order::CHANNEL_GRAB,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'unit_price' => 25000,
                        'qty' => 1,
                    ],
                ],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('order_channel');

        $historicalGrabOrder = Order::factory()->grab()->create([
            'code' => 'NCM-20261126-888',
            'customer_name' => 'GF-8821 Andi',
        ]);
        $grabReceipt = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->get(route('kasir.orders.receipt', $historicalGrabOrder->id));
        $grabReceipt->assertOk();
        $grabReceipt->assertSee('TRANSAKSI GRABFOOD');
        $grabReceipt->assertSee('Tanpa Barcode');
        $grabReceipt->assertSee('images/logos/grabfood.png');
        $grabReceipt->assertDontSee('receiptBarcodeTarget', false);

        // 5. Sync endpoint exposes Direct & archived Zendo orders (and excludes GrabFood from Kasir workspace)
        $syncRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->getJson(route('kasir.sync'));
        $syncRes->assertOk();
        $syncedChannels = collect($syncRes->json('recent_orders'))->pluck('order_channel')->all();
        $this->assertContains(Order::CHANNEL_DIRECT, $syncedChannels);
        $this->assertContains(Order::CHANNEL_ZENDO, $syncedChannels);
        $this->assertNotContains(Order::CHANNEL_GRAB, $syncedChannels);
    }

    public function test_admin_displays_direct_transaction_history_without_zendo_logo_and_exports_recap(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $directOrder = Order::factory()->linearBarcode()->create([
            'code' => 'NCM-20261126-101',
            'customer_name' => 'Pelanggan Langsung',
            'subtotal' => 40000,
            'total' => 40000,
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => now(),
        ]);

        $zendoOrder = Order::factory()->zendo()->create([
            'code' => 'NCM-20261126-102',
            'customer_name' => 'Pelanggan Zendo',
            'subtotal' => 55000,
            'total' => 55000,
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => now(),
        ]);

        $grabOrder = Order::factory()->grab()->create([
            'code' => 'NCM-20261126-103',
            'customer_name' => 'Pelanggan GrabFood',
            'subtotal' => 70000,
            'total' => 70000,
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => now(),
        ]);

        // Index page: riwayat hanya menampilkan saluran aktif (Makan di Cafe) tanpa logo Zendo
        $indexRes = $this->actingAs($admin)->get(route('admin.orders.index'));
        $indexRes->assertOk();
        $indexRes->assertSee('id="transaction-history-section"', false);
        $indexRes->assertSee('Makan di Cafe');
        $indexRes->assertDontSee('images/logos/zendo-courier.png');
        $indexRes->assertSee('pesanan lama dari metode yang sudah tidak dipakai tidak ditampilkan');
        $this->assertSame(1, $indexRes->viewData('totalChannelDirect'));

        // Filter channel=direct
        $resDirect = $this->actingAs($admin)->get(route('admin.orders.index', ['channel' => 'direct']));
        $resDirect->assertOk();
        $this->assertCount(1, $resDirect->viewData('orders'));
        $this->assertSame($directOrder->code, $resDirect->viewData('orders')->first()->code);

        // Legacy channel=zendo & channel=grab normalized safely without error
        $resZendo = $this->actingAs($admin)->get(route('admin.orders.index', ['channel' => 'zendo']));
        $resZendo->assertOk();
        $this->assertCount(1, $resZendo->viewData('orders'));

        $resGrab = $this->actingAs($admin)->get(route('admin.orders.index', ['channel' => 'grab']));
        $resGrab->assertOk();
        $this->assertCount(1, $resGrab->viewData('orders'));

        // Export PDF filtered by channel=grab contains ONLY the Grab order
        $pdfRes = $this->actingAs($admin)->get(route('admin.orders.export', [
            'period' => 'monthly',
            'month' => now()->format('Y-m'),
            'channel' => 'grab',
            'format' => 'pdf',
        ]));
        $pdfRes->assertOk();
        $pdfRes->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString($grabOrder->code, $pdfRes->getContent());
        $this->assertStringNotContainsString($directOrder->code, $pdfRes->getContent());
        $this->assertStringNotContainsString($zendoOrder->code, $pdfRes->getContent());
    }

    public function test_admin_scan_page_extracts_order_code_from_both_linear_barcode_and_qr_url(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::factory()->linearBarcode()->create([
            'code' => 'NCM-20261126-505',
            'customer_name' => 'Pemindai Barcode',
        ]);

        // 1. Plain 1D barcode string (typed by USB/Bluetooth scanner)
        $resBarcode = $this->actingAs($admin)->get(route('admin.orders.scan.search', [
            'code' => 'NCM-20261126-505',
        ]));
        $resBarcode->assertOk();
        $resBarcode->assertSee('NCM-20261126-505');
        $resBarcode->assertSee('Pemindai Barcode');
        $resBarcode->assertSee('nucomu-barcode.js');
        $resBarcode->assertSee('adminHttpCameraNotice', false);

        // 2. Full QR URL scanned over LAN IP
        $resQrUrl = $this->actingAs($admin)->get(route('admin.orders.scan.search', [
            'code' => 'http://192.168.137.221:8000/qr/pesanan/NCM-20261126-505',
        ]));
        $resQrUrl->assertOk();
        $resQrUrl->assertSee('NCM-20261126-505');
        $resQrUrl->assertSee('Pemindai Barcode');
    }
}
