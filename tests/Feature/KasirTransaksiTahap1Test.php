<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Setting;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class KasirTransaksiTahap1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse(now('Asia/Jakarta')->toDateString().' 14:00:00', 'Asia/Jakarta'));
    }

    private function loginAsKasirAndGetCookie(): string
    {
        KasirController::ensureDefaultKasirUser();
        $loginResponse = $this->post(route('kasir.login.post'), [
            'password' => 'password123',
        ]);
        $loginResponse->assertRedirect(route('kasir.index'));

        $cookieValue = $loginResponse->getCookie(KasirController::KASIR_COOKIE, false)->getValue();
        Auth::logout();

        return $cookieValue;
    }

    /**
     * @return array{latte: Menu, croissant: Menu, habis: Menu}
     */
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

    public function test_kasir_page_renders_three_top_tabs_two_transaction_types_and_removes_grabfood(): void
    {
        $menus = $this->seedMenus();
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->get(route('kasir.index'));

        $response->assertOk();
        $response->assertSee('viewport-fit=cover', false);
        $response->assertSee('NUCOMU KASIR');
        $response->assertSee('Transaksi');
        $response->assertSee('Stok<span class="hidden sm:inline"> Makanan</span>', false);
        $response->assertSee('Pesanan');
        $response->assertSee('Pilih jenis transaksi');
        $response->assertSee('Makan di Cafe');
        $response->assertSee('txTypeCard-zendo', false);
        $response->assertSee('Kurir Zendo sudah datang? Pilih menu yang dipesan kurir');
        $response->assertSee('Pelanggan punya barcode?');
        $response->assertSee('Scan Barcode');
        $response->assertSee('Ketuk menu untuk menambah');
        $response->assertSee('Periksa dan bayar');
        $response->assertSee('Lihat Keranjang');
        $response->assertSee('Saya sudah cek pembayaran masuk');
        $response->assertSee($menus['latte']->name);
        $response->assertSee('Stok: 5');
        $response->assertSee($menus['habis']->name);
        $response->assertSee('Habis');

        // GrabFood dihilangkan sepenuhnya dari halaman Kasir
        $response->assertDontSee('GrabFood');
        $response->assertDontSee('grabfood.png');
    }

    public function test_kasir_server_rejects_grabfood_out_of_stock_excess_qty_underpayment_and_unverified_qris(): void
    {
        $menus = $this->seedMenus();
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        // 1. GrabFood ditolak di Kasir
        $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'grab',
                'order_type' => 'take_away',
                'payment_method' => 'cash',
                'cash_received' => 50000,
                'items' => [
                    [
                        'menu_id' => $menus['latte']->id,
                        'menu_name' => $menus['latte']->name,
                        'unit_price' => 25000,
                        'qty' => 1,
                    ],
                ],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('order_channel');

        // 2. Menu stok habis ditolak server
        $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'order_type' => 'dine_in',
                'payment_method' => 'cash',
                'cash_received' => 50000,
                'items' => [
                    [
                        'menu_id' => $menus['habis']->id,
                        'menu_name' => $menus['habis']->name,
                        'unit_price' => 30000,
                        'qty' => 1,
                    ],
                ],
            ])
            ->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Matcha Cake Habis sedang habis.',
            ]);

        // 3. Jumlah melebihi stok ditolak server (stok 5, minta 6)
        $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'order_type' => 'dine_in',
                'payment_method' => 'cash',
                'cash_received' => 200000,
                'items' => [
                    [
                        'menu_id' => $menus['latte']->id,
                        'menu_name' => $menus['latte']->name,
                        'unit_price' => 25000,
                        'qty' => 6,
                    ],
                ],
            ])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertSame(5, $menus['latte']->fresh()->stock);

        // 4. Pembayaran tunai kurang dari total ditolak server
        $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'order_type' => 'dine_in',
                'payment_method' => 'cash',
                'cash_received' => 40000,
                'items' => [
                    [
                        'menu_id' => $menus['latte']->id,
                        'menu_name' => $menus['latte']->name,
                        'unit_price' => 25000,
                        'qty' => 2,
                    ],
                ],
            ])
            ->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Uang kurang Rp 10.000.',
            ]);

        // 5. Pembayaran QRIS tanpa centang konfirmasi ditolak server
        $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'service_type' => 'takeaway',
                'order_type' => 'take_away',
                'payment_method' => 'qris',
                'qris_verified' => false,
                'items' => [
                    [
                        'menu_id' => $menus['croissant']->id,
                        'menu_name' => $menus['croissant']->name,
                        'unit_price' => 20000,
                        'qty' => 1,
                    ],
                ],
            ])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertDatabaseCount('orders', 0);

        // 6. Metode Zendo diterima di Kasir POS sebagai transaksi Kurir Zendo tanpa barcode
        $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'zendo',
                'order_type' => 'take_away',
                'payment_method' => 'cash',
                'cash_received' => 50000,
                'items' => [
                    [
                        'menu_id' => $menus['latte']->id,
                        'menu_name' => $menus['latte']->name,
                        'unit_price' => 25000,
                        'qty' => 1,
                    ],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('order.order_channel', Order::CHANNEL_ZENDO)
            ->assertJsonPath('order.uses_barcode', false);

        $this->assertDatabaseCount('orders', 1);
    }

    public function test_kasir_cash_and_qris_transactions_deduct_stock_save_payment_fields_and_create_baru_order(): void
    {
        $menus = $this->seedMenus();
        $table = Table::create(['number' => '04', 'capacity' => 4, 'status' => 'available']);
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        // 1. Transaksi Makan di Cafe bayar Cash (total 70.000, uang diterima 100.000, kembalian 30.000)
        $cashRes = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'order_type' => 'dine_in',
                'table_no' => '04',
                'customer_name' => 'Ibu Rina',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 100000,
                'items' => [
                    [
                        'menu_id' => $menus['latte']->id,
                        'menu_name' => $menus['latte']->name,
                        'unit_price' => 25000,
                        'qty' => 2,
                    ],
                    [
                        'menu_id' => $menus['croissant']->id,
                        'menu_name' => $menus['croissant']->name,
                        'unit_price' => 20000,
                        'qty' => 1,
                    ],
                ],
            ]);

        $cashRes->assertOk()
            ->assertJson([
                'success' => true,
                'order' => [
                    'order_channel' => Order::CHANNEL_DIRECT,
                    'order_type' => 'dine_in',
                    'payment_method' => 'cash',
                    'payment_status' => 'paid',
                    'status' => 'pending',
                    'kasir_status_key' => 'baru',
                    'kasir_status_label' => 'Baru',
                    'total' => 70000,
                    'cash_received' => 100000,
                    'change_amount' => 30000,
                    'table_no' => '04',
                ],
            ]);

        $cashOrder = Order::findOrFail($cashRes->json('order.id'));
        $this->assertSame($table->id, $cashOrder->table_id);
        $this->assertSame('pending', $cashOrder->status);
        $this->assertSame('paid', $cashOrder->payment_status);
        $this->assertSame(100000, $cashOrder->cash_received);
        $this->assertSame(30000, $cashOrder->change_amount);
        $this->assertSame(3, $menus['latte']->fresh()->stock);
        $this->assertSame(2, $menus['croissant']->fresh()->stock);

        // 2. Transaksi Makan di Cafe Takeaway bayar QRIS (terverifikasi) -> masuk Pesanan berstatus Baru
        $qrisRes = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'service_type' => 'takeaway',
                'order_type' => 'take_away',
                'customer_name' => 'Kak Bagus',
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'qris_verified' => true,
                'items' => [
                    [
                        'menu_id' => $menus['croissant']->id,
                        'menu_name' => $menus['croissant']->name,
                        'unit_price' => 20000,
                        'qty' => 2,
                    ],
                ],
            ]);

        $qrisRes->assertOk()
            ->assertJson([
                'success' => true,
                'order' => [
                    'order_channel' => Order::CHANNEL_DIRECT,
                    'service_type' => 'takeaway',
                    'payment_method' => 'qris',
                    'payment_status' => 'paid',
                    'status' => 'pending',
                    'kasir_status_label' => 'Baru',
                    'total' => 40000,
                    'change_amount' => 0,
                ],
            ]);

        // Stok croissant habis (2 -> 0) dan otomatis tidak tersedia
        $this->assertSame(0, $menus['croissant']->fresh()->stock);
        $this->assertFalse($menus['croissant']->fresh()->is_available);
    }

    public function test_kasir_paying_scanned_customer_barcode_order_updates_existing_order_without_double_stock_deduction(): void
    {
        Setting::set('order_mode_dine_in', '1');
        $menus = $this->seedMenus();
        Table::create(['number' => '07', 'capacity' => 4, 'status' => 'available']);

        // Pelanggan membuat pesanan barcode di meja 07 (stok latte 5 -> 3)
        $customerRes = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Dika Barcode',
            'process_method' => 'kasir',
            'dine_type' => 'dine_in',
            'table_no' => '07',
            'items' => [
                [
                    'menu_id' => $menus['latte']->id,
                    'menu_name' => $menus['latte']->name,
                    'unit_price' => 25000,
                    'qty' => 2,
                    'line_total' => 50000,
                ],
            ],
            'total' => 50000,
        ]);
        $customerRes->assertOk();
        $this->assertSame(3, $menus['latte']->fresh()->stock);

        $customerOrder = Order::where('code', $customerRes->json('order_code'))->firstOrFail();
        $kasirCookie = $this->loginAsKasirAndGetCookie();

        // Kasir scan barcode -> lookup sukses
        $lookupRes = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->getJson(route('kasir.orders.lookup', ['code' => $customerOrder->code]));
        $lookupRes->assertOk()
            ->assertJsonPath('order.id', $customerOrder->id)
            ->assertJsonPath('order.code', $customerOrder->code)
            ->assertJsonPath('order.payment_status', 'unpaid');

        // Kasir bayar pesanan hasil scan barcode (uang pas 50.000) -> tidak mengurangi stok dua kali dan tidak menggandakan order
        $settleRes = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $kasirCookie)
            ->postJson(route('kasir.orders.store'), [
                'source_order_id' => $customerOrder->id,
                'order_channel' => 'direct',
                'order_type' => 'dine_in',
                'table_no' => '07',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'cash_received' => 50000,
                'items' => [
                    [
                        'menu_id' => $menus['latte']->id,
                        'menu_name' => $menus['latte']->name,
                        'unit_price' => 25000,
                        'qty' => 2,
                    ],
                ],
            ]);

        $settleRes->assertOk()
            ->assertJsonPath('order.id', $customerOrder->id)
            ->assertJsonPath('order.code', $customerOrder->code)
            ->assertJsonPath('order.payment_status', 'paid')
            ->assertJsonPath('order.status', 'pending')
            ->assertJsonPath('order.cash_received', 50000)
            ->assertJsonPath('order.change_amount', 0);

        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(3, $menus['latte']->fresh()->stock);
    }
}
