<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Tests\TestCase;

class BannerAdminTest extends TestCase
{
    use RefreshDatabase;

    private function getAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_banner_index_shows_five_main_website_banners_without_add_banner(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.banners.index'));

        $response->assertStatus(200);
        $response->assertSee('Banner Utama Website');
        $response->assertSee('Banner Utama Website Nucomu Cafe (5 Slide)');
        $response->assertSee('Lihat Website');
        $response->assertSee('Total Banner Utama (5)');
        $response->assertSee('Tampil di Web (5)');

        $response->assertSee('Signature Blend');
        $response->assertSee('Iced Matcha Latte');
        $response->assertSee('NASI GORENG');
        $response->assertSee('SWEET MOMENT');
        $response->assertSee('PISTACHIO');

        $response->assertDontSee('Tambah Banner Baru');
        $response->assertDontSee('Gabung dengan Promo');
        $response->assertDontSee('Segera Berakhir');
        $response->assertDontSee('expiring-check');
    }

    public function test_removed_custom_banner_create_route_returns_not_found(): void
    {
        $admin = $this->getAdminUser();

        $this->actingAs($admin)->get('/admin/banner/tambah')->assertNotFound();
    }

    public function test_admin_can_toggle_main_website_banner_and_sync_with_homepage_hero(): void
    {
        $admin = $this->getAdminUser();

        $homeInitial = $this->get('/');
        $homeInitial->assertStatus(200);
        $homeInitial->assertSee('id="default-hero-slides-wrapper"', false);
        $homeInitial->assertSee('NASI GORENG');
        $homeInitial->assertSee('PISTACHIO');

        // Hide pistachio slide from admin
        $this->actingAs($admin)
            ->post(route('admin.banners.toggleBuiltIn', 'pistachio'))
            ->assertRedirect();

        $adminIndex = $this->actingAs($admin)->get(route('admin.banners.index'));
        $adminIndex->assertStatus(200);
        $adminIndex->assertSee('Tampil di Web (4)');
        $adminIndex->assertSee('Disembunyikan (1)');

        $homeWithoutPistachio = $this->get('/');
        $homeWithoutPistachio->assertStatus(200);
        $homeWithoutPistachio->assertSee('NASI GORENG');
        $homeWithoutPistachio->assertDontSee('PISTACHIO');

        // Re-enable pistachio slide
        $this->actingAs($admin)
            ->post(route('admin.banners.toggleBuiltIn', 'pistachio'))
            ->assertRedirect();

        $homeRestored = $this->get('/');
        $homeRestored->assertStatus(200);
        $homeRestored->assertSee('PISTACHIO');
    }

    public function test_admin_cannot_hide_the_last_remaining_active_main_banner(): void
    {
        $admin = $this->getAdminUser();

        foreach (['iced-matcha', 'nasi-goreng', 'sweet-moment', 'pistachio'] as $slideId) {
            $this->actingAs($admin)
                ->post(route('admin.banners.toggleBuiltIn', $slideId))
                ->assertRedirect();
        }

        $res = $this->actingAs($admin)
            ->post(route('admin.banners.toggleBuiltIn', 'glace-coffee'));

        $res->assertRedirect();
        $res->assertSessionHas('error', 'Minimal 1 banner utama harus tetap aktif tampil di beranda website.');

        $statusMap = Banner::getBuiltInStatusMap();
        $this->assertTrue($statusMap['glace-coffee']);
    }

    public function test_homepage_hero_renders_main_slides_even_when_legacy_banner_rows_exist(): void
    {
        Banner::create([
            'title' => 'Legacy Promo Tidak Tampil',
            'layout_mode' => 'poster',
            'media_type' => 'image',
            'media_path' => 'banner_legacy_test.jpg',
            'start_time' => Carbon::now()->subDay(),
            'end_time' => Carbon::now()->addDays(3),
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="default-hero-slides-wrapper"', false);
        $response->assertSee("document.documentElement.style.setProperty('--hero-bg-color', \"#140E0A\")", false);
        $response->assertSee('Signature Blend');
        $response->assertSee('NASI GORENG');
        $response->assertDontSee('Legacy Promo Tidak Tampil');
    }

    public function test_post_too_large_exception_returns_actionable_indonesian_message(): void
    {
        $exception = new PostTooLargeException;
        $request = Request::create(route('admin.facilities.store'), 'POST');
        $request->setLaravelSession(session()->driver());

        $response = $this->app->make(ExceptionHandler::class)->render($request, $exception);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertTrue(session()->has('error'));
        $this->assertStringContainsString('Total ukuran berkas yang dikirim melebihi batas server PHP', session('error'));
    }

    public function test_notifications_page_has_no_banner_expiry_alerts_or_filter(): void
    {
        $admin = $this->getAdminUser();

        Banner::create([
            'title' => 'Banner Lama Jangan Muncul Alert',
            'layout_mode' => 'poster',
            'media_type' => 'image',
            'media_path' => 'banner_silent.jpg',
            'start_time' => Carbon::now()->subHour(),
            'end_time' => Carbon::now()->addMinutes(10),
            'is_active' => true,
        ]);

        $notifRes = $this->actingAs($admin)->get(route('admin.notifications.index'));
        $notifRes->assertStatus(200);
        $notifRes->assertDontSee('Banner Segera Habis');
        $notifRes->assertDontSee('Banner Promo');
    }
}
