<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\Table;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class OrderControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function sampleCart(): array
    {
        $category = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Matcha Latte',
            'slug' => 'matcha-latte',
            'price' => 28000,
            'is_available' => true,
        ]);

        return [
            $menu->id.'_default' => [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'menu_name' => $menu->name,
                'price' => 28000,
                'unit_price' => 28000,
                'qty' => 2,
                'options' => [
                    ['id' => 1, 'name' => 'Less Sugar', 'price' => 0],
                ],
                'line_total' => 56000,
            ],
        ];
    }

    public function test_checkout_redirects_to_cart_when_session_cart_is_empty(): void
    {
        $response = $this->get(route('checkout'));

        $response->assertRedirect(route('cart'));
        $response->assertSessionHas('error', 'Keranjang Anda kosong.');
    }

    public function test_checkout_redirects_back_when_dine_in_mode_is_disabled(): void
    {
        Setting::set('order_mode_dine_in', '0');

        $response = $this->withSession(['cart' => $this->sampleCart()])
            ->from(route('cart'))
            ->get(route('checkout'));

        $response->assertRedirect(route('cart'));
        $response->assertSessionHas('error');
    }

    public function test_store_validates_required_checkout_fields(): void
    {
        $response = $this->withSession(['cart' => $this->sampleCart()])
            ->from(route('cart'))
            ->post(route('order.store'), []);

        $response->assertRedirect(route('cart'));
        $response->assertSessionHasErrors([
            'customer_name',
            'customer_phone',
            'order_type',
            'payment_method',
        ]);
        $this->assertDatabaseCount('orders', 0);
    }

    #[TestWith(['order_type', 'delivery'], 'invalid_order_type')]
    #[TestWith(['payment_method', 'crypto'], 'invalid_payment_method')]
    public function test_store_rejects_invalid_enum_inputs(string $field, string $value): void
    {
        $payload = [
            'customer_name' => 'Rina',
            'customer_phone' => '08123456789',
            'order_type' => 'dine_in',
            'payment_method' => 'cash',
        ];
        $payload[$field] = $value;

        $response = $this->withSession(['cart' => $this->sampleCart()])
            ->from(route('cart'))
            ->post(route('order.store'), $payload);

        $response->assertRedirect(route('cart'));
        $response->assertSessionHasErrors($field);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_store_blocks_order_when_dine_in_mode_is_disabled(): void
    {
        Setting::set('order_mode_dine_in', '0');

        $response = $this->withSession(['cart' => $this->sampleCart()])
            ->from(route('cart'))
            ->post(route('order.store'), [
                'customer_name' => 'Budi',
                'customer_phone' => '08123456789',
                'order_type' => 'dine_in',
                'payment_method' => 'qris',
            ]);

        $response->assertRedirect(route('cart'));
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_store_creates_order_and_items_and_clears_cart(): void
    {
        $this->travelTo('2026-12-08 10:15:00');
        $table = Table::create(['number' => 'A03', 'capacity' => 4, 'is_active' => true]);
        $cart = $this->sampleCart();

        $response = $this->withSession(['cart' => $cart])
            ->post(route('order.store'), [
                'customer_name' => 'Siti Aminah',
                'customer_phone' => '081298765432',
                'order_type' => 'dine_in',
                'table_id' => $table->id,
                'payment_method' => 'qris',
                'notes' => 'Tidak pakai sedotan',
            ]);

        $order = Order::where('customer_name', 'Siti Aminah')->first();
        $this->assertNotNull($order);

        $response->assertRedirect(route('order.confirmation', $order->code));
        $this->assertSame('NCM-20261208-001', $order->code);
        $this->assertSame(56000, $order->subtotal);
        $this->assertSame(56000, $order->total);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame('pending', $order->status);
        $this->assertSame($table->id, $order->table_id);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'menu_name' => 'Matcha Latte',
            'unit_price' => 28000,
            'qty' => 2,
            'line_total' => 56000,
        ]);
        $this->assertFalse(session()->has('cart'));
    }

    public function test_confirmation_displays_order_and_normalizes_whatsapp_url(): void
    {
        Setting::set('cafe_whatsapp', '0859-3496-0910');
        Setting::set('cafe_name', 'Nucomu Cafe');

        $order = Order::create([
            'code' => 'NCM-20261208-010',
            'customer_name' => 'Andi Pratama',
            'customer_phone' => '08123456789',
            'order_type' => 'take_away',
            'subtotal' => 25000,
            'total' => 25000,
            'payment_method' => 'cash',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_name' => 'Americano',
            'unit_price' => 25000,
            'qty' => 1,
            'options' => [],
            'line_total' => 25000,
        ]);

        $response = $this->get(route('order.confirmation', $order->code));

        $response->assertOk();
        $response->assertSee('NCM-20261208-010');
        $response->assertSee('Andi Pratama');
        $response->assertViewHas('waUrl', fn (?string $url): bool => is_string($url) && str_starts_with($url, 'https://wa.me/6285934960910?text='));
    }

    public function test_confirmation_returns_404_for_unknown_order_code(): void
    {
        $this->get(route('order.confirmation', 'NCM-TIDAK-ADA'))->assertNotFound();
    }

    public function test_track_finds_order_by_code_and_returns_null_when_missing(): void
    {
        Order::create([
            'code' => 'NCM-20261208-077',
            'customer_name' => 'Larasati',
            'customer_phone' => '081234567800',
            'order_type' => 'dine_in',
            'subtotal' => 30000,
            'total' => 30000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);

        $foundResponse = $this->get(route('order.track', ['code' => 'NCM-20261208-077']));
        $foundResponse->assertOk();
        $foundResponse->assertSee('NCM-20261208-077');
        $foundResponse->assertSee('Larasati');

        $missingResponse = $this->get(route('order.track', ['code' => 'NCM-UNKNOWN']));
        $missingResponse->assertOk();
        $missingResponse->assertViewHas('order', null);
    }
}
