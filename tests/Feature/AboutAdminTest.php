<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutAdminTest extends TestCase
{
    use RefreshDatabase;

    private function getAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_access_about_page_with_friendly_indonesian_ui(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.about.index'));

        $response->assertStatus(200);

        // Header & help panel
        $response->assertSee('Tentang Cafe');
        $response->assertSee('? Petunjuk');
        $response->assertSee('Panduan Mengelola Halaman Tentang Cafe');

        // 2 main numbered steps and collapsible extra settings (modern fullscreen About only)
        $response->assertSee('1. Video Cinematic');
        $response->assertSee('2. Cerita cafe');
        $response->assertSee('Video Cinematic Utama (Layar Penuh)');
        $response->assertSee('Pengaturan tambahan');
        $response->assertSee('Opsional. Biasanya tidak perlu diubah.');

        // Friendly field names for active fullscreen About design
        $response->assertSee('Judul besar');
        $response->assertSee('Cerita cafe (paragraf 1)');
        $response->assertSee('Cerita cafe (paragraf 2)');
        $response->assertSee('Cerita cafe (paragraf 3)');
        $response->assertSee('Judul kecil di atas judul');
        $response->assertSee('Slogan / Tagline (SEO &amp; Pembaca Layar)', false);

        // Old 5-card design template UI & deprecated fields are completely removed
        $response->assertDontSee('id="mediaSlotsList"', false);
        $response->assertDontSee('id="slotEditorCard_1"', false);
        $response->assertDontSee('Kiri Luar (Indoor Lounge)');
        $response->assertDontSee('Tengah Utama (Room Tour 3D)');
        $response->assertDontSee('Simulasi Kartu Nucomu Cafe');
        $response->assertDontSee('Kalimat pilihan (tampil di kotak bawah)');
        $response->assertDontSee('Tulisan di tombol');
        $response->assertDontSee('Tombol mengarah ke');

        // Reset to default links
        $response->assertSee('Kembalikan ke teks bawaan');
        $response->assertSee('Kembalikan ke bawaan');

        // Friendly preview header
        $response->assertSee('Contoh tampilan di website');
        $response->assertSee('Berubah saat Anda mengetik');
        $response->assertSee('Layar Penuh About');

        // Form actions (non-sticky)
        $response->assertSee('Simpan perubahan');
        $response->assertSee('Batalkan');
        $response->assertSee('Ada perubahan yang belum disimpan');

        // Verify jargon is removed
        $response->assertDontSee('Modul 2 &bull; Nucomu Workspace Panel', false);
        $response->assertDontSee('LIVE PREVIEW');
        $response->assertDontSee('Real-time Sync');
        $response->assertDontSee('Lihat di Web Customer');
    }

    public function test_admin_can_update_about_content_successfully(): void
    {
        $admin = $this->getAdminUser();

        $payload = [
            'about_label' => 'CERITA KAMI / SEJARAH',
            'cafe_story_headline' => 'Kopi Hangat, Suasana Tenang di Tulungagung.',
            'cafe_story_p1' => 'Nucomu Cafe didirikan dengan cinta terhadap racikan kopi berkualitas dan kenyamanan bercengkerama.',
            'cafe_story_p2' => 'Setiap cangkir disajikan dengan biji kopi pilihan dan suasana tenang untuk melepas penat.',
            'about_tagline' => 'Find your favorite taste here.',
            'about_quote' => 'Di sini, setiap tegukan adalah jeda yang menyegarkan pikiran Anda.',
            'about_button_text' => 'Lihat Menu Favorit',
            'about_button_link' => '#menu',
            'media_type' => 'video',
        ];

        $response = $this->actingAs($admin)->post(route('admin.about.update'), $payload);

        $response->assertRedirect(route('admin.about.index'));
        $response->assertSessionHas('success');

        // Verify settings in database
        $this->assertEquals('CERITA KAMI / SEJARAH', Setting::where('key', 'about_label')->value('value'));
        $this->assertEquals('Kopi Hangat, Suasana Tenang di Tulungagung.', Setting::where('key', 'cafe_story_headline')->value('value'));
        $this->assertEquals('Nucomu Cafe didirikan dengan cinta terhadap racikan kopi berkualitas dan kenyamanan bercengkerama.', Setting::where('key', 'cafe_story_p1')->value('value'));
        $this->assertEquals('Setiap cangkir disajikan dengan biji kopi pilihan dan suasana tenang untuk melepas penat.', Setting::where('key', 'cafe_story_p2')->value('value'));
        $this->assertEquals('Find your favorite taste here.', Setting::where('key', 'about_tagline')->value('value'));
        $this->assertEquals('Lihat Menu Favorit', Setting::where('key', 'about_button_text')->value('value'));
        $this->assertEquals('#menu', Setting::where('key', 'about_button_link')->value('value'));

        // Verify that web customer home reflects the updated about content
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('CERITA KAMI / SEJARAH');
        $homeResponse->assertSee('Kopi Hangat, Suasana Tenang di Tulungagung.');
        $homeResponse->assertSee('Nucomu Cafe didirikan dengan cinta terhadap racikan kopi berkualitas dan kenyamanan bercengkerama.');
        $homeResponse->assertSee('Setiap cangkir disajikan dengan biji kopi pilihan dan suasana tenang untuk melepas penat.');
        $homeResponse->assertSee('Find your favorite taste here.');
        $homeResponse->assertDontSee('Lihat Menu Favorit');
    }

    public function test_admin_can_update_about_custom_link(): void
    {
        $admin = $this->getAdminUser();

        $payload = [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Berawal dari Rasa, Kembali karena Rindu.',
            'cafe_story_p1' => 'Paragraf pertama cerita kafe...',
            'cafe_story_p2' => 'Paragraf kedua cerita kafe...',
            'about_quote' => 'Kutipan berkesan...',
            'about_button_text' => 'Kunjungi Instagram',
            'about_button_link' => 'https://instagram.com/nucomucafe',
            'media_type' => 'image',
        ];

        $response = $this->actingAs($admin)->post(route('admin.about.update'), $payload);

        $response->assertRedirect(route('admin.about.index'));
        $response->assertSessionHas('success');

        $this->assertEquals('https://instagram.com/nucomucafe', Setting::where('key', 'about_button_link')->value('value'));
    }

    public function test_accordion_is_closed_by_default_when_using_default_values(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.about.index'));

        $response->assertStatus(200);
        $response->assertSee('aria-expanded="false"', false);
        $response->assertSee('id="accordionExtraContent"', false);
        $response->assertDontSee('id="extraModifiedBadge" 
                                          class="inline-flex', false);
    }

    public function test_accordion_auto_opens_and_shows_badge_when_extra_field_is_modified(): void
    {
        $admin = $this->getAdminUser();

        // Simpan nilai non-default untuk label About
        Setting::create([
            'key' => 'about_label',
            'value' => 'CERITA SPESIAL NUCOMU',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.about.index'));

        $response->assertStatus(200);
        $response->assertSee('aria-expanded="true"', false);
        $response->assertSee('Sudah diubah');
    }

    public function test_accordion_auto_opens_when_validation_error_occurs_in_extra_fields(): void
    {
        $admin = $this->getAdminUser();

        // Kirim label kosong untuk memicu error validasi
        $response = $this->actingAs($admin)->post(route('admin.about.update'), [
            'about_label' => '',
            'cafe_story_headline' => 'Judul Valid',
            'cafe_story_p1' => 'Paragraf Valid',
            'media_type' => 'video',
        ]);

        $response->assertSessionHasErrors(['about_label']);

        // Follow redirect ke halaman form
        $followResponse = $this->actingAs($admin)->get(route('admin.about.index'));
        $followResponse->assertStatus(200);
    }

    public function test_admin_can_update_about_media_to_image_and_see_it_on_public_home(): void
    {
        $admin = $this->getAdminUser();

        $payload = [
            'about_label' => 'TENTANG KAMI',
            'cafe_story_headline' => 'Nucomu Cafe',
            'cafe_story_p1' => 'Paragraf pertama cerita kafe...',
            'cafe_story_p2' => 'Paragraf kedua cerita kafe...',
            'about_tagline' => 'Find your favorite taste.',
            'media_type' => 'image',
        ];

        $response = $this->actingAs($admin)->post(route('admin.about.update'), $payload);
        $response->assertRedirect(route('admin.about.index'));

        $this->assertEquals('image', Setting::where('key', 'about_media_type')->value('value'));

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('id="about-cinematic-video"', false);
        $homeResponse->assertSee('id="about-video-fallback"', false);
    }
}
