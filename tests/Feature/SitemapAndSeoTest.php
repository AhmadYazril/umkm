<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapAndSeoTest extends TestCase
{
    use RefreshDatabase;

    private function createMenu(string $name, string $slug, bool $isAvailable = true, ?int $stock = 10): Menu
    {
        $category = Category::firstOrCreate(
            ['slug' => 'kopi'],
            [
                'name' => 'Kopi Signature',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        return Menu::create([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => $slug,
            'description' => 'Menu kopi andalan di Nucomu Cafe Tulungagung.',
            'price' => 25000,
            'stock' => $stock,
            'is_available' => $isAvailable,
        ]);
    }

    public function test_sitemap_xml_returns_valid_xml_with_current_host_and_available_menus(): void
    {
        $this->createMenu('Nucomu Coffee', 'nucomu-coffee', true, 15);
        $this->createMenu('Menu Habis', 'menu-habis', false, 0);

        $response = $this->get('https://nucomu.midverse.my.id/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $this->assertStringContainsString('public', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=3600', (string) $response->headers->get('Cache-Control'));
        $this->assertEmpty($response->headers->getCookies());

        $xml = simplexml_load_string((string) $response->getContent());
        $this->assertNotFalse($xml);

        $content = (string) $response->getContent();
        $this->assertStringContainsString('<loc>https://nucomu.midverse.my.id/</loc>', $content);
        $this->assertStringContainsString('<loc>https://nucomu.midverse.my.id/daftar-menu</loc>', $content);
        $this->assertStringContainsString('<loc>https://nucomu.midverse.my.id/menu/nucomu-coffee</loc>', $content);
        $this->assertStringNotContainsString('menu-habis', $content);
        $this->assertStringNotContainsString('localhost:8000', $content);
    }

    public function test_sitemap_nucomu_xml_endpoint_also_serves_valid_xml(): void
    {
        $this->createMenu('Butterscloud', 'butterscloud', true, 10);

        $response = $this->get('https://nucomu.midverse.my.id/sitemap-nucomu.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $this->assertStringContainsString('public', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=3600', (string) $response->headers->get('Cache-Control'));
        $this->assertEmpty($response->headers->getCookies());

        $xml = simplexml_load_string((string) $response->getContent());
        $this->assertNotFalse($xml);
        $this->assertStringContainsString('https://nucomu.midverse.my.id/menu/butterscloud', (string) $response->getContent());
    }

    public function test_public_homepage_and_story_page_include_canonical_open_graph_and_schema_tags(): void
    {
        $homeResponse = $this->get('https://nucomu.midverse.my.id/');

        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('<link rel="canonical" href="https://nucomu.midverse.my.id">', false);
        $homeResponse->assertSee('index, follow', false);
        $homeResponse->assertSee('property="og:title"', false);
        $homeResponse->assertSee('application/ld+json', false);
        $homeResponse->assertSee('CafeOrCoffeeShop', false);
        $homeResponse->assertSee('hasMap', false);
        $homeResponse->assertSee('openingHoursSpecification', false);
        $homeResponse->assertSee('alternateName', false);
        $homeResponse->assertSee('Nucomu Cafe (Nucomu)', false);

        $storyResponse = $this->get('https://nucomu.midverse.my.id/nucomu');

        $storyResponse->assertStatus(200);
        $storyResponse->assertSee('<link rel="canonical" href="https://nucomu.midverse.my.id/nucomu">', false);
        $storyResponse->assertSee('index, follow', false);
    }

    public function test_menu_detail_page_includes_canonical_and_product_open_graph_tags(): void
    {
        $this->createMenu('Nucomu Coffee', 'nucomu-coffee', true, 15);

        $response = $this->get('https://nucomu.midverse.my.id/menu/nucomu-coffee');

        $response->assertStatus(200);
        $response->assertSee('<link rel="canonical" href="https://nucomu.midverse.my.id/menu/nucomu-coffee">', false);
        $response->assertSee('<meta property="og:type" content="product">', false);
    }

    public function test_http_sitemap_request_on_production_domain_still_outputs_https_urls(): void
    {
        $response = $this->get('http://nucomu.midverse.my.id/sitemap.xml');

        $response->assertStatus(200);
        $this->assertStringContainsString('<loc>https://nucomu.midverse.my.id/</loc>', (string) $response->getContent());
        $this->assertStringNotContainsString('<loc>http://nucomu.midverse.my.id', (string) $response->getContent());
    }

    public function test_transactional_pages_are_marked_noindex(): void
    {
        $this->get(route('cart'))
            ->assertStatus(200)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $this->get(route('order.track'))
            ->assertStatus(200)
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $this->get(route('nucomu.order'))
            ->assertStatus(302);
    }
}
