<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasirBatchBTest extends TestCase
{
    use RefreshDatabase;

    private function loginAsKasirAndGetCookie(): string
    {
        KasirController::ensureDefaultKasirUser();
        $loginResponse = $this->post(route('kasir.login.post'), [
            'password' => 'password123',
        ]);
        $loginResponse->assertRedirect(route('kasir.index'));

        $cookieValue = $loginResponse->getCookie(KasirController::KASIR_COOKIE, false)->getValue();
        auth()->logout();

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

    public function test_popular_items_hidden_when_fewer_than_four_menus_sold(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $cat = $this->createCategory();

        $menus = [];
        for ($i = 1; $i <= 3; $i++) {
            $menus[] = Menu::create([
                'category_id' => $cat->id,
                'name' => 'Menu Terjual '.$i,
                'slug' => 'menu-terjual-'.$i,
                'price' => 20000,
                'stock' => 10,
                'is_available' => true,
            ]);
        }

        $order = Order::create([
            'code' => 'NCM-POP-001',
            'customer_name' => 'Test Customer',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'channel' => 'direct',
            'status' => 'processing',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'subtotal' => 60000,
            'total' => 60000,
            'created_at' => now()->subDays(5),
        ]);

        foreach ($menus as $m) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $m->id,
                'menu_name' => $m->name,
                'qty' => 5,
                'unit_price' => 20000,
                'line_total' => 100000,
            ]);
        }

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();
        $response->assertViewHas('popularItems', function ($items) {
            return $items->count() < 4;
        });
        $response->assertDontSee('id="kasirPopularSection"', false);
    }

    public function test_popular_items_visible_when_at_least_four_menus_sold_in_last_30_days(): void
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

        // Sold counts: Menu 1 = 15, Menu 2 = 12, Menu 3 = 10, Menu 4 = 8, Menu 5 = 2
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
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();
        $response->assertViewHas('popularItems', function ($items) use ($menus) {
            return $items->count() === 4
                && $items[0]['id'] === $menus[1]->id
                && $items[1]['id'] === $menus[2]->id
                && $items[2]['id'] === $menus[3]->id
                && $items[3]['id'] === $menus[4]->id;
        });
        $response->assertSee('id="kasirPopularSection"', false);
        $response->assertSee('Paling sering dipesan');
    }

    public function test_popular_items_excludes_out_of_stock_menus(): void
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
                'stock' => $i === 1 ? 0 : 20, // Menu 1 habis
                'is_available' => $i !== 1,
            ]);
        }

        $order = Order::create([
            'code' => 'NCM-POP-003',
            'customer_name' => 'Test Customer',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'channel' => 'direct',
            'status' => 'processing',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'subtotal' => 200000,
            'total' => 200000,
            'created_at' => now()->subDays(2),
        ]);

        $soldMap = [1 => 20, 2 => 15, 3 => 10, 4 => 8, 5 => 5];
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
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();
        $response->assertViewHas('popularItems', function ($items) use ($menus) {
            // Menu 1 (habis) harus dikecualikan, sehingga yang masuk adalah 2, 3, 4, 5
            return $items->count() === 4
                && $items[0]['id'] === $menus[2]->id
                && $items[1]['id'] === $menus[3]->id
                && $items[2]['id'] === $menus[4]->id
                && $items[3]['id'] === $menus[5]->id;
        });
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

        // 1. Validasi: Catatan lebih dari 100 karakter ditolak
        $longNote = str_repeat('a', 105);
        $failResponse = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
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

        // 2. Berhasil disimpan & tag HTML disanitasi
        $successResponse = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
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
        $this->assertEquals('Tanpa gula, pedas sedang', $savedItem->notes);

        // 3. Format Kasir dan response JSON order memuat catatan per item
        $this->assertEquals('Tanpa gula, pedas sedang', $successResponse->json('order.items.0.notes'));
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
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->getJson(route('kasir.sync'));

        $syncResponse->assertOk();
        $syncOrders = $syncResponse->json('recent_orders');
        $matched = collect($syncOrders)->firstWhere('code', 'NCM-NOTE-001');

        $this->assertNotNull($matched);
        $this->assertEquals('Gula pisah ya mas', $matched['items'][0]['notes']);
    }

    public function test_view_contains_batch_b_ux_elements(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $response->assertOk();

        // 1. Elemen catatan per item
        $response->assertSee('cartItemNoteInput-', false);
        $response->assertSee('toggleCartItemNoteInput', false);
        $response->assertSee('saveCartItemNote', false);

        // 2. Layar sukses ringkasan memuat container daftar item
        $response->assertSee('id="successItemsContainer"', false);
        $response->assertSee('id="successItemsList"', false);

        // 3. Transaksi Baru mengingat channel dan auto-fokus desktop
        $response->assertSee('selectTransactionChannel(transactionChannel || \'direct\');', false);
        $response->assertSee('window.innerWidth >= 768', false);
    }
}
