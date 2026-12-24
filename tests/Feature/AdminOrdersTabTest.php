<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminOrdersTabTest extends TestCase
{
    use RefreshDatabase;

    protected function getAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_default_tab_is_riwayat_pesanan(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertSee('Riwayat Pesanan');
        $response->assertSee('Pengaturan Metode');
        $response->assertSee('id="tab-panel-riwayat"', false);
        $response->assertSee('id="tab-panel-pengaturan"', false);
        $this->assertSame('riwayat', $response->viewData('activeTab'));
    }

    public function test_tab_pengaturan_metode_can_be_selected_via_query_param(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.orders.index', ['tab' => 'pengaturan']));

        $response->assertStatus(200);
        $this->assertSame('pengaturan', $response->viewData('activeTab'));
        $response->assertSee('id="orderSettingsForm"', false);
        $response->assertSee('Makan di Cafe');
        $response->assertDontSee('Antar via Zendo');
        $response->assertSee('Hanya Chat ke Zendo');
    }

    public function test_unknown_tab_param_safely_defaults_to_riwayat(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.orders.index', ['tab' => 'invalid_random_tab']));

        $response->assertStatus(200);
        $this->assertSame('riwayat', $response->viewData('activeTab'));
    }

    public function test_legacy_parameters_are_handled_as_semua_without_error(): void
    {
        $admin = $this->getAdminUser();

        Order::create([
            'code' => 'NCM-TEST-DIRECT',
            'customer_name' => 'Budi Cafe',
            'customer_phone' => '081234567891',
            'order_type' => 'dine_in',
            'subtotal' => 20000,
            'total' => 20000,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        // Legacy ?channel=grab
        $resGrab = $this->actingAs($admin)->get(route('admin.orders.index', ['channel' => 'grab']));
        $resGrab->assertStatus(200);
        $this->assertCount(1, $resGrab->viewData('orders'));

        // Legacy ?kind=zendo_chat
        $resChat = $this->actingAs($admin)->get(route('admin.orders.index', ['kind' => 'zendo_chat']));
        $resChat->assertStatus(200);
        $this->assertCount(1, $resChat->viewData('orders'));

        // Legacy ?kind=zendo_tracking
        $resTrack = $this->actingAs($admin)->get(route('admin.orders.index', ['kind' => 'zendo_tracking']));
        $resTrack->assertStatus(200);
        $this->assertCount(1, $resTrack->viewData('orders'));
    }

    public function test_deprecated_orders_are_not_shown_in_riwayat_and_note_is_displayed(): void
    {
        $admin = $this->getAdminUser();

        // Active order
        Order::create([
            'code' => 'NCM-ACTIVE-01',
            'customer_name' => 'Pembeli Aktif',
            'customer_phone' => '081234567891',
            'order_type' => 'dine_in',
            'subtotal' => 30000,
            'total' => 30000,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        // Deprecated GrabFood order
        Order::factory()->grab()->create([
            'code' => 'NCM-GRAB-OLD',
            'customer_name' => 'Pembeli Grab Lama',
            'customer_phone' => '081234567892',
            'subtotal' => 50000,
            'total' => 50000,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        // Active Chat Zendo order (paid) IS shown in riwayat
        $chatOrder = Order::create([
            'code' => 'NCM-CHAT-ACTIVE',
            'customer_name' => 'Pembeli Chat Zendo',
            'customer_phone' => '081234567893',
            'order_type' => 'take_away',
            'order_channel' => Order::CHANNEL_ZENDO,
            'delivery_address' => 'Jl. Pahlawan',
            'notes' => '[KURIR ZENDO] Alamat: Jl. Pahlawan',
            'subtotal' => 40000,
            'total' => 40000,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);
        // Active orders (Direct + Chat Zendo) are in the orders collection
        $this->assertCount(2, $response->viewData('orders'));
        $this->assertTrue($response->viewData('orders')->contains('code', 'NCM-ACTIVE-01'));
        $this->assertTrue($response->viewData('orders')->contains('code', 'NCM-CHAT-ACTIVE'));

        // Deprecated GrabFood order count should be 1
        $this->assertSame(1, $response->viewData('deprecatedOrdersCount'));
        $response->assertSee('1 pesanan lama dari metode yang sudah tidak dipakai tidak ditampilkan');
        $response->assertDontSee('NCM-GRAB-OLD');
    }

    public function test_banner_metode_nonaktif_displayed_when_channel_is_disabled(): void
    {
        $admin = $this->getAdminUser();

        // Matikan Makan di Cafe
        Setting::set('order_mode_dine_in', '0');
        Setting::set('order_mode_zendo_chat', '1');

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertSee('Metode nonaktif:');
        $response->assertSee('Makan di Cafe');
        $response->assertSee('tab Pengaturan Metode');
    }

    public function test_history_table_has_no_status_column_or_status_dropdown(): void
    {
        $admin = $this->getAdminUser();

        Order::create([
            'code' => 'NCM-TEST-NOSTAT',
            'customer_name' => 'Pelanggan Uji',
            'customer_phone' => '081234567890',
            'order_type' => 'dine_in',
            'subtotal' => 25000,
            'total' => 25000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);
        // Header kolom tabel yang baru
        $response->assertSee('Pesanan');
        $response->assertSee('Pelanggan');
        $response->assertSee('Cara Pembelian');
        $response->assertSee('Total');
        $response->assertSee('Pembayaran');
        $response->assertSee('Aksi');

        // Pastikan tidak ada kolom status di header maupun dropdown ubah status di tabel
        $response->assertDontSee('<th class="px-5 py-3.5 font-semibold">Status</th>', false);
        $response->assertDontSee('title="Ubah status pesanan"', false);
        $response->assertDontSee('Semua Status');
        $response->assertDontSee('id="recapStatusSelect"', false);
    }

    public function test_legacy_status_query_param_is_ignored_without_error(): void
    {
        $admin = $this->getAdminUser();

        Order::create([
            'code' => 'NCM-ORDER-PENDING',
            'customer_name' => 'Pending Order',
            'customer_phone' => '081234567891',
            'order_type' => 'dine_in',
            'subtotal' => 20000,
            'total' => 20000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'pending',
        ]);

        Order::create([
            'code' => 'NCM-ORDER-COMPLETED',
            'customer_name' => 'Completed Order',
            'customer_phone' => '081234567892',
            'order_type' => 'dine_in',
            'subtotal' => 30000,
            'total' => 30000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        // Kirim parameter status=pending lama -> harus diabaikan, kedua pesanan tetap tampil
        $resPending = $this->actingAs($admin)->get(route('admin.orders.index', ['status' => 'pending']));
        $resPending->assertStatus(200);
        $this->assertCount(2, $resPending->viewData('orders'));

        // Kirim parameter status=completed lama -> harus diabaikan juga
        $resCompleted = $this->actingAs($admin)->get(route('admin.orders.index', ['status' => 'completed']));
        $resCompleted->assertStatus(200);
        $this->assertCount(2, $resCompleted->viewData('orders'));
    }

    public function test_cancelled_orders_are_not_displayed_and_not_counted(): void
    {
        $admin = $this->getAdminUser();

        Order::create([
            'code' => 'NCM-VALID-PAID',
            'customer_name' => 'Pesanan Valid',
            'customer_phone' => '081234567891',
            'order_type' => 'dine_in',
            'subtotal' => 50000,
            'total' => 50000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        Order::create([
            'code' => 'NCM-CANCELLED-01',
            'customer_name' => 'Pesanan Dibatalkan',
            'customer_phone' => '081234567892',
            'order_type' => 'dine_in',
            'subtotal' => 100000,
            'total' => 100000,
            'payment_method' => 'cash',
            'payment_status' => 'unpaid',
            'status' => 'cancelled',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);
        // Pesanan batal tidak tampil di tabel
        $response->assertSee('NCM-VALID-PAID');
        $response->assertDontSee('NCM-CANCELLED-01');
        $this->assertCount(1, $response->viewData('orders'));

        // Uang masuk dan jumlah pesanan tidak menghitung pesanan batal
        $this->assertSame(1, $response->viewData('totalOrders'));
        $this->assertSame(50000, $response->viewData('totalRevenue'));

        // Tidak ada teks kata "batal" di ringkasan halaman
        $response->assertDontSee('batal');
    }

    public function test_unpaid_orders_are_excluded_from_history_and_summary_and_no_unpaid_or_lunas_text(): void
    {
        $admin = $this->getAdminUser();

        Order::create([
            'code' => 'NCM-UNPAID-01',
            'customer_name' => 'Pelanggan Belum Bayar',
            'customer_phone' => '081234567891',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'subtotal' => 20000,
            'total' => 20000,
            'payment_method' => 'cash',
            'payment_status' => 'unpaid',
            'status' => 'completed',
            'created_at' => Carbon::today(),
        ]);

        Order::create([
            'code' => 'NCM-PAID-01',
            'customer_name' => 'Pelanggan Terbayar',
            'customer_phone' => '081234567892',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'subtotal' => 30000,
            'total' => 30000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
            'created_at' => Carbon::today(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));

        $response->assertStatus(200);

        // (a) Pesanan belum lunas tidak muncul di tabel riwayat & tidak dihitung di ringkasan / filter
        $response->assertSee('NCM-PAID-01');
        $response->assertDontSee('NCM-UNPAID-01');
        $this->assertSame(1, $response->viewData('totalOrders'));
        $this->assertSame(30000, $response->viewData('totalRevenue'));
        $this->assertSame(1, $response->viewData('totalOrdersCount'));

        // (b) Tidak ada teks "Belum bayar" atau "Lunas" pada HTML tab Riwayat Pesanan
        $response->assertDontSee('Belum bayar');
        $response->assertDontSee('Belum Bayar');
        $response->assertDontSee('Lunas');

        // (c) Kolom Pembayaran hanya menampilkan Tunai atau QRIS
        $response->assertSee('QRIS');

        // (d) Parameter lama (misal ?payment=unpaid, ?status=pending, ?paid=0) tidak error dan diabaikan
        $legacyResponse = $this->actingAs($admin)->get(route('admin.orders.index', [
            'payment' => 'unpaid',
            'status' => 'pending',
            'paid' => '0',
        ]));
        $legacyResponse->assertOk();
        $legacyResponse->assertSee('NCM-PAID-01');
        $legacyResponse->assertDontSee('NCM-UNPAID-01');

        // (e) Ekspor CSV dan PDF tidak memuat pesanan belum bayar
        $csvResponse = $this->actingAs($admin)->get(route('admin.orders.recap', [
            'format' => 'csv',
            'period' => 'daily',
            'date' => Carbon::today()->toDateString(),
        ]));
        $csvResponse->assertOk();
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('NCM-PAID-01', $csvContent);
        $this->assertStringNotContainsString('NCM-UNPAID-01', $csvContent);
        $this->assertStringNotContainsString('Belum Bayar', $csvContent);
        $this->assertStringNotContainsString('Status Bayar', $csvContent);

        // (f) Angka dashboard dan angka halaman Transaksi untuk periode yang sama konsisten
        $dashboardResponse = $this->actingAs($admin)->get(route('admin.dashboard', ['period' => 'today']));
        $dashboardResponse->assertOk();
        $dashSummary = $dashboardResponse->viewData('summaryCards');
        $this->assertSame($response->viewData('totalOrders'), $dashSummary['count']);
        $this->assertSame($response->viewData('totalRevenue'), $dashSummary['revenue']);
    }

    public function test_remaining_filters_work_combined_with_and(): void
    {
        $admin = $this->getAdminUser();

        // Order 1: Direct, Dine In, Cash, Agus
        Order::create([
            'code' => 'NCM-A01',
            'customer_name' => 'Agus Santoso',
            'customer_phone' => '081234567891',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
            'subtotal' => 25000,
            'total' => 25000,
        ]);

        // Order 2: Direct, Take Away, Cash, Bambang
        Order::create([
            'code' => 'NCM-A02',
            'customer_name' => 'Bambang',
            'customer_phone' => '081234567892',
            'order_type' => 'take_away',
            'order_channel' => Order::CHANNEL_DIRECT,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
            'subtotal' => 30000,
            'total' => 30000,
        ]);

        // Order 3: Direct, Dine In, QRIS, Citra
        Order::create([
            'code' => 'NCM-A03',
            'customer_name' => 'Citra',
            'customer_phone' => '081234567893',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'completed',
            'subtotal' => 40000,
            'total' => 40000,
        ]);

        // Order 4: Zendo, Take Away, Cash, Doni
        Order::create([
            'code' => 'NCM-A04',
            'customer_name' => 'Doni',
            'customer_phone' => '081234567894',
            'order_type' => 'take_away',
            'order_channel' => Order::CHANNEL_ZENDO,
            'notes' => '[KURIR ZENDO] Input Kasir',
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'completed',
            'subtotal' => 50000,
            'total' => 50000,
        ]);

        // 1. Filter channel=direct -> A, B, C (3 pesanan)
        $resDirect = $this->actingAs($admin)->get(route('admin.orders.index', ['channel' => 'direct']));
        $resDirect->assertStatus(200);
        $this->assertCount(3, $resDirect->viewData('orders'));

        // 2. Filter channel=direct & type=dine_in -> A, C (2 pesanan)
        $resDineIn = $this->actingAs($admin)->get(route('admin.orders.index', [
            'channel' => 'direct',
            'type' => 'dine_in',
        ]));
        $resDineIn->assertStatus(200);
        $this->assertCount(2, $resDineIn->viewData('orders'));

        // 3. Filter channel=direct & type=dine_in & payment=cash -> A only (1 pesanan)
        $resCashDineIn = $this->actingAs($admin)->get(route('admin.orders.index', [
            'channel' => 'direct',
            'type' => 'dine_in',
            'payment' => 'cash',
        ]));
        $resCashDineIn->assertStatus(200);
        $this->assertCount(1, $resCashDineIn->viewData('orders'));
        $this->assertSame('NCM-A01', $resCashDineIn->viewData('orders')->first()->code);

        // 4. Filter search=Bambang -> B only (1 pesanan)
        $resSearch = $this->actingAs($admin)->get(route('admin.orders.index', [
            'search' => 'Bambang',
        ]));
        $resSearch->assertStatus(200);
        $this->assertCount(1, $resSearch->viewData('orders'));
        $this->assertSame('NCM-A02', $resSearch->viewData('orders')->first()->code);
    }
}
