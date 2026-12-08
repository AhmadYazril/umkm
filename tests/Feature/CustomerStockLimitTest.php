<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\MenuOption;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerStockLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_menu_catalog_expose_low_stock_indicator_and_data_stock(): void
    {
        $category = Category::create([
            'name' => 'Coffee',
            'slug' => 'coffee',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Kopi Terakhir',
            'slug' => 'kopi-terakhir',
            'description' => 'Menu dengan stok tinggal satu.',
            'price' => 25000,
            'stock' => 1,
            'is_available' => true,
            'is_featured' => true,
            'is_best_seller' => true,
            'sort_order' => 1,
        ]);

        $homeRes = $this->get(route('home'));
        $homeRes->assertOk();
        $homeRes->assertSee('data-stock="1"', false);
        $homeRes->assertSee('Stok tinggal 1');
        $homeRes->assertSee('nucomu-stock-toast', false);
        $homeRes->assertSee('cart-stock-alert', false);

        $catalogRes = $this->get(route('menu.all'));
        $catalogRes->assertOk();
        $catalogRes->assertSee('data-stock="1"', false);
        $catalogRes->assertSee('Stok tinggal 1');

        $detailRes = $this->get(route('menu.show', $menu->slug));
        $detailRes->assertOk();
        $detailRes->assertSee('Stok tinggal 1');
        $detailRes->assertSee('data-max-stock="1"', false);
    }

    public function test_customer_order_rejects_quantity_exceeding_available_stock(): void
    {
        $category = Category::create([
            'name' => 'Coffee',
            'slug' => 'coffee',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Aren Latte Terbatas',
            'slug' => 'aren-latte-terbatas',
            'price' => 26000,
            'stock' => 1,
            'is_available' => true,
        ]);

        MenuOption::create([
            'menu_id' => $menu->id,
            'name' => 'Iced',
            'price' => 0,
            'type' => 'variant',
        ]);

        MenuOption::create([
            'menu_id' => $menu->id,
            'name' => 'Hot',
            'price' => 0,
            'type' => 'variant',
        ]);

        // 1. Single line item with qty > stock (2 > 1) must be rejected
        $overQtyRes = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Budi Pelanggan',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'qty' => 2,
                ],
            ],
        ]);

        $overQtyRes->assertStatus(422);
        $overQtyRes->assertJson([
            'success' => false,
            'code' => 'INSUFFICIENT_STOCK',
            'menu_id' => $menu->id,
            'available_stock' => 1,
        ]);
        $this->assertStringContainsString('tinggal 1 lagi', (string) $overQtyRes->json('message'));
        $this->assertSame(0, Order::count());
        $this->assertSame(1, $menu->fresh()->stock);

        // 2. Multiple variant rows of the same menu totaling > stock (1 + 1 = 2 > 1) must be rejected
        $splitVariantRes = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Siti Pelanggan',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'qty' => 1,
                    'options' => ['Iced'],
                ],
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'qty' => 1,
                    'options' => ['Hot'],
                ],
            ],
        ]);

        $splitVariantRes->assertStatus(422);
        $splitVariantRes->assertJsonPath('code', 'INSUFFICIENT_STOCK');
        $this->assertSame(0, Order::count());

        // 3. Exact remaining stock (qty = 1) succeeds and reduces stock to 0
        $exactRes = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Siti Pelanggan',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'qty' => 1,
                    'options' => ['Iced'],
                ],
            ],
        ]);

        $exactRes->assertOk();
        $exactRes->assertJsonPath('success', true);
        $this->assertSame(0, $menu->fresh()->stock);
        $this->assertFalse($menu->fresh()->is_available);

        // 4. Subsequent order when stock is 0 is rejected
        $outOfStockRes = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Andi Telat',
            'process_method' => 'kasir',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'qty' => 1,
                ],
            ],
        ]);

        $outOfStockRes->assertStatus(422);
    }

    public function test_session_cart_add_rejects_quantity_exceeding_stock(): void
    {
        $category = Category::create([
            'name' => 'Dessert',
            'slug' => 'dessert',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Croissant Terakhir',
            'slug' => 'croissant-terakhir',
            'price' => 22000,
            'stock' => 1,
            'is_available' => true,
        ]);

        $failRes = $this->from(route('menu.show', $menu->slug))
            ->post(route('cart.add', $menu->slug), ['qty' => 2]);

        $failRes->assertRedirect(route('menu.show', $menu->slug));
        $failRes->assertSessionHas('error');
        $this->assertEmpty(session('cart', []));

        $okRes = $this->from(route('menu.show', $menu->slug))
            ->post(route('cart.add', $menu->slug), ['qty' => 1]);

        $okRes->assertRedirect(route('menu.show', $menu->slug));
        $okRes->assertSessionHas('success');
        $this->assertCount(1, session('cart', []));

        $secondAddRes = $this->from(route('menu.show', $menu->slug))
            ->post(route('cart.add', $menu->slug), ['qty' => 1]);

        $secondAddRes->assertRedirect(route('menu.show', $menu->slug));
        $secondAddRes->assertSessionHas('error');
    }
}
