<?php

namespace Tests\Feature;

use App\Http\Controllers\KasirController;
use App\Models\OperatingHour;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminOperatingHoursTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_admin_settings_page_displays_operating_hours_form(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.settings.index'));

        $response->assertOk();
        $response->assertSee('Jam Operasional Kafe &amp; Kasir (7 Hari)', false);
        $response->assertSee(route('admin.settings.hours'), false);
        $response->assertSee('name="hours[1][open_time]"', false);
        $response->assertSee('name="hours[0][close_time]"', false);
        $response->assertSee('Simpan Jam Operasional');
    }

    public function test_admin_can_update_operating_hours_even_when_table_is_empty_and_kasir_reflects_changes(): void
    {
        $admin = $this->createAdminUser();

        $payload = [
            'hours' => [
                1 => ['open_time' => '09:00', 'close_time' => '23:00', 'is_closed' => '0'],
                2 => ['open_time' => '10:00', 'close_time' => '21:30', 'is_closed' => '0'],
                3 => ['open_time' => '11:00', 'close_time' => '21:00', 'is_closed' => '0'],
                4 => ['open_time' => '11:00', 'close_time' => '21:00', 'is_closed' => '0'],
                5 => ['open_time' => '13:00', 'close_time' => '22:00', 'is_closed' => '0'],
                6 => ['open_time' => '11:00', 'close_time' => '22:00', 'is_closed' => '0'],
                0 => ['is_closed' => '1'],
            ],
        ];

        $response = $this->actingAs($admin)
            ->from(route('admin.settings.index'))
            ->post(route('admin.settings.hours'), $payload);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('operating_hours', [
            'day_of_week' => 1,
            'day_name' => 'Senin',
            'open_time' => '09:00',
            'close_time' => '23:00',
            'is_closed' => false,
        ]);

        $this->assertDatabaseHas('operating_hours', [
            'day_of_week' => 0,
            'day_name' => 'Minggu',
            'open_time' => null,
            'close_time' => null,
            'is_closed' => true,
        ]);

        // Verify KasirController::getCafeOperatingStatus reads updated DB schedule
        // 2026-11-30 is Monday (day_of_week = 1) at 09:30 WIB -> should now be OPEN
        $this->travelTo(Carbon::parse('2026-11-30 09:30:00', 'Asia/Jakarta'));
        $mondayStatus = KasirController::getCafeOperatingStatus();
        $this->assertTrue($mondayStatus['is_open']);
        $this->assertSame('09:00', $mondayStatus['open_time']);
        $this->assertSame('23:00', $mondayStatus['close_time']);

        // 2026-11-29 is Sunday (day_of_week = 0) -> should now be closed_holiday
        $this->travelTo(Carbon::parse('2026-11-29 14:00:00', 'Asia/Jakarta'));
        $sundayStatus = KasirController::getCafeOperatingStatus();
        $this->assertSame('closed_holiday', $sundayStatus['phase']);
        $this->assertFalse($sundayStatus['can_transact']);
    }

    public function test_update_hours_validates_open_and_close_times_when_not_closed(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)
            ->from(route('admin.settings.index'))
            ->post(route('admin.settings.hours'), [
                'hours' => [
                    1 => ['open_time' => '', 'close_time' => 'invalid', 'is_closed' => '0'],
                ],
            ]);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHasErrors(['hours.1.open_time', 'hours.1.close_time']);
        $this->assertSame(0, OperatingHour::count());
    }

    public function test_guest_cannot_update_operating_hours(): void
    {
        $response = $this->post(route('admin.settings.hours'), [
            'hours' => [
                1 => ['open_time' => '09:00', 'close_time' => '21:00', 'is_closed' => '0'],
            ],
        ]);

        $response->assertRedirect(route('admin.login'));
    }

    public function test_kasir_account_cannot_login_to_admin(): void
    {
        $kasir = User::factory()->create([
            'email' => 'kasir-admin-test@nucomu.com',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);

        $response = $this->post(route('admin.login.post'), [
            'email' => $kasir->email,
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }
}
