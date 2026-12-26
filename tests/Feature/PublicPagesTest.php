<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_returns_successful_response(): void
    {
        $aboutResponse = $this->get('/');
        $aboutResponse->assertStatus(200);
        $aboutResponse->assertSee('NUCOMU');
        $aboutResponse->assertSee('id="about"', false);
        $aboutResponse->assertDontSee('id="home"', false);

        $response = $this->get(route('home'));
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
        $aboutResponse = $this->get('/');

        $aboutResponse->assertStatus(200);
        $aboutResponse->assertSee('OUR STORY / TENTANG KAMI');
        $aboutResponse->assertSee('Selamat Datang');
        $aboutResponse->assertSee('di Cerita Kami');
        $aboutResponse->assertSee('Berawal dari Rasa,');
        $aboutResponse->assertSee('Kembali karena Rindu.');
        $aboutResponse->assertSee('Nucomu Cafe menghadirkan ruang yang tenang dan nyaman di Tulungagung untuk menikmati kopi, dessert, makanan, serta waktu bersama orang-orang terdekat.');
        $aboutResponse->assertSee('Dengan paduan estetika monokrom hangat dan material alami, setiap sudut dirancang agar Anda dapat beristirahat sejenak dari kesibukan harian dan menikmati obrolan yang mengalir perlahan.');
        $aboutResponse->assertDontSee('Jelajahi Pilihan Menu');
        $aboutResponse->assertSee('id="nucomu-intro-overlay"', false);
        $aboutResponse->assertSee('about-cinema-frame', false);
        $aboutResponse->assertSee('about-mobile-scrim', false);
        $aboutResponse->assertSee('id="about-cinematic-video"', false);
        $aboutResponse->assertSee('videos/nucomu_cafe_about_bg.mp4', false);
        $aboutResponse->assertSee('id="about-video-fallback"', false);
        $aboutResponse->assertSee('images/nucomu/nucomu_about_poster.jpg', false);
        $aboutResponse->assertSee('id="about-headline"', false);
        $aboutResponse->assertSee('id="about-story-scroller"', false);
        $aboutResponse->assertSee('id="about-enter-home-wrap"', false);
        $aboutResponse->assertSee('data-story-cta', false);
        $aboutResponse->assertSee('id="about-enter-home-btn"', false);
        $aboutResponse->assertSee('data-navbar-theme="light"', false);
        $aboutResponse->assertDontSee('about-cinema-scrim', false);
        $aboutResponse->assertDontSee('about-cinema-feather', false);
        $aboutResponse->assertDontSee('id="about-photo-fan"', false);
        $aboutResponse->assertDontSee('Tulungagung · Indonesia', false);
        $aboutResponse->assertDontSee('underline-offset-[6px]', false);
        $aboutResponse->assertDontSee('--about-cta-underline', false);
        $aboutResponse->assertDontSee('--about-meta-line-color', false);
        $aboutResponse->assertDontSee('id="home"', false);
        $aboutResponse->assertDontSee('id="menu"', false);

        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertDontSee('id="nucomu-intro-overlay"', false);
        $response->assertDontSee('id="about"', false);
        $response->assertSee('OUR SPACE / FASILITAS NUCOMU');
        $response->assertSee('Setiap Sudut, Punya Cerita.');
        $response->assertSee('INDOOR');
        $response->assertSee('OUTDOOR');
        $response->assertSee('MUSHOLLA');
        $response->assertSeeInOrder([
            'id="home"',
            'id="facilities"',
            'Setiap Sudut, Punya Cerita.',
            'id="menu"',
            'id="gallery"',
            'id="layanan"',
            'id="contact"',
        ], false);
    }

    public function test_old_tentang_kami_route_no_longer_exists(): void
    {
        $response = $this->get('/tentang-kami');
        $response->assertStatus(404);
    }

    public function test_home_hero_sits_below_navbar_with_matching_initial_theme(): void
    {
        $response = $this->get(route('home'));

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
        $response = $this->get(route('home'));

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
        $aboutResponse = $this->get('/');
        $aboutResponse->assertStatus(200);
        $aboutResponse->assertSee('@media (min-width:1024px){html{font-size:80%;}}', false);

        $homeResponse = $this->get(route('home'));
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
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('id="cart-view-checkout" class="hidden flex-col flex-1 min-h-0 overflow-hidden"', false);
        $response->assertSee('id="drawer-checkout-form" onsubmit="submitDrawerCheckout(event)" class="flex flex-col flex-1 min-h-0 overflow-hidden"', false);
        $response->assertSee('id="drawer-submit-btn"', false);
        $response->assertSee('Konfirmasi Pesanan');
        $response->assertSee("el.classList.toggle('flex', show);", false);
    }

    public function test_navbar_renders_noc_centered_logo_and_frosted_slide_out_drawer(): void
    {
        Setting::set('cafe_instagram', 'https://www.instagram.com/nucomu.cafe');
        Setting::set('cafe_tiktok', 'https://www.tiktok.com/@nucomu.cafe');

        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSee('id="main-navbar"', false);
        $response->assertSee('navbar--noc', false);
        $response->assertSee('grid grid-cols-3 items-center', false);
        $response->assertSee('id="navbar-brand-logo"', false);
        $response->assertSee('id="noc-drawer-trigger"', false);
        $response->assertSee('id="mobile-drawer"', false);
        $response->assertSee('noc-drawer-panel', false);
        $response->assertSee('noc-drawer-link', false);
        $response->assertSee('About');
        $response->assertSee('Home');
        $response->assertSee('Fasilitas');
        $response->assertSee('Menu');
        $response->assertSee('Katalog Menu');
        $response->assertSee('Gallery');
        $response->assertSee('Layanan');
        $response->assertSee('Contact Us');
        $response->assertSee('Follow Us');
        $response->assertSee('Reservasi Tempat');
    }

    public function test_home_navbar_restores_classic_horizontal_layout_and_shares_unified_noc_mobile_drawer(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('id="main-navbar"', false);
        $response->assertDontSee('navbar--noc', false);
        $response->assertSee('id="mobile-drawer"', false);
        $response->assertSee('noc-drawer-panel', false);
        $response->assertSee('handleNocDrawerNav', false);
        $response->assertDontSee('About Nucomu');
        $response->assertDontSee('Page 1');
        $response->assertSee('id="nav-cart-btn"', false);
        $response->assertSeeInOrder([
            'Home',
            'About',
            'Fasilitas',
            'Menu',
            'Gallery',
            'Layanan',
            'Contact',
        ]);
        $response->assertSee('Home &amp; Fasilitas', false);
    }

    public function test_route_url_identities_and_legacy_redirects_resolve_cleanly(): void
    {
        $this->assertSame(url('/home'), route('home'));
        $this->assertSame(url('/about'), route('about.page'));

        $this->get('/about')->assertStatus(200)->assertSee('id="about"', false);
        $this->get('/home')->assertStatus(200)->assertSee('id="home"', false);
        $this->get('/beranda')->assertStatus(301)->assertRedirect(route('home'));
        $this->get('/fasilitas')->assertStatus(200);
        $this->get('/facilities')->assertStatus(301)->assertRedirect(route('facilities'));
        $this->get('/menu')->assertStatus(200);
        $this->get('/gallery')->assertStatus(200)->assertSee('Kembali ke Beranda')->assertDontSee('Buka Arsip Galeri');
        $this->get('/layanan')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
    }
}
