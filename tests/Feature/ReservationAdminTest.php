<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\ReservationArea;
use App\Models\ReservationEventCategory;
use App\Models\ReservationEventPackage;
use App\Models\ReservationField;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ReservationAdminTest extends TestCase
{
    use RefreshDatabase;

    private function getAdminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_view_reservations_index(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get(route('admin.reservations.index'));

        $response->assertStatus(200);
        $response->assertSee('Reservasi');
        $response->assertSee('Pelanggan mengisi formulir di website lalu dihubungi lewat WhatsApp.');
        $response->assertSee('Daftar Reservasi');
        $response->assertSee('Pengaturan Formulir');
    }

    public function test_admin_can_update_reservation_status(): void
    {
        $admin = $this->getAdminUser();

        $reservation = Reservation::create([
            'name' => 'Budi Santoso',
            'phone' => '081298765432',
            'date' => '2026-11-10',
            'time' => '16:00',
            'guests' => 4,
            'notes' => 'Dekat colokan',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.reservations.updateStatus', $reservation->id), [
            'status' => 'confirmed',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_admin_can_update_target_whatsapp_number_with_auto_normalization(): void
    {
        $admin = $this->getAdminUser();

        // 08... should be normalized to 628...
        $response = $this->actingAs($admin)->post(route('admin.reservations.whatsapp.update'), [
            'whatsapp_number' => '089876543210',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('6289876543210', Setting::get('reservation_whatsapp'));
    }

    public function test_form_builder_can_add_field(): void
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->post(route('admin.reservations.fields.store'), [
            'label' => 'Pilihan Kursi Bayi',
            'type' => 'text',
            'placeholder' => 'Contoh: 1 kursi bayi',
            'is_required' => 0,
            'sort_order' => 10,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('reservation_fields', [
            'label' => 'Pilihan Kursi Bayi',
            'type' => 'text',
            'is_required' => false,
        ]);
    }

    public function test_form_builder_validates_checkbox_requires_at_least_two_options(): void
    {
        $admin = $this->getAdminUser();

        // Checkbox with only 1 option -> must fail
        $response = $this->actingAs($admin)->post(route('admin.reservations.fields.store'), [
            'label' => 'Preferensi Suasana',
            'type' => 'checkbox',
            'checkbox_options' => 'Hanya Satu Pilihan',
        ]);

        $response->assertSessionHasErrors(['checkbox_options']);

        // Checkbox with 2+ options -> must succeed
        $responseSuccess = $this->actingAs($admin)->post(route('admin.reservations.fields.store'), [
            'label' => 'Preferensi Suasana',
            'type' => 'checkbox',
            'checkbox_options' => "Romantis\nTenang & Nyaman\nDekat Taman",
            'is_required' => 1,
        ]);

        $responseSuccess->assertSessionHas('success');
        $this->assertDatabaseHas('reservation_fields', [
            'label' => 'Preferensi Suasana',
            'type' => 'checkbox',
            'is_required' => true,
        ]);
    }

    public function test_form_builder_can_update_and_toggle_field(): void
    {
        $admin = $this->getAdminUser();

        $field = ReservationField::create([
            'label' => 'Catatan Tambahan',
            'field_key' => 'catatan_khusus',
            'type' => 'textarea',
            'placeholder' => 'Tulis di sini',
            'is_required' => false,
            'sort_order' => 5,
            'is_active' => true,
        ]);

        // Toggle
        $this->actingAs($admin)->post(route('admin.reservations.fields.toggle', $field->id));
        $this->assertFalse((bool) $field->fresh()->is_active);

        // Update
        $this->actingAs($admin)->put(route('admin.reservations.fields.update', $field->id), [
            'label' => 'Catatan Khusus & Acuan',
            'type' => 'textarea',
            'placeholder' => 'Harap sediakan lilin',
            'is_required' => 1,
            'sort_order' => 6,
        ]);

        $updated = $field->fresh();
        $this->assertEquals('Catatan Khusus & Acuan', $updated->label);
        $this->assertTrue((bool) $updated->is_required);
    }

    public function test_customer_can_submit_reservation_with_dynamic_fields(): void
    {
        Setting::set('reservation_whatsapp', '6281234567890');

        $response = $this->post(route('reservation.store'), [
            'name' => 'Khanzahamida',
            'phone' => '081234567899',
            'date' => '2026-11-20',
            'time' => '17:00',
            'guests' => 3,
            'area' => 'Indoor (AC & Working Space)',
            'notes' => 'Meja pojok lantai 2',
        ]);

        $this->assertDatabaseHas('reservations', [
            'name' => 'Khanzahamida',
            'phone' => '081234567899',
            'guests' => 3,
            'status' => 'pending',
        ]);

        // Reservation should redirect away to WhatsApp
        $response->assertStatus(302);
        $redirectUrl = $response->headers->get('Location');
        $this->assertStringContainsString('https://wa.me/6281234567890', $redirectUrl);
        $this->assertStringContainsString(rawurlencode('Khanzahamida'), $redirectUrl);
    }

    public function test_photo_upload_validation_and_link_generation(): void
    {
        // Add a photo field
        $photoField = ReservationField::create([
            'label' => 'Foto Acuan Dekorasi',
            'field_key' => 'foto_dekorasi',
            'type' => 'photo',
            'is_required' => true,
            'sort_order' => 7,
            'is_active' => true,
        ]);

        // 1. Rejects file larger than 2MB
        $hugeFile = UploadedFile::fake()->create('huge.jpg', 2500, 'image/jpeg');
        $responseHuge = $this->post(route('reservation.store'), [
            'name' => 'Rina',
            'phone' => '081234567899',
            'date' => '2026-11-20',
            'time' => '17:00',
            'guests' => 2,
            'area' => 'Indoor (AC & Working Space)',
            'foto_dekorasi' => $hugeFile,
        ]);
        $responseHuge->assertSessionHasErrors();

        // 2. Accepts valid 500 KB PNG file
        $validFile = UploadedFile::fake()->create('dekor.png', 500, 'image/png');
        $responseOk = $this->post(route('reservation.store'), [
            'name' => 'Rina Sukma',
            'phone' => '081234567899',
            'date' => '2026-11-20',
            'time' => '17:00',
            'guests' => 2,
            'area' => 'Indoor (AC & Working Space)',
            'foto_dekorasi' => $validFile,
        ]);

        $responseOk->assertStatus(302);
        $redirectUrl = $responseOk->headers->get('Location');
        $this->assertStringContainsString('uploads%2Freservations%2Fres_foto_dekorasi', $redirectUrl);

        $savedReservation = Reservation::where('name', 'Rina Sukma')->first();
        $this->assertNotNull($savedReservation);
        $this->assertIsArray($savedReservation->form_data);

        // Find photo item
        $photoItem = collect($savedReservation->form_data)->firstWhere('key', 'foto_dekorasi');
        $this->assertNotNull($photoItem);
        $this->assertNotNull($photoItem['url']);
        $this->assertStringContainsString('uploads/reservations/', $photoItem['path']);

        // Check file exists on disk
        $filePath = public_path($photoItem['path']);
        $this->assertFileExists($filePath);

        // Cleanup: destroy reservation should delete file
        $admin = $this->getAdminUser();
        $this->actingAs($admin)->delete(route('admin.reservations.destroy', $savedReservation->id));
        $this->assertFileDoesNotExist($filePath);
    }

    /**
     * (a) Pemetaan status: pending tampil Baru, disetujui/selesai tampil Sudah dibalas,
     * dibatalkan tampil sebagai penanda abu dan tidak dihitung di "Perlu dibalas".
     */
    public function test_status_mapping_and_counts_pending_is_baru_confirmed_is_sudah_dibalas_cancelled_excluded_from_needs_reply(): void
    {
        $admin = $this->getAdminUser();

        // 1. Pending -> Baru
        $resBaru = Reservation::create([
            'name' => 'Pelanggan Baru Ahmad',
            'phone' => '081234567891',
            'date' => '2026-11-25',
            'time' => '15:00',
            'guests' => 2,
            'status' => 'pending',
        ]);

        // 2. Confirmed -> Sudah dibalas
        $resDibalas1 = Reservation::create([
            'name' => 'Pelanggan Dibalas Budi',
            'phone' => '081234567892',
            'date' => '2026-11-26',
            'time' => '16:00',
            'guests' => 4,
            'status' => 'confirmed',
        ]);

        // 3. Another Confirmed -> Sudah dibalas
        $resDibalas2 = Reservation::create([
            'name' => 'Pelanggan Dibalas Citra',
            'phone' => '081234567893',
            'date' => '2026-11-27',
            'time' => '17:00',
            'guests' => 3,
            'status' => 'confirmed',
        ]);

        // 4. Cancelled -> Dibatalkan (penanda abu, tidak dihitung di perlu dibalas)
        $resBatal = Reservation::create([
            'name' => 'Pelanggan Batal Dodi',
            'phone' => '081234567894',
            'date' => '2026-11-28',
            'time' => '18:00',
            'guests' => 5,
            'status' => 'cancelled',
        ]);

        // Model attribute display status check
        $this->assertEquals('baru', $resBaru->display_status);
        $this->assertEquals('Baru', $resBaru->display_status_label);
        $this->assertEquals('sudah_dibalas', $resDibalas1->display_status);
        $this->assertEquals('Sudah dibalas', $resDibalas1->display_status_label);
        $this->assertEquals('sudah_dibalas', $resDibalas2->display_status);
        $this->assertEquals('dibatalkan', $resBatal->display_status);

        // Index page view
        $response = $this->actingAs($admin)->get(route('admin.reservations.index'));
        $response->assertStatus(200);

        // Only 1 perlu dibalas (cancelled is NOT counted)
        $response->assertSee('1');
        $response->assertSee('reservasi perlu dibalas');
        $response->assertSee('Total reservasi:');

        // Status filter: Baru
        $responseBaru = $this->actingAs($admin)->get(route('admin.reservations.index', ['status' => 'baru']));
        $this->assertTrue($responseBaru->viewData('reservations')->pluck('name')->contains('Pelanggan Baru Ahmad'));
        $this->assertFalse($responseBaru->viewData('reservations')->pluck('name')->contains('Pelanggan Dibalas Budi'));
        $this->assertFalse($responseBaru->viewData('reservations')->pluck('name')->contains('Pelanggan Dibalas Citra'));
        $this->assertFalse($responseBaru->viewData('reservations')->pluck('name')->contains('Pelanggan Batal Dodi'));
        $responseBaru->assertSee('reservation-card-'.$resBaru->id);
        $responseBaru->assertDontSee('reservation-card-'.$resDibalas1->id);
        $responseBaru->assertDontSee('reservation-card-'.$resBatal->id);

        // Status filter: Sudah dibalas
        $responseDibalas = $this->actingAs($admin)->get(route('admin.reservations.index', ['status' => 'sudah_dibalas']));
        $this->assertTrue($responseDibalas->viewData('reservations')->pluck('name')->contains('Pelanggan Dibalas Budi'));
        $this->assertTrue($responseDibalas->viewData('reservations')->pluck('name')->contains('Pelanggan Dibalas Citra'));
        $this->assertFalse($responseDibalas->viewData('reservations')->pluck('name')->contains('Pelanggan Baru Ahmad'));
        $this->assertFalse($responseDibalas->viewData('reservations')->pluck('name')->contains('Pelanggan Batal Dodi'));
        $responseDibalas->assertSee('reservation-card-'.$resDibalas1->id);
        $responseDibalas->assertSee('reservation-card-'.$resDibalas2->id);
        $responseDibalas->assertDontSee('reservation-card-'.$resBaru->id);
        $responseDibalas->assertDontSee('reservation-card-'.$resBatal->id);

        // Status filter: Semua (shows all, including cancelled)
        $responseSemua = $this->actingAs($admin)->get(route('admin.reservations.index', ['status' => 'all']));
        $this->assertTrue($responseSemua->viewData('reservations')->pluck('name')->contains('Pelanggan Baru Ahmad'));
        $this->assertTrue($responseSemua->viewData('reservations')->pluck('name')->contains('Pelanggan Dibalas Budi'));
        $this->assertTrue($responseSemua->viewData('reservations')->pluck('name')->contains('Pelanggan Dibalas Citra'));
        $this->assertTrue($responseSemua->viewData('reservations')->pluck('name')->contains('Pelanggan Batal Dodi'));
        $responseSemua->assertSee('reservation-card-'.$resBaru->id);
        $responseSemua->assertSee('reservation-card-'.$resDibalas1->id);
        $responseSemua->assertSee('reservation-card-'.$resDibalas2->id);
        $responseSemua->assertSee('reservation-card-'.$resBatal->id);
        $responseSemua->assertSee('Dibatalkan');
    }

    /**
     * (b) Normalisasi nomor WhatsApp (08xxx, +62xxx, 62xxx, spasi dan tanda hubung)
     * menghasilkan tautan wa.me yang benar dan nomor tidak valid ditangani.
     */
    public function test_whatsapp_number_normalization_and_url_handling(): void
    {
        $admin = $this->getAdminUser();

        // 1. Valid Indonesian mobile prefix 08...
        $res1 = Reservation::create([
            'name' => 'Fandi',
            'phone' => '0812-3456-7890',
            'date' => '2026-12-05',
            'time' => '16:00',
            'guests' => 2,
            'status' => 'pending',
        ]);
        $wa1 = $res1->buildCustomerWhatsAppUrl();
        $this->assertTrue($wa1['valid']);
        $this->assertEquals('6281234567890', $wa1['clean_phone']);
        $this->assertStringContainsString('https://wa.me/6281234567890', $wa1['url']);
        $this->assertStringContainsString('Halo%20Kak%20Fandi', $wa1['url']);

        // 2. Format with +62...
        $res2 = Reservation::create([
            'name' => 'Gita',
            'phone' => '+62 898 7654 3210',
            'date' => '2026-12-06',
            'time' => '17:00',
            'guests' => 3,
            'status' => 'pending',
        ]);
        $wa2 = $res2->buildCustomerWhatsAppUrl();
        $this->assertTrue($wa2['valid']);
        $this->assertEquals('6289876543210', $wa2['clean_phone']);
        $this->assertStringContainsString('https://wa.me/6289876543210', $wa2['url']);

        // 3. Format with 8...
        $res3 = Reservation::create([
            'name' => 'Hadi',
            'phone' => '85712345678',
            'date' => '2026-12-07',
            'time' => '18:00',
            'guests' => 4,
            'status' => 'pending',
        ]);
        $wa3 = $res3->buildCustomerWhatsAppUrl();
        $this->assertTrue($wa3['valid']);
        $this->assertEquals('6285712345678', $wa3['clean_phone']);

        // 4. Invalid phone (too short)
        $resInvalid = Reservation::create([
            'name' => 'Indah',
            'phone' => '0812',
            'date' => '2026-12-08',
            'time' => '19:00',
            'guests' => 2,
            'status' => 'pending',
        ]);
        $waInvalid = $resInvalid->buildCustomerWhatsAppUrl();
        $this->assertFalse($waInvalid['valid']);
        $this->assertNull($waInvalid['url']);

        // 5. In view, invalid phone shows notice and disabled state
        $response = $this->actingAs($admin)->get(route('admin.reservations.index'));
        $response->assertSee('Nomor WhatsApp tidak valid');
    }

    /**
     * (c) Menekan Buka WhatsApp menyimpan status Sudah dibalas dan "Batalkan tanda" mengembalikannya.
     */
    public function test_updating_status_via_ajax_toggles_between_baru_and_sudah_dibalas(): void
    {
        $admin = $this->getAdminUser();

        $res = Reservation::create([
            'name' => 'Joko Susilo',
            'phone' => '081234567890',
            'date' => '2026-12-10',
            'time' => '15:00',
            'guests' => 2,
            'status' => 'pending',
        ]);

        // 1. Simulating "Buka WhatsApp": AJAX post to confirmed
        $responseConfirmed = $this->actingAs($admin)->postJson(route('admin.reservations.updateStatus', $res->id), [
            'status' => 'confirmed',
        ]);

        $responseConfirmed->assertStatus(200);
        $responseConfirmed->assertJson([
            'success' => true,
            'status' => 'confirmed',
            'display_status' => 'sudah_dibalas',
        ]);
        $this->assertEquals('confirmed', $res->fresh()->status);

        // 2. Simulating "Batalkan tanda": AJAX post back to pending (Baru)
        $responseUndo = $this->actingAs($admin)->postJson(route('admin.reservations.updateStatus', $res->id), [
            'status' => 'pending',
        ]);

        $responseUndo->assertStatus(200);
        $responseUndo->assertJson([
            'success' => true,
            'status' => 'pending',
            'display_status' => 'baru',
        ]);
        $this->assertEquals('pending', $res->fresh()->status);
    }

    /**
     * (d) Panel detail menampilkan semua jawaban kolom dinamis.
     */
    public function test_detail_panel_data_structure_contains_all_dynamic_fields(): void
    {
        $admin = $this->getAdminUser();

        $res = Reservation::create([
            'name' => 'Kirana Larasati',
            'phone' => '081234567890',
            'date' => '2026-12-15',
            'time' => '16:00',
            'guests' => 4,
            'notes' => 'Tolong sediakan lilin ulang tahun',
            'status' => 'pending',
            'form_data' => [
                ['key' => 'area', 'label' => 'Pilihan Area', 'type' => 'text', 'value' => 'Indoor AC'],
                ['key' => 'dekorasi', 'label' => 'Tema Dekorasi', 'type' => 'text', 'value' => 'Floral Sage'],
                ['key' => 'kursi_bayi', 'label' => 'Kursi Bayi', 'type' => 'number', 'value' => null],
            ],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reservations.index'));
        $response->assertStatus(200);

        // The reservation and its dynamic fields are embedded in JSON for the drawer
        $response->assertSee('Kirana Larasati');
        $response->assertSee('Indoor AC');
        $response->assertSee('Floral Sage');
    }

    /**
     * (e) Hapus reservasi menghapus hanya baris yang dipilih.
     */
    public function test_delete_reservation_removes_only_selected_record(): void
    {
        $admin = $this->getAdminUser();

        $res1 = Reservation::create([
            'name' => 'Lutfi Hakim',
            'phone' => '081234567891',
            'date' => '2026-12-20',
            'time' => '17:00',
            'guests' => 2,
            'status' => 'pending',
        ]);

        $res2 = Reservation::create([
            'name' => 'Maya Sari',
            'phone' => '081234567892',
            'date' => '2026-12-21',
            'time' => '18:00',
            'guests' => 3,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.reservations.destroy', $res1->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('reservations', ['id' => $res1->id]);
        $this->assertDatabaseHas('reservations', ['id' => $res2->id]);
    }

    /**
     * (f) Tab default Daftar dan parameter tab tidak dikenal tidak error.
     */
    public function test_default_tab_is_daftar_and_unknown_tab_param_does_not_error(): void
    {
        $admin = $this->getAdminUser();

        // 1. Without tab query parameter -> default daftar
        $resDefault = $this->actingAs($admin)->get(route('admin.reservations.index'));
        $resDefault->assertStatus(200);
        $this->assertEquals('daftar', $resDefault->viewData('tab'));

        // 2. Unknown tab query parameter -> falls back to daftar without error
        $resUnknown = $this->actingAs($admin)->get(route('admin.reservations.index', ['tab' => 'random_tab_xyz']));
        $resUnknown->assertStatus(200);
        $this->assertEquals('daftar', $resUnknown->viewData('tab'));

        // 3. Known tab query parameter -> pengaturan
        $resPengaturan = $this->actingAs($admin)->get(route('admin.reservations.index', ['tab' => 'pengaturan']));
        $resPengaturan->assertStatus(200);
        $this->assertEquals('pengaturan', $resPengaturan->viewData('tab'));
    }

    /**
     * (g) Tidak ada dropdown ubah status dan tidak ada lima kartu hitungan lama.
     */
    public function test_no_status_dropdown_in_rows_and_no_legacy_five_cards(): void
    {
        $admin = $this->getAdminUser();

        Reservation::create([
            'name' => 'Novi Yanti',
            'phone' => '081234567895',
            'date' => '2026-12-22',
            'time' => '19:00',
            'guests' => 2,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reservations.index'));
        $response->assertStatus(200);

        // No select status in table rows or mobile cards
        $response->assertDontSee('<select name="status"', false);

        // No old badge or 5 cards
        $response->assertDontSee('Modul 7 — Reservasi &amp; Form Builder', false);
        $response->assertDontSee('Menunggu Konfirmasi');
        $response->assertDontSee('ID: #');
    }

    public function test_area_capacity_limit_validation_and_dynamic_error_messages(): void
    {
        Setting::set('reservation_whatsapp', '6281234567890');

        $indoor = ReservationArea::where('name', 'Indoor (AC & Working Space)')->firstOrFail();
        $outdoor = ReservationArea::where('name', 'Outdoor (Smoking Area & Garden)')->firstOrFail();

        $indoor->update(['max_guests' => 12]);
        $outdoor->update(['max_guests' => null]);

        // 0. Public form exposes max_guests metadata and over-capacity disable behavior
        $homeWithLimit = $this->get(route('home'));
        $homeWithLimit->assertStatus(200);
        $homeWithLimit->assertSee('data-max-guests="12"', false);
        $homeWithLimit->assertSee('Maksimal 12 orang');
        $homeWithLimit->assertSee('radio.disabled = isOverCapacity', false);

        // 1. Over capacity with unlimited alternative available -> suggests alternative
        $overResp = $this->postJson(route('reservation.store'), [
            'name' => 'Raka Pratama',
            'phone' => '081234567890',
            'date' => '2026-12-25',
            'time' => '18:00',
            'guests' => 16,
            'reservation_area_id' => $indoor->id,
        ]);
        $overResp->assertStatus(422);
        $overResp->assertJsonPath(
            'field_errors.guests',
            'Area Indoor (AC & Working Space) maksimal 12 orang. Kurangi jumlah tamu atau pilih Outdoor (Smoking Area & Garden).'
        );
        $this->assertDatabaseMissing('reservations', ['name' => 'Raka Pratama']);

        // 2. When no other active area fits 16 guests -> asks user to reduce guests
        $outdoor->update(['max_guests' => 10]);
        $noAltResp = $this->postJson(route('reservation.store'), [
            'name' => 'Raka No Alt',
            'phone' => '081234567890',
            'date' => '2026-12-25',
            'time' => '18:00',
            'guests' => 16,
            'reservation_area_id' => $indoor->id,
        ]);
        $noAltResp->assertStatus(422);
        $noAltResp->assertJsonPath(
            'field_errors.area',
            'Area Indoor (AC & Working Space) maksimal 12 orang. Silakan kurangi jumlah tamu.'
        );

        // 3. Exactly at max capacity (12) succeeds and stores structured area + snapshot name
        $exactResp = $this->post(route('reservation.store'), [
            'name' => 'Sinta Dewi',
            'phone' => '081234567891',
            'date' => '2026-12-25',
            'time' => '18:00',
            'guests' => 12,
            'reservation_area_id' => $indoor->id,
        ]);
        $exactResp->assertStatus(302);
        $this->assertDatabaseHas('reservations', [
            'name' => 'Sinta Dewi',
            'guests' => 12,
            'reservation_area_id' => $indoor->id,
            'area_name' => 'Indoor (AC & Working Space)',
        ]);
        $waUrl = $exactResp->headers->get('Location');
        $this->assertStringContainsString(rawurlencode('Indoor (AC & Working Space)'), (string) $waUrl);

        // 4. Unlimited area accepts large group (e.g. 50 guests)
        $outdoor->update(['max_guests' => null]);
        $largeResp = $this->post(route('reservation.store'), [
            'name' => 'Komunitas Nucomu',
            'phone' => '081234567892',
            'date' => '2026-12-26',
            'time' => '19:00',
            'guests' => 50,
            'reservation_area_id' => $outdoor->id,
        ]);
        $largeResp->assertStatus(302);
        $this->assertDatabaseHas('reservations', [
            'name' => 'Komunitas Nucomu',
            'guests' => 50,
            'reservation_area_id' => $outdoor->id,
        ]);

        // 5. Rejects 0, negative, or decimal guest counts
        foreach (['0', '-2', '4.5'] as $badGuest) {
            $badResp = $this->postJson(route('reservation.store'), [
                'name' => 'Bad Guest',
                'phone' => '081234567893',
                'date' => '2026-12-26',
                'time' => '19:00',
                'guests' => $badGuest,
                'reservation_area_id' => $indoor->id,
            ]);
            $badResp->assertStatus(422);
            $badResp->assertJsonPath(
                'field_errors.guests',
                'Jumlah tamu minimal 1 dan harus berupa bilangan bulat.'
            );
        }
    }

    public function test_inactive_area_hidden_from_public_form_and_rejected_on_submit(): void
    {
        $outdoor = ReservationArea::where('name', 'Outdoor (Smoking Area & Garden)')->firstOrFail();
        $outdoor->update(['is_active' => false]);

        $pageResp = $this->get(route('reservation'));
        $pageResp->assertStatus(200);
        $pageResp->assertSee('Indoor (AC & Working Space)');
        $pageResp->assertDontSee('Outdoor (Smoking Area & Garden)');

        $homeResp = $this->get(route('home'));
        $homeResp->assertStatus(200);
        $homeResp->assertSee('Indoor (AC & Working Space)');
        $homeResp->assertDontSee('Outdoor (Smoking Area & Garden)');

        $submitResp = $this->postJson(route('reservation.store'), [
            'name' => 'Budi Uji',
            'phone' => '081234567894',
            'date' => '2026-12-27',
            'time' => '15:00',
            'guests' => 4,
            'reservation_area_id' => $outdoor->id,
        ]);
        $submitResp->assertStatus(422);
        $submitResp->assertJsonPath(
            'field_errors.area',
            'Area tempat yang dipilih tidak tersedia atau sudah dinonaktifkan.'
        );
    }

    public function test_area_snapshot_preserved_when_area_renamed_or_deactivated_and_legacy_notes_readable(): void
    {
        $admin = $this->getAdminUser();
        $indoor = ReservationArea::where('name', 'Indoor (AC & Working Space)')->firstOrFail();

        $this->post(route('reservation.store'), [
            'name' => 'Dina Snapshot',
            'phone' => '081234567895',
            'date' => '2026-12-28',
            'time' => '16:00',
            'guests' => 4,
            'reservation_area_id' => $indoor->id,
        ])->assertStatus(302);

        $saved = Reservation::where('name', 'Dina Snapshot')->firstOrFail();
        $this->assertEquals('Indoor (AC & Working Space)', $saved->area_name);

        // Rename & deactivate area later
        $indoor->update(['name' => 'Lantai 1 Utama', 'is_active' => false]);
        $saved->refresh();
        $this->assertEquals('Indoor (AC & Working Space)', $saved->resolved_area_name);

        // Legacy record with combined notes format
        $legacy = Reservation::create([
            'name' => 'Budi Lama',
            'phone' => '081234567896',
            'date' => '2026-12-01',
            'time' => '14:00',
            'guests' => 2,
            'status' => 'pending',
            'notes' => 'Layanan: Birthday Treats | Area: Indoor (AC & Working Space) | Catatan: Dekat colokan',
        ]);
        $this->assertEquals('Indoor (AC & Working Space)', $legacy->resolved_area_name);
        $this->assertEquals('Birthday Treats', $legacy->resolved_package_name);

        $adminResp = $this->actingAs($admin)->get(route('admin.reservations.index'));
        $adminResp->assertStatus(200);
        $adminResp->assertSee('Dina Snapshot');
        $adminResp->assertSee('Budi Lama');
        $adminResp->assertSee('Indoor (AC & Working Space)');
    }

    public function test_admin_area_crud_reorder_toggle_and_delete_protection(): void
    {
        $admin = $this->getAdminUser();
        $indoor = ReservationArea::where('name', 'Indoor (AC & Working Space)')->firstOrFail();
        $outdoor = ReservationArea::where('name', 'Outdoor (Smoking Area & Garden)')->firstOrFail();

        // Create VIP area
        $this->actingAs($admin)->post(route('admin.reservations.areas.store'), [
            'name' => 'VIP Private Room',
            'description' => 'Ruang rapat tertutup ber-AC',
            'max_guests' => 8,
        ])->assertRedirect(route('admin.reservations.index', ['tab' => 'pengaturan']));

        $vip = ReservationArea::where('name', 'VIP Private Room')->firstOrFail();
        $this->assertEquals(8, $vip->max_guests);
        $this->assertTrue((bool) $vip->is_active);

        // Update capacity & description
        $this->actingAs($admin)->put(route('admin.reservations.areas.update', $vip), [
            'name' => 'VIP Private Room',
            'description' => 'Ruang rapat tertutup + proyektor',
            'max_guests' => 10,
        ])->assertRedirect(route('admin.reservations.index', ['tab' => 'pengaturan']));
        $this->assertEquals(10, $vip->fresh()->max_guests);

        // Reorder VIP up -> sort_order should become smaller than outdoor
        $this->actingAs($admin)->post(route('admin.reservations.areas.move', $vip), [
            'direction' => 'up',
        ])->assertRedirect(route('admin.reservations.index', ['tab' => 'pengaturan']));
        $this->assertLessThan($outdoor->fresh()->sort_order, $vip->fresh()->sort_order);

        // Deactivate VIP and Outdoor -> Indoor is last active, cannot deactivate Indoor
        $this->actingAs($admin)->post(route('admin.reservations.areas.toggle', $vip))->assertSessionHas('success');
        $this->actingAs($admin)->post(route('admin.reservations.areas.toggle', $outdoor))->assertSessionHas('success');
        $this->actingAs($admin)->post(route('admin.reservations.areas.toggle', $indoor))->assertSessionHasErrors('area');
        $this->assertTrue((bool) $indoor->fresh()->is_active);

        // Used area cannot be deleted
        Reservation::create([
            'name' => 'Pemakai Indoor',
            'phone' => '081234567897',
            'date' => '2026-12-29',
            'time' => '17:00',
            'guests' => 3,
            'reservation_area_id' => $indoor->id,
            'area_name' => $indoor->name,
            'status' => 'pending',
        ]);
        $this->actingAs($admin)->delete(route('admin.reservations.areas.destroy', $indoor))->assertSessionHasErrors('area');
        $this->assertDatabaseHas('reservation_areas', ['id' => $indoor->id]);

        // Unused VIP area can be deleted
        $this->actingAs($admin)->delete(route('admin.reservations.areas.destroy', $vip))->assertSessionHas('success');
        $this->assertDatabaseMissing('reservation_areas', ['id' => $vip->id]);
    }

    public function test_admin_form_builder_shows_area_and_package_info_rows_and_wa_template_placeholders(): void
    {
        $admin = $this->getAdminUser();

        // Check tab pengaturan renders Area tempat & read-only info rows in Kolom formulir
        $resp = $this->actingAs($admin)->get(route('admin.reservations.index', ['tab' => 'pengaturan']));
        $resp->assertStatus(200);
        $resp->assertSee('Area tempat');
        $resp->assertSee('Kolom formulir');
        $resp->assertSee('Area Tempat');
        $resp->assertSee('Paket Acara');
        $resp->assertSee('Diatur di bagian Area tempat');
        $resp->assertSee('Diatur di bagian Paket acara');

        // Save custom WA template using {area} and {paket}
        $this->actingAs($admin)->post(route('admin.reservations.whatsapp.update'), [
            'whatsapp_number' => '6281234567890',
            'wa_template' => 'Halo Kak {nama}, reservasi {tanggal} ({area}, paket {paket}) untuk {jumlah} orang sudah kami catat.',
        ])->assertSessionHas('success');

        // 1. With area and package filled
        $resFull = Reservation::create([
            'name' => 'Ayu Lestari',
            'phone' => '081234567898',
            'date' => '2026-12-30',
            'time' => '19:00',
            'guests' => 5,
            'area_name' => 'Indoor (AC & Working Space)',
            'status' => 'pending',
            'form_data' => [
                ['key' => 'serviceType', 'label' => 'Kategori Acara', 'type' => 'text', 'value' => 'Bridal'],
                ['key' => 'eventPackage', 'label' => 'Paket Dekorasi', 'type' => 'text', 'value' => 'Paket Dekorasi B'],
            ],
        ]);
        $waFull = $resFull->buildCustomerWhatsAppUrl();
        $this->assertTrue($waFull['valid']);
        $urlFull = rawurldecode((string) $waFull['url']);
        $this->assertStringContainsString('Halo Kak Ayu Lestari', $urlFull);
        $this->assertStringContainsString('Indoor (AC & Working Space)', $urlFull);
        $this->assertStringContainsString('Bridal - Paket Dekorasi B', $urlFull);
        $this->assertStringContainsString('5 orang', $urlFull);

        // 2. Without area and without package -> empty variables cleaned cleanly without dangling commas/parens
        $resEmpty = Reservation::create([
            'name' => 'Bagas Putra',
            'phone' => '081234567899',
            'date' => '2026-12-30',
            'time' => '20:00',
            'guests' => 2,
            'status' => 'pending',
        ]);
        $waEmpty = $resEmpty->buildCustomerWhatsAppUrl();
        $this->assertTrue($waEmpty['valid']);
        $urlEmpty = rawurldecode((string) $waEmpty['url']);
        $this->assertStringContainsString('Halo Kak Bagas Putra', $urlEmpty);
        $this->assertStringNotContainsString('{area}', $urlEmpty);
        $this->assertStringNotContainsString('{paket}', $urlEmpty);
        $this->assertStringNotContainsString('()', $urlEmpty);
        $this->assertStringNotContainsString('paket )', $urlEmpty);
    }

    public function test_cancelled_reservation_does_not_lock_area_as_sudah_dipakai(): void
    {
        $admin = $this->getAdminUser();
        $indoor = ReservationArea::where('name', 'Indoor (AC & Working Space)')->firstOrFail();

        Reservation::create([
            'name' => 'Budi Santoso',
            'phone' => '081298765432',
            'date' => '2026-10-25',
            'time' => '16:00',
            'guests' => 4,
            'notes' => 'Layanan: Birthday Treats | Area: Indoor (AC & Working Space) | Catatan: Dekat colokan',
            'status' => 'cancelled',
        ]);

        $this->assertFalse($indoor->isUsedInReservations());

        $resp = $this->actingAs($admin)->get(route('admin.reservations.index', ['tab' => 'pengaturan']));
        $resp->assertStatus(200);
        $resp->assertSee('aria-label="Hapus area Indoor (AC &amp; Working Space)"', false);
        $resp->assertDontSee('>Sudah dipakai<', false);
    }

    public function test_admin_can_crud_event_categories_and_packages_and_sync_to_public_web(): void
    {
        $admin = $this->getAdminUser();

        // 1. Admin index displays Paket acara list (categories & decoration packages)
        $indexResp = $this->actingAs($admin)->get(route('admin.reservations.index', ['tab' => 'pengaturan']));
        $indexResp->assertStatus(200);
        $indexResp->assertSee('Daftar Paket Dekorasi');
        $indexResp->assertSee('Paket Acara Bridal');
        $indexResp->assertSee('Paket Acara Birthday');
        $indexResp->assertSee('Paket Dekorasi A');
        $indexResp->assertSee('Paket Dekorasi B');
        $indexResp->assertSee('Paket Dekorasi C');

        // 2. Admin adds a new category and a new package
        $this->actingAs($admin)->post(route('admin.reservations.eventCategories.store'), [
            'name' => 'Anniversary',
            'title' => 'Paket Acara Anniversary',
            'subtitle' => 'Momen Romantis Berdua',
            'description' => 'Rayakan hari jadi spesial bersama pasangan di meja favorit.',
            'icon' => 'star',
        ])->assertRedirect(route('admin.reservations.index', ['tab' => 'pengaturan']));

        $cat = ReservationEventCategory::where('name', 'Anniversary')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.reservations.eventPackages.store'), [
            'category_id' => '',
            'code' => 'D',
            'name' => 'Paket Dekorasi Eksklusif D',
            'price' => 150000,
            'price_label' => '150K',
            'badge' => 'Signature',
            'description' => 'Dekorasi bunga meja + 1 whole cake + 2 signature drinks',
            'highlights_text' => "Bunga Meja Segar\n1 Whole Cake\n2 Signature Drinks",
        ])->assertRedirect(route('admin.reservations.index', ['tab' => 'pengaturan']));

        $pkg = ReservationEventPackage::where('name', 'Paket Dekorasi Eksklusif D')->firstOrFail();

        // 3. Public homepage & standalone reservation page show new category and package
        $homeResp = $this->get(route('home'));
        $homeResp->assertStatus(200);
        $homeResp->assertSee('Paket Acara Anniversary');
        $homeResp->assertSee('Paket Dekorasi Eksklusif D');
        $homeResp->assertSee('150K');

        $resPageResp = $this->get(route('reservation'));
        $resPageResp->assertStatus(200);
        $resPageResp->assertSee('Paket Acara Anniversary');
        $resPageResp->assertSee('Paket Dekorasi Eksklusif D');
        $resPageResp->assertSee('150K');

        // 4. Admin updates package price & name
        $this->actingAs($admin)->put(route('admin.reservations.eventPackages.update', $pkg), [
            'category_id' => $cat->id,
            'code' => 'D',
            'name' => 'Paket Romantic VIP',
            'price' => 175000,
            'price_label' => '175K',
            'badge' => 'VIP',
            'description' => 'Paket spesial anniversary meja private',
            'highlights_text' => "Meja Private\nWhole Cake",
        ])->assertRedirect(route('admin.reservations.index', ['tab' => 'pengaturan']));

        $homeUpdated = $this->get(route('home'));
        $homeUpdated->assertSee('Paket Romantic VIP');
        $homeUpdated->assertSee('175K');

        // 5. Admin toggles inactive -> disappears from public web
        $this->actingAs($admin)->post(route('admin.reservations.eventPackages.toggle', $pkg))
            ->assertRedirect(route('admin.reservations.index', ['tab' => 'pengaturan']));
        $this->get(route('home'))->assertDontSee('Paket Romantic VIP');

        // 6. Admin deletes package and category -> removed from DB & public web
        $this->actingAs($admin)->delete(route('admin.reservations.eventPackages.destroy', $pkg))
            ->assertRedirect(route('admin.reservations.index', ['tab' => 'pengaturan']));
        $this->actingAs($admin)->delete(route('admin.reservations.eventCategories.destroy', $cat))
            ->assertRedirect(route('admin.reservations.index', ['tab' => 'pengaturan']));

        $this->assertDatabaseMissing('reservation_event_packages', ['id' => $pkg->id]);
        $this->assertDatabaseMissing('reservation_event_categories', ['id' => $cat->id]);
        $this->get(route('reservation'))->assertDontSee('Paket Acara Anniversary');
    }
}
