<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\MenuOption;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class NucomuFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_nucomu_home_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Nucomu Cafe');
        $response->assertSee('OUR STORY / TENTANG KAMI');
        $response->assertSee('Berawal dari Rasa,');
        $response->assertSee('BEST MENU');
        $response->assertSee('Explore Our Menu');
        $response->assertSee('Cara Pemesanan');
        $response->assertSee('Layanan');
        $response->assertSee('Pemesanan');
        $response->assertSee('Basque Burnt Cheesecake');
        $response->assertSee('nucomu.css');
        $response->assertSee('nucomu.js');
        $response->assertSee('Jl. Mayor Sujadi, Manggisan, Plosokandang, Kec. Kedungwaru, Kabupaten Tulungagung, Jawa Timur 66221');
        $response->assertSee('200 meter ke timur dari Bravo Swalayan (sisi utara jalan sebelum perempatan).');
        $response->assertSee('+62 859-3496-0910');
        $response->assertSee('wa.me/6285934960910');
        $response->assertSee('contact-tab-slider');
        $response->assertSee('contact-map-perspective-wrap');
        $response->assertSee('contact-map-zoom-target');
        $response->assertSee('contact-btn-shimmer');
        $response->assertSee('contact-invert-fill');
        $response->assertSee('contact-arrow-icon');
        $response->assertSee('global-footer');
        $response->assertSee('footer-status-badge');
        $response->assertSee('footer-hours-card');
        $response->assertSee('footer-quote-box');
        $response->assertSee('footer-magnet-btn');
        $response->assertSee('footer-sun-icon');
        $response->assertSee('footer-moon-icon');
        $response->assertSee('footer-dash-line');
        $response->assertSee('footer-nav-item');
        $response->assertSee('updateNucomuFooterHours');
        $response->assertDontSee('[ISI: alamat lengkap');
        $response->assertDontSee('[ISI: nomor WhatsApp');
    }

    public function test_nucomu_all_menu_page_loads_successfully(): void
    {
        $response = $this->get('/menu');

        $response->assertStatus(200);
        $response->assertSee('Katalog Sajian Nucomu');
        $response->assertSee('Semua Menu');
    }

    public function test_nucomu_reservation_submission_saves_to_database_and_returns_whatsapp_url(): void
    {
        $payload = [
            'fullName' => 'Siti Aminah',
            'phone' => '081234567890',
            'date' => '2026-10-30',
            'time' => '14:30',
            'guestCount' => '4 Orang',
            'serviceType' => 'Birthday Treats',
            'area' => 'Indoor (AC & Working Space)',
            'notes' => 'Meja pojok yang tenang',
        ];

        $response = $this->postJson('/reservasi', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'whatsapp_url',
            'data',
        ]);

        $this->assertDatabaseHas('reservations', [
            'name' => 'Siti Aminah',
            'phone' => '081234567890',
            'status' => 'pending',
        ]);

        $created = Reservation::where('phone', '081234567890')->first();
        $this->assertNotNull($created);
        $this->assertEquals(4, $created->guests);
    }

    public function test_google_maps_reviews_and_website_reviews_both_appear_on_web(): void
    {
        $this->post(route('nucomu.review.store'), [
            'name' => 'Rara Pelanggan Web',
            'handle' => '@rara_web',
            'order_tag' => 'Nucomu Signature Latte',
            'rating' => 5,
            'content' => 'Ulasan dari form website langsung tampil di web.',
        ])->assertRedirect();

        $this->assertDatabaseHas('testimonials', [
            'name' => 'Rara Pelanggan Web',
            'source' => 'website',
            'is_active' => true,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        // Website review appears
        $response->assertSee('Rara Pelanggan Web');
        // All Google Maps reviews also appear unified on web
        $response->assertSee('Dya slma');
        $response->assertSee('Febry Hassan');
        $response->assertSee('Karina Wulan Cahyani');
        $response->assertSee('Muhammad Kaisi');
        $response->assertSee('Tani Kopi');
        $response->assertSee('Aulia Rahma');
        $response->assertSee('data-anim-mode="stacked-3d"', false);
        $response->assertSee('openSingleReviewModal(', false);
        $response->assertSee('id="singleReviewModal"', false);
        $response->assertSee('const HOME_REVIEW_INTERVAL = 60000;', false);
        $response->assertDontSee('id="allReviewsGrid"', false);
        $response->assertDontSee('Mode Animasi:', false);
    }

    public function test_reservation_form_displays_bridal_and_birthday_decoration_packages(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Paket Acara Bridal');
        $response->assertSee('Paket Acara Birthday');
        $response->assertSee('Paket Dekorasi A');
        $response->assertSee('35K');
        $response->assertSee('Paket Dekorasi B');
        $response->assertSee('60K');
        $response->assertSee('Paket Dekorasi C');
        $response->assertSee('100K');
    }

    public function test_order_transaction_supports_kasir_and_chat_zendo_without_gps(): void
    {
        Setting::set('order_mode_dine_in', '1');
        Setting::set('order_mode_zendo_chat', '1');
        Setting::set('zendo_whatsapp', '085707300240');

        $category = Category::create([
            'name' => 'Kopi',
            'slug' => 'kopi',
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Nucomu Signature Coffee',
            'slug' => 'nucomu-signature-coffee',
            'price' => 24000,
            'stock' => 20,
            'is_available' => true,
        ]);

        $orderPage = $this->get(route('home'));
        $orderPage->assertStatus(200);
        $orderPage->assertSee('Checkout Pesanan');
        $orderPage->assertSee('Delivery via WhatsApp (Zendo)');
        $orderPage->assertDontSee('setModalProcessMethod(\'zendo\')', false);
        $orderPage->assertDontSee('Kurir Siaga');

        $this->get(route('nucomu.order'))->assertRedirect(route('home', ['#menu' => true]));

        // When Chat ke Zendo mode is disabled in Admin, process_method=zendo is rejected with 422
        Setting::set('order_mode_zendo_chat', '0');
        $zendoRejected = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Andi Zendo 1',
            'customer_phone' => '081299998888',
            'process_method' => 'zendo',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 24000,
                    'qty' => 2,
                ],
            ],
        ]);
        $zendoRejected->assertStatus(422);

        // When Chat ke Zendo is enabled, WhatsApp chat order succeeds without GPS/tracking
        Setting::set('order_mode_zendo_chat', '1');
        $zendoSuccess = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Andi Zendo Chat',
            'customer_phone' => '081299998888',
            'delivery_address' => 'Jl. Ahmad Yani No. 88',
            'process_method' => 'zendo',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 500, // tampered client price ignored
                    'qty' => 2,
                ],
            ],
        ]);
        $zendoSuccess->assertOk();
        $zendoSuccess->assertJson([
            'success' => true,
            'process_method' => 'zendo',
            'order_channel' => Order::CHANNEL_ZENDO,
            'subtotal' => 48000,
            'delivery_fee' => 0,
            'grand_total' => 48000,
            'uses_barcode' => false,
            'slip_url' => null,
        ]);
        $this->assertStringStartsWith('https://wa.me/6285707300240?text=', (string) $zendoSuccess->json('whatsapp_url'));

        // Direct Cafe / Kasir flow succeeds with server-side calculation and slip URL
        $kasirResponse = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Budi Pelanggan',
            'customer_phone' => '081277776666',
            'process_method' => 'kasir',
            'dine_type' => 'dine_in',
            'table_no' => '04',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 1000, // tampered client price ignored
                    'qty' => 2,
                ],
            ],
        ]);

        $kasirResponse->assertOk();
        $kasirResponse->assertJson([
            'success' => true,
            'process_method' => 'kasir',
            'order_channel' => Order::CHANNEL_DIRECT,
            'subtotal' => 48000,
            'grand_total' => 48000,
            'uses_barcode' => true,
        ]);
        $this->assertNotEmpty($kasirResponse->json('slip_url'));
    }

    public function test_removed_zendo_and_gps_tracking_endpoints_return_404(): void
    {
        $this->get('/zendo/lacak/sample-token')->assertNotFound();
        $this->getJson('/zendo/lacak/sample-token/data')->assertNotFound();
        $this->postJson('/zendo/lacak/sample-token/pin', ['pin' => '1234'])->assertNotFound();
        $this->postJson('/zendo/lacak/sample-token/lokasi', ['lat' => -8.07, 'lng' => 111.91])->assertNotFound();
        $this->get('/zendo/kurir/sample-courier-token')->assertNotFound();
        $this->post('/zendo/kurir/unbind')->assertNotFound();

        $adminUser = User::factory()->create(['role' => 'admin']);
        $this->actingAs($adminUser)->get('/admin/zendo')->assertNotFound();
    }

    public function test_kasir_workspace_requires_login_persists_cookie_and_supports_pos_and_qr_features(): void
    {
        $this->travelTo(Carbon::parse(now('Asia/Jakarta')->toDateString().' 14:00:00', 'Asia/Jakarta'));
        // 1. Unauthenticated visit to /kasir redirects to /kasir/login
        $unauthResponse = $this->get(route('kasir.index'));
        $unauthResponse->assertRedirect(route('kasir.login'));

        // Even if already logged into /admin, visiting /kasir without logging in via /kasir/login redirects to /kasir/login first
        $adminUser = User::factory()->create(['role' => 'admin']);
        $adminVisitWithoutKasirCookie = $this->actingAs($adminUser)->get(route('kasir.index'));
        $adminVisitWithoutKasirCookie->assertRedirect(route('kasir.login'));
        Auth::logout();

        // 2. Login page loads cleanly with the Kasir account automatically ready and without exposing any password
        $loginPage = $this->get(route('kasir.login'));
        $loginPage->assertOk();
        $loginPage->assertSee('Masuk ke Kasir');
        $loginPage->assertSee('Kasir Nucomu');
        $loginPage->assertSee('kasir@nucomu.com');
        $loginPage->assertDontSee('password123');

        // 3. Authenticate as kasir by entering ONLY the password and verify persistent cookie is set
        $loginResponse = $this->post(route('kasir.login.post'), [
            'password' => 'password123',
        ]);
        $loginResponse->assertRedirect(route('kasir.index'));
        $loginResponse->assertCookie(KasirController::KASIR_COOKIE);

        $kasirCookieValue = $loginResponse->getCookie(KasirController::KASIR_COOKIE, false)->getValue();
        $this->assertNotEmpty($kasirCookieValue);

        // 4. Simulate browser reopening after session expires: cookie alone restores auth without re-login
        Auth::logout();
        $this->assertGuest();

        $restoredResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->get(route('kasir.index'));
        $restoredResponse->assertOk();
        $this->assertAuthenticated();
        $this->assertSame('kasir@nucomu.com', auth()->user()->email);

        // Visiting /kasir/login while holding valid cookie redirects straight to /kasir
        Auth::logout();
        $loginRedirect = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->get(route('kasir.login'));
        $loginRedirect->assertRedirect(route('kasir.index'));

        // 5. Verify redesigned 3-tab Kasir workspace (Transaksi, Stok Makanan, Pesanan), menu catalog, and barcode scanner
        $restoredResponse->assertSee('NUCOMU KASIR');
        $restoredResponse->assertSee('Transaksi');
        $restoredResponse->assertSee('Stok<span class="hidden sm:inline"> Makanan</span>', false);
        $restoredResponse->assertSee('Pesanan');
        $restoredResponse->assertSee('Makan di Cafe');
        $restoredResponse->assertSee('Zendo');
        $restoredResponse->assertSee('Scan Barcode');
        $restoredResponse->assertSee('Nucomu Signature Latte');
        $restoredResponse->assertDontSee('GrabFood');

        // 5b. Cashier can control stock directly via POST /kasir/stok
        $stockUpdateResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->postJson(route('kasir.stock.update'), [
                'menu_id' => 1,
                'stock' => 15,
            ]);
        $stockUpdateResponse->assertOk();
        $stockUpdateResponse->assertJson([
            'success' => true,
            'menu_id' => 1,
            'stock' => 15,
            'is_available' => true,
        ]);

        // 6. Create an order from Kasir POS (and verify stock is automatically deducted: 15 - 2 = 13)
        $createOrderResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->postJson(route('kasir.orders.store'), [
                'customer_name' => 'Pelanggan Kasir 1',
                'customer_phone' => '08123456789',
                'order_type' => 'dine_in',
                'table_no' => '03',
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'notes' => 'Less sugar',
                'items' => [
                    [
                        'menu_id' => 1,
                        'menu_name' => 'Nucomu Signature Latte',
                        'unit_price' => 28000,
                        'qty' => 2,
                    ],
                ],
            ]);

        $createOrderResponse->assertOk();
        $createOrderResponse->assertJson([
            'success' => true,
            'order' => [
                'customer_name' => 'Pelanggan Kasir 1',
                'total' => 56000,
                'payment_status' => 'paid',
            ],
        ]);

        $orderCode = $createOrderResponse->json('order.code');
        $orderId = $createOrderResponse->json('order.id');
        $this->assertNotEmpty($orderCode);
        $this->assertSame(13, $createOrderResponse->json('stocks.1'));

        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'code' => $orderCode,
            'customer_name' => 'Pelanggan Kasir 1',
            'total' => 56000,
        ]);

        // 7. Lookup order by code and by full QR URL
        $lookupResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->getJson(route('kasir.orders.lookup', ['code' => $orderCode]));
        $lookupResponse->assertOk();
        $lookupResponse->assertJson([
            'success' => true,
            'order' => [
                'code' => $orderCode,
                'customer_name' => 'Pelanggan Kasir 1',
            ],
        ]);

        $qrUrl = route('admin.orders.qr', ['code' => $orderCode]);
        $lookupByUrlResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->getJson(route('kasir.orders.lookup', ['code' => $qrUrl]));
        $lookupByUrlResponse->assertOk();
        $lookupByUrlResponse->assertJsonPath('order.code', $orderCode);

        // 8. Update order status and payment status
        $updateStatusResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->postJson(route('kasir.orders.status', ['order' => $orderId]), [
                'status' => 'completed',
                'payment_status' => 'paid',
            ]);
        $updateStatusResponse->assertOk();
        $updateStatusResponse->assertJson([
            'success' => true,
            'order' => [
                'status' => 'completed',
                'payment_status' => 'paid',
            ],
        ]);

        $this->assertSame('completed', Order::findOrFail($orderId)->status);

        // 9. Thermal receipt renders properly
        $receiptResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->get(route('kasir.orders.receipt', ['order' => $orderId]));
        $receiptResponse->assertOk();
        $receiptResponse->assertSee($orderCode);
        $receiptResponse->assertSee('Nucomu Signature Latte');

        // 9b. Verify full synchronization between DB Menu table, Admin Menu Panel (/admin/menu), and Kasir (/kasir)
        $kopiCat = Category::create([
            'name' => 'Kopi',
            'slug' => 'kopi',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($adminUser)->post(route('admin.menus.store'), [
            'category_id' => $kopiCat->id,
            'name' => 'Es Kopi Susu Nucomu DB',
            'description' => 'Menu langsung dari database',
            'price' => 24000,
            'stock' => 20,
            'is_available' => 1,
        ])->assertRedirect(route('admin.menus.index'));

        $dbMenu = Menu::where('name', 'Es Kopi Susu Nucomu DB')->firstOrFail();
        $this->assertSame(20, $dbMenu->stock);
        $this->assertTrue($dbMenu->is_available);

        // Kasir sync endpoint sees the DB menu and its exact stock (20)
        $syncResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->getJson(route('kasir.sync'));
        $syncResponse->assertOk();
        $this->assertSame(20, $syncResponse->json("stocks.{$dbMenu->id}.stock"));

        // Cashier updates stock in /kasir -> DB Menu model and /admin/menu reflect new stock (8)
        $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->postJson(route('kasir.stock.update'), [
                'menu_id' => $dbMenu->id,
                'stock' => 8,
            ])->assertOk();

        $this->assertSame(8, $dbMenu->fresh()->stock);

        // Admin toggles menu to unavailable (Habis) -> stock becomes 0 in DB and Kasir
        $this->actingAs($adminUser)
            ->post(route('admin.menus.toggleAvailable', $dbMenu->id))
            ->assertRedirect();
        $this->assertSame(0, $dbMenu->fresh()->stock);
        $this->assertFalse($dbMenu->fresh()->is_available);

        // Admin updates stock via inline stock endpoint -> stock becomes 30 and available in DB and Kasir
        $this->actingAs($adminUser)
            ->postJson(route('admin.menus.updateStock', $dbMenu->id), ['stock' => 30])
            ->assertOk()
            ->assertJson(['success' => true, 'stock' => 30, 'is_available' => true]);
        $this->assertSame(30, $dbMenu->fresh()->stock);
        $this->assertTrue($dbMenu->fresh()->is_available);

        // 10. Logout clears session and expires persistent cookie
        $logoutResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->post(route('kasir.logout'));
        $logoutResponse->assertRedirect(route('kasir.login'));
        $logoutResponse->assertCookieExpired(KasirController::KASIR_COOKIE);
    }

    public function test_kasir_renders_best_sellers_variant_options_and_stores_item_options_cleanly(): void
    {
        $this->travelTo(Carbon::parse(now('Asia/Jakarta')->toDateString().' 14:00:00', 'Asia/Jakarta'));
        KasirController::ensureDefaultKasirUser();
        $loginResponse = $this->post(route('kasir.login.post'), ['password' => 'password123']);
        $kasirCookieValue = $loginResponse->getCookie(KasirController::KASIR_COOKIE, false)->getValue();
        Auth::logout();

        $cat = Category::create([
            'name' => 'Minuman Signature',
            'slug' => 'kopi',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $latte = Menu::create([
            'category_id' => $cat->id,
            'name' => 'Signature Aren Latte',
            'slug' => 'signature-aren-latte',
            'description' => 'Best seller',
            'price' => 25000,
            'stock' => 20,
            'is_available' => true,
            'is_best_seller' => true,
        ]);

        MenuOption::create([
            'menu_id' => $latte->id,
            'name' => 'Iced',
            'price' => 0,
            'type' => 'variant',
        ]);
        MenuOption::create([
            'menu_id' => $latte->id,
            'name' => 'Extra Shot',
            'price' => 5000,
            'type' => 'addon',
        ]);

        $pageResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->get(route('kasir.index'));

        $pageResponse->assertOk();
        $pageResponse->assertSee('Signature Aren Latte');
        $pageResponse->assertSee('Extra Shot');
        $pageResponse->assertSee('Lihat Keranjang');
        $pageResponse->assertViewHas('qrisImageUrl');
        $pageResponse->assertViewHas('bestSellerItems', fn ($items) => $items->contains('id', $latte->id));

        $orderResponse = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
            ->postJson(route('kasir.orders.store'), [
                'order_type' => 'take_away',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 50000,
                'items' => [
                    [
                        'menu_id' => $latte->id,
                        'menu_name' => $latte->name,
                        'unit_price' => 30000,
                        'qty' => 1,
                        'options' => [
                            ['name' => 'Iced', 'price' => 0],
                            ['name' => 'Extra Shot', 'price' => 5000],
                        ],
                        'item_notes' => 'Less ice, Less sugar',
                    ],
                ],
            ]);

        $orderResponse->assertOk();
        $orderResponse->assertJson([
            'success' => true,
            'order' => [
                'total' => 30000,
                'change_amount' => 20000,
            ],
        ]);

        $orderId = $orderResponse->json('order.id');
        $order = Order::with('items')->findOrFail($orderId);
        $this->assertCount(1, $order->items);
        $this->assertSame([
            ['name' => 'Iced', 'price' => 0],
            ['name' => 'Extra Shot', 'price' => 5000],
            'Catatan: Less ice, Less sugar',
        ], $order->items->first()->options);
    }
}
