<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\MenuOption;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use ReflectionMethod;
use Tests\TestCase;

class AuditSecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_removed_zendo_and_gps_routes_return_404_and_route_names_do_not_exist(): void
    {
        $removedNames = [
            'zendo.track',
            'zendo.track.data',
            'zendo.track.pin',
            'zendo.track.location',
            'zendo.courier.show',
            'zendo.courier.unbind',
            'admin.zendo.index',
            'admin.zendo.couriers.update',
            'admin.zendo.devices.reset',
            'admin.zendo.devices.resetAll',
            'admin.settings.testWa',
        ];

        foreach ($removedNames as $name) {
            $this->assertFalse(Route::has($name), "Route [{$name}] should have been removed.");
        }

        $this->assertTrue(Route::has('admin.orders.resetTemplate'));

        $this->get('/zendo/lacak/token-123')->assertNotFound();
        $this->getJson('/zendo/lacak/token-123/data')->assertNotFound();
        $this->postJson('/zendo/lacak/token-123/pin', ['pin' => '1234'])->assertNotFound();
        $this->postJson('/zendo/lacak/token-123/lokasi', ['lat' => -8.07, 'lng' => 111.91])->assertNotFound();
        $this->get('/zendo/kurir/courier-123')->assertNotFound();
        $this->post('/zendo/kurir/unbind')->assertNotFound();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/zendo')->assertNotFound();
        $this->actingAs($admin)->post('/admin/pengaturan/zendo/test-whatsapp')->assertNotFound();
        $this->actingAs($admin)->post('/admin/transaksi/template-zendo/reset')->assertNotFound();
    }

    public function test_public_checkout_store_recalculates_prices_from_database_and_prevents_oversell(): void
    {
        Setting::set('order_mode_dine_in', '1');

        $category = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Es Kopi Susu Gula Aren',
            'slug' => 'es-kopi-susu-gula-aren',
            'price' => 22000,
            'stock' => 3,
            'is_available' => true,
        ]);

        MenuOption::create([
            'menu_id' => $menu->id,
            'name' => 'Oat Milk',
            'type' => 'addon',
            'price' => 6000,
            'is_sample' => false,
        ]);

        // Oversell attempt via cart checkout must fail without deducting stock
        $oversellResponse = $this->withSession([
            'cart' => [
                'row_1' => [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 100, // tampered price
                    'qty' => 4, // exceeds stock=3
                    'options' => ['Oat Milk'],
                    'line_total' => 400,
                ],
            ],
        ])->post(route('order.store'), [
            'customer_name' => 'Pemesan Berlebih',
            'customer_phone' => '081234567890',
            'order_type' => 'take_away',
            'payment_method' => 'cash',
        ]);

        $oversellResponse->assertRedirect();
        $oversellResponse->assertSessionHas('error');
        $this->assertSame(0, Order::count());
        $this->assertSame(3, $menu->fresh()->stock);

        // Valid checkout recalculates 22.000 + 6.000 = 28.000 * 2 = 56.000 (ignoring tampered unit_price=100)
        $validResponse = $this->withSession([
            'cart' => [
                'row_1' => [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 100,
                    'qty' => 2,
                    'options' => ['Oat Milk'],
                    'line_total' => 200,
                ],
            ],
        ])->post(route('order.store'), [
            'customer_name' => 'Pemesan Jujur',
            'customer_phone' => '081234567890',
            'order_type' => 'take_away',
            'payment_method' => 'qris',
        ]);

        $validResponse->assertRedirect();
        $order = Order::firstOrFail();
        $this->assertSame(56000, (int) $order->subtotal);
        $this->assertSame(56000, (int) $order->total);
        $this->assertSame(1, $menu->fresh()->stock);
        $this->assertTrue((bool) $menu->fresh()->is_available);
    }

    public function test_admin_cancelling_order_restores_stock_and_reverting_rededucts_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create([
            'name' => 'Pastry',
            'slug' => 'pastry',
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Butter Croissant',
            'slug' => 'butter-croissant',
            'price' => 25000,
            'stock' => 2,
            'is_available' => true,
        ]);

        $order = Order::create([
            'code' => 'NCM-CANCEL-001',
            'customer_name' => 'Rina',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'subtotal' => 50000,
            'total' => 50000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'pending',
        ]);
        $order->items()->create([
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'unit_price' => 25000,
            'qty' => 2,
            'line_total' => 50000,
        ]);

        // Simulate stock already depleted when order was created
        $menu->update(['stock' => 0, 'is_available' => false]);

        $this->actingAs($admin)
            ->post(route('admin.orders.updateStatus', $order), ['status' => 'cancelled'])
            ->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(2, $menu->fresh()->stock);
        $this->assertTrue((bool) $menu->fresh()->is_available);

        // Re-cancelling an already cancelled order must NOT double-restore stock
        $this->actingAs($admin)
            ->post(route('admin.orders.updateStatus', $order), ['status' => 'cancelled'])
            ->assertRedirect();

        $this->assertSame(2, $menu->fresh()->stock);
    }

    public function test_authorization_boundaries_forged_cookie_and_login_rate_limiting(): void
    {
        $this->travelTo(Carbon::parse(now('Asia/Jakarta')->toDateString().' 14:00:00', 'Asia/Jakarta'));

        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@nucomu.com',
            'password' => bcrypt('secret-admin-pass'),
        ]);
        $kasirUser = User::factory()->create([
            'role' => 'kasir',
            'email' => 'kasir@nucomu.com',
            'password' => bcrypt('password123'),
        ]);

        // Customer / kasir role cannot access admin dashboard (403 Forbidden), guest redirects to login
        $this->actingAs($kasirUser)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        Auth::logout();

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        // Forged admin cookie is rejected
        $this->withUnencryptedCookie(AuthController::ADMIN_COOKIE, $admin->id.'|forged-hmac-token')
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        // Unauthenticated API mutation on Kasir is rejected with 401 JSON
        $this->postJson(route('kasir.orders.store'), [])->assertStatus(401);

        // Rate limiting on Admin login after 10 failed attempts
        RateLimiter::clear('admin-login:127.0.0.1|admin@nucomu.com');
        for ($i = 0; $i < 10; $i++) {
            $this->post(route('admin.login.post'), [
                'email' => 'admin@nucomu.com',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }
        $throttledAdmin = $this->post(route('admin.login.post'), [
            'email' => 'admin@nucomu.com',
            'password' => 'secret-admin-pass',
        ]);
        $throttledAdmin->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', session('errors')->first('email'));

        // Rate limiting on Kasir login after 10 failed attempts
        RateLimiter::clear('kasir-login:127.0.0.1');
        for ($i = 0; $i < 10; $i++) {
            $this->post(route('kasir.login.post'), [
                'email' => 'kasir@nucomu.com',
                'password' => 'wrong-kasir-pass',
            ])->assertSessionHasErrors('email');
        }
        $throttledKasir = $this->post(route('kasir.login.post'), [
            'email' => 'kasir@nucomu.com',
            'password' => 'password123',
        ]);
        $throttledKasir->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan masuk', session('errors')->first('email'));

        Auth::logout();
    }

    public function test_svg_uploads_for_logo_and_favicon_are_rejected_and_public_phone_is_masked(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $svgLogo = UploadedFile::fake()->create('evil-logo.svg', 2, 'image/svg+xml');
        $svgFavicon = UploadedFile::fake()->create('evil-icon.svg', 2, 'image/svg+xml');

        $this->actingAs($admin)->post(route('admin.settings.update'), [
            'cafe_name' => 'Nucomu Cafe',
            'cafe_logo' => $svgLogo,
            'cafe_favicon' => $svgFavicon,
        ])->assertSessionHasErrors(['cafe_logo', 'cafe_favicon']);

        // Public track & confirmation pages mask phone number
        $order = Order::create([
            'code' => 'NCM-MASK-001',
            'customer_name' => 'Tamu Rahasia',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'subtotal' => 25000,
            'total' => 25000,
            'payment_method' => 'cash',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        $trackRes = $this->get(route('order.track', ['code' => $order->code]));
        $trackRes->assertOk();
        $trackRes->assertDontSee('081234567890');
        $trackRes->assertSee('0812*****890');

        $confirmRes = $this->get(route('order.confirmation', $order->code));
        $confirmRes->assertOk();
        $confirmRes->assertDontSee('081234567890');
        $confirmRes->assertSee('0812*****890');
    }

    public function test_csrf_protection_is_not_bypassed_on_public_order_or_reservation_routes(): void
    {
        /** @var ValidateCsrfToken $csrfMiddleware */
        $csrfMiddleware = app(ValidateCsrfToken::class);
        $method = new ReflectionMethod($csrfMiddleware, 'inExceptArray');
        $method->setAccessible(true);

        foreach (['/pesan', '/api/transactions/process', '/transactions/process', '/reservasi', '/reservasi/store'] as $uri) {
            $request = Request::create($uri, 'POST');
            $this->assertFalse(
                (bool) $method->invoke($csrfMiddleware, $request),
                "URI [{$uri}] should NOT be exempt from CSRF verification."
            );
        }

        // Verify schema integrity preserved on core tables without unintended destructive drops
        foreach (['orders', 'order_items', 'menus', 'menu_options', 'categories', 'tables', 'users', 'settings', 'reservations'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Core table [{$table}] must remain intact.");
        }
    }
}
