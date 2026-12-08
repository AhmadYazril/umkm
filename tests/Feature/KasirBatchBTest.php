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

class KasirBatchBTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Gunakan waktu 14:00 WIB agar tes transaksi
        // tidak terhalang pemeriksaan jam operasional kafe.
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

    private function createCategory(): Category
    {
        return Category::create([
            'name' => 'Menu Cafe',
            'slug' => 'menu-cafe',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    public function test_popular_items_section_is_not_displayed_on_kasir_page(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $cat = $this->createCategory();

        $menus = [];

        for ($i = 1; $i <= 5; $i++) {
            $menus[$i] = Menu::create([
                'category_id' => $cat->id,
                'name' => 'Menu Populer '.$i,
                'slug' => 'menu-populer-'.$i,
                'price' => 20000,
                'stock' => 20,
                'is_available' => true,
            ]);
        }

        $order = Order::create([
            'code' => 'NCM-POP-002',
            'customer_name' => 'Test Customer',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'channel' => 'direct',
            'status' => 'processing',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'subtotal' => 200000,
            'total' => 200000,
            'created_at' => now()->subDays(3),
        ]);

        $soldMap = [1 => 15, 2 => 12, 3 => 10, 4 => 8, 5 => 2];

        foreach ($soldMap as $idx => $qty) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $menus[$idx]->id,
                'menu_name' => $menus[$idx]->name,
                'qty' => $qty,
                'unit_price' => 20000,
                'line_total' => 20000 * $qty,
            ]);
        }

        $response = $this->withCredentials()
            ->withUnencryptedCookie(
                KasirController::KASIR_COOKIE,
                $cookie
            )
            ->get(route('kasir.index'));

        $response->assertOk();
        $response->assertDontSee('id="kasirPopularSection"', false);
        $response->assertDontSee('Paling sering dipesan');
    }

    public function test_order_item_notes_validated_sanitized_and_stored(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $cat = $this->createCategory();

        $menu = Menu::create([
            'category_id' => $cat->id,
            'name' => 'Kopi Pedas',
            'slug' => 'kopi-pedas',
            'price' => 25000,
            'stock' => 10,
            'is_available' => true,
        ]);

        // 1. Validasi: Catatan lebih dari 100 karakter ditolak.
        $longNote = str_repeat('a', 105);

        $failResponse = $this->withCredentials()
            ->withUnencryptedCookie(
                KasirController::KASIR_COOKIE,
                $cookie
            )
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'order_type' => 'dine_in',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 25000,
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'unit_price' => 25000,
                        'qty' => 1,
                        'notes' => $longNote,
                    ],
                ],
            ]);

        $failResponse->assertStatus(422);

        // 2. Berhasil disimpan dan tag HTML disanitasi.
        $successResponse = $this->withCredentials()
            ->withUnencryptedCookie(
                KasirController::KASIR_COOKIE,
                $cookie
            )
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'order_type' => 'dine_in',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 25000,
                'items' => [
                    [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'unit_price' => 25000,
                        'qty' => 1,
                        'notes' => '<b>Tanpa gula</b>, pedas sedang',
                    ],
                ],
            ]);

        $successResponse->assertOk();

        $createdOrder = Order::latest('id')->first();

        $this->assertNotNull($createdOrder);

        $savedItem = $createdOrder->items()->first();

        $this->assertNotNull($savedItem);

        $this->assertEquals(
            'Tanpa gula, pedas sedang',
            $savedItem->notes
        );

        // 3. Response JSON memuat catatan per item.
        $this->assertEquals(
            'Tanpa gula, pedas sedang',
            $successResponse->json('order.items.0.notes')
        );
    }

    public function test_order_sync_returns_item_notes(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $cat = $this->createCategory();

        $menu = Menu::create([
            'category_id' => $cat->id,
            'name' => 'Teh Hangat',
            'slug' => 'teh-hangat',
            'price' => 10000,
            'stock' => 10,
            'is_available' => true,
        ]);

        $order = Order::create([
            'code' => 'NCM-NOTE-001',
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'channel' => 'direct',
            'status' => 'pending',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'subtotal' => 10000,
            'total' => 10000,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'qty' => 1,
            'unit_price' => 10000,
            'line_total' => 10000,
            'notes' => 'Gula pisah ya mas',
        ]);

        $syncResponse = $this->withCredentials()
            ->withUnencryptedCookie(
                KasirController::KASIR_COOKIE,
                $cookie
            )
            ->getJson(route('kasir.sync'));

        $syncResponse->assertOk();

        $syncOrders = $syncResponse->json('recent_orders');

        $matched = collect($syncOrders)->firstWhere(
            'code',
            'NCM-NOTE-001'
        );

        $this->assertNotNull($matched);

        $this->assertEquals(
            'Gula pisah ya mas',
            $matched['items'][0]['notes']
        );
    }

    public function test_view_contains_batch_b_ux_elements(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(
                KasirController::KASIR_COOKIE,
                $cookie
            )
            ->get(route('kasir.index'));

        $response->assertOk();

        // 1. Elemen catatan per item.
        $response->assertSee('cartItemNoteInput-', false);
        $response->assertSee('toggleCartItemNoteInput', false);
        $response->assertSee('saveCartItemNote', false);

        // 2. Container daftar item pada layar sukses.
        $response->assertSee('id="successItemsContainer"', false);
        $response->assertSee('id="successItemsList"', false);

        // 3. Channel transaksi dan auto-fokus desktop.
        $response->assertSee(
            'selectTransactionChannel(transactionChannel || \'direct\');',
            false
        );

        $response->assertSee('window.innerWidth >= 768', false);
    }
}
