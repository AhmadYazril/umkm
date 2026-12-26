<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class OpeningAnimationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Snapshot of pre-existing real upload files in public/uploads/about/
     * so tests clean up only temporary files created during test runs.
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
        $currentFiles = File::glob(public_path('uploads/about/*')) ?: [];
        foreach ($currentFiles as $file) {
            $real = realpath($file);
            if ($real !== false && ! isset($this->preExistingAboutUploads[$real]) && is_file($real)) {
                @unlink($real);
            }
        }

        parent::tearDown();
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_opening_animation_renders_noc_inspired_liquid_portal_and_moving_imagery_on_entry(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);

        // Opening overlay, fullscreen portal, preserved Nucomu SVG logo, hairline cue & Opening video
        $response->assertSee('id="nucomu-intro-overlay"', false);
        $response->assertDontSee('id="nucomu-opening-liquid-clip"', false);
        $response->assertDontSee('nucomu-intro-liquid-stage', false);
        $response->assertSee('id="nucomu-intro-portal"', false);
        $response->assertSee('id="nucomu-intro-curtain"', false);
        $response->assertSee('nucomu-intro-mist', false);
        $response->assertDontSee('nucomu-intro-liquid-drop', false);
        $response->assertDontSee('nucomu-intro-ambient', false);
        $response->assertDontSee('nucomu-intro-stage-frame', false);
        $response->assertSee('id="nucomu-intro-video"', false);
        $response->assertSee('id="nucomu-intro-poster"', false);
        $response->assertSee('videos/nucomu_opening_motion.mp4', false);
        $response->assertSee('images/nucomu/nucomu_opening_poster.jpg', false);
        $response->assertSee('id="nucomu-intro-svg"', false);
        $response->assertSee('class="intro-ring"', false);
        $response->assertSee('class="intro-mark"', false);
        $response->assertSee('data-part="n"', false);
        $response->assertSee('data-part="u"', false);
        $response->assertSee('class="intro-dot"', false);
        $response->assertSee('cx="130" cy="110.5" r="5.5"', false);
        $response->assertSee('id="nucomu-intro-cue-btn"', false);
        $response->assertSee('nucomu-intro-cue-track', false);
        $response->assertDontSee('id="nucomu-intro-skip-btn"', false);

        // Flows into distinct About section with its own cinematic video
        $response->assertSee('id="about"', false);
        $response->assertSee('about-cinema-frame', false);
        $response->assertSee('about-mobile-scrim', false);
        $response->assertDontSee('about-cinematic-ambient', false);
        $response->assertDontSee('about-cinema-stage-frame', false);
        $response->assertSee('id="about-cinematic-video"', false);
        $response->assertSee('videos/nucomu_cafe_about_bg.mp4', false);

        // Video attributes must enforce muted, autoplay, loop, playsinline without native controls
        $content = $response->getContent();
        $this->assertMatchesRegularExpression('/<video[^>]*id="nucomu-intro-video"[^>]*autoplay/s', $content);
        $this->assertMatchesRegularExpression('/<video[^>]*id="nucomu-intro-video"[^>]*muted/s', $content);
        $this->assertMatchesRegularExpression('/<video[^>]*id="nucomu-intro-video"[^>]*loop/s', $content);
        $this->assertMatchesRegularExpression('/<video[^>]*id="nucomu-intro-video"[^>]*playsinline/s', $content);
        $this->assertMatchesRegularExpression('/<video[^>]*id="nucomu-intro-video"[^>]*webkit-playsinline="true"/s', $content);
        $this->assertMatchesRegularExpression('/<video[^>]*id="about-cinematic-video"[^>]*webkit-playsinline="true"/s', $content);
        $this->assertDoesNotMatchRegularExpression('/<video[^>]*id="nucomu-intro-video"[^>]*controls/s', $content);

        // Required compiled assets exist on disk
        $this->assertFileExists(public_path('videos/nucomu_opening_motion.mp4'));
        $this->assertFileExists(public_path('images/nucomu/nucomu_opening_poster.jpg'));
    }

    public function test_opening_does_not_appear_on_main_landing_home_route(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertDontSee('id="nucomu-intro-overlay"', false);
        $response->assertDontSee('id="nucomu-intro-portal"', false);
        $response->assertSee('id="home"', false);
        $response->assertSee('id="facilities"', false);
    }

    public function test_admin_can_upload_sync_and_reset_opening_video_independently_from_about_video(): void
    {
        $admin = $this->createAdmin();

        $openingPage = $this->actingAs($admin)->get(route('admin.opening.index'));
        $openingPage->assertStatus(200);
        $openingPage->assertSee('Animasi Pembukaan');
        $openingPage->assertSee('Pembukaan');
        $openingPage->assertSee('Video Pembukaan (Layar Penuh)');
        $openingPage->assertSee('opening_video_file', false);
        $openingPage->assertSee('opening_poster_file', false);
        $openingPage->assertSee('id="openingVideoPreview"', false);
        $openingPage->assertSee('id="simOpeningVideo"', false);
        $openingPage->assertDontSee('name="cafe_story_headline"', false);
        $openingPage->assertDontSee('id="simCinematicVideo"', false);

        // About template is separated and no longer renders Opening editor controls
        $aboutPage = $this->actingAs($admin)->get(route('admin.about.index'));
        $aboutPage->assertStatus(200);
        $aboutPage->assertSee('Tentang Cafe');
        $aboutPage->assertSee('Pembukaan');
        $aboutPage->assertSee('Video Cinematic Utama (Layar Penuh)');
        $aboutPage->assertSee('id="simCinematicVideo"', false);
        $aboutPage->assertDontSee('id="openingVideoEditorCard"', false);
        $aboutPage->assertDontSee('id="simOpeningVideo"', false);
        $aboutPage->assertDontSee('name="opening_video_file"', false);

        // Upload custom About video first via About template
        $aboutVideo = UploadedFile::fake()->create('custom_about_story.mp4', 1024, 'video/mp4');
        $this->actingAs($admin)->post(route('admin.about.update'), [
            'about_label' => 'OUR STORY / TENTANG KAMI',
            'cafe_story_headline' => 'Berawal dari Rasa, Kembali karena Rindu.',
            'cafe_story_p1' => 'Nucomu Cafe menghadirkan ruang yang tenang dan nyaman di Tulungagung.',
            'cinematic_video_file' => $aboutVideo,
        ])->assertRedirect(route('admin.about.index'));

        $savedAboutVideo = Setting::where('key', 'about_cinematic_video_path')->value('value');
        $this->assertNotEmpty($savedAboutVideo);

        // Now upload custom Opening video via dedicated Opening template and verify Opening & About remain distinct
        $openingVideo = UploadedFile::fake()->create('custom_opening_reel.mp4', 1024, 'video/mp4');
        $this->actingAs($admin)->post(route('admin.opening.update'), [
            'opening_video_file' => $openingVideo,
        ])->assertRedirect(route('admin.opening.index'))->assertSessionHas('success');

        $savedOpeningVideo = Setting::where('key', 'opening_video_path')->value('value');
        $this->assertNotEmpty($savedOpeningVideo);
        $this->assertNotSame($savedAboutVideo, $savedOpeningVideo);
        $this->assertFileExists(public_path('uploads/about/'.$savedOpeningVideo));

        $publicRes = $this->get(route('about'));
        $publicRes->assertStatus(200);
        $publicRes->assertSee('uploads/about/'.$savedOpeningVideo, false);
        $publicRes->assertSee('uploads/about/'.$savedAboutVideo, false);
        $publicRes->assertDontSee('videos/nucomu_opening_motion.mp4', false);
        $publicRes->assertDontSee('images/nucomu/nucomu_opening_poster.jpg', false);

        // Reset Opening video back to default without touching custom About video
        $resetRes = $this->actingAs($admin)->postJson(route('admin.opening.reset'));
        $resetRes->assertStatus(200)->assertJson(['success' => true]);

        $this->assertNull(Setting::where('key', 'opening_video_path')->value('value'));
        $this->assertFileDoesNotExist(public_path('uploads/about/'.$savedOpeningVideo));
        $this->assertSame($savedAboutVideo, Setting::where('key', 'about_cinematic_video_path')->value('value'));

        $afterResetRes = $this->get(route('about'));
        $afterResetRes->assertStatus(200);
        $afterResetRes->assertSee('videos/nucomu_opening_motion.mp4', false);
        $afterResetRes->assertSee('images/nucomu/nucomu_opening_poster.jpg', false);
        $afterResetRes->assertSee('uploads/about/'.$savedAboutVideo, false);
    }

    public function test_opening_video_validation_accepts_up_to_200mb_and_rejects_oversize_or_invalid_type(): void
    {
        $admin = $this->createAdmin();

        $badFile = UploadedFile::fake()->create('bad_file.txt', 100, 'text/plain');
        $this->actingAs($admin)->post(route('admin.opening.update'), [
            'opening_video_file' => $badFile,
        ])->assertSessionHasErrors(['opening_video_file']);

        $oversizeFile = UploadedFile::fake()->create('huge_opening.mp4', 205824, 'video/mp4');
        $this->actingAs($admin)->post(route('admin.opening.update'), [
            'opening_video_file' => $oversizeFile,
        ])->assertSessionHasErrors(['opening_video_file']);

        $validPoster = UploadedFile::fake()->image('opening_poster.jpg', 1280, 720);
        $validLargeVideo = UploadedFile::fake()->create('opening_150mb.mp4', 153600, 'video/mp4');
        $this->actingAs($admin)->post(route('admin.opening.update'), [
            'opening_video_file' => $validLargeVideo,
            'opening_poster_file' => $validPoster,
        ])->assertRedirect(route('admin.opening.index'))->assertSessionHasNoErrors();

        $savedPoster = Setting::where('key', 'opening_poster_path')->value('value');
        $this->assertNotEmpty($savedPoster);
        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('uploads/about/'.$savedPoster, false);
    }

    public function test_chunked_video_upload_assembles_valid_mp4_and_syncs_fast_json_opening_update(): void
    {
        $admin = $this->createAdmin();

        // Build minimal valid ISO Base Media File (MP4 ftyp + mdat) split into 2 chunks
        $mp4Header = "\x00\x00\x00\x18ftypmp42\x00\x00\x00\x00mp42isom";
        $mp4Payload = $mp4Header.str_repeat("\x00\x00\x00\x10mdatTESTDATA", 128);
        $splitAt = (int) floor(strlen($mp4Payload) / 2);
        $chunk0Bytes = substr($mp4Payload, 0, $splitAt);
        $chunk1Bytes = substr($mp4Payload, $splitAt);

        $tmp0 = tempnam(sys_get_temp_dir(), 'chk0');
        $tmp1 = tempnam(sys_get_temp_dir(), 'chk1');
        file_put_contents($tmp0, $chunk0Bytes);
        file_put_contents($tmp1, $chunk1Bytes);

        $uploadId = 'testchunk_'.bin2hex(random_bytes(4));

        try {
            $res0 = $this->actingAs($admin)->postJson(route('admin.opening.media.chunk'), [
                'upload_id' => $uploadId,
                'field' => 'opening_video_file',
                'chunk_index' => 0,
                'total_chunks' => 2,
                'total_size' => strlen($mp4Payload),
                'original_name' => 'opening_fast.mp4',
                'chunk' => new UploadedFile($tmp0, 'opening_fast.mp4', 'application/octet-stream', null, true),
            ]);
            $res0->assertStatus(200)->assertJson([
                'success' => true,
                'completed' => false,
                'chunk_index' => 0,
            ]);

            $res1 = $this->actingAs($admin)->postJson(route('admin.opening.media.chunk'), [
                'upload_id' => $uploadId,
                'field' => 'opening_video_file',
                'chunk_index' => 1,
                'total_chunks' => 2,
                'total_size' => strlen($mp4Payload),
                'original_name' => 'opening_fast.mp4',
                'chunk' => new UploadedFile($tmp1, 'opening_fast.mp4', 'application/octet-stream', null, true),
            ]);
            $res1->assertStatus(200)->assertJson([
                'success' => true,
                'completed' => true,
                'upload_id' => $uploadId,
                'field' => 'opening_video_file',
                'size' => strlen($mp4Payload),
            ]);
        } finally {
            @unlink($tmp0);
            @unlink($tmp1);
        }

        // Finalize via fast JSON Opening update using upload_id token
        $saveRes = $this->actingAs($admin)->postJson(route('admin.opening.update'), [
            'opening_video_upload_id' => $uploadId,
        ]);

        $saveRes->assertStatus(200)->assertJson([
            'success' => true,
            'is_custom' => true,
        ]);

        $savedFile = Setting::where('key', 'opening_video_path')->value('value');
        $this->assertNotEmpty($savedFile);
        $this->assertStringStartsWith('opening_video_', $savedFile);
        $this->assertFileExists(public_path('uploads/about/'.$savedFile));
        $this->assertSame(strlen($mp4Payload), filesize(public_path('uploads/about/'.$savedFile)));
        $this->assertFileDoesNotExist(storage_path('app/chunks/about/'.$uploadId.'.mp4'));

        // Public route serves the finalized uploaded opening video
        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('uploads/about/'.$savedFile, false);
    }

    public function test_chunked_upload_rejects_disguised_text_file_with_mp4_extension(): void
    {
        $admin = $this->createAdmin();

        $fakeBytes = str_repeat('NOT_A_REAL_VIDEO_PAYLOAD_', 40);
        $tmp = tempnam(sys_get_temp_dir(), 'badmp4');
        file_put_contents($tmp, $fakeBytes);
        $uploadId = 'badchunk_'.bin2hex(random_bytes(4));

        try {
            $res = $this->actingAs($admin)->postJson(route('admin.about.media.chunk'), [
                'upload_id' => $uploadId,
                'field' => 'cinematic_video_file',
                'chunk_index' => 0,
                'total_chunks' => 1,
                'total_size' => strlen($fakeBytes),
                'original_name' => 'disguised.mp4',
                'chunk' => new UploadedFile($tmp, 'disguised.mp4', 'video/mp4', null, true),
            ]);
            $res->assertStatus(422)->assertJson(['success' => false]);
            $this->assertFileDoesNotExist(storage_path('app/chunks/about/'.$uploadId.'.mp4'));
        } finally {
            @unlink($tmp);
        }
    }
}
