<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TestimonialAdminTest extends TestCase
{
    use RefreshDatabase;

    private function getAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_view_testimonials_index(): void
    {
        $admin = $this->getAdminUser();

        Testimonial::create([
            'name' => 'Fulan Pengulas',
            'content' => 'Kopi mantap dan tempat nyaman sekali.',
            'rating' => 5,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.testimonials.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola Ulasan Pelanggan');
        $response->assertDontSee('Tambah Ulasan Pelanggan Baru');
        $response->assertDontSee('Simpan Ulasan');
        $response->assertSee('Fulan Pengulas');
    }

    public function test_admin_cannot_store_testimonial_because_creation_is_disabled(): void
    {
        $this->assertFalse(Route::has('admin.testimonials.store'));

        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->post('/admin/testimoni', [
            'name' => 'Budi Santoso',
            'handle' => 'budi_s',
            'order_tag' => 'Palm Sugar Latte',
            'rating' => 5,
            'content' => 'Rekomendasi tempat santai di sore hari.',
        ]);

        $response->assertStatus(405);
        $this->assertDatabaseMissing('testimonials', ['name' => 'Budi Santoso']);
    }

    public function test_admin_can_toggle_active_status(): void
    {
        $admin = $this->getAdminUser();

        $testi = Testimonial::create([
            'name' => 'Dewi Lestari',
            'content' => 'Pelayanan ramah sekali.',
            'rating' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->post(route('admin.testimonials.toggle', $testi->id));

        $testi->refresh();
        $this->assertFalse($testi->is_active);
    }

    public function test_admin_can_delete_testimonial(): void
    {
        $admin = $this->getAdminUser();

        $testi = Testimonial::create([
            'name' => 'Spammer',
            'content' => 'Konten spam yang tidak pantas.',
            'rating' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.testimonials.destroy', $testi->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('testimonials', ['id' => $testi->id]);
    }

    public function test_customer_review_submission_appears_with_google_maps_reviews_on_web(): void
    {
        $payload = [
            'name' => 'Pelanggan Baru',
            'handle' => '@pelanggan_baru',
            'order_tag' => 'Palm Sugar Latte',
            'rating' => 5,
            'content' => 'Pertama kali ke sini dan sangat terkesan dengan baristanya.',
        ];

        $response = $this->post(route('nucomu.review.store'), $payload);
        $response->assertSessionHas('review_success');

        $saved = Testimonial::where('name', 'Pelanggan Baru')->first();
        $this->assertNotNull($saved);
        $this->assertSame(5, $saved->rating);
        $this->assertTrue($saved->is_active);

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Pelanggan Baru');
        $homeResponse->assertSee('Dya slma');
    }

    public function test_admin_destroy_testimonial_deletes_uploaded_review_image_and_escapes_confirm_attribute(): void
    {
        $admin = $this->getAdminUser();

        $uploadDir = public_path('uploads/reviews');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $filename = 'test_review_cleanup_'.uniqid().'.jpg';
        $fullPath = $uploadDir.DIRECTORY_SEPARATOR.$filename;
        file_put_contents($fullPath, 'dummy');

        try {
            $testi = Testimonial::create([
                'name' => "O'Connor Test",
                'content' => 'Ulasan dengan foto unggahan.',
                'rating' => 5,
                'review_image' => $filename,
                'is_active' => true,
            ]);

            $indexResponse = $this->actingAs($admin)->get(route('admin.testimonials.index'));
            $indexResponse->assertStatus(200);
            $indexResponse->assertSee('data-confirm="Hapus ulasan dari O&#039;Connor Test?"', false);

            $deleteResponse = $this->actingAs($admin)->delete(route('admin.testimonials.destroy', $testi->id));
            $deleteResponse->assertSessionHas('success');

            $this->assertDatabaseMissing('testimonials', ['id' => $testi->id]);
            $this->assertFileDoesNotExist($fullPath);
        } finally {
            @unlink($fullPath);
        }
    }

    public function test_homepage_review_modal_uses_content_field_and_syncs_with_admin_and_web(): void
    {
        $admin = $this->getAdminUser();

        $homePage = $this->get(route('home'));
        $homePage->assertOk();
        $homePage->assertSee('id="homeReviewComment"', false);
        $homePage->assertSee('name="content"', false);
        $homePage->assertDontSee('name="comment"', false);

        // Submit review using standard content field from homepage
        $submitResponse = $this->from(route('home'))
            ->post(route('nucomu.review.store'), [
                'name' => 'Siti Pelanggan',
                'handle' => 'Penikmat Kopi',
                'order_tag' => 'Kopi Susu Nucomu',
                'rating' => 5,
                'content' => 'Tempatnya nyaman dan kopinya mantap sekali.',
            ]);

        $submitResponse->assertRedirect(route('home').'#reviews');
        $submitResponse->assertSessionHas('review_success');

        // Also accept legacy comment field alias gracefully
        $legacyResponse = $this->from(route('home'))
            ->post(route('nucomu.review.store'), [
                'name' => 'Andi Pelanggan',
                'rating' => 4,
                'comment' => 'Suasana enak buat kerja sore hari.',
            ]);

        $legacyResponse->assertRedirect(route('home').'#reviews');
        $legacyResponse->assertSessionHas('review_success');

        // Both reviews must appear in Admin and on Web
        $adminPage = $this->actingAs($admin)->get(route('admin.testimonials.index'));
        $adminPage->assertOk();
        $adminPage->assertSee('Siti Pelanggan');
        $adminPage->assertSee('Andi Pelanggan');

        $webPage = $this->get(route('home'));
        $webPage->assertOk();
        $webPage->assertSee('Siti Pelanggan');
        $webPage->assertSee('Andi Pelanggan');

        // Admin hiding a review removes it from Web immediately
        $siti = Testimonial::where('name', 'Siti Pelanggan')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.testimonials.toggle', $siti->id))->assertRedirect();

        $webAfterHide = $this->get(route('home'));
        $webAfterHide->assertOk();
        $webAfterHide->assertDontSee('Siti Pelanggan');
        $webAfterHide->assertSee('Andi Pelanggan');
    }

    public function test_review_validation_error_reopens_homepage_modal_and_keeps_old_input(): void
    {
        $response = $this->from(route('home'))
            ->post(route('nucomu.review.store'), [
                'name' => 'Pengulas Tanpa Isi',
                'rating' => 5,
                'content' => '',
            ]);

        $response->assertRedirect(route('home').'#reviews');
        $response->assertSessionHasErrors(['content']);
        $response->assertSessionHas('open_review_modal', true);
    }
}
