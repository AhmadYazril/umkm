<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KasirStokTahap2Test extends TestCase
{
    use RefreshDatabase;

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

    /**
     * @return array{aman: Menu, hampir: Menu, habis: Menu}
     */
    private function seedMenus(): array
    {
        $minuman = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $makanan = Category::create([
            'name' => 'Makanan',
            'slug' => 'makanan',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        return [
            'aman' => Menu::create([
                'category_id' => $minuman->id,
                'name' => 'Nucomu Signature Coffee',
                'slug' => 'nucomu-signature-coffee',
                'price' => 24000,
                'stock' => 20,
                'is_available' => true,
            ]),
            'hampir' => Menu::create([
                'category_id' => $makanan->id,
                'name' => 'Butter Croissant Crispy',
                'slug' => 'butter-croissant-crispy',
                'price' => 18000,
                'stock' => 4,
                'is_available' => true,
            ]),
            'habis' => Menu::create([
                'category_id' => $makanan->id,
                'name' => 'Matcha Cheesecake Lembut Spesial Nucomu',
                'slug' => 'matcha-cheesecake-lembut-spesial-nucomu',
                'price' => 28000,
                'stock' => 0,
                'is_available' => false,
            ]),
        ];
    }

    public function test_kasir_stock_tab_renders_required_elements_and_layout(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $menus = $this->seedMenus();

        $response = $this->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->get(route('kasir.index', ['tab' => 'stok']));

        $response->assertOk();

        // 1. Pola Halaman: Judul, 1 kalimat petunjuk, dan kontainer 1280px
        $response->assertSee('Stok Makanan');
        $response->assertSee('Tekan + atau - untuk mengubah jumlah stok hari ini. Tersimpan otomatis.');
        $response->assertSee('max-w-[1280px]');

        // 2. Kolom Pencarian Menu Sticky
        $response->assertSee('id="kasirStockSearch"', false);
        $response->assertSee('placeholder="Cari nama menu..."', false);

        // 3. Status Badge: Aman (hijau), Hampir habis (oranye <=5), Habis (merah 0)
        $response->assertSee('Aman');
        $response->assertSee('Hampir habis');
        $response->assertSee('Habis');

        // 4. Kontrol Kanan: Tombol minimal 48px, tidak turun baris di HP
        $response->assertSee('min-w-[48px] min-h-[48px]', false);
        $response->assertSee('flex-nowrap', false);
        $response->assertSee('stepStock('.$menus['aman']->id.', -1)', false);
        $response->assertSee('stepStock('.$menus['aman']->id.', 1)', false);

        // 5. Input angka langsung di stok
        $response->assertSee('id="stockInput-'.$menus['aman']->id.'"', false);
        $response->assertSee('type="number"', false);
    }

    public function test_cashier_can_update_stock_via_ajax_with_exact_value(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $menus = $this->seedMenus();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.stock.update'), [
                'menu_id' => $menus['aman']->id,
                'stock' => 12,
            ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'menu_id' => $menus['aman']->id,
            'stock' => 12,
            'is_available' => true,
            'name' => 'Nucomu Signature Coffee',
        ]);

        $this->assertSame(12, $menus['aman']->fresh()->stock);
        $this->assertTrue((bool) $menus['aman']->fresh()->is_available);
    }

    public function test_setting_stock_to_zero_marks_menu_as_habis_and_unavailable(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $menus = $this->seedMenus();

        $response = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.stock.update'), [
                'menu_id' => $menus['hampir']->id,
                'stock' => 0,
            ]);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'menu_id' => $menus['hampir']->id,
            'stock' => 0,
            'is_available' => false,
        ]);

        $this->assertSame(0, $menus['hampir']->fresh()->stock);
        $this->assertFalse((bool) $menus['hampir']->fresh()->is_available);
    }

    public function test_cashier_can_adjust_stock_with_positive_and_clamped_negative_delta(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $menus = $this->seedMenus();

        // Start stock is 4, add +6 -> becomes 10
        $response1 = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.stock.update'), [
                'menu_id' => $menus['hampir']->id,
                'delta' => 6,
            ]);

        $response1->assertOk();
        $response1->assertJson([
            'success' => true,
            'stock' => 10,
            'is_available' => true,
        ]);
        $this->assertSame(10, $menus['hampir']->fresh()->stock);

        // Subtract -50 -> clamped to 0 (cannot be negative)
        $response2 = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.stock.update'), [
                'menu_id' => $menus['hampir']->id,
                'delta' => -50,
            ]);

        $response2->assertOk();
        $response2->assertJson([
            'success' => true,
            'stock' => 0,
            'is_available' => false,
        ]);
        $this->assertSame(0, $menus['hampir']->fresh()->stock);
    }

    public function test_server_validates_and_rejects_negative_or_invalid_stock(): void
    {
        $cookie = $this->loginAsKasirAndGetCookie();
        $menus = $this->seedMenus();

        // 1. Negative stock must be rejected with 422
        $responseNegative = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.stock.update'), [
                'menu_id' => $menus['aman']->id,
                'stock' => -5,
            ]);
        $responseNegative->assertStatus(422);
        $responseNegative->assertJsonValidationErrors(['stock']);

        // 2. Non-integer stock must be rejected with 422
        $responseNonInt = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.stock.update'), [
                'menu_id' => $menus['aman']->id,
                'stock' => 'bukan_angka',
            ]);
        $responseNonInt->assertStatus(422);
        $responseNonInt->assertJsonValidationErrors(['stock']);

        // 3. Excessive stock > 9999 must be rejected with 422
        $responseMax = $this->withCredentials()
            ->withUnencryptedCookie(KasirController::KASIR_COOKIE, $cookie)
            ->postJson(route('kasir.stock.update'), [
                'menu_id' => $menus['aman']->id,
                'stock' => 10000,
            ]);
        $responseMax->assertStatus(422);
        $responseMax->assertJsonValidationErrors(['stock']);
    }

    public function test_unauthenticated_user_cannot_update_kasir_stock(): void
    {
        $menus = $this->seedMenus();

        $response = $this->postJson(route('kasir.stock.update'), [
            'menu_id' => $menus['aman']->id,
            'stock' => 50,
        ]);

        // Unauthenticated request should return 401 or redirect to login
        $this->assertTrue(in_array($response->status(), [401, 302], true));
    }
}
