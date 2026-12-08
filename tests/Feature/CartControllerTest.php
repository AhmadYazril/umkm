<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\MenuOption;
use App\Models\Table;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CartControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function createMenuWithOption(int $price = 25000, int $addonPrice = 5000): array
    {
        $category = Category::create([
            'name' => 'Coffee',
            'slug' => 'coffee',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu Nucomu',
            'slug' => 'kopi-susu-nucomu',
            'price' => $price,
            'is_available' => true,
        ]);

        $option = MenuOption::create([
            'menu_id' => $menu->id,
            'name' => 'Extra Espresso Shot',
            'price' => $addonPrice,
            'type' => 'addon',
        ]);

        return [$menu, $option];
    }

    public function test_cart_index_renders_empty_state_and_active_tables(): void
    {
        Table::create(['number' => 'T01', 'capacity' => 4, 'is_active' => true]);
        Table::create(['number' => 'T99', 'capacity' => 2, 'is_active' => false]);

        $response = $this->get(route('cart'));

        $response->assertOk();
        $response->assertViewHas('cart', []);
        $response->assertViewHas('total', 0);
        $response->assertViewHas('tables', fn ($tables): bool => $tables->pluck('number')->all() === ['T01']);
    }

    public function test_add_stores_menu_with_addon_option_pricing_in_session(): void
    {
        [$menu, $option] = $this->createMenuWithOption(25000, 6000);

        $response = $this->from(route('menu.show', $menu->slug))
            ->post(route('cart.add', $menu->slug), [
                'qty' => 2,
                'options' => [$option->id],
            ]);

        $response->assertRedirect(route('menu.show', $menu->slug));
        $response->assertSessionHas('success', 'Kopi Susu Nucomu ditambahkan ke keranjang.');

        $cart = session('cart');
        $this->assertCount(1, $cart);

        $item = array_values($cart)[0];
        $this->assertSame($menu->id, $item['menu_id']);
        $this->assertSame('Kopi Susu Nucomu', $item['menu_name']);
        $this->assertSame(31000, $item['unit_price']);
        $this->assertSame(2, $item['qty']);
        $this->assertSame(62000, $item['line_total']);
        $this->assertSame([
            [
                'id' => $option->id,
                'name' => 'Extra Espresso Shot',
                'price' => 6000,
            ],
        ], $item['options']);
    }

    public function test_add_increments_existing_line_when_menu_and_options_match(): void
    {
        [$menu, $option] = $this->createMenuWithOption(20000, 4000);

        $this->post(route('cart.add', $menu->slug), [
            'qty' => 1,
            'options' => [$option->id],
        ]);

        $this->post(route('cart.add', $menu->slug), [
            'qty' => 3,
            'options' => [$option->id],
        ]);

        $cart = session('cart');
        $this->assertCount(1, $cart);

        $item = array_values($cart)[0];
        $this->assertSame(4, $item['qty']);
        $this->assertSame(96000, $item['line_total']);
    }

    public function test_add_creates_separate_lines_when_options_differ(): void
    {
        [$menu, $option] = $this->createMenuWithOption(20000, 4000);

        $this->post(route('cart.add', $menu->slug), [
            'qty' => 1,
        ]);

        $this->post(route('cart.add', $menu->slug), [
            'qty' => 1,
            'options' => [$option->id],
        ]);

        $cart = session('cart');
        $this->assertCount(2, $cart);
        $this->assertSame(44000, collect($cart)->sum('line_total'));
    }

    #[TestWith([0], 'zero')]
    #[TestWith([-1], 'negative')]
    #[TestWith([21], 'over_limit')]
    #[TestWith(['abc'], 'non_integer')]
    public function test_add_rejects_invalid_quantity(mixed $qty): void
    {
        [$menu] = $this->createMenuWithOption();

        $response = $this->from(route('menu.show', $menu->slug))
            ->post(route('cart.add', $menu->slug), [
                'qty' => $qty,
            ]);

        $response->assertRedirect(route('menu.show', $menu->slug));
        $response->assertSessionHasErrors('qty');
        $this->assertSame([], session('cart', []));
    }

    public function test_remove_deletes_matching_cart_key_and_keeps_other_items(): void
    {
        $cart = [
            '1_abc' => [
                'menu_id' => 1,
                'menu_name' => 'Espresso',
                'unit_price' => 18000,
                'qty' => 1,
                'options' => [],
                'line_total' => 18000,
            ],
            '2_def' => [
                'menu_id' => 2,
                'menu_name' => 'Butter Croissant',
                'unit_price' => 22000,
                'qty' => 1,
                'options' => [],
                'line_total' => 22000,
            ],
        ];

        $response = $this->withSession(['cart' => $cart])
            ->from(route('cart'))
            ->post(route('cart.remove'), ['key' => '1_abc']);

        $response->assertRedirect(route('cart'));
        $response->assertSessionHas('success', 'Item dihapus dari keranjang.');
        $this->assertArrayNotHasKey('1_abc', session('cart'));
        $this->assertArrayHasKey('2_def', session('cart'));
    }

    public function test_clear_empties_entire_cart_session(): void
    {
        $cart = [
            '1_abc' => [
                'menu_id' => 1,
                'menu_name' => 'Espresso',
                'unit_price' => 18000,
                'qty' => 2,
                'options' => [],
                'line_total' => 36000,
            ],
        ];

        $response = $this->withSession(['cart' => $cart])
            ->from(route('cart'))
            ->post(route('cart.clear'));

        $response->assertRedirect(route('cart'));
        $response->assertSessionHas('success', 'Keranjang dikosongkan.');
        $this->assertFalse(session()->has('cart'));
    }
}
