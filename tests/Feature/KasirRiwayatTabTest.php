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
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KasirRiwayatTabTest extends TestCase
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

        $cookieValue = $loginResponse->getCookie(KasirController::KASIR_COOKIE, false)->getValue();

        Auth::logout();

        return $cookieValue;
    }

    public function test_kasir_pesanan_tab_shows_today_banner_and_separate_riwayat_tab_panel(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $response = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index', ['tab' => 'riwayat']));

        $response->assertOk();

        // Tab navigasi Riwayat aktif saat ?tab=riwayat
        $response->assertSee('id="kasirTabBtn-riwayat"', false);
        $response->assertSee('Riwayat & Rekap Pesanan', false);
        $response->assertSee('id="kasirPanel-riwayat" class=" w-full"', false);
        $response->assertSee('id="kasirPanel-pesanan" class="hidden w-full"', false);

        // Banner di tab Pesanan menjelaskan pesanan hari ini + tombol ke Riwayat
        $response->assertSee('Menampilkan pesanan aktif');
        $response->assertSee('Hari Ini');
        $response->assertSee('Buka Riwayat & Rekap Pesanan', false);

        // Komponen kartu statistik, filter periode/status/saluran, search, tabel/kartu, & ekspor kasir
        $response->assertSee('id="riwayatStatOmset"', false);
        $response->assertSee('id="riwayatStatTotalCount"', false);
        $response->assertSee('id="riwayatStatSelesaiCount"', false);
        $response->assertSee('id="riwayatStatPendingCount"', false);
        $response->assertSee('id="riwayatPeriodBtn-semua"', false);
        $response->assertSee('id="riwayatPeriodBtn-hari_ini"', false);
        $response->assertSee('id="riwayatPeriodBtn-kemarin"', false);
        $response->assertSee('id="riwayatPeriodBtn-7_hari"', false);
        $response->assertSee('id="riwayatPeriodBtn-30_hari"', false);
        $response->assertSee('id="riwayatStatusBtn-semua"', false);
        $response->assertSee('id="riwayatStatusBtn-selesai"', false);
        $response->assertSee('id="riwayatStatusBtn-diproses"', false);
        $response->assertSee('id="riwayatStatusBtn-baru"', false);
        $response->assertSee('id="riwayatStatusBtn-batal"', false);
        $response->assertSee('id="riwayatChannelSelect"', false);
        $response->assertSee('id="riwayatSearchInput"', false);
        $response->assertSee('id="riwayatTableBody"', false);
        $response->assertSee('id="riwayatMobileCards"', false);
        $response->assertSee('id="btnRiwayatExport"', false);
        $response->assertSee(route('kasir.orders.recap'), false);

        // Fungsi JS filter hari ini & riwayat
        $response->assertSee('isOrderToday', false);
        $response->assertSee('renderRiwayatTab', false);
        $response->assertSee('window.pollOrdersUpdate', false);
        $response->assertSee('printOrderReceiptById', false);

        // Pastikan seluruh inline script valid secara sintaks JavaScript
        preg_match_all('/<script(?![^>]*src=)[^>]*>(.*?)<\/script>/is', $response->getContent(), $matches);

        $this->assertNotEmpty($matches[1]);

        $nodeBinary = file_exists('C:\\Program Files\\nodejs\\node.exe')
            ? 'C:\\Program Files\\nodejs\\node.exe'
            : null;

        if ($nodeBinary !== null) {
            foreach ($matches[1] as $idx => $scriptContent) {
                $tmpFile = sys_get_temp_dir().DIRECTORY_SEPARATOR.'kasir_riwayat_script_'.$idx.'.js';

                file_put_contents($tmpFile, $scriptContent);

                $out = [];
                $ret = 0;

                exec('"'.$nodeBinary.'" -c "'.$tmpFile.'" 2>&1', $out, $ret);

                @unlink($tmpFile);

                $this->assertSame(
                    0,
                    $ret,
                    "Syntax error found in inline script {$idx}: ".implode("\n", $out)
                );
            }
        }
    }

    public function test_kasir_index_and_sync_distinguish_today_vs_historical_orders_and_count_only_today_pending_badge(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();

        $cat = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman-riwayat',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $cat->id,
            'name' => 'Kopi Nucomu Riwayat',
            'slug' => 'kopi-nucomu-riwayat',
            'price' => 20000,
            'stock' => 20,
            'is_available' => true,
        ]);

        Order::factory()->create([
            'code' => 'NCM-TODAY-PEND',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_DINE_IN,
            'status' => 'pending',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'subtotal' => 20000,
            'total' => 20000,
            'created_at' => now(),
        ]);

        Order::factory()->create([
            'code' => 'NCM-TODAY-DONE',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_DINE_IN,
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => 'qris',
            'subtotal' => 25000,
            'total' => 25000,
            'created_at' => now(),
        ]);

        Order::factory()->create([
            'code' => 'NCM-YEST-PEND',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_DINE_IN,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => 'cash',
            'subtotal' => 30000,
            'total' => 30000,
            'created_at' => now()->subDay(),
        ]);

        Order::factory()->zendo()->create([
            'code' => 'NCM-OLD-ZENDO',
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'subtotal' => 40000,
            'total' => 50000,
            'created_at' => now()->subDays(5),
        ]);

        $indexRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index'));

        $indexRes->assertOk();
        $indexRes->assertViewHas('newOrdersCount', 1);
        $indexRes->assertViewHas('todayOrdersCount', 2);

        $payload = collect($indexRes->viewData('recentOrdersPayload'))->keyBy('code');

        $this->assertCount(4, $payload);
        $this->assertTrue($payload['NCM-TODAY-PEND']['is_today']);
        $this->assertTrue($payload['NCM-TODAY-DONE']['is_today']);
        $this->assertFalse($payload['NCM-YEST-PEND']['is_today']);
        $this->assertFalse($payload['NCM-OLD-ZENDO']['is_today']);
        $this->assertNotEmpty($payload['NCM-OLD-ZENDO']['created_date']);
        $this->assertNotEmpty($payload['NCM-OLD-ZENDO']['created_date_formatted']);

        $syncRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->getJson(route('kasir.sync'));

        $syncRes->assertOk();
        $syncRes->assertJsonPath('stats.new_orders_count', 1);
        $syncRes->assertJsonPath('stats.today_orders_count', 2);

        $syncedByCode = collect($syncRes->json('recent_orders'))->keyBy('code');

        $this->assertTrue($syncedByCode['NCM-TODAY-PEND']['is_today']);
        $this->assertFalse($syncedByCode['NCM-YEST-PEND']['is_today']);

        // Transaksi baru di kasir menambah new_orders_count hari ini menjadi 2 (tetap mengabaikan pending kemarin)
        $storeRes = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.orders.store'), [
                'order_channel' => 'direct',
                'order_type' => 'dine_in',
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

        $storeRes->assertOk();
        $storeRes->assertJsonPath('stats.new_orders_count', 2);
        $storeRes->assertJsonPath('order.is_today', true);
    }

    public function test_kasir_can_download_excel_csv_recap_with_filters_and_unauthenticated_is_blocked(): void
    {
        // 1. Belum login ditolak
        $this->get(route('kasir.orders.recap'))->assertRedirect(route('kasir.login'));
        $this->getJson(route('kasir.orders.recap'))->assertStatus(401);

        $cookie = $this->loginAsKasirAndGetCookie();

        Order::factory()->create([
            'code' => 'NCM-RECAP-TODAY',
            'customer_name' => 'Pelanggan Hari Ini',
            'order_type' => 'dine_in',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_DINE_IN,
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'subtotal' => 35000,
            'total' => 35000,
            'created_at' => now(),
        ]);

        Order::factory()->zendo()->create([
            'code' => 'NCM-RECAP-ZEND',
            'customer_name' => 'Kurir Kemarin',
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => 'qris',
            'subtotal' => 45000,
            'total' => 45000,
            'created_at' => now()->subDay(),
        ]);

        Order::factory()->create([
            'code' => 'NCM-RECAP-CANCEL',
            'customer_name' => 'Tamu Bungkus Batal',
            'order_type' => 'take_away',
            'order_channel' => Order::CHANNEL_DIRECT,
            'service_type' => Order::SERVICE_TAKEAWAY,
            'status' => 'cancelled',
            'payment_status' => 'unpaid',
            'payment_method' => 'cash',
            'subtotal' => 20000,
            'total' => 20000,
            'created_at' => now()->subDays(10),
        ]);

        Order::factory()->grab()->create([
            'code' => 'NCM-RECAP-GRAB',
            'customer_name' => 'Driver Grab',
            'status' => 'completed',
            'payment_status' => 'paid',
            'subtotal' => 90000,
            'total' => 90000,
            'created_at' => now(),
        ]);

        // 2. Semua periode: memuat Direct, Zendo, Takeaway; tidak memuat GrabFood
        $allCsvRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.orders.recap', ['period' => 'semua']));

        $allCsvRes->assertOk();

        $this->assertStringContainsString(
            'text/csv',
            (string) $allCsvRes->headers->get('Content-Type')
        );

        $allCsv = $allCsvRes->streamedContent();

        $this->assertStringContainsString('NCM-RECAP-TODAY', $allCsv);
        $this->assertStringContainsString('NCM-RECAP-ZEND', $allCsv);
        $this->assertStringContainsString('NCM-RECAP-CANCEL', $allCsv);
        $this->assertStringNotContainsString('NCM-RECAP-GRAB', $allCsv);

        // 3. Filter Hari Ini
        $todayCsvRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.orders.recap', ['period' => 'hari_ini']));

        $todayCsvRes->assertOk();

        $todayCsv = $todayCsvRes->streamedContent();

        $this->assertStringContainsString('NCM-RECAP-TODAY', $todayCsv);
        $this->assertStringNotContainsString('NCM-RECAP-ZEND', $todayCsv);
        $this->assertStringNotContainsString('NCM-RECAP-CANCEL', $todayCsv);

        // 4. Filter Kemarin + Zendo
        $zendoCsvRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.orders.recap', ['period' => 'kemarin', 'channel' => 'zendo']));

        $zendoCsvRes->assertOk();

        $zendoCsv = $zendoCsvRes->streamedContent();

        $this->assertStringContainsString('NCM-RECAP-ZEND', $zendoCsv);
        $this->assertStringNotContainsString('NCM-RECAP-TODAY', $zendoCsv);
        $this->assertStringNotContainsString('NCM-RECAP-CANCEL', $zendoCsv);

        // 5. Filter Takeaway + Batal
        $cancelCsvRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.orders.recap', ['channel' => 'takeaway', 'status' => 'batal']));

        $cancelCsvRes->assertOk();

        $cancelCsv = $cancelCsvRes->streamedContent();

        $this->assertStringContainsString('NCM-RECAP-CANCEL', $cancelCsv);
        $this->assertStringNotContainsString('NCM-RECAP-TODAY', $cancelCsv);
        $this->assertStringNotContainsString('NCM-RECAP-ZEND', $cancelCsv);

        // 6. Filter Search
        $searchCsvRes = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.orders.recap', ['search' => 'RECAP-TODAY']));

        $searchCsvRes->assertOk();

        $searchCsv = $searchCsvRes->streamedContent();

        $this->assertStringContainsString('NCM-RECAP-TODAY', $searchCsv);
        $this->assertStringNotContainsString('NCM-RECAP-ZEND', $searchCsv);
    }
}
