<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
<<<<<<< HEAD
=======
use Illuminate\Support\Facades\Hash;
>>>>>>> dcb1ef84321f568354b1417c994ef92947b4c02b
use Tests\TestCase;

class KasirBatchATest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Gunakan waktu 14:00 WIB agar tes transaksi tidak terhalang
        // oleh pemeriksaan jam operasional kafe.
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

    private function seedMenus(): array
    {
        $minuman = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $dessert = Category::create([
            'name' => 'Dessert',
            'slug' => 'dessert',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        return [
            'latte' => Menu::create([
                'category_id' => $minuman->id,
                'name' => 'Kopi Susu Nucomu',
                'slug' => 'kopi-susu-nucomu',
                'price' => 25000,
                'stock' => 5,
                'is_available' => true,
            ]),

            'croissant' => Menu::create([
                'category_id' => $dessert->id,
                'name' => 'Butter Croissant',
                'slug' => 'butter-croissant',
                'price' => 20000,
                'stock' => 3,
                'is_available' => true,
            ]),

            'habis' => Menu::create([
                'category_id' => $dessert->id,
                'name' => 'Matcha Cake Habis',
                'slug' => 'matcha-cake-habis',
                'price' => 30000,
                'stock' => 0,
                'is_available' => false,
            ]),
        ];
    }

    public function test_batch_a_ui_elements_exist_in_rendered_blade(): void
    {
        $this->seedMenus();
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withUnencryptedCookie(
            KasirController::KASIR_COOKIE,
            $kasirCookie
        )->get(route('kasir.index'));

        $response->assertOk();

        // 1. Konfirmasi pindah tab modal
        $response->assertSee('id="kasirTabSwitchConfirmModal"', false);
        $response->assertSee('Keranjang masih berisi pesanan. Pindah halaman?');
        $response->assertSee('Tetap di sini');
        $response->assertSee('Pindah');

        // 2. Konfirmasi cash berlebih modal
        $response->assertSee('id="kasirExcessCashModal"', false);
        $response->assertSee('id="excessCashModalTitle"', false);
        $response->assertSee('Ya, benar');
        $response->assertSee('Perbaiki');

        // 3. Banner status jaringan
        $response->assertSee('id="kasirNetworkBanner"', false);
        $response->assertSee('id="kasirNetworkBannerContent"', false);

        // 4. Toggle suara notifikasi
        $response->assertSee('id="btnToggleKasirSound"', false);
        $response->assertSee('id="btnToggleKasirSoundMobile"', false);
        $response->assertSee('id="kasirSoundIcon"', false);

        // 5. Skeleton loading
        $response->assertSee('id="kasirMenuSkeleton"', false);
        $response->assertSee('id="kasirOrdersSkeleton"', false);

        // 6. JavaScript Batch A
        $response->assertSee('showUndoToast');
        $response->assertSee('Urungkan');
        $response->assertSee('setNetworkStatus');
        $response->assertSee('playNewOrderSound');
        $response->assertSee('toggleKasirSound');
        $response->assertSee('openExcessCashModal');
        $response->assertSee('openTabSwitchConfirmModal');
        $response->assertSee('beforeunload');
    }

    public function test_sync_data_endpoint_returns_valid_structure_for_background_polling(): void
    {
        $menus = $this->seedMenus();
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        // Buat pesanan pending untuk pengujian polling.
        Order::create([
            'code' => 'NCM-BATCHA-001',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '08123456789',
            'subtotal' => 25000,
            'total' => 25000,
            'payment_method' => 'cash',
        ]);

        $response = $this->withCredentials()
            ->withUnencryptedCookie(
                KasirController::KASIR_COOKIE,
                $kasirCookie
            )
            ->getJson(route('kasir.sync'));

        $response->assertOk();

        $response->assertJsonStructure([
            'success',
            'stats' => [
                'today_orders_count',
                'today_revenue',
                'pending_orders_count',
                'new_orders_count',
            ],
            'stocks',
            'recent_orders',
        ]);

        $json = $response->json();

        $this->assertTrue($json['success']);
        $this->assertGreaterThanOrEqual(
            1,
            $json['stats']['new_orders_count']
        );

        $this->assertArrayHasKey(
            (string) $menus['latte']->id,
            $json['stocks']
        );
    }

    public function test_excess_cash_can_be_stored_when_confirmed_by_kasir(): void
    {
        $menus = $this->seedMenus();
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        // Total 25.000, uang diterima 500.000.
        $payload = [
            'order_channel' => 'direct',
            'order_type' => 'dine_in',
            'customer_name' => 'Pelanggan Uang Besar',
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'cash_received' => 500000,
            'items' => [
                [
                    'menu_id' => $menus['latte']->id,
                    'menu_name' => $menus['latte']->name,
                    'unit_price' => 25000,
                    'qty' => 1,
                    'options' => [],
                ],
            ],
        ];

        $response = $this->withCredentials()
            ->withUnencryptedCookie(
                KasirController::KASIR_COOKIE,
                $kasirCookie
            )
            ->postJson(route('kasir.orders.store'), $payload);

        $response->assertOk();

        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Pelanggan Uang Besar',
            'total' => 25000,
            'cash_received' => 500000,
            'change_amount' => 475000,
            'payment_status' => 'paid',
        ]);
    }
}
