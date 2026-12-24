<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_returns_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('NUCOMU');
        $response->assertSee('Buka Arsip Galeri');
    }

    public function test_gallery_page_returns_successful_response_without_errors(): void
    {
        $response = $this->get('/galeri');
        $response->assertStatus(200);
        $response->assertSee('Galeri');
        $response->assertSee('Kembali ke Beranda');
        $response->assertDontSee('Buka Arsip Galeri');
    }

    public function test_menu_page_returns_successful_response(): void
    {
        $response = $this->get('/menu');
        $response->assertStatus(200);
        $response->assertSee('bg-[#FFFFFF]', false);
        $response->assertDontSee('#F5F2EC', false);
    }

    public function test_cart_page_returns_successful_response_with_session_cart(): void
    {
        $category = Category::create(['name' => 'Coffee', 'slug' => 'coffee']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Banoffee',
            'slug' => 'banoffee',
            'price' => 25000,
            'is_available' => true,
        ]);

        $sessionCart = [
            '1_abc' => [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'unit_price' => 25000,
                'qty' => 2,
                'options' => [],
                'line_total' => 50000,
            ],
        ];

        $response = $this->withSession(['cart' => $sessionCart])->get('/keranjang');
        $response->assertStatus(200);
        $response->assertSee('Banoffee');
    }

    public function test_home_page_renders_our_story_about_section(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('OUR STORY / TENTANG KAMI');
        $response->assertSee('Berawal dari Rasa,');
        $response->assertSee('Kembali karena Rindu.');
        $response->assertSee('Nucomu Cafe menghadirkan ruang yang tenang dan nyaman di Tulungagung untuk menikmati kopi, dessert, makanan, serta waktu bersama orang-orang terdekat.');
        $response->assertSee('Dengan paduan estetika monokrom hangat dan material alami, setiap sudut dirancang agar Anda dapat beristirahat sejenak dari kesibukan harian dan menikmati obrolan yang mengalir perlahan.');
        $response->assertDontSee('Jelajahi Pilihan Menu');
        $response->assertSee('id="menu"', false);
        $response->assertDontSee('id="story-quote-wrapper"', false);
        $response->assertDontSee('id="story-typewriter-text"', false);
        $response->assertDontSee('id="story-typewriter-cursor"', false);
        $response->assertDontSee('id="about-headline-cursor"', false);
        $response->assertDontSee('id="about-typing-cursor-1"', false);
        $response->assertDontSee('id="about-typing-cursor-2"', false);
        $response->assertSee('--color-about-bg: #FFFFFF', false);
        $response->assertSee('--color-about-backplate: #E4E4E4', false);
        $response->assertSee('--color-about-badge-dot: #242424', false);
        $response->assertSee('--color-about-fan-border: #FFFFFF', false);
        $response->assertSee('--color-about-bg: #0A0A0A', false);
        $response->assertSee('--color-about-backplate: #1A1A1A', false);
        $response->assertSee('--color-about-badge-dot: #FFFFFF', false);
        $response->assertSee('--color-about-fan-border: #262626', false);
        $response->assertSee('id="our-story-band"', false);
        $response->assertSee('id="about-photo-fan"', false);
        $response->assertSee('about-fan-slot story-anim-fan', false);
        $response->assertSee('about-fan-card', false);
        $response->assertDontSee('id="about-story-glass-card"', false);
        $response->assertSeeInOrder([
            'Selamat Datang di Cerita Kami',
            'id="about-photo-fan"',
            '--fan-delay: 0.22s;',
            '--fan-delay: 0.38s;',
            '--fan-delay: 0.54s;',
            '--fan-delay: 0.70s;',
            '--fan-delay: 0.86s;',
            'story-delay-text-1',
            'id="about-headline"',
            'story-delay-text-2',
        ], false);
        $response->assertDontSee('id="about-pillars-grid"', false);
        $response->assertSee('nucomu_story_2.png');
        $response->assertSee('febry-1.jpg');
        $response->assertSee('latte_grabfood.jpg');
        $response->assertDontSee('#EADBC8');
        $response->assertDontSee('#D5C0A8');
        $response->assertDontSee('#E06D24');
        $response->assertDontSee('#7A6B60');
        $response->assertDontSee('Ruang ramah di Tulungagung di mana aroma kopi yang baru diseduh menyapa hangat, dan setiap cangkir disajikan dengan ketulusan tangan.');
        $response->assertSee('nucomu_story_1.png');
        $response->assertSee('nucomu_logo_icon.png');
        $response->assertDontSee('id="about-video-badge"', false);
        $response->assertDontSee('Room Tour View');
        $response->assertDontSee('sm:-rotate-[2.6deg]', false);
        $response->assertDontSee('story-anim-badge-coffee absolute bottom-1.5 right-1.5 sm:bottom-2 sm:right-2 lg:bottom-2.5 lg:right-2.5 z-20 w-[54px] h-[54px] sm:w-[60px] sm:h-[60px] lg:w-[66px] lg:h-[66px] bg-white hover:bg-neutral-200 active:scale-90 transition-all', false);
    }

    public function test_old_tentang_kami_route_no_longer_exists(): void
    {
        $response = $this->get('/tentang-kami');
        $response->assertStatus(404);
    }

    public function test_home_hero_sits_below_navbar_with_matching_initial_theme(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="hero-navbar-offset"', false);
        $response->assertSee('class="pt-16 sm:pt-20 transition-colors duration-[800ms]"', false);
        $response->assertSee('navbar--over-hero navbar--flush-hero', false);
        $response->assertSee("document.documentElement.style.setProperty('--hero-bg-color', \"#140E0A\")", false);
        $response->assertSee('data-navbar-theme="dark"', false);
        $response->assertDontSee('hero-promo-glass-card', false);
        $response->assertDontSee('hero-glass-edge-right', false);
        $response->assertDontSee('01 / PROMO PENGGUNA BARU');
        $response->assertDontSee('DISKON 20%');
        $response->assertSee('id="hero-coffee-showcase"', false);
        $response->assertSee('hero-variant-thumb', false);
        $response->assertSee('selectHeroCoffeeVariant(0)', false);
        $response->assertSee('selectHeroCoffeeVariant(1)', false);
        $response->assertSee('selectHeroCoffeeVariant(2)', false);
        $response->assertSee('selectHeroCoffeeVariant(3)', false);
        $response->assertSee('Nucomu Coffee');
        $response->assertSee('Butterscloud');
        $response->assertSee('Caramel Latte');
        $response->assertSee('Cold Brew');
        $response->assertSee('Slow Brewed, Served Cold');
        $response->assertSee('images/hero/drink.webp', false);
        $response->assertSee('images/hero/coffee-butterscloud.webp', false);
        $response->assertSee('images/hero/coffee-caramel.webp', false);
        $response->assertSee('images/hero/coffee-coldbrew.webp', false);
        $response->assertSee('NASI GORENG');
        $response->assertSee('MATCHA');
        $response->assertSee('ICED MATCHA LATTE');
        $response->assertSee('images/hero/iced-matcha.webp', false);
        $response->assertSee('images/hero/matcha-leaf-1.webp', false);
        $response->assertSee('images/hero/matcha-leaf-2.webp', false);
        $response->assertDontSee('Whipped Top');
        $response->assertDontSee('Green, Creamy, Cold');
        $response->assertSee('images/hero/nasi-goreng.webp', false);
        $response->assertSee('SWEET MOMENT');
        $response->assertSee('PISTACHIO');
        $response->assertSee('id="hero-pause-btn"', false);
        $response->assertSee('prevHeroSlide()', false);
        $response->assertSee('nextHeroSlide()', false);
        $response->assertDontSee('hero-jam-stream', false);
        $response->assertDontSee('hero-jam-drop', false);

        $html = $response->getContent();
        $heroStart = strpos($html, '<section id="home"');
        $heroEnd = $heroStart !== false ? strpos($html, '</section>', $heroStart) : false;
        $this->assertNotFalse($heroStart);
        $this->assertNotFalse($heroEnd);

        $heroSectionHtml = substr($html, $heroStart, $heroEnd - $heroStart);
        $this->assertStringNotContainsString('fa-instagram', $heroSectionHtml);
        $this->assertStringNotContainsString('fa-tiktok', $heroSectionHtml);
        $this->assertStringNotContainsString('aria-label="Instagram Nucomu Cafe"', $heroSectionHtml);
        $this->assertStringNotContainsString('aria-label="TikTok Nucomu Cafe"', $heroSectionHtml);
    }

    public function test_home_page_renders_minimalist_menu_navigation_and_checkout_modal(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSeeInOrder(['Explore Our Menu', 'Cara Pemesanan']);
        $response->assertSee('id="menu"', false);
        $response->assertSee('<section id="menu" class="pt-16 sm:pt-20 lg:pt-24 pb-12 sm:pb-16 lg:pb-20 bg-[#FFFFFF]', false);
        $response->assertSee('<section id="layanan" class="py-16 sm:py-20 lg:py-24 bg-[#FFFFFF]', false);
        $response->assertSee('<section id="contact" class="py-16 sm:py-20 lg:py-24 bg-[#FFFFFF]', false);
        $response->assertDontSee('#F5F2EC', false);
        $response->assertDontSee('#FAF8F4', false);
        $response->assertSee('Cormorant+Garamond', false);
        $response->assertSee('DM+Sans', false);
        $response->assertSee('Manrope:wght@400..700', false);
        $response->assertDontSee('Playfair+Display', false);
        $response->assertDontSee('Montserrat', false);
        $response->assertDontSee('Playfair Display', false);

        $nucomuCss = file_get_contents(public_path('css/nucomu.css'));
        $this->assertIsString($nucomuCss);
        $this->assertStringContainsString("--font-heading: 'Cormorant Garamond'", $nucomuCss);
        $this->assertStringContainsString("--font-sans: 'DM Sans'", $nucomuCss);
        $this->assertStringNotContainsString('Playfair Display', $nucomuCss);
        $this->assertStringNotContainsString('Montserrat', $nucomuCss);
        $response->assertSee('id="cara-pemesanan-trigger"', false);
        $response->assertSee('id="cara-pemesanan-panel"', false);
        $response->assertSee('window.toggleCaraPemesananGuide', false);
        $response->assertSee('01 &middot; Pilih Menu &amp; Varian', false);
        $response->assertSee('Ketuk kartu sajian lalu tambah ke keranjang.');
        $response->assertSee('02 &middot; Checkout di Keranjang', false);
        $response->assertSee('03 &middot; Konfirmasi &amp; Bayar', false);
        $response->assertDontSee('id="cara-pemesanan-modal"', false);
        $response->assertDontSee('PANDUAN CHECKOUT');
        $response->assertSee('handleCircularCategoryClick', false);
        $response->assertSee('id="recommendations-viewport"', false);
        $response->assertSee('id="recommendations-carousel-controls"', false);
        $response->assertSee('id="rec-prev-btn"', false);
        $response->assertSee('id="rec-next-btn"', false);
        $response->assertSee('id="rec-page-dots"', false);
        $response->assertSee('id="rec-page-counter"', false);
        $response->assertSee('id="recommendations-columns-container"', false);
        $response->assertSee('window.goToMenuPage', false);
        $response->assertSee('window.updateMenuCarouselControls', false);
        $response->assertSee('numCols * 2', false);
        $menuNavigationSection = Str::between($response->getContent(), 'Explore Our Menu', 'id="recommendations-cards-pool"');
        $this->assertNotEmpty($menuNavigationSection);
        $this->assertStringNotContainsString('w-12 h-px', $menuNavigationSection);

        $response->assertDontSee('bg-[#F1EFEB]');
        $response->assertDontSee('OUR SELECTION');
        $response->assertDontSee('Menu Favorites');
        $response->assertDontSee('Our Favorites');
        $response->assertDontSee('Lihat Semua Menu');
        $response->assertDontSee('Racikan kopi, hidangan hangat, dan dessert favorit pengunjung Nucomu Cafe.');
        $response->assertDontSee('Pilih kategori untuk menelusuri sajian pilihan kami setiap hari.');
        $response->assertDontSee('Sajian unggulan yang paling sering dipilih untuk menemani waktu santai Anda.');
        $response->assertDontSee('nucomu-categories-title');
        $response->assertDontSee('KOLEKSI SAJIAN');
        $response->assertDontSee('HOW TO ORDER');
        $response->assertDontSee('Petunjuk Checkout');
        $response->assertDontSee('♔');
    }

    public function test_public_pages_apply_desktop_scale_and_keep_hero_banner_at_100_percent(): void
    {
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('@media (min-width:1024px){html{font-size:80%;}}', false);
        $homeResponse->assertSee('nucomu.css?v=', false);
        $homeResponse->assertSee('lg:h-[30.625rem]', false);
        $homeResponse->assertSee('lg:min-h-[600px]', false);
        $homeResponse->assertSee('lg:h-[80px]', false);
        $homeResponse->assertSee('lg:max-w-[1280px]', false);
        $homeResponse->assertSee('lg:text-[26px]', false);

        $menuResponse = $this->get('/menu');
        $menuResponse->assertStatus(200);
        $menuResponse->assertSee('@media (min-width:1024px){html{font-size:80%;}}', false);

        $adminLoginResponse = $this->get('/admin/login');
        $adminLoginResponse->assertStatus(200);
        $adminLoginResponse->assertDontSee('font-size:80%', false);
        $adminLoginResponse->assertDontSee('nucomu.css', false);

        $kasirLoginResponse = $this->get('/kasir/login');
        $kasirLoginResponse->assertStatus(200);
        $kasirLoginResponse->assertDontSee('font-size:80%', false);
        $kasirLoginResponse->assertDontSee('nucomu.css', false);
    }

    public function test_public_pages_render_midnight_team_watermark_in_footer(): void
    {
        foreach ([route('home'), route('menu.all'), route('nucomu.index')] as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('aria-label="Watermark Midnight Team"', false);
            $response->assertSee('aria-label="Logo Midnight Team"', false);
            $response->assertSee('Midnight Team');
        }
    }

    public function test_cart_drawer_checkout_maintains_flex_scroll_layout_and_submit_button(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="cart-view-checkout" class="hidden flex-col flex-1 min-h-0 overflow-hidden"', false);
        $response->assertSee('id="drawer-checkout-form" onsubmit="submitDrawerCheckout(event)" class="flex flex-col flex-1 min-h-0 overflow-hidden"', false);
        $response->assertSee('id="drawer-submit-btn"', false);
        $response->assertSee('Konfirmasi Pesanan');
        $response->assertSee("el.classList.toggle('flex', show);", false);
    }

    public function test_public_company_profile_exposes_menu_stock_and_blocks_exceeding_stock(): void
    {
        $category = Category::create(['name' => 'Coffee', 'slug' => 'coffee', 'is_active' => true]);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Limited Espresso',
            'slug' => 'limited-espresso',
            'price' => 25000,
            'stock' => 1,
            'is_available' => true,
        ]);

        // 1. Homepage, /menu, and /pesan expose data-stock="1" and client stock guard helpers
        $home = $this->get(route('home'));
        $home->assertOk();
        $home->assertSee('data-stock="1"', false);
        $home->assertSee('window.nucomuMenuStockMap', false);
        $home->assertSee('getMenuMaxStock', false);

        $allMenu = $this->get(route('menu.all'));
        $allMenu->assertOk();
        $allMenu->assertSee('data-stock="1"', false);

        $orderJson = $this->getJson(route('nucomu.order'));
        $orderJson->assertOk();
        $this->assertSame(1, $orderJson->json('menus.0.stock'));

        // 2. Submitting qty = 2 when stock = 1 is rejected with 422
        $exceedSingle = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            'process_method' => 'kasir',
            'dine_type' => 'take_away',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 25000,
                    'qty' => 2,
                    'line_total' => 50000,
                ],
            ],
            'total' => 50000,
        ]);
        $exceedSingle->assertStatus(422)
            ->assertJson(['success' => false]);
        $this->assertSame(1, $menu->fresh()->stock);

        // 3. Submitting two variant rows of the same menu totaling qty = 2 when stock = 1 is also rejected
        $exceedSplit = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            'process_method' => 'kasir',
            'dine_type' => 'take_away',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 25000,
                    'qty' => 1,
                    'options' => ['Iced'],
                    'line_total' => 25000,
                ],
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 25000,
                    'qty' => 1,
                    'options' => ['Hot'],
                    'line_total' => 25000,
                ],
            ],
            'total' => 50000,
        ]);
        $exceedSplit->assertStatus(422)
            ->assertJson(['success' => false]);
        $this->assertSame(1, $menu->fresh()->stock);

        // 4. CartController::add blocks adding more than stock = 1
        $this->post(route('cart.add', $menu->slug), ['qty' => 1])
            ->assertSessionHas('success');
        $this->post(route('cart.add', $menu->slug), ['qty' => 1])
            ->assertSessionHas('error');

        // 5. Submitting valid qty = 1 succeeds and deducts stock to 0, then subsequent order is rejected
        $validOrder = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Budi',
            'customer_phone' => '081234567890',
            'process_method' => 'kasir',
            'dine_type' => 'take_away',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 25000,
                    'qty' => 1,
                    'line_total' => 25000,
                ],
            ],
            'total' => 25000,
        ]);
        $validOrder->assertOk()->assertJson(['success' => true]);

        $menu->refresh();
        $this->assertSame(0, $menu->stock);
        $this->assertFalse($menu->is_available);

        $afterOut = $this->postJson(route('nucomu.order.store'), [
            'customer_name' => 'Sari',
            'customer_phone' => '081234567891',
            'process_method' => 'kasir',
            'dine_type' => 'take_away',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => 25000,
                    'qty' => 1,
                    'line_total' => 25000,
                ],
            ],
            'total' => 25000,
        ]);
        $afterOut->assertStatus(422)->assertJson(['success' => false]);
    }
}
