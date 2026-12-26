<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\NotificationController;
use App\Models\Banner;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Modul10AdminTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Snapshot pre-existing avatar/branding files so tests clean up dummy uploads.
     *
     * @var array<string, bool>
     */
    private array $preExistingUploadFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->preExistingUploadFiles = [];
        foreach (['uploads/avatars/*', 'uploads/branding/*'] as $pattern) {
            foreach (File::glob(public_path($pattern)) ?: [] as $file) {
                $real = realpath($file);
                if ($real !== false) {
                    $this->preExistingUploadFiles[$real] = true;
                }
            }
        }
    }

    protected function tearDown(): void
    {
        foreach (['uploads/avatars/*', 'uploads/branding/*'] as $pattern) {
            foreach (File::glob(public_path($pattern)) ?: [] as $file) {
                $real = realpath($file);
                if ($real !== false && ! isset($this->preExistingUploadFiles[$real]) && is_file($real)) {
                    @unlink($real);
                }
            }
        }

        parent::tearDown();
    }

    private function getAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_admin_can_access_profile_page_and_update_name_email_and_avatar(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.profile.index'));
        $response->assertStatus(200);
        $response->assertSee('Profil &amp; Keamanan Akun', false);
        $response->assertSee('Foto Profil (Avatar)');
        $response->assertSee('Ganti Kata Sandi');

        $fakeAvatar = UploadedFile::fake()->image('my_avatar.jpg', 500, 500);

        $updateResponse = $this->actingAs($admin)->post(route('admin.profile.update'), [
            'name' => 'Admin Baru Nucomu',
            'email' => 'admin_baru@nucomu.com',
            'avatar' => $fakeAvatar,
        ]);

        $updateResponse->assertSessionHas('success');
        $updateResponse->assertRedirect();

        $admin->refresh();
        $this->assertEquals('Admin Baru Nucomu', $admin->name);
        $this->assertEquals('admin_baru@nucomu.com', $admin->email);
        $this->assertNotNull($admin->avatar);
        $this->assertFileExists(public_path('uploads/avatars/'.$admin->avatar));

        // Test remove avatar
        $removeResponse = $this->actingAs($admin)->post(route('admin.profile.removeAvatar'));
        $removeResponse->assertSessionHas('success');
        $admin->refresh();
        $this->assertNull($admin->avatar);
    }

    public function test_admin_can_update_password_with_valid_current_password(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->post(route('admin.profile.password'), [
            'current_password' => 'password123',
            'password' => 'newpassword888',
            'password_confirmation' => 'newpassword888',
        ]);

        $response->assertSessionHas('success');
        $response->assertRedirect();

        $admin->refresh();
        $this->assertTrue(Hash::check('newpassword888', $admin->password));
    }

    public function test_admin_password_update_fails_with_invalid_current_password(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->post(route('admin.profile.password'), [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword888',
            'password_confirmation' => 'newpassword888',
        ]);

        $response->assertSessionHasErrors(['current_password']);
        $admin->refresh();
        $this->assertTrue(Hash::check('password123', $admin->password));
    }

    public function test_admin_can_access_notifications_and_see_gathered_events(): void
    {
        $admin = $this->getAdminUser();

        // 1. Expiring banner (expires in 15 minutes)
        Banner::create([
            'title' => 'Promo Kopi Sore Diskon 20%',
            'media_path' => 'promo_sore.jpg',
            'media_type' => 'image',
            'start_time' => Carbon::now()->subHour(),
            'end_time' => Carbon::now()->addMinutes(15),
            'is_active' => true,
        ]);

        // 2. Pending reservation
        Reservation::create([
            'name' => 'Fulan Pengunjung',
            'phone' => '081234567890',
            'date' => Carbon::tomorrow()->toDateString(),
            'time' => '15:00',
            'guests' => 3,
            'status' => 'pending',
        ]);

        // 3. Pending order
        Order::create([
            'code' => 'NCM-TEST-1001',
            'customer_name' => 'Siti Pembeli',
            'customer_phone' => '085712345678',
            'order_type' => 'dine_in',
            'subtotal' => 45000,
            'total' => 45000,
            'payment_method' => 'cash',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        // 4. Unpinned review
        Testimonial::create([
            'name' => 'Bambang Pengulas',
            'content' => 'Tempatnya estetik dan kopinya pas.',
            'rating' => 5,
            'is_pinned' => false,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.notifications.index'));
        $response->assertStatus(200);
        $response->assertSee('Pusat Notifikasi Kafe');
        $response->assertSee('Promo Kopi Sore Diskon 20%');
        $response->assertSee('Fulan Pengunjung');
        $response->assertSee('NCM-TEST-1001');
        $response->assertSee('Bambang Pengulas');

        // Test toggle read
        $key = 'res_'.Reservation::first()->id;
        $toggleResp = $this->actingAs($admin)->post(route('admin.notifications.toggleRead'), [
            'key' => $key,
        ]);
        $toggleResp->assertSessionHas('success');
        $this->assertContains($key, NotificationController::getReadKeys());

        // Test mark all read
        $markAllResp = $this->actingAs($admin)->post(route('admin.notifications.markAllRead'));
        $markAllResp->assertSessionHas('success');
        $this->assertEquals(0, NotificationController::getUnreadCount());
    }

    public function test_admin_can_access_help_guide_page_and_alias(): void
    {
        $admin = $this->getAdminUser();

        $response1 = $this->actingAs($admin)->get(route('admin.help.index'));
        $response1->assertStatus(200);
        $response1->assertSee('Panduan Pemakaian Admin');
        $response1->assertSee('Standar Rekomendasi Ukuran Foto &amp; Media', false);
        $response1->assertSee('Tanya Jawab Umum (FAQ)');
        $response1->assertSee('Mengapa banner promo otomatis hilang dari beranda website?');
        $response1->assertSee('Bagaimana cara mengganti nomor WhatsApp resmi kafe untuk reservasi &amp; kontak?', false);

        // Alias /admin/bantuan
        $response2 = $this->actingAs($admin)->get('/admin/bantuan');
        $response2->assertStatus(200);
    }

    public function test_admin_can_access_and_update_general_settings(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.settings.index'));
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Umum Kafe');
        $response->assertSee('Nama Kafe Resmi');
        $response->assertSee('Pintasan Pengaturan Terpusat');

        $fakeLogo = UploadedFile::fake()->image('logo_cafe.png', 300, 100);
        $fakeFavicon = UploadedFile::fake()->image('favicon.png', 64, 64);

        $updateResp = $this->actingAs($admin)->post(route('admin.settings.update'), [
            'cafe_name' => 'Nucomu Roastery & Eatery',
            'cafe_tagline' => 'Sajian Kopi Terbaik di Tulungagung',
            'cafe_subtitle' => 'SLOW HOSPITALITY',
            'cafe_logo' => $fakeLogo,
            'cafe_favicon' => $fakeFavicon,
        ]);

        $updateResp->assertSessionHas('success');
        $this->assertEquals('Nucomu Roastery & Eatery', Setting::get('cafe_name'));
        $this->assertEquals('Sajian Kopi Terbaik di Tulungagung', Setting::get('cafe_tagline'));
        $this->assertNotNull(Setting::get('cafe_logo'));
        $this->assertNotNull(Setting::get('cafe_favicon'));
    }

    public function test_notification_polling_endpoint_returns_json_counts(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.notifications.poll'));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'unread_total',
            'unread_messages',
            'unread_system',
        ]);
    }

    public function test_admin_layout_renders_header_bell_and_does_not_render_floating_trigger(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);

        // Header Bell & Dropdown container must be present
        $response->assertSee('adminNotifDropdownContainer');
        $response->assertSee('adminNotifDropdownBtn');
        $response->assertSee('adminNotifDropdownMenu');
        $response->assertSee('tabBtnPesan');
        $response->assertSee('tabBtnNotif');
        $response->assertSee('Tandai Semua Dilihat');

        // Floating bottom-right button and its modal must be completely absent
        $response->assertDontSee('btnGlobalMessagePopup');
        $response->assertDontSee('adminMessagePopupDropdown');
        $response->assertDontSee('adminMessageBackdrop');
    }

    public function test_pesan_only_contains_reservations_and_notifikasi_only_contains_today_non_reservations(): void
    {
        $admin = $this->getAdminUser();

        // Today items
        Reservation::create([
            'name' => 'Rani Reservasi Hari Ini',
            'phone' => '081234567001',
            'date' => now()->toDateString(),
            'time' => '18:00',
            'guests' => 4,
            'status' => 'pending',
        ]);

        Order::create([
            'code' => 'NCM-TODAY-101',
            'customer_name' => 'Andi Hari Ini',
            'customer_phone' => '081234567002',
            'order_type' => 'dine_in',
            'subtotal' => 25000,
            'total' => 25000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'pending',
        ]);

        Testimonial::create([
            'name' => 'Sari Pengulas Hari Ini',
            'content' => 'Kopi susu enak banget.',
            'rating' => 5,
            'is_pinned' => false,
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Promo Hari Ini Berakhir',
            'subtitle' => 'Test',
            'media_type' => 'image',
            'media_path' => 'banner_today.jpg',
            'start_time' => now()->subHours(2),
            'end_time' => now()->subMinutes(5),
            'is_active' => false,
        ]);

        // Yesterday items (orders, reviews, expired banners MUST NOT appear in Notifikasi)
        $oldOrder = Order::create([
            'code' => 'NCM-OLD-999',
            'customer_name' => 'Pemesan Kemarin',
            'customer_phone' => '081234567003',
            'order_type' => 'dine_in',
            'subtotal' => 20000,
            'total' => 20000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'status' => 'pending',
        ]);
        $oldOrder->created_at = now()->subDay();
        $oldOrder->save();

        $oldReview = Testimonial::create([
            'name' => 'Pengulas Kemarin',
            'content' => 'Ulasan hari kemarin.',
            'rating' => 4,
            'is_pinned' => false,
            'is_active' => true,
        ]);
        $oldReview->created_at = now()->subDay();
        $oldReview->save();

        Banner::create([
            'title' => 'Promo Kemarin Expired',
            'subtitle' => 'Old',
            'media_type' => 'image',
            'media_path' => 'banner_old.jpg',
            'start_time' => now()->subDays(2),
            'end_time' => now()->subDay(),
            'is_active' => false,
        ]);

        // 1. Poll endpoint: 1 reservation in unread_messages ("Pesan"), 3 today items in unread_system ("Notifikasi")
        $poll = $this->actingAs($admin)->get(route('admin.notifications.poll'));
        $poll->assertOk();
        $poll->assertJson([
            'unread_messages' => 1,
            'unread_system' => 3,
            'unread_total' => 4,
        ]);

        // 2. Notification center only displays today's orders/reviews/banners and pending reservation
        $center = $this->actingAs($admin)->get(route('admin.notifications.index'));
        $center->assertOk();
        $center->assertSee('Rani Reservasi Hari Ini');
        $center->assertSee('NCM-TODAY-101');
        $center->assertSee('Sari Pengulas Hari Ini');
        $center->assertSee('Promo Hari Ini Berakhir');
        $center->assertDontSee('NCM-OLD-999');
        $center->assertDontSee('Pengulas Kemarin');
        $center->assertDontSee('Promo Kemarin Expired');

        // 3. Header popup panels: Pesan has only reservation; Notifikasi has order, review, and banner
        $dash = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dash->assertOk();
        $html = $dash->getContent();

        $pesanStart = strpos($html, 'id="panelNotifPesan"');
        $notifStart = strpos($html, 'id="panelNotifSistem"');
        $footerStart = strpos($html, 'Buka Pusat Notifikasi Lengkap');
        $this->assertNotFalse($pesanStart);
        $this->assertNotFalse($notifStart);
        $this->assertNotFalse($footerStart);

        $pesanHtml = substr($html, $pesanStart, $notifStart - $pesanStart);
        $notifHtml = substr($html, $notifStart, $footerStart - $notifStart);

        $this->assertStringContainsString('Rani Reservasi Hari Ini', $pesanHtml);
        $this->assertStringNotContainsString('NCM-TODAY-101', $pesanHtml);
        $this->assertStringNotContainsString('Sari Pengulas Hari Ini', $pesanHtml);
        $this->assertStringNotContainsString('Promo Hari Ini Berakhir', $pesanHtml);

        $this->assertStringContainsString('NCM-TODAY-101', $notifHtml);
        $this->assertStringContainsString('Sari Pengulas Hari Ini', $notifHtml);
        $this->assertStringContainsString('Promo Hari Ini Berakhir', $notifHtml);
        $this->assertStringNotContainsString('Rani Reservasi Hari Ini', $notifHtml);
        $this->assertStringNotContainsString('NCM-OLD-999', $notifHtml);
        $this->assertStringNotContainsString('Pengulas Kemarin', $notifHtml);
        $this->assertStringNotContainsString('Promo Kemarin Expired', $notifHtml);
    }
}
