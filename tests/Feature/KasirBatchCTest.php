<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
<<<<<<< HEAD
=======
use Illuminate\Support\Facades\Hash;
>>>>>>> dcb1ef84321f568354b1417c994ef92947b4c02b
use Tests\TestCase;

class KasirBatchCTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(
            Carbon::parse('2026-11-29 14:00:00', 'Asia/Jakarta')
        );
    }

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

<<<<<<< HEAD
        $cookieValue = $loginResponse->getCookie(KasirController::KASIR_COOKIE, false)->getValue();
=======
        $cookieValue = $loginResponse
            ->getCookie(KasirController::KASIR_COOKIE, false)
            ->getValue();

>>>>>>> dcb1ef84321f568354b1417c994ef92947b4c02b
        Auth::logout();

        return $cookieValue;
    }

    public function test_header_contains_help_button_on_desktop_and_mobile(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();

        $response->assertSee('id="btnKasirHelp"', false);
        $response->assertSee('id="btnKasirHelpMobile"', false);
        $response->assertSee('aria-label="Bantuan"', false);
        $response->assertSee('openHelpModal(this)', false);
    }

    public function test_help_modal_contains_three_step_guide_and_mengerti_button(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();

        $response->assertSee('id="kasirHelpModal"', false);
        $response->assertSee('Panduan Kasir');
        $response->assertSee('Transaksi');
        $response->assertSee('Stok Makanan');
        $response->assertSee('Pesanan');
        $response->assertSee('Mulai Proses');
        $response->assertSee('Tandai Selesai');
        $response->assertSee('Mengerti');
        $response->assertSee('closeHelpModal()', false);
    }

    public function test_order_cards_and_script_contain_lihat_detail_and_reused_summary(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();

        $response->assertSee('showOrderDetailModal', false);
        $response->assertSee('Lihat Detail');
        $response->assertSee('id="successTitleText"', false);
        $response->assertSee('id="btnDetailClose"', false);
        $response->assertSee('Detail Pesanan');
    }

    public function test_script_contains_escape_key_listener_and_safe_modal_dismissal(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();

        $response->assertSee('handleEscapeKey()', false);
        $response->assertSee('registerModalOpen', false);
        $response->assertSee('handleModalClosed', false);
        $response->assertSee('stopCameraStream()', false);
    }

    public function test_stylesheet_contains_prefers_reduced_motion(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();

        $response->assertSee('@media (prefers-reduced-motion: reduce)', false);
        $response->assertSee('animation: none !important;', false);
        $response->assertSee('transition-duration: 0.001ms !important;', false);
    }

    public function test_order_detail_handles_unpaid_order_gracefully(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $cat = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman-c',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $cat->id,
            'name' => 'Es Kopi Susu',
            'slug' => 'es-kopi-susu',
            'price' => 18000,
            'stock' => 15,
            'is_available' => true,
        ]);

        $unpaidOrder = Order::create([
            'code' => 'NCM-DETAIL-001',
            'customer_name' => 'Pelanggan QR Meja 5',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'channel' => 'direct',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => 'cash',
            'subtotal' => 18000,
            'total' => 18000,
        ]);

        OrderItem::create([
            'order_id' => $unpaidOrder->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'qty' => 1,
            'unit_price' => 18000,
            'line_total' => 18000,
            'notes' => 'Less ice',
        ]);

        $syncResponse = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->getJson(route('kasir.sync'));

        $syncResponse->assertOk();

        $recentOrders = $syncResponse->json('recent_orders');

        $found = collect($recentOrders)->firstWhere(
            'code',
            'NCM-DETAIL-001'
        );

        $this->assertNotNull($found);
        $this->assertEquals('unpaid', $found['payment_status']);
        $this->assertEquals(0, $found['cash_received']);
        $this->assertEquals('Less ice', $found['items'][0]['notes']);
    }

    public function test_order_store_response_includes_notes_and_view_uses_shared_render_component(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $cat = Category::create([
            'name' => 'Makanan',
            'slug' => 'makanan-c-note',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $cat->id,
            'name' => 'Nasi Goreng Spesial',
            'slug' => 'nasi-goreng-spesial',
            'price' => 25000,
            'stock' => 10,
            'is_available' => true,
        ]);

        $storeResponse = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'order_type' => 'dine_in',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 30000,
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'unit_price' => 25000,
                        'qty' => 1,
                        'notes' => 'Pedas banget tanpa daun bawang',
                    ],
                ],
            ]);

        $storeResponse->assertOk();

        $this->assertEquals(
            'Pedas banget tanpa daun bawang',
            $storeResponse->json('order.items.0.notes')
        );

        $indexResponse = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $indexResponse->assertOk();

        $indexResponse->assertSee('renderKasirItemsList', false);
        $indexResponse->assertSee('extractNoteFromItem', false);
        $indexResponse->assertSee('Catatan: ${escapeHtml(note)}', false);
        $indexResponse->assertSee('text-[#4A5F54]', false);
    }

    public function test_view_contains_receipt_print_elements_and_print_stylesheet(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();

        $response->assertSee('id="receiptPrintArea"', false);
        $response->assertSee('id="btnSuccessPrintReceipt"', false);
        $response->assertSee('handlePrintReceiptClick()', false);
        $response->assertSee('printReceipt', false);
        $response->assertSee('window.print()', false);
        $response->assertSee('@media print', false);
        $response->assertSee('--receipt-width', false);
        $response->assertSee('58mm', false);
        $response->assertSee('break-inside: avoid', false);
    }

    public function test_kasir_view_inline_scripts_have_no_syntax_errors(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();

        $html = $response->getContent();

        preg_match_all(
            '/<script(?![^>]*src=)[^>]*>(.*?)<\/script>/is',
            $html,
            $matches
        );

        $this->assertNotEmpty($matches[1]);

        $nodeBinary = null;

        $candidates = [
            'D:\\laragon\\bin\\nodejs\\node-v26.5.1-win-x64\\node.exe',
            'D:\\laragon\\bin\\nodejs\\node-v18\\node.exe',
        ];

        foreach ($candidates as $cand) {
            if (file_exists($cand)) {
                $nodeBinary = $cand;
                break;
            }
        }

        if ($nodeBinary) {
            foreach ($matches[1] as $idx => $scriptContent) {
                $tmpFile = sys_get_temp_dir()
                    .DIRECTORY_SEPARATOR
                    .'kasir_test_script_'.$idx.'.js';

                file_put_contents($tmpFile, $scriptContent);

                $out = [];
                $ret = 0;

                exec(
                    '"'.$nodeBinary.'" -c "'.$tmpFile.'" 2>&1',
                    $out,
                    $ret
                );

                @unlink($tmpFile);

                $this->assertSame(
                    0,
                    $ret,
                    "Syntax error found in inline script {$idx}: "
                    .implode("\n", $out)
                );
            }
        }
    }

    public function test_kasir_makan_di_cafe_takeaway_stores_service_type_and_clears_table_number(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $cat = Category::firstOrCreate(
            ['slug' => 'makanan'],
            ['name' => 'Makanan']
        );

        $menu = Menu::firstOrCreate(
            ['slug' => 'mie-goreng'],
            [
                'category_id' => $cat->id,
                'name' => 'Mie Goreng',
                'price' => 20000,
                'stock' => 10,
                'is_available' => true,
            ]
        );

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'service_type' => 'takeaway',
                'table_no' => '9',
                'customer_name' => 'Pelanggan Bungkus',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 20000,
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'unit_price' => 20000,
                        'qty' => 1,
                    ],
                ],
            ]);

        $response->assertOk();
        $response->assertJsonPath('order.service_type', 'takeaway');
        $response->assertJsonPath('order.table_no', null);

        $order = Order::where(
            'code',
            $response->json('order.code')
        )->firstOrFail();

        $this->assertSame('takeaway', $order->service_type);
        $this->assertNull($order->table_id);
        $this->assertNull(data_get($order->form_data, 'table_no'));
    }

    public function test_kasir_order_rejects_invalid_service_type(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $cat = Category::firstOrCreate(
            ['slug' => 'makanan'],
            ['name' => 'Makanan']
        );

        $menu = Menu::firstOrCreate(
            ['slug' => 'mie-kuah'],
            [
                'category_id' => $cat->id,
                'name' => 'Mie Kuah',
                'price' => 18000,
                'stock' => 10,
                'is_available' => true,
            ]
        );

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'service_type' => 'invalid_service',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 20000,
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'unit_price' => 18000,
                        'qty' => 1,
                    ],
                ],
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['service_type']);
    }

    public function test_legacy_order_without_service_type_defaults_to_dine_in(): void
    {
        $order = Order::create([
            'code' => 'NCM-TEST-LEGACY',
            'customer_name' => 'Pelanggan Lama',
            'customer_phone' => '-',
            'order_type' => 'dine_in',
            'order_channel' => 'direct',
            'service_type' => null,
            'subtotal' => 25000,
            'total' => 25000,
            'status' => 'pending',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
        ]);

        $this->assertSame('dine_in', $order->service_type);
        $this->assertSame('Makan di Sini', $order->service_type_label);
    }

    public function test_zendo_order_does_not_store_service_type(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $cat = Category::firstOrCreate(
            ['slug' => 'minuman'],
            ['name' => 'Minuman']
        );

        $menu = Menu::firstOrCreate(
            ['slug' => 'es-teh'],
            [
                'category_id' => $cat->id,
                'name' => 'Es Teh',
                'price' => 5000,
                'stock' => 10,
                'is_available' => true,
            ]
        );

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'zendo',
                'service_type' => 'takeaway',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 5000,
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'unit_price' => 5000,
                        'qty' => 1,
                    ],
                ],
            ]);

        $response->assertOk();
        $response->assertJsonPath('order.service_type', null);

        $order = Order::where(
            'code',
            $response->json('order.code')
        )->firstOrFail();

        $this->assertNull($order->service_type);
    }

    public function test_sync_and_view_payloads_include_service_type_and_ui_elements(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $cat = Category::firstOrCreate(
            ['slug' => 'makanan'],
            ['name' => 'Makanan']
        );

        $menu = Menu::firstOrCreate(
            ['slug' => 'roti-bakar'],
            [
                'category_id' => $cat->id,
                'name' => 'Roti Bakar',
                'price' => 15000,
                'stock' => 10,
                'is_available' => true,
            ]
        );

        $order = Order::create([
            'code' => 'NCM-TEST-SYNC',
            'customer_name' => 'Pelanggan Sync',
            'customer_phone' => '-',
            'order_type' => 'dine_in',
            'order_channel' => 'direct',
            'service_type' => 'takeaway',
            'subtotal' => 15000,
            'total' => 15000,
            'status' => 'pending',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
        ]);

        $syncRes = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->getJson(route('kasir.sync'));

        $syncRes->assertOk();

        $syncedOrders = collect(
            $syncRes->json('recent_orders')
        )->keyBy('code');

        $this->assertTrue(
            $syncedOrders->has('NCM-TEST-SYNC')
        );

        $this->assertSame(
            'takeaway',
            $syncedOrders['NCM-TEST-SYNC']['service_type']
        );

        $viewRes = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $viewRes->assertOk();

        $viewRes->assertSee('id="serviceTypeSegmented"', false);
        $viewRes->assertSee('id="serviceTypeBtn-dine_in"', false);
        $viewRes->assertSee('id="serviceTypeBtn-takeaway"', false);
        $viewRes->assertSee('selectServiceType', false);
        $viewRes->assertSee('BAWA PULANG', false);
        $viewRes->assertSee('id="successServiceTypeRow"', false);
        $viewRes->assertSee('id="successServiceTypeText"', false);
    }
}
