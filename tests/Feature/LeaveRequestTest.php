<?php

namespace Tests\Feature;

use App\Models\LeaveRequest;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $karyawan;

    protected function setUp(): void
    {
        parent::setUp();

        Shift::create([
            'name'           => 'Pagi',
            'start_time'     => '08:00:00',
            'end_time'       => '16:00:00',
            'late_threshold' => '08:15:00',
        ]);

        $this->admin = User::factory()->create([
            'email'       => 'admin@test.com',
            'role'        => 'admin',
            'password'    => bcrypt('sandi1234'),
            'leave_quota' => 12,
        ]);

        $this->karyawan = User::factory()->create([
            'email'       => 'karyawan@test.com',
            'role'        => 'karyawan',
            'password'    => bcrypt('sandi1234'),
            'leave_quota' => 12,
        ]);
    }

    public function test_halaman_pengajuan_izin_dapat_diakses_karyawan()
    {
        $response = $this->actingAs($this->karyawan)->get('/leaves/create');
        $response->assertStatus(200);
    }

    public function test_karyawan_dapat_melihat_riwayat_pengajuannya()
    {
        LeaveRequest::factory()->create(['user_id' => $this->karyawan->id, 'type' => 'izin', 'status' => 'pending']);
        $response = $this->actingAs($this->karyawan)->get('/leaves');
        $response->assertStatus(200);
    }

    public function test_karyawan_dapat_submit_izin_sakit()
    {
        $tomorrow = now()->addDays(1)->format('Y-m-d');

        $response = $this->actingAs($this->karyawan)->post('/leaves', [
            'type'       => 'sakit',
            'start_date' => $tomorrow,
            'end_date'   => $tomorrow,
            'reason'     => 'Demam dan batuk parah, perlu istirahat',
        ]);

        $response->assertRedirect(route('leaves.index'));
        $this->assertDatabaseHas('leave_requests', [
            'user_id' => $this->karyawan->id,
            'type'    => 'sakit',
            'status'  => 'pending',
        ]);
    }

    public function test_karyawan_dapat_submit_izin_biasa()
    {
        $tomorrow = now()->addDays(1)->format('Y-m-d');

        $response = $this->actingAs($this->karyawan)->post('/leaves', [
            'type'       => 'izin',
            'start_date' => $tomorrow,
            'end_date'   => $tomorrow,
            'reason'     => 'Ada keperluan keluarga mendesak hari ini',
        ]);

        $response->assertRedirect(route('leaves.index'));
    }

    public function test_sakit_maksimal_7_hari()
    {
        // start = hari-1, end = hari-8 => 8 hari > 7 maks
        $start = now()->addDay()->format('Y-m-d');
        $end   = now()->addDays(8)->format('Y-m-d');

        $response = $this->actingAs($this->karyawan)->post('/leaves', [
            'type'       => 'sakit',
            'start_date' => $start,
            'end_date'   => $end,
            'reason'     => 'Sakit lebih dari seminggu',
        ]);

        $response->assertSessionHasErrors('end_date');
    }

    public function test_cuti_maksimal_3_hari_per_permohonan()
    {
        // start = hari-30, end = hari-34 => 5 hari > 3 maks per permohonan
        $start = now()->addDays(30)->format('Y-m-d');
        $end   = now()->addDays(34)->format('Y-m-d');

        $response = $this->actingAs($this->karyawan)->post('/leaves', [
            'type'       => 'cuti',
            'start_date' => $start,
            'end_date'   => $end,
            'reason'     => 'Liburan keluarga panjang',
        ]);

        $response->assertSessionHasErrors('end_date');
    }

    public function test_validasi_reason_minimum_10_karakter()
    {
        $tomorrow = now()->addDay()->format('Y-m-d');

        $response = $this->actingAs($this->karyawan)->post('/leaves', [
            'type'       => 'izin',
            'start_date' => $tomorrow,
            'end_date'   => $tomorrow,
            'reason'     => 'Singkat',
        ]);

        $response->assertSessionHasErrors('reason');
    }

    public function test_end_date_tidak_boleh_sebelum_start_date()
    {
        $start = now()->addDays(5)->format('Y-m-d');
        $end   = now()->addDays(3)->format('Y-m-d');

        $response = $this->actingAs($this->karyawan)->post('/leaves', [
            'type'       => 'izin',
            'start_date' => $start,
            'end_date'   => $end,
            'reason'     => 'Keperluan keluarga mendesak',
        ]);

        $response->assertSessionHasErrors('end_date');
    }

    public function test_start_date_tidak_boleh_di_masa_lalu()
    {
        $yesterday = now()->subDay()->format('Y-m-d');

        $response = $this->actingAs($this->karyawan)->post('/leaves', [
            'type'       => 'izin',
            'start_date' => $yesterday,
            'end_date'   => $yesterday,
            'reason'     => 'Keperluan keluarga mendesak',
        ]);

        $response->assertSessionHasErrors('start_date');
    }

    public function test_cuti_ditolak_jika_kuota_tidak_cukup()
    {
        $this->karyawan->update(['leave_quota' => 0]);
        $start = now()->addDays(30)->format('Y-m-d');
        $end   = now()->addDays(30)->format('Y-m-d');

        $response = $this->actingAs($this->karyawan)->post('/leaves', [
            'type'       => 'cuti',
            'start_date' => $start,
            'end_date'   => $end,
            'reason'     => 'Liburan keluarga penting sekali',
        ]);

        $response->assertSessionHasErrors('type');
    }

    public function test_admin_dapat_lihat_semua_pengajuan()
    {
        LeaveRequest::factory()->create(['user_id' => $this->karyawan->id, 'type' => 'izin', 'status' => 'pending']);
        $response = $this->actingAs($this->admin)->get('/leaves/admin/list');
        $response->assertStatus(200);
    }

    public function test_admin_dapat_approve_pengajuan()
    {
        $leave = LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'izin',
            'status'     => 'pending',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date'   => now()->addDays(5)->toDateString(),
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/leaves/{$leave->id}/approve", ['admin_note' => null]);

        $response->assertRedirect(route('leaves.admin-list'));
        $this->assertDatabaseHas('leave_requests', [
            'id'     => $leave->id,
            'status' => 'approved',
        ]);
    }

    public function test_admin_dapat_reject_pengajuan()
    {
        $leave = LeaveRequest::factory()->create([
            'user_id' => $this->karyawan->id,
            'type'    => 'izin',
            'status'  => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/leaves/{$leave->id}/reject", ['admin_note' => 'Tidak ada pengganti yang tersedia']);

        $response->assertRedirect(route('leaves.admin-list'));
        $this->assertDatabaseHas('leave_requests', [
            'id'     => $leave->id,
            'status' => 'rejected',
        ]);
    }

    public function test_reject_wajib_sertakan_admin_note()
    {
        $leave = LeaveRequest::factory()->create([
            'user_id' => $this->karyawan->id,
            'type'    => 'izin',
            'status'  => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/leaves/{$leave->id}/reject", ['admin_note' => '']);

        $response->assertSessionHasErrors('admin_note');
    }

    public function test_karyawan_tidak_bisa_approve_pengajuan()
    {
        $leave = LeaveRequest::factory()->create([
            'user_id' => $this->karyawan->id,
            'type'    => 'izin',
            'status'  => 'pending',
        ]);

        $response = $this->actingAs($this->karyawan)
            ->post("/leaves/{$leave->id}/approve");

        $response->assertStatus(403);
    }

    public function test_remaining_leave_quota_berkurang_setelah_cuti_disetujui()
    {
        $this->karyawan->update(['leave_quota' => 12]);

        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'status'     => 'approved',
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date'   => now()->subDays(8)->toDateString(),
        ]);

        $this->assertEquals(9, $this->karyawan->fresh()->remainingLeaveQuota());
    }

    public function test_izin_sakit_tidak_mengurangi_kuota_cuti()
    {
        $this->karyawan->update(['leave_quota' => 12]);

        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'sakit',
            'status'     => 'approved',
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date'   => now()->subDays(3)->toDateString(),
        ]);

        $this->assertEquals(12, $this->karyawan->fresh()->remainingLeaveQuota());
    }
}