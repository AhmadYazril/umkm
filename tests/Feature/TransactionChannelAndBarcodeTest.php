<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TransactionChannelAndBarcodeTest extends TestCase
{
    use RefreshDatabase;

    private function createKasirCookie(): string
    {
        User::create([
            'name' => 'Test Kasir',
            'email' => 'kasir@nucomu.com',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);
        $loginResponse = $this->post(route('kasir.login.post'), [
            'email' => 'kasir@nucomu.com',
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

    public function test_zendo_and_grab_orders_have_no_barcode_and_cannot_open_barcode_slip(): void
    {
        Setting::set('order_mode_zendo_chat', '1');
        $menu = $this->createSampleMenu();

        $zendoRes = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Nadia Zendo',
            'customer_phone' => '081234567899',
            'process_method' => 'zendo',
            'barcode_type' => 'barcode', // Must be ignored for Zendo
            'delivery_address' => 'Jl. Diponegoro No. 10, Tulungagung',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 25000,
                    'qty' => 1,
                    'line_total' => 25000,
                ],
            ],
            'total' => 35000,
        ]);

        $zendoRes->assertOk();
        $zendoRes->assertJson([
            'success' => true,
            'order_channel' => Order::CHANNEL_ZENDO,
            'barcode_type' => null,
            'uses_barcode' => false,
            'slip_url' => null,
        ]);

        $zendoOrder = Order::where('code', $zendoRes->json('order_code'))->firstOrFail();
        $this->assertFalse($zendoOrder->uses_barcode);
        $this->assertNull($zendoOrder->effective_barcode_type);

        // Visiting slip route for Zendo or Grab redirects away (no barcode slip)
        $this->get(route('nucomu.order.slip', ['code' => $zendoOrder->code]))
            ->assertRedirect(route('nucomu.order'));

        $grabOrder = Order::factory()->grab()->create([
            'code' => 'NCM-20261126-777',
            'customer_name' => 'Driver Grab',
        ]);

        $this->assertFalse($grabOrder->uses_barcode);
        $this->assertNull($grabOrder->effective_barcode_type);
        $this->get(route('nucomu.order.slip', ['code' => $grabOrder->code]))
            ->assertRedirect(route('nucomu.order'));
    }

    public function test_kasir_pos_supports_direct_and_zendo_channels_while_removing_grabfood_from_kasir(): void
    {
        $this->travelTo(Carbon::parse('2026-11-29 14:00:00', 'Asia/Jakarta'));

        $kasirCookie = $this->createKasirCookie();
        $menu = $this->createSampleMenu();

        // 1. Kasir workspace displays only Makan di Cafe & Zendo (GrabFood removed from Kasir)
        $kasirPage = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->get(route('kasir.index'));
        $kasirPage->assertOk();
        $kasirPage->assertSee('Pilih jenis transaksi');
        $kasirPage->assertSee('Makan di Cafe');
        $kasirPage->assertSee('images/logos/zendo-courier.png');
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

        // 3. Create Zendo manual order in Kasir -> NO barcode, returns Zendo logo
        $zendoRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'customer_name' => 'Kurir Zendo Anton',
                'order_type' => 'dine_in', // Forced to take_away for partner orders
                'order_channel' => Order::CHANNEL_ZENDO,
                'barcode_type' => Order::BARCODE_LINEAR, // Must be ignored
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
        $zendoRes->assertJsonPath('order.order_type', 'take_away');
        $zendoRes->assertJsonPath('order.uses_barcode', false);
        $zendoRes->assertJsonPath('order.barcode_type', null);
        $this->assertNull($zendoRes->json('qr_url'));
        $this->assertNull($zendoRes->json('slip_url'));
        $this->assertStringContainsString('images/logos/zendo-courier.png', (string) $zendoRes->json('order.channel_logo'));

        $zendoReceipt = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->get(route('kasir.orders.receipt', $zendoRes->json('order.id')));
        $zendoReceipt->assertOk();
        $zendoReceipt->assertSee('TRANSAKSI ZENDO');
        $zendoReceipt->assertSee('Tanpa Barcode');
        $zendoReceipt->assertSee('images/logos/zendo-courier.png');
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
        $grabReceipt->assertDontSee('receiptBarcodeTarget', false);
        // 5. Sync endpoint exposes Direct & Zendo orders (and excludes GrabFood from Kasir workspace)
        $syncRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->getJson(route('kasir.sync'));
        $syncRes->assertOk();
        $syncedChannels = collect($syncRes->json('recent_orders'))->pluck('order_channel')->all();
        $this->assertContains(Order::CHANNEL_DIRECT, $syncedChannels);
        $this->assertContains(Order::CHANNEL_ZENDO, $syncedChannels);
        $this->assertNotContains(Order::CHANNEL_GRAB, $syncedChannels);
    }

    public function test_admin_separates_transaction_history_by_direct_zendo_and_grab_and_exports_recap(): void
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

        // Index page: riwayat hanya menampilkan 2 saluran (Makan di Cafe & Zendo)
        // GrabFood tidak tampil di riwayat dan teks catatan pesanan lama muncul
        $indexRes = $this->actingAs($admin)->get(route('admin.orders.index'));
        $indexRes->assertOk();
        $indexRes->assertSee('id="transaction-history-section"', false);
        $indexRes->assertSee('Makan di Cafe');
        $indexRes->assertSee('images/logos/zendo-courier.png');
        $indexRes->assertSee('pesanan lama dari metode yang sudah tidak dipakai tidak ditampilkan');
        $this->assertSame(1, $indexRes->viewData('totalChannelDirect'));
        $this->assertSame(1, $indexRes->viewData('totalChannelZendo'));

        // Filter channel=direct
        $resDirect = $this->actingAs($admin)->get(route('admin.orders.index', ['channel' => 'direct']));
        $resDirect->assertOk();
        $this->assertCount(1, $resDirect->viewData('orders'));
        $this->assertSame($directOrder->code, $resDirect->viewData('orders')->first()->code);

        // Filter channel=zendo
        $resZendo = $this->actingAs($admin)->get(route('admin.orders.index', ['channel' => 'zendo']));
        $resZendo->assertOk();
        $this->assertCount(1, $resZendo->viewData('orders'));
        $this->assertSame($zendoOrder->code, $resZendo->viewData('orders')->first()->code);

        // Tautan lama channel=grab diperlakukan sebagai "Semua" tanpa error, pesanan grab tidak tampil di riwayat
        $resGrab = $this->actingAs($admin)->get(route('admin.orders.index', ['channel' => 'grab']));
        $resGrab->assertOk();
        // Menampilkan pesanan aktif (Direct & Zendo), tidak menampilkan Grab
        $this->assertCount(2, $resGrab->viewData('orders'));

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

    public function test_legacy_grab_order_with_zendo_form_data_is_not_classified_as_zendo(): void
    {
        $legacyDirect = Order::factory()->create([
            'order_channel' => 'legacy',
            'notes' => 'Pesanan makan di tempat',
            'form_data' => null,
            'delivery_address' => null,
        ]);

        $legacyGrab = Order::factory()->create([
            'order_channel' => 'legacy',
            'notes' => '[GRABFOOD] Pesanan Grab',
            'form_data' => ['channel' => 'zendo'],
            'delivery_address' => 'Alamat pelanggan',
        ]);

        $legacyZendo = Order::factory()->create([
            'order_channel' => 'legacy',
            'notes' => '[KURIR ZENDO] Input Kasir',
            'form_data' => null,
            'delivery_address' => 'Alamat pelanggan',
        ]);

        // Legacy tanpa penanda Grab atau Zendo harus dianggap Direct.
        $this->assertSame(
            Order::CHANNEL_DIRECT,
            $legacyDirect->fresh()->channel
        );

        $this->assertTrue(
            Order::query()->forChannel(Order::CHANNEL_DIRECT)
                ->whereKey($legacyDirect->id)
                ->exists()
        );

        // Grab tidak boleh diklasifikasikan sebagai Zendo.
        $this->assertSame(
            Order::CHANNEL_GRAB,
            $legacyGrab->fresh()->channel
        );

        $this->assertFalse(
            Order::query()->forChannel(Order::CHANNEL_ZENDO)
                ->whereKey($legacyGrab->id)
                ->exists()
        );

        // Zendo legacy tetap harus terdeteksi.
        $this->assertTrue(
            Order::query()->forChannel(Order::CHANNEL_ZENDO)
                ->whereKey($legacyZendo->id)
                ->exists()
        );
    }

    public function test_explicit_direct_channel_takes_priority_over_legacy_metadata(): void
    {
        $explicitDirect = Order::factory()->create([
            'order_channel' => Order::CHANNEL_DIRECT,
            'notes' => '[GRABFOOD] Metadata lama',
            'form_data' => ['channel' => 'zendo'],
            'delivery_address' => null,
        ]);

        // Channel eksplisit Direct harus mengalahkan metadata lama.
        $this->assertSame(
            Order::CHANNEL_DIRECT,
            $explicitDirect->fresh()->channel
        );

        // Pesanan ini tidak boleh masuk daftar Grab.
        $this->assertFalse(
            Order::query()->forChannel(Order::CHANNEL_GRAB)
                ->whereKey($explicitDirect->id)
                ->exists()
        );

        // Pesanan ini juga tidak boleh masuk daftar Zendo.
        $this->assertFalse(
            Order::query()->forChannel(Order::CHANNEL_ZENDO)
                ->whereKey($explicitDirect->id)
                ->exists()
        );

        // Pesanan tetap harus ditemukan sebagai Direct.
        $this->assertTrue(
            Order::query()->forChannel(Order::CHANNEL_DIRECT)
                ->whereKey($explicitDirect->id)
                ->exists()
        );
    }

    public function test_all_explicit_channels_override_conflicting_legacy_metadata(): void
    {
        $orders = [
            Order::CHANNEL_DIRECT => Order::factory()->create([
                'order_channel' => Order::CHANNEL_DIRECT,
                'notes' => '[GRABFOOD] Metadata lama',
                'form_data' => ['channel' => 'zendo'],
                'delivery_address' => 'Alamat lama',
            ]),

            Order::CHANNEL_ZENDO => Order::factory()->create([
                'order_channel' => Order::CHANNEL_ZENDO,
                'notes' => '[GRABFOOD] Metadata lama',
                'form_data' => ['channel' => 'grab'],
                'delivery_address' => 'Alamat pelanggan',
            ]),

            Order::CHANNEL_GRAB => Order::factory()->create([
                'order_channel' => Order::CHANNEL_GRAB,
                'notes' => '[KURIR ZENDO] Metadata lama',
                'form_data' => ['channel' => 'zendo'],
                'delivery_address' => 'Alamat pelanggan',
            ]),
        ];

        foreach ($orders as $expectedChannel => $order) {
            // Accessor harus mengikuti channel eksplisit.
            $this->assertSame(
                $expectedChannel,
                $order->fresh()->channel
            );

            // Setiap pesanan hanya boleh masuk satu scope channel.
            foreach (
                [
                    Order::CHANNEL_DIRECT,
                    Order::CHANNEL_ZENDO,
                    Order::CHANNEL_GRAB,
                ] as $channel
            ) {
                $this->assertSame(
                    $expectedChannel === $channel,
                    Order::query()
                        ->forChannel($channel)
                        ->whereKey($order->id)
                        ->exists(),
                    "Order {$order->id} seharusnya hanya masuk channel {$expectedChannel}."
                );
            }
        }
    }

    public function test_ensure_channel_columns_does_not_overwrite_explicit_channels(): void
    {
        $orders = [
            Order::CHANNEL_DIRECT => Order::factory()->create([
                'order_channel' => Order::CHANNEL_DIRECT,
                'notes' => '[GRABFOOD] Metadata lama',
                'form_data' => ['channel' => 'zendo'],
                'delivery_address' => 'Alamat lama',
            ]),
            Order::CHANNEL_ZENDO => Order::factory()->create([
                'order_channel' => Order::CHANNEL_ZENDO,
                'notes' => '[GRABFOOD] Metadata lama',
                'form_data' => ['channel' => 'grab'],
                'delivery_address' => 'Alamat lama',
            ]),
            Order::CHANNEL_GRAB => Order::factory()->create([
                'order_channel' => Order::CHANNEL_GRAB,
                'notes' => '[KURIR ZENDO] Metadata lama',
                'form_data' => ['channel' => 'zendo'],
                'delivery_address' => 'Alamat lama',
            ]),
        ];

        $this->assertTrue(Order::ensureChannelColumnsExist());

        foreach ($orders as $expectedChannel => $order) {
            $this->assertSame(
                $expectedChannel,
                $order->fresh()->order_channel,
                "ensureChannelColumnsExist() mengubah channel eksplisit {$expectedChannel}."
            );
        }
    }

    public function test_explicit_direct_with_only_zendo_metadata_remains_direct(): void
    {
        $order = Order::factory()->create([
            'order_channel' => Order::CHANNEL_DIRECT,
            'notes' => null,
            'form_data' => ['channel' => 'zendo'],
            'delivery_address' => null,
        ]);

        $this->assertSame(
            Order::CHANNEL_DIRECT,
            $order->fresh()->channel
        );

        $this->assertTrue(
            Order::query()->forChannel(Order::CHANNEL_DIRECT)
                ->whereKey($order->id)
                ->exists()
        );

        $this->assertFalse(
            Order::query()->forChannel(Order::CHANNEL_ZENDO)
                ->whereKey($order->id)
                ->exists()
        );

        $this->assertFalse(
            Order::query()->forChannel(Order::CHANNEL_GRAB)
                ->whereKey($order->id)
                ->exists()
        );
    }

    public function test_ensure_channel_columns_backfills_legacy_orders_when_channel_column_is_created(): void
    {
        $grabOrder = Order::factory()->create([
            'order_channel' => Order::CHANNEL_DIRECT,
            'notes' => '[GRABFOOD] Pesanan lama',
            'form_data' => ['channel' => 'zendo'],
            'delivery_address' => 'Alamat pengiriman',
        ]);

        $zendoOrder = Order::factory()->create([
            'order_channel' => Order::CHANNEL_DIRECT,
            'notes' => null,
            'form_data' => ['channel' => 'zendo'],
            'delivery_address' => null,
        ]);

        $directOrder = Order::factory()->create([
            'order_channel' => Order::CHANNEL_DIRECT,
            'notes' => null,
            'form_data' => null,
            'delivery_address' => null,
        ]);

        $emptyAddressOrder = Order::factory()->create([
            'order_channel' => Order::CHANNEL_DIRECT,
            'notes' => null,
            'form_data' => null,
            'delivery_address' => '',
        ]);

        $whitespaceAddressOrder = Order::factory()->create([
            'order_channel' => Order::CHANNEL_DIRECT,
            'notes' => null,
            'form_data' => null,
            'delivery_address' => '   ',
        ]);

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex(['order_channel']);
            $table->dropColumn('order_channel');
        });

        $this->assertFalse(Schema::hasColumn('orders', 'order_channel'));
        $this->assertTrue(Order::ensureChannelColumnsExist());

        $this->assertSame(Order::CHANNEL_GRAB, $grabOrder->fresh()->order_channel);
        $this->assertSame(Order::CHANNEL_ZENDO, $zendoOrder->fresh()->order_channel);
        $this->assertSame(Order::CHANNEL_DIRECT, $directOrder->fresh()->order_channel);
        $this->assertSame(Order::CHANNEL_DIRECT, $emptyAddressOrder->fresh()->order_channel);
        $this->assertSame(Order::CHANNEL_DIRECT, $whitespaceAddressOrder->fresh()->order_channel);
    }

    public function test_legacy_channel_classification_matches_all_channel_scopes(): void
    {
        $cases = [
            [
                'notes' => null,
                'form_data' => null,
                'delivery_address' => null,
                'expected' => Order::CHANNEL_DIRECT,
            ],
            [
                'notes' => null,
                'form_data' => null,
                'delivery_address' => '',
                'expected' => Order::CHANNEL_DIRECT,
            ],
            [
                'notes' => null,
                'form_data' => null,
                'delivery_address' => '   ',
                'expected' => Order::CHANNEL_DIRECT,
            ],
            [
                'notes' => '[GRABFOOD] Pesanan',
                'form_data' => ['channel' => 'zendo'],
                'delivery_address' => 'Alamat pelanggan',
                'expected' => Order::CHANNEL_GRAB,
            ],
            [
                'notes' => null,
                'form_data' => ['channel' => 'grab'],
                'delivery_address' => 'Alamat pelanggan',
                'expected' => Order::CHANNEL_GRAB,
            ],
            [
                'notes' => 'Pesanan biasa',
                'form_data' => null,
                'delivery_address' => 'Alamat pelanggan',
                'expected' => Order::CHANNEL_ZENDO,
            ],
        ];

        foreach ($cases as $index => $case) {
            $order = Order::factory()->create([
                'order_channel' => 'legacy',
                'notes' => $case['notes'],
                'form_data' => $case['form_data'],
                'delivery_address' => $case['delivery_address'],
            ]);

            $this->assertSame(
                $case['expected'],
                $order->fresh()->channel,
                "Klasifikasi accessor gagal pada kasus {$index}."
            );

            foreach (
                [
                    Order::CHANNEL_DIRECT,
                    Order::CHANNEL_ZENDO,
                    Order::CHANNEL_GRAB,
                ] as $channel
            ) {
                $this->assertSame(
                    $case['expected'] === $channel,
                    Order::query()->forChannel($channel)
                        ->whereKey($order->id)
                        ->exists(),
                    "Scope {$channel} tidak konsisten pada kasus {$index}."
                );
            }
        }
    }

    public function test_legacy_zendo_channel_with_whitespace_json_matches_all_channel_scopes(): void
    {
        $order = Order::factory()->create([
            'order_channel' => 'legacy',
            'notes' => null,
            'form_data' => null,
            'delivery_address' => null,
        ]);

        DB::table('orders')
            ->where('id', $order->id)
            ->update([
                'form_data' => '{ "source": "kasir", "channel": "zendo" }',
            ]);

        $this->assertSame(
            Order::CHANNEL_ZENDO,
            $order->fresh()->channel,
            'Accessor gagal membaca JSON dengan spasi.'
        );

        foreach (
            [
                Order::CHANNEL_DIRECT,
                Order::CHANNEL_ZENDO,
                Order::CHANNEL_GRAB,
            ] as $channel
        ) {
            $this->assertSame(
                $channel === Order::CHANNEL_ZENDO,
                Order::query()->forChannel($channel)
                    ->whereKey($order->id)
                    ->exists(),
                "Scope {$channel} gagal membaca JSON dengan spasi."
            );
        }
    }

    public function test_legacy_channel_with_explicit_json_null_and_missing_key_is_direct(): void
    {
        $jsonCases = [
            'explicit_null' => '{"channel": null}',
            'missing_key' => '{"source": "kasir"}',
        ];

        foreach ($jsonCases as $case => $json) {
            $order = Order::factory()->create([
                'order_channel' => 'legacy',
                'notes' => null,
                'form_data' => null,
                'delivery_address' => null,
            ]);

            DB::table('orders')
                ->where('id', $order->id)
                ->update(['form_data' => $json]);

            $this->assertSame(
                Order::CHANNEL_DIRECT,
                $order->fresh()->channel,
                "Accessor gagal pada kasus {$case}."
            );

            foreach (
                [
                    Order::CHANNEL_DIRECT,
                    Order::CHANNEL_ZENDO,
                    Order::CHANNEL_GRAB,
                ] as $channel
            ) {
                $this->assertSame(
                    $channel === Order::CHANNEL_DIRECT,
                    Order::query()->forChannel($channel)
                        ->whereKey($order->id)
                        ->exists(),
                    "Scope {$channel} tidak konsisten pada kasus {$case}."
                );
            }
        }
    }
}
