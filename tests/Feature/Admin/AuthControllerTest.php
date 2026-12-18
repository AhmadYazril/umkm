<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\KasirController;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_login_page_renders_for_guest(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $response->assertSee('Login Administrator');
    }

    public function test_login_redirects_authenticated_admin_to_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.login'));

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_login_and_receives_signed_admin_cookie(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@nucomu.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('admin.login.post'), [
            'email' => 'admin@nucomu.test',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertCookie(AuthController::ADMIN_COOKIE);
        $this->assertAuthenticatedAs($admin);
    }

    public function test_kasir_cannot_login_via_admin_login(): void
    {
        User::factory()->create([
            'email' => 'kasir@nucomu.test',
            'password' => Hash::make('secret123'),
            'role' => 'kasir',
        ]);

        $response = $this->from(route('admin.login'))
            ->post(route('admin.login.post'), [
                'email' => 'kasir@nucomu.test',
                'password' => 'secret123',
            ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors([
            'email' => 'Akun Anda tidak memiliki akses admin.',
        ]);
        $response->assertSessionMissing('kasir_authenticated');
        $response->assertCookieMissing(AuthController::ADMIN_COOKIE);
        $response->assertCookieMissing(KasirController::KASIR_COOKIE);
        $this->assertGuest();
    }

    public function test_non_privileged_user_is_rejected_at_admin_login(): void
    {
        User::factory()->create([
            'email' => 'customer@nucomu.test',
            'password' => Hash::make('secret123'),
            'role' => 'user',
        ]);

        $response = $this->from(route('admin.login'))
            ->post(route('admin.login.post'), [
                'email' => 'customer@nucomu.test',
                'password' => 'secret123',
            ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_invalid_credentials_fail_admin_login_and_preserve_email_input(): void
    {
        User::factory()->create([
            'email' => 'admin@nucomu.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);

        $response = $this->from(route('admin.login'))
            ->post(route('admin.login.post'), [
                'email' => 'admin@nucomu.test',
                'password' => 'wrong-password',
            ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_login_ignores_non_admin_intended_url(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@nucomu.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);

        $response = $this->withSession(['url.intended' => 'https://evil.example/phish'])
            ->post(route('admin.login.post'), [
                'email' => 'admin@nucomu.test',
                'password' => 'secret123',
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_logout_clears_authentication_and_forgets_admin_cookie(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $response->assertCookieExpired(AuthController::ADMIN_COOKIE);
        $this->assertGuest();
    }

    public function test_admin_middleware_redirects_guest_for_html_and_returns_401_for_json(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->getJson(route('admin.dashboard'))
            ->assertUnauthorized()
            ->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_admin_middleware_forbids_authenticated_non_admin_user(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);

        $this->actingAs($kasir)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($kasir)
            ->getJson(route('admin.dashboard'))
            ->assertForbidden()
            ->assertJson(['message' => 'Forbidden. Akses khusus admin.']);
    }

    public function test_admin_middleware_restores_session_from_valid_hmac_cookie_and_rejects_tampered_cookie(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $validCookie = $admin->id.'|'.AuthController::generateAdminCookieToken($admin);

        $this->withUnencryptedCookie(AuthController::ADMIN_COOKIE, $validCookie)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->post(route('admin.logout'));

        $this->withUnencryptedCookie(AuthController::ADMIN_COOKIE, $admin->id.'|tampered-hmac-token')
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }
}
