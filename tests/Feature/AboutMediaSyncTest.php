<?php

namespace Tests\Feature;

use App\Models\AboutMedia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AboutMediaSyncTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // Clean up test uploaded files if any
        $files = File::glob(public_path('uploads/about/about_slot*_test_*'));
        foreach ($files as $file) {
            @unlink($file);
        }

        parent::tearDown();
    }

    private function getAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_sees_all_5_slots_with_indonesian_ui(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.about.index'));
        $response->assertStatus(200);

        // All 5 slots are shown in the editor
        $response->assertSee('Slot 1');
        $response->assertSee('Slot 2');
        $response->assertSee('Slot 3');
        $response->assertSee('Slot 4');
        $response->assertSee('Slot 5');

        // Slot labels & badges (all 5 slots support photo or video)
        $response->assertSee('Kiri Luar (Indoor Lounge)');
        $response->assertSee('Tengah Utama (Room Tour 3D)');
        $response->assertSee('Jenis Media Slot 1');
        $response->assertSee('Jenis Media Slot 2');
        $response->assertSee('Jenis Media Slot 3 (Tengah)');
        $response->assertSee('Jenis Media Slot 4');
        $response->assertSee('Jenis Media Slot 5');
        $response->assertSee('Video Pendek');
        $response->assertSee('Foto / Gambar');
        $response->assertSee('Sedang dipakai');
        $response->assertSee('Ganti File');
        $response->assertSee('Kembalikan ke bawaan');
        $response->assertSee('Batas Server: 2 MB');
    }

    public function test_public_api_endpoint_returns_5_slots(): void
    {
        $response = $this->get(route('api.about-media'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'slots' => [
                '*' => [
                    'id',
                    'slot',
                    'type',
                    'media_url',
                    'poster_url',
                    'file_path',
                    'alt_text',
                    'label',
                    'is_custom',
                    'is_video',
                ],
            ],
        ]);

        $json = $response->json();
        $this->assertCount(5, $json['slots']);
        $this->assertEquals(1, $json['slots'][0]['slot']);
        $this->assertEquals(3, $json['slots'][2]['slot']);
        $this->assertEquals('video', $json['slots'][2]['type']);
    }

    public function test_public_home_renders_all_5_slots_dynamically(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Slot 1
        $response->assertSee('images/nucomu/nucomu_story_2.png');
        // Slot 2
        $response->assertSee('images/nucomu/latte_grabfood.jpg');
        // Slot 3 (Video)
        $response->assertSee('about-room-tour-video');
        $response->assertSee('ROOM TOUR 3D');
        $response->assertSee('about-video-play-btn');
        // Slot 4
        $response->assertSee('images/nucomu/nucomu_story_1.png');
        // Slot 5
        $response->assertSee('images/reviews/febry-1.jpg');
    }

    public function test_admin_can_update_slot_alt_and_badge(): void
    {
        $admin = $this->getAdminUser();

        // Update slot 1 alt and slot 3 badge via slot endpoint
        $response1 = $this->actingAs($admin)->post(route('admin.about.media.update', ['slot' => 1]), [
            'alt_text' => 'Ruang Santai Nucomu Terfavorit',
        ]);
        $response1->assertRedirect();

        $response3 = $this->actingAs($admin)->post(route('admin.about.media.update', ['slot' => 3]), [
            'label' => 'TUR 3D ESTETIK',
            'alt_text' => 'Video Tur Nucomu Lengkap',
        ]);
        $response3->assertRedirect();

        $this->assertEquals('Ruang Santai Nucomu Terfavorit', AboutMedia::where('slot', 1)->value('alt_text'));
        $this->assertEquals('TUR 3D ESTETIK', AboutMedia::where('slot', 3)->value('label'));

        // Check public home reflects changes
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Ruang Santai Nucomu Terfavorit');
        $homeResponse->assertSee('TUR 3D ESTETIK');
    }

    public function test_admin_can_upload_photo_to_slot_1(): void
    {
        $admin = $this->getAdminUser();

        $file = UploadedFile::fake()->image('test_lounge.jpg', 600, 600);

        $response = $this->actingAs($admin)->post(route('admin.about.media.update', ['slot' => 1]), [
            'media_file' => $file,
            'alt_text' => 'Foto Baru Slot 1',
        ]);

        $response->assertRedirect();

        $slot1 = AboutMedia::where('slot', 1)->first();
        $this->assertTrue($slot1->is_custom);
        $this->assertStringStartsWith('about_slot1_', $slot1->file_path);
        $this->assertFileExists(public_path('uploads/about/'.$slot1->file_path));

        // Clean up
        $slot1->deleteUploadedFile();
    }

    public function test_admin_can_upload_video_to_slot_3(): void
    {
        $admin = $this->getAdminUser();

        $file = UploadedFile::fake()->create('tour.mp4', 1024, 'video/mp4');

        $response = $this->actingAs($admin)->post(route('admin.about.media.update', ['slot' => 3]), [
            'type' => 'video',
            'media_file' => $file,
            'label' => 'ROOM TOUR BARU',
        ]);

        $response->assertRedirect();

        $slot3 = AboutMedia::where('slot', 3)->first();
        $this->assertTrue($slot3->is_custom);
        $this->assertEquals('video', $slot3->type);
        $this->assertEquals('ROOM TOUR BARU', $slot3->label);
        $this->assertStringStartsWith('about_slot3_', $slot3->file_path);
        $this->assertFileExists(public_path('uploads/about/'.$slot3->file_path));

        // Clean up
        $slot3->deleteUploadedFile();
    }

    public function test_file_exceeding_2mb_fails_validation(): void
    {
        $admin = $this->getAdminUser();

        // 3 MB file exceeds 2 MB (2048 KB) limit
        $file = UploadedFile::fake()->image('huge.jpg')->size(3000);

        $response = $this->actingAs($admin)->post(route('admin.about.media.update', ['slot' => 1]), [
            'media_file' => $file,
        ]);

        $response->assertSessionHasErrors(['media_file']);
    }

    public function test_admin_can_reset_slot_to_default(): void
    {
        $admin = $this->getAdminUser();

        // Upload custom file to slot 1
        $file = UploadedFile::fake()->image('custom.jpg');
        $this->actingAs($admin)->post(route('admin.about.media.update', ['slot' => 1]), [
            'media_file' => $file,
            'alt_text' => 'Custom Alt',
        ]);

        $slot1 = AboutMedia::where('slot', 1)->first();
        $this->assertTrue($slot1->is_custom);
        $uploadedPath = public_path('uploads/about/'.$slot1->file_path);
        $this->assertFileExists($uploadedPath);

        // Reset slot 1
        $resetResponse = $this->actingAs($admin)->post(route('admin.about.media.reset', ['slot' => 1]));
        $resetResponse->assertRedirect();

        $slot1Fresh = AboutMedia::where('slot', 1)->first();
        $this->assertFalse($slot1Fresh->is_custom);
        $this->assertEquals('images/nucomu/nucomu_story_2.png', $slot1Fresh->file_path);
        $this->assertFileDoesNotExist($uploadedPath);
    }

    public function test_admin_can_upload_video_to_non_center_slot_and_see_on_public_home(): void
    {
        $admin = $this->getAdminUser();

        $file = UploadedFile::fake()->create('lounge_clip.mp4', 512, 'video/mp4');

        $response = $this->actingAs($admin)->post(route('admin.about.media.update', ['slot' => 1]), [
            'type' => 'video',
            'media_file' => $file,
            'label' => 'KLIP LOUNGE',
            'alt_text' => 'Video Suasana Lounge Nucomu',
        ]);

        $response->assertRedirect();

        $slot1 = AboutMedia::where('slot', 1)->first();
        $this->assertTrue($slot1->is_custom);
        $this->assertEquals('video', $slot1->type);
        $this->assertEquals('KLIP LOUNGE', $slot1->label);
        $this->assertStringStartsWith('about_slot1_', $slot1->file_path);
        $this->assertFileExists(public_path('uploads/about/'.$slot1->file_path));

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('id="about-slot-1-video"', false);
        $homeResponse->assertSee('id="about-slot-1-play-btn"', false);
        $homeResponse->assertSee('KLIP LOUNGE');

        // Clean up
        $slot1->deleteUploadedFile();
    }

    public function test_admin_can_switch_slot_type_via_full_update_form(): void
    {
        $admin = $this->getAdminUser();

        $videoFile = UploadedFile::fake()->create('espresso.webm', 512, 'video/webm');
        $imageFile = UploadedFile::fake()->image('center_photo.jpg', 800, 800);

        $response = $this->actingAs($admin)->post(route('admin.about.update'), [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Judul Cerita',
            'cafe_story_p1' => 'Paragraf satu cerita.',
            'slot_4_type' => 'video',
            'slot_4_label' => 'ESPRESSO BAR',
            'slot_4_file' => $videoFile,
            'slot_3_type' => 'image',
            'slot_3_file' => $imageFile,
            'media_type' => 'image',
        ]);

        $response->assertRedirect(route('admin.about.index'));

        $slot4 = AboutMedia::where('slot', 4)->first();
        $slot3 = AboutMedia::where('slot', 3)->first();

        $this->assertEquals('video', $slot4->type);
        $this->assertEquals('ESPRESSO BAR', $slot4->label);
        $this->assertEquals('image', $slot3->type);

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('id="about-slot-4-video"', false);
        $homeResponse->assertSee('id="about-room-tour-image"', false);
        $homeResponse->assertDontSee('id="about-room-tour-video"', false);

        // Clean up
        $slot4->deleteUploadedFile();
        $slot3->deleteUploadedFile();
    }

    public function test_ordered_slots_works_with_database_cache_when_serializable_classes_is_disabled(): void
    {
        config([
            'cache.default' => 'database',
            'cache.serializable_classes' => false,
        ]);
        Cache::setDefaultDriver('database');
        Cache::purge('database');
        AboutMedia::clearCache();

        // First call populates database cache
        $firstCall = AboutMedia::orderedSlots(true);
        $this->assertCount(5, $firstCall);
        $this->assertInstanceOf(AboutMedia::class, $firstCall->first());

        // Second call reads back from serialized database cache without __PHP_Incomplete_Class
        $secondCall = AboutMedia::orderedSlots(true);
        $this->assertCount(5, $secondCall);
        $this->assertInstanceOf(AboutMedia::class, $secondCall->first());
        $this->assertEquals(3, $secondCall->firstWhere('slot', 3)->slot);
        $this->assertNotNull($secondCall->firstWhere('slot', 3)->media_url);

        AboutMedia::clearCache();
    }
}
