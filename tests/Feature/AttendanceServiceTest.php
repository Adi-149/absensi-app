<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Shift;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TEST SUITE: AttendanceService — logika bisnis absensi
 */
class AttendanceServiceTest extends TestCase
{
    use RefreshDatabase;

    private AttendanceService $service;
    private Shift $shift;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(AttendanceService::class);

        $this->shift = Shift::create([
            'name'            => 'Shift Pagi',
            'start_time'      => '08:00:00',
            'end_time'        => '16:00:00',
            'late_threshold'  => '08:15:00',
        ]);
    }

    public function test_status_hadir_jika_tepat_waktu()
    {
        $result = $this->service->determineCheckInStatus($this->shift, '07:55:00');
        $this->assertEquals('hadir', $result['status']);
    }

    public function test_status_hadir_di_batas_akhir_on_time()
    {
        $result = $this->service->determineCheckInStatus($this->shift, '08:14:59');
        $this->assertEquals('hadir', $result['status']);
    }

    public function test_status_telat_jika_melewati_threshold()
    {
        $result = $this->service->determineCheckInStatus($this->shift, '08:16:00');
        $this->assertEquals('telat', $result['status']);
    }

    public function test_status_alpha_jika_lebih_dari_1_jam_setelah_threshold()
    {
        $result = $this->service->determineCheckInStatus($this->shift, '09:20:00');
        $this->assertEquals('alpha', $result['status']);
    }

    public function test_checkout_diizinkan_setelah_jam_selesai()
    {
        $error = $this->service->validateCheckOut($this->shift, '16:01:00');
        $this->assertNull($error);
    }

    public function test_checkout_ditolak_sebelum_jam_selesai()
    {
        $error = $this->service->validateCheckOut($this->shift, '15:59:00');
        $this->assertNotNull($error);
        $this->assertStringContainsString('16:00:00', $error);
    }

    public function test_checkout_ditolak_tepat_di_batas_sebelumnya()
    {
        $error = $this->service->validateCheckOut($this->shift, '15:00:00');
        $this->assertNotNull($error);
    }

    public function test_resolve_shift_pakai_shift_user_jika_ada()
    {
        $user = User::factory()->create(['role' => 'karyawan', 'shift_id' => $this->shift->id]);
        $resolved = $this->service->resolveShift($user);
        $this->assertEquals($this->shift->id, $resolved->id);
    }

    public function test_resolve_shift_pakai_shift_pertama_jika_user_tidak_punya_shift()
    {
        $user = User::factory()->create(['role' => 'karyawan', 'shift_id' => null]);
        $resolved = $this->service->resolveShift($user);
        $this->assertEquals($this->shift->id, $resolved->id);
    }

    public function test_store_image_mengembalikan_null_jika_tidak_ada_gambar()
    {
        $result = $this->service->storeImage(null, 'checkin', 1);
        $this->assertNull($result);
    }

    public function test_is_within_office_network_tanpa_config_selalu_true()
    {
        // Jika office_ip tidak di-set, semua IP diterima
        config(['app.office_ip' => null]);
        $result = $this->service->isWithinOfficeNetwork('192.168.1.100');
        $this->assertTrue($result);
    }

    public function test_is_within_office_network_validasi_ip_benar()
    {
        config(['app.office_ip' => '192.168.1.1']);
        $this->assertTrue($this->service->isWithinOfficeNetwork('192.168.1.1'));
        $this->assertFalse($this->service->isWithinOfficeNetwork('10.0.0.1'));
    }

    public function test_verify_face_gagal_jika_user_tidak_punya_face_master()
    {
        $user = User::factory()->create(['role' => 'karyawan', 'face_master' => null]);

        $result = $this->service->verifyFace($user->id, 'some/path.png');

        $this->assertFalse($result['match']);
        $this->assertStringContainsString('Foto Master Wajah', $result['message']);
    }

    public function test_verify_face_gagal_jika_tidak_ada_image_path()
    {
        $user = User::factory()->create(['role' => 'karyawan']);

        $result = $this->service->verifyFace($user->id, null);

        $this->assertFalse($result['match']);
    }

    public function test_identify_face_gagal_jika_tidak_ada_image()
    {
        $result = $this->service->identifyFace(null);
        $this->assertFalse($result['match']);
        $this->assertNull($result['user_id']);
    }
}
