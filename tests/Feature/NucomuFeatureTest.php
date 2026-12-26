<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Http\Controllers\NucomuController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\MenuOption;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NucomuFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_account_cannot_login_to_kasir_with_explicit_credentials(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-kasir-test@nucomu.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->from(route('kasir.login'))
            ->post(route('kasir.login.post'), [
                'email' => $admin->email,
                'password' => 'password123',
            ]);

        $response->assertRedirect(route('kasir.login'));
        $response->assertSessionHasErrors([
            'email' => 'Akun Anda tidak memiliki akses ke halaman Kasir.',
        ]);
        $response->assertSessionMissing('kasir_authenticated');
        $response->assertCookieMissing(KasirController::KASIR_COOKIE);
        $this->assertGuest();
    }

    public function test_nucomu_home_page_loads_successfully(): void
    {
        $aboutResponse = $this->get('/');
        $aboutResponse->assertStatus(200);
        $aboutResponse->assertSee('Nucomu Cafe');
        $aboutResponse->assertSee('OUR STORY / TENTANG KAMI');
        $aboutResponse->assertSee('Berawal dari Rasa,');
        $aboutResponse->assertSee(route('home'), false);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Nucomu Cafe');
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

        $response = $this->get(route('home'));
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
        $response = $this->get(route('home'));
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

    public function test_order_transaction_supports_kasir_zendo_and_both_modes(): void
    {
        Setting::set('transaction_mode', 'both');
        Setting::set('zendo_courier_count', '2');
        Setting::set('zendo_courier_1_name', 'Kurir Zendo 1');
        Setting::set('zendo_courier_1_phone', '085712345678');
        Setting::set('zendo_courier_1_status', 'idle');
        Setting::set('zendo_courier_2_name', 'Kurir Zendo 2');
        Setting::set('zendo_courier_2_phone', '081398765432');
        Setting::set('zendo_courier_2_status', 'idle');

        $orderPage = $this->get(route('home'));
        $orderPage->assertStatus(200);
        $orderPage->assertSee('Kurir Zendo');
        $orderPage->assertSee('2 Kurir Siaga');
        $orderPage->assertSee('Kasir');

        $this->get(route('nucomu.order'))->assertRedirect(route('home', ['#menu' => true]));

        // Order 1: Picks randomly between idle Courier 1 and Courier 2
        $zendoResponse1 = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Andi Zendo 1',
            'customer_phone' => '081299998888',
            'delivery_address' => 'Jl. Basuki Rahmat No. 12, Tulungagung',
            'distance_km' => 4.5,
            'customer_lat' => -8.0995,
            'customer_lng' => 111.8965,
            'process_method' => 'zendo',
            'notes' => 'Less ice',
            'items' => [
                [
                    'menu_id' => 1,
                    'menu_name' => 'Nucomu Signature Coffee',
                    'unit_price' => 24000,
                    'qty' => 2,
                    'line_total' => 48000,
                ],
            ],
            'total' => 63000,
        ]);

        $zendoResponse1->assertStatus(200);
        $zendoResponse1->assertJson([
            'success' => true,
            'process_method' => 'zendo',
            'dispatch_reason' => 'random_idle',
            'delivery_fee' => 15000,
            'grand_total' => 63000,
            'slip_url' => null,
        ]);

        $firstAssignedPhone = $zendoResponse1->json('zendo_contact');
        $this->assertContains($firstAssignedPhone, ['6285712345678', '6281398765432']);

        // Order 2: Automatically goes to the remaining idle courier who has not received an order yet
        $zendoResponse2 = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Budi Zendo 2',
            'customer_phone' => '081277776666',
            'delivery_address' => 'Jl. Pahlawan No. 8, Tulungagung',
            'distance_km' => 2.0,
            'process_method' => 'zendo',
            'items' => [
                [
                    'menu_id' => 1,
                    'menu_name' => 'Nucomu Signature Coffee',
                    'unit_price' => 24000,
                    'qty' => 1,
                    'line_total' => 24000,
                ],
            ],
            'total' => 34000,
        ]);

        $zendoResponse2->assertStatus(200);
        $secondAssignedPhone = $zendoResponse2->json('zendo_contact');
        $this->assertNotEquals($firstAssignedPhone, $secondAssignedPhone);
        $this->assertSame('random_idle', $zendoResponse2->json('dispatch_reason'));

        // Now BOTH couriers have active orders. Mark Courier 1 as "Hampir Selesai Pengiriman" (almost_done)
        Setting::set('zendo_courier_1_status', 'almost_done');

        // Order 3: Since all couriers have orders, it must route to Courier 1 (almost_done)
        $zendoResponse3 = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Citra Zendo 3',
            'customer_phone' => '081255554444',
            'delivery_address' => 'Jl. Diponegoro No. 45, Tulungagung',
            'distance_km' => 3.0,
            'process_method' => 'zendo',
            'items' => [
                [
                    'menu_id' => 1,
                    'menu_name' => 'Nucomu Signature Coffee',
                    'unit_price' => 24000,
                    'qty' => 1,
                    'line_total' => 24000,
                ],
            ],
            'total' => 34000,
        ]);

        $zendoResponse3->assertStatus(200);
        $zendoResponse3->assertJson([
            'success' => true,
            'courier_name' => 'Kurir Zendo 1',
            'zendo_contact' => '6285712345678',
            'dispatch_reason' => 'almost_done',
        ]);

        $controller = app(NucomuController::class);
        $tariff = [
            'tier_0_3' => 10000,
            'tier_3_4' => 12000,
            'tier_4_5' => 15000,
            'tier_5_6' => 17000,
            'tier_6_7' => 18000,
            'extra_per_km' => 2500,
        ];
        $this->assertSame(10000, $controller->calculateZendoDeliveryFee(2.5, $tariff));
        $this->assertSame(12000, $controller->calculateZendoDeliveryFee(3.5, $tariff));
        $this->assertSame(15000, $controller->calculateZendoDeliveryFee(4.5, $tariff));
        $this->assertSame(17000, $controller->calculateZendoDeliveryFee(5.5, $tariff));
        $this->assertSame(18000, $controller->calculateZendoDeliveryFee(6.5, $tariff));
        $this->assertSame(23000, $controller->calculateZendoDeliveryFee(8.4, $tariff));
    }

    public function test_zendo_live_tracking_routes_and_panel_are_removed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get('/zendo/lacak/sample-token')->assertNotFound();
        $this->get('/zendo/kurir/sample-token')->assertNotFound();
        $this->actingAs($admin)->get('/admin/zendo')->assertNotFound();
    }

    public function test_kasir_workspace_requires_login_persists_cookie_and_supports_pos_and_qr_features(): void
    {
        $this->travelTo(Carbon::parse('2026-11-29 14:00:00', 'Asia/Jakarta'));

        // 1. Unauthenticated visit to /kasir redirects to /kasir/login
        $unauthResponse = $this->get(route('kasir.index'));
        $unauthResponse->assertRedirect(route('kasir.login'));

        // Even if already logged into /admin, visiting /kasir without logging in via /kasir/login redirects to /kasir/login first
        $adminUser = User::factory()->create(['role' => 'admin']);
        $adminVisitWithoutKasirCookie = $this->actingAs($adminUser)->get(route('kasir.index'));
        $adminVisitWithoutKasirCookie->assertRedirect(route('kasir.login'));
        Auth::logout();

        User::create([
            'name' => 'Kasir Nucomu',
            'email' => 'kasir@nucomu.com',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);

        // 2. Login page requires manual email and password input without exposing account credentials
        $loginPage = $this->get(route('kasir.login'));
        $loginPage->assertOk();
        $loginPage->assertSee('Masuk ke kasir');
        $loginPage->assertSee('name="email"', false);
        $loginPage->assertSee('name="password"', false);
        $loginPage->assertSee('Masukkan email akun');
        $loginPage->assertDontSee('kasir@nucomu.com');
        $loginPage->assertDontSee('password123');

        // 3. Authenticate as kasir using explicit email and password and verify persistent cookie is set

        $loginResponse = $this->post(route('kasir.login.post'), [
            'email' => 'kasir@nucomu.com',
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
        /** @var User|null $authenticatedUser */
        $authenticatedUser = Auth::user();
        $this->assertNotNull($authenticatedUser);
        $this->assertSame('kasir@nucomu.com', $authenticatedUser->email);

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

        /** @var Order $completedOrder */
        $completedOrder = Order::findOrFail((int) $orderId);
        $this->assertSame('completed', $completedOrder->status);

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

        // Simulasikan Admin selesai bekerja dan Kasir kembali menggunakan workspace.
        Auth::logout();

        // Kasir sync endpoint sees the DB menu and its exact stock (20)
        $kasirUser = User::where('email', 'kasir@nucomu.com')->firstOrFail();
        $syncResponse = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookieValue)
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

        // 10. Logout Kasir tidak boleh menghapus session Admin.
        $kasirUser = User::where('email', 'kasir@nucomu.com')->firstOrFail();
        $tokenVersionBeforeLogout = (int) $kasirUser->kasir_auth_token_version;

        $adminLogoutAttempt = $this->withUnencryptedCookie(
            KasirController::KASIR_COOKIE,
            $kasirCookieValue
        )->post(route('kasir.logout'));

        $adminLogoutAttempt->assertRedirect(route('kasir.login'));
        $this->assertAuthenticatedAs($adminUser);
        $this->assertSame(
            $tokenVersionBeforeLogout,
            (int) $kasirUser->fresh()->kasir_auth_token_version,
            'Request logout Kasir tidak boleh membatalkan token saat Admin aktif.'
        );

        // Logout Admin dari konteks test, lalu pulihkan autentikasi Kasir dari cookie.
        Auth::logout();

        $logoutResponse = $this->withUnencryptedCookie(
            KasirController::KASIR_COOKIE,
            $kasirCookieValue
        )->post(route('kasir.logout'));

        $logoutResponse->assertRedirect(route('kasir.login'));
        $logoutResponse->assertCookieExpired(KasirController::KASIR_COOKIE);
        $logoutResponse->assertSessionMissing('kasir_authenticated');
        $this->assertGuest();
        $this->assertSame(
            $tokenVersionBeforeLogout + 1,
            (int) $kasirUser->fresh()->kasir_auth_token_version,
            'Logout Kasir harus menaikkan versi token agar cookie lama tidak berlaku.'
        );

        // Cookie lama tidak boleh memulihkan akses setelah logout.
        $oldCookieResponse = $this->withUnencryptedCookie(
            KasirController::KASIR_COOKIE,
            $kasirCookieValue
        )->get(route('kasir.index'));

        $oldCookieResponse->assertRedirect(route('kasir.login'));
        $this->assertGuest();
    }

    public function test_kasir_renders_best_sellers_variant_options_and_stores_item_options_cleanly(): void
    {
        $this->travelTo(Carbon::parse('2026-11-29 14:00:00', 'Asia/Jakarta'));

        User::create([
            'name' => 'Kasir Nucomu',
            'email' => 'kasir@nucomu.com',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);
        $loginResponse = $this->post(route('kasir.login.post'), ['email' => 'kasir@nucomu.com', 'password' => 'password123']);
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

        $orderId = (int) $orderResponse->json('order.id');
        /** @var Order $order */
        $order = Order::with('items')->findOrFail($orderId);
        $this->assertCount(1, $order->items);
        /** @var OrderItem|null $firstItem */
        $firstItem = $order->items->first();
        $this->assertNotNull($firstItem);
        $this->assertSame([
            ['name' => 'Iced', 'price' => 0],
            ['name' => 'Extra Shot', 'price' => 5000],
            'Catatan: Less ice, Less sugar',
        ], $firstItem->options);
    }

    public function test_admin_kasir_cookie_cannot_restore_authentication_for_kasir_workspace(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-cookie-test@nucomu.com',
            'role' => 'admin',
        ]);

        $cookieValue = $admin->id.'|'.KasirController::generateCookieToken($admin);

        $response = $this->withUnencryptedCookie(
            KasirController::KASIR_COOKIE,
            $cookieValue
        )->get(route('kasir.index'));

        $response->assertRedirect(route('kasir.login'));
        $this->assertGuest();
    }

    public function test_admin_kasir_cookie_cannot_authorize_another_active_user(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $cookieValue = $admin->id.'|'.KasirController::generateCookieToken($admin);

        $response = $this->actingAs($customer)
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookieValue)
            ->get(route('kasir.index'));

        $response->assertRedirect(route('kasir.login'));
        $this->assertAuthenticatedAs($customer);
    }

    public function test_kasir_cookie_cannot_switch_another_active_kasir_session(): void
    {
        $kasirA = User::factory()->create([
            'role' => 'kasir',
        ]);

        $kasirB = User::factory()->create([
            'role' => 'kasir',
        ]);

        $cookieValue = $kasirB->id.'|'.KasirController::generateCookieToken($kasirB);

        $response = $this->actingAs($kasirA)
            ->withSession(['kasir_authenticated' => true])
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookieValue)
            ->get(route('kasir.index'));

        $response->assertOk();
        $this->assertAuthenticatedAs($kasirA);
        $this->assertSame($kasirA->id, Auth::id());
    }
}
