<?php

namespace Tests\Feature;

use App\Models\AboutMedia;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AboutMediaSyncTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Snapshot of pre-existing real user upload files in public/uploads/about/
     * so PHPUnit never deletes real custom videos/posters uploaded by admin.
     *
     * @var array<string, bool>
     */
    private array $preExistingAboutUploads = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->preExistingAboutUploads = [];
        $existingFiles = File::glob(public_path('uploads/about/*')) ?: [];
        foreach ($existingFiles as $file) {
            $real = realpath($file);
            if ($real !== false) {
                $this->preExistingAboutUploads[$real] = true;
            }
        }
    }

    protected function tearDown(): void
    {
        // Only remove temporary upload files created during this test run; preserve real admin uploads.
        $currentFiles = File::glob(public_path('uploads/about/*')) ?: [];
        foreach ($currentFiles as $file) {
            $real = realpath($file);
            if ($real !== false && ! isset($this->preExistingAboutUploads[$real]) && is_file($real)) {
                @unlink($real);
            }
        }

        AboutMedia::clearCache();

        parent::tearDown();
    }

    private function getAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_sees_only_fullscreen_cinematic_editor_without_legacy_5_card_template(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.about.index'));
        $response->assertStatus(200);

        // New fullscreen cinematic editor UI is active
        $response->assertSee('Video Cinematic Utama (Layar Penuh)');
        $response->assertSee('Pilih Video Baru (MP4 / WebM / MOV)');
        $response->assertSee('Poster Cadangan (Opsional)');
        $response->assertSee('Maks 200 MB');
        $response->assertSee('Maksimal <strong>200 MB</strong>', false);
        $response->assertSee('data-cinematic-poster-max-label="200 MB"', false);
        $response->assertSee('Kembalikan ke bawaan');
        $response->assertSee('id="simCinematicVideo"', false);

        // Old 5-card fan template editor & preview are removed
        $response->assertDontSee('id="mediaSlotsList"', false);
        $response->assertDontSee('Kiri Luar (Indoor Lounge)');
        $response->assertDontSee('Tengah Utama (Room Tour 3D)');
        $response->assertDontSee('Jenis Media Slot 1');
        $response->assertDontSee('Jenis Media Slot 3 (Tengah)');
        $response->assertDontSee('id="simVideo1"', false);
        $response->assertDontSee('Tampilan di atas mensimulasikan tata letak 5 kartu media');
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

        $response->assertSee('id="about-cinematic-video"', false);
        $response->assertSee('videos/nucomu_cafe_about_bg.mp4', false);
        $response->assertSee('id="about-video-fallback"', false);
        $response->assertSee('images/nucomu/nucomu_about_poster.jpg', false);

        $apiResponse = $this->get(route('api.about-media'));
        $apiResponse->assertStatus(200);
        $apiResponse->assertSee('nucomu_story_2.png');
        $apiResponse->assertSee('latte_grabfood.jpg');
        $apiResponse->assertSee('nucomu_story_1.png');
        $apiResponse->assertSee('febry-1.jpg');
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

        $apiResponse = $this->get(route('api.about-media'));
        $apiResponse->assertStatus(200);
        $apiResponse->assertSee('Ruang Santai Nucomu Terfavorit');
        $apiResponse->assertSee('TUR 3D ESTETIK');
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

        $apiResponse = $this->get(route('api.about-media'));
        $apiResponse->assertStatus(200);
        $apiResponse->assertSee('KLIP LOUNGE');
        $apiResponse->assertSee('Video Suasana Lounge Nucomu');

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

        $apiResponse = $this->get(route('api.about-media'));
        $apiResponse->assertStatus(200);
        $apiResponse->assertSee('ESPRESSO BAR');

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

    public function test_admin_can_upload_sync_and_reset_about_cinematic_video(): void
    {
        $admin = $this->getAdminUser();

        $adminPage = $this->actingAs($admin)->get(route('admin.about.index'));
        $adminPage->assertStatus(200);
        $adminPage->assertSee('Video Cinematic Utama (Layar Penuh)');
        $adminPage->assertSee('cinematic_video_file', false);
        $adminPage->assertSee('cinematic_poster_file', false);
        $adminPage->assertSee('nucomu_cafe_about_bg.mp4');

        $videoFile = UploadedFile::fake()->create('nucomu_new_cinema.mp4', 2048, 'video/mp4');
        $posterFile = UploadedFile::fake()->image('nucomu_new_poster.jpg', 1280, 720);

        $uploadRes = $this->actingAs($admin)->post(route('admin.about.update'), [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Berawal dari Rasa, Kembali karena Rindu.',
            'cafe_story_p1' => 'Nucomu Cafe menghadirkan ruang yang tenang dan nyaman di Tulungagung.',
            'cinematic_video_file' => $videoFile,
            'cinematic_poster_file' => $posterFile,
        ]);

        $uploadRes->assertRedirect(route('admin.about.index'));
        $uploadRes->assertSessionHas('success');

        $savedVideo = Setting::where('key', 'about_cinematic_video_path')->value('value');
        $savedPoster = Setting::where('key', 'about_cinematic_poster_path')->value('value');

        $this->assertNotEmpty($savedVideo);
        $this->assertNotEmpty($savedPoster);
        $this->assertFileExists(public_path('uploads/about/'.$savedVideo));
        $this->assertFileExists(public_path('uploads/about/'.$savedPoster));

        $publicRes = $this->get(route('about'));
        $publicRes->assertStatus(200);
        $publicRes->assertSee('uploads/about/'.$savedVideo, false);
        $publicRes->assertSee('uploads/about/'.$savedPoster, false);

        $resetRes = $this->actingAs($admin)->postJson(route('admin.about.cinematic.reset'));
        $resetRes->assertStatus(200)->assertJson(['success' => true]);

        $this->assertNull(Setting::where('key', 'about_cinematic_video_path')->value('value'));
        $this->assertNull(Setting::where('key', 'about_cinematic_poster_path')->value('value'));
        $this->assertFileDoesNotExist(public_path('uploads/about/'.$savedVideo));
        $this->assertFileDoesNotExist(public_path('uploads/about/'.$savedPoster));

        $afterResetRes = $this->get(route('about'));
        $afterResetRes->assertStatus(200);
        $afterResetRes->assertSee('videos/nucomu_cafe_about_bg.mp4', false);
        $afterResetRes->assertSee('images/nucomu/nucomu_about_poster.jpg', false);
    }

    public function test_invalid_cinematic_video_extension_fails_validation(): void
    {
        $admin = $this->getAdminUser();

        $badFile = UploadedFile::fake()->create('script.txt', 100, 'text/plain');

        $response = $this->actingAs($admin)->post(route('admin.about.update'), [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Berawal dari Rasa, Kembali karena Rindu.',
            'cafe_story_p1' => 'Paragraf satu cerita.',
            'cinematic_video_file' => $badFile,
        ]);

        $response->assertSessionHasErrors(['cinematic_video_file']);
    }

    public function test_slot_video_and_cinematic_media_accept_up_to_200mb_and_reject_larger(): void
    {
        $admin = $this->getAdminUser();

        $validVideo = UploadedFile::fake()->create('clip_50mb.mp4', 51200, 'video/mp4');
        $okResponse = $this->actingAs($admin)->post(route('admin.about.media.update', ['slot' => 3]), [
            'type' => 'video',
            'media_file' => $validVideo,
        ]);
        $okResponse->assertRedirect();
        $okResponse->assertSessionHasNoErrors();

        $slot3 = AboutMedia::where('slot', 3)->first();
        $this->assertNotNull($slot3);
        $slot3->deleteUploadedFile();

        $validCinematic150mb = UploadedFile::fake()->create('cinema_150mb.mp4', 153600, 'video/mp4');
        $validPoster50mb = UploadedFile::fake()->create('poster_50mb.jpg', 51200, 'image/jpeg');
        $okCinematicRes = $this->actingAs($admin)->post(route('admin.about.update'), [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Berawal dari Rasa, Kembali karena Rindu.',
            'cafe_story_p1' => 'Paragraf satu cerita.',
            'cinematic_video_file' => $validCinematic150mb,
            'cinematic_poster_file' => $validPoster50mb,
        ]);
        $okCinematicRes->assertRedirect(route('admin.about.index'));
        $okCinematicRes->assertSessionHasNoErrors();

        $tooBigVideo = UploadedFile::fake()->create('clip_201mb.mp4', 205824, 'video/mp4');
        $failResponse = $this->actingAs($admin)->post(route('admin.about.media.update', ['slot' => 3]), [
            'type' => 'video',
            'media_file' => $tooBigVideo,
        ]);
        $failResponse->assertSessionHasErrors(['media_file']);

        $tooBigCinematic = UploadedFile::fake()->create('cinema_201mb.mp4', 205824, 'video/mp4');
        $cinematicFail = $this->actingAs($admin)->post(route('admin.about.update'), [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Berawal dari Rasa, Kembali karena Rindu.',
            'cafe_story_p1' => 'Paragraf satu cerita.',
            'cinematic_video_file' => $tooBigCinematic,
        ]);
        $cinematicFail->assertSessionHasErrors(['cinematic_video_file']);

        $tooBigPoster = UploadedFile::fake()->create('poster_201mb.jpg', 205824, 'image/jpeg');
        $posterFail = $this->actingAs($admin)->post(route('admin.about.update'), [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Berawal dari Rasa, Kembali karena Rindu.',
            'cafe_story_p1' => 'Paragraf satu cerita.',
            'cinematic_poster_file' => $tooBigPoster,
        ]);
        $posterFail->assertSessionHasErrors(['cinematic_poster_file']);
    }

    public function test_custom_cinematic_video_without_poster_does_not_leak_initial_video_poster_and_sends_no_store(): void
    {
        $admin = $this->getAdminUser();

        $videoFile = UploadedFile::fake()->create('custom_cafe_film.mp4', 1024, 'video/mp4');
        $uploadRes = $this->actingAs($admin)->post(route('admin.about.update'), [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Berawal dari Rasa, Kembali karena Rindu.',
            'cafe_story_p1' => 'Paragraf satu cerita.',
            'cinematic_video_file' => $videoFile,
        ]);
        $uploadRes->assertRedirect(route('admin.about.index'));

        $savedVideo = Setting::where('key', 'about_cinematic_video_path')->value('value');
        $this->assertNotEmpty($savedVideo);
        $this->assertFileExists(public_path('uploads/about/'.$savedVideo));

        $publicRes = $this->get(route('about'));
        $publicRes->assertStatus(200);
        $publicRes->assertSee('uploads/about/'.$savedVideo, false);
        $publicRes->assertDontSee('images/nucomu/nucomu_about_poster.jpg', false);
        $publicRes->assertDontSee('videos/nucomu_cafe_about_bg.mp4', false);
        $this->assertStringContainsString('no-store', (string) $publicRes->headers->get('Cache-Control'));

        // Updating text or re-saving without a new video must keep the custom video intact
        $textUpdateRes = $this->actingAs($admin)->post(route('admin.about.update'), [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Judul Diperbarui.',
            'cafe_story_p1' => 'Paragraf satu cerita diperbarui.',
        ]);
        $textUpdateRes->assertRedirect(route('admin.about.index'));
        $this->assertSame($savedVideo, Setting::where('key', 'about_cinematic_video_path')->value('value'));
        $this->assertFileExists(public_path('uploads/about/'.$savedVideo));

        $afterTextRes = $this->get(route('about'));
        $afterTextRes->assertStatus(200);
        $afterTextRes->assertSee('uploads/about/'.$savedVideo, false);
    }

    public function test_chunked_cinematic_video_upload_assembles_mp4_and_syncs_via_about_update(): void
    {
        $admin = $this->getAdminUser();

        $mp4Header = "\x00\x00\x00\x18ftypmp42\x00\x00\x00\x00mp42isom";
        $mp4Payload = $mp4Header.str_repeat("\x00\x00\x00\x10mdatABOUTTEST", 128);
        $tmp = tempnam(sys_get_temp_dir(), 'abchk');
        file_put_contents($tmp, $mp4Payload);
        $uploadId = 'aboutchk_'.bin2hex(random_bytes(4));

        try {
            $chunkRes = $this->actingAs($admin)->postJson(route('admin.about.media.chunk'), [
                'upload_id' => $uploadId,
                'field' => 'cinematic_video_file',
                'chunk_index' => 0,
                'total_chunks' => 1,
                'total_size' => strlen($mp4Payload),
                'original_name' => 'about_cinema.mp4',
                'chunk' => new UploadedFile($tmp, 'about_cinema.mp4', 'video/mp4', null, true),
            ]);
            $chunkRes->assertStatus(200)->assertJson([
                'success' => true,
                'completed' => true,
                'upload_id' => $uploadId,
                'field' => 'cinematic_video_file',
            ]);
        } finally {
            @unlink($tmp);
        }

        $saveRes = $this->actingAs($admin)->postJson(route('admin.about.update'), [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Berawal dari Rasa, Kembali karena Rindu.',
            'cafe_story_p1' => 'Nucomu Cafe menghadirkan ruang yang tenang dan nyaman di Tulungagung.',
            'cinematic_video_upload_id' => $uploadId,
        ]);

        $saveRes->assertStatus(200)->assertJson([
            'success' => true,
            'is_custom' => true,
            'cinematic_is_custom' => true,
        ]);

        $savedFile = Setting::where('key', 'about_cinematic_video_path')->value('value');
        $this->assertNotEmpty($savedFile);
        $this->assertStringStartsWith('about_cinematic_', $savedFile);
        $this->assertFileExists(public_path('uploads/about/'.$savedFile));
        $this->assertFileDoesNotExist(storage_path('app/chunks/about/'.$uploadId.'.mp4'));

        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('uploads/about/'.$savedFile, false);
    }
}
