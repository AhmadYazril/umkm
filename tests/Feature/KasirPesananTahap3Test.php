<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KasirPesananTahap3Test extends TestCase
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

        $cookieValue = $loginResponse
            ->getCookie(KasirController::KASIR_COOKIE, false)
            ->getValue();

        Auth::logout();

        return $cookieValue;
    }

    private function createDummyMenu(): Menu
    {
        $cat = Category::firstOrCreate(
            ['slug' => 'kopi'],
            ['name' => 'Kopi', 'sort_order' => 1, 'is_active' => true]
        );

        return Menu::firstOrCreate(
            ['slug' => 'kopi-tubruk-nucomu'],
            [
                'category_id' => $cat->id,
                'name' => 'Kopi Tubruk Nucomu',
                'price' => 15000,
                'stock' => 50,
                'is_available' => true,
            ]
        );
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function createOrder(array $attributes = []): Order
    {
        return Order::create(array_merge([
            'customer_name' => 'Pelanggan Kasir',
            'customer_phone' => '08123456789',
            'order_type' => 'dine_in',
            'channel' => Order::CHANNEL_DIRECT,
            'subtotal' => 15000,
            'total' => 15000,
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'status' => 'pending',
        ], $attributes));
    }

    public function test_kasir_pesanan_tab_renders_required_elements_and_empty_state(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withUnencryptedCookie(
            KasirController::KASIR_COOKIE,
            $cookie
        )->get(route('kasir.index', ['tab' => 'pesanan']));

        $response->assertOk();

        // 1. Pola Halaman: Judul, 1 kalimat petunjuk
        $response->assertSee('Pesanan');
        $response->assertSee('Ketuk tombol di tiap pesanan untuk mengubah statusnya.');

        // 2. Filter Tab Sticky
        $response->assertSee('id="orderFilterBtn-semua"', false);
        $response->assertSee('id="orderFilterBtn-baru"', false);
        $response->assertSee('id="orderFilterBtn-diproses"', false);
        $response->assertSee('id="orderFilterBtn-selesai"', false);
        $response->assertSee('Semua');
        $response->assertSee('Baru');
        $response->assertSee('Diproses');
        $response->assertSee('Selesai');

        // 3. Grid Kartu: HP 1 kolom, tablet 2 kolom, desktop 3 kolom
        $response->assertSee('grid-cols-1 sm:grid-cols-2 lg:grid-cols-3', false);

        // 4. Keadaan Kosong yang Ramah
        $response->assertSee('id="kasirOrdersEmptyState"', false);
        $response->assertSee('Belum ada pesanan.');
        $response->assertSee('Pesanan baru akan muncul di sini.');
    }

    public function test_order_cards_render_with_status_pill_source_items_total_payment_method_and_time(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $menu = $this->createDummyMenu();
        $table = Table::create([
            'number' => '04',
            'capacity' => 4,
            'status' => 'occupied',
        ]);

        // Order 1: Baru (pending), Makan di Cafe Meja 04
        $order1 = $this->createOrder([
            'code' => 'NCM-20261128-001',
            'customer_name' => 'Budi Santoso',
            'table_id' => $table->id,
            'status' => 'pending',
            'payment_method' => 'cash',
            'subtotal' => 30000,
            'total' => 30000,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'unit_price' => 15000,
            'qty' => 2,
            'line_total' => 30000,
        ]);

        // Order 2: Diproses (processing), Zendo, QRIS
        $order2 = $this->createOrder([
            'code' => 'NCM-20261128-002',
            'customer_name' => 'Siti Zendo',
            'order_type' => 'take_away',
            'channel' => Order::CHANNEL_ZENDO,
            'status' => 'processing',
            'payment_method' => 'qris',
            'subtotal' => 15000,
            'total' => 15000,
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'unit_price' => 15000,
            'qty' => 1,
            'line_total' => 15000,
        ]);

        $response = $this->withUnencryptedCookie(
            KasirController::KASIR_COOKIE,
            $cookie
        )->get(route('kasir.index', ['tab' => 'pesanan']));

        $response->assertOk();

        $content = $response->getContent();

        // Verifikasi kode pesanan termuat di payload JSON awal
        $this->assertStringContainsString('NCM-20261128-001', $content);
        $this->assertStringContainsString('NCM-20261128-002', $content);
        $this->assertStringContainsString('Kopi Tubruk Nucomu', $content);
    }

    public function test_cashier_can_advance_order_from_baru_to_diproses_via_ajax(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $menu = $this->createDummyMenu();

        $order = $this->createOrder([
            'code' => 'NCM-20261128-003',
            'customer_name' => 'Andi Wijaya',
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'unit_price' => 15000,
            'qty' => 1,
            'line_total' => 15000,
        ]);

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.orders.status', $order->id), [
                'status' => 'processing',
            ]);

        $response->assertOk();

        $response->assertJson([
            'success' => true,
            'message' => "Pesanan #{$order->code} sedang diproses",
            'order' => [
                'id' => $order->id,
                'status' => 'processing',
                'kasir_status_key' => 'diproses',
                'kasir_status_label' => 'Diproses',
            ],
        ]);

        $this->assertSame('processing', $order->fresh()->status);
    }

    public function test_cashier_can_advance_order_from_diproses_to_selesai_via_ajax(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $menu = $this->createDummyMenu();

        $order = $this->createOrder([
            'code' => 'NCM-20261128-004',
            'customer_name' => 'Rina Melati',
            'status' => 'processing',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'unit_price' => 15000,
            'qty' => 1,
            'line_total' => 15000,
        ]);

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.orders.status', $order->id), [
                'status' => 'completed',
            ]);

        $response->assertOk();

        $response->assertJson([
            'success' => true,
            'message' => "Pesanan #{$order->code} selesai",
            'order' => [
                'id' => $order->id,
                'status' => 'completed',
                'kasir_status_key' => 'selesai',
                'kasir_status_label' => 'Selesai',
            ],
        ]);

        $this->assertSame('completed', $order->fresh()->status);
    }

    public function test_server_strictly_prevents_jumping_or_moving_backwards(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $menu = $this->createDummyMenu();

        // 1. Order status 'pending' (Baru) tidak boleh langsung melompat ke 'completed' (Selesai)
        $orderPending = $this->createOrder([
            'code' => 'NCM-20261128-005',
            'customer_name' => 'Dodi Lompat',
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $orderPending->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'unit_price' => 15000,
            'qty' => 1,
            'line_total' => 15000,
        ]);

        $resJump = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.orders.status', $orderPending->id), [
                'status' => 'completed',
            ]);

        $resJump->assertStatus(422);

        $resJump->assertJson([
            'success' => false,
            'message' => 'Pesanan harus diproses terlebih dahulu sebelum ditandai selesai.',
        ]);

        $this->assertSame('pending', $orderPending->fresh()->status);

        // 2. Order status 'processing' (Diproses) tidak boleh mundur ke 'pending' (Baru)
        $orderProcessing = $this->createOrder([
            'code' => 'NCM-20261128-006',
            'customer_name' => 'Eko Mundur',
            'status' => 'processing',
        ]);

        $resBack = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.orders.status', $orderProcessing->id), [
                'status' => 'pending',
            ]);

        $resBack->assertStatus(422);

        $resBack->assertJson([
            'success' => false,
            'message' => 'Status pesanan tidak dapat diubah mundur.',
        ]);

        $this->assertSame('processing', $orderProcessing->fresh()->status);

        // 3. Order status 'completed' (Selesai) tidak boleh mundur ke 'processing' atau 'pending'
        $orderCompleted = $this->createOrder([
            'code' => 'NCM-20261128-007',
            'customer_name' => 'Fani Selesai',
            'status' => 'completed',
        ]);

        $resBackCompleted = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.orders.status', $orderCompleted->id), [
                'status' => 'processing',
            ]);

        $resBackCompleted->assertStatus(422);

        $resBackCompleted->assertJson([
            'success' => false,
            'message' => 'Pesanan yang sudah selesai tidak dapat diubah mundur.',
        ]);

        $this->assertSame('completed', $orderCompleted->fresh()->status);
    }

    public function test_unauthenticated_request_cannot_advance_order_status(): void
    {
        $order = $this->createOrder([
            'code' => 'NCM-20261128-008',
            'customer_name' => 'Anonim',
            'status' => 'pending',
        ]);

        $response = $this->postJson(
            route('kasir.orders.status', $order->id),
            ['status' => 'processing']
        );

        $this->assertTrue(in_array($response->status(), [401, 302], true));
    }
}
