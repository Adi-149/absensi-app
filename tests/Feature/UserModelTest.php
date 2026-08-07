<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TEST SUITE: Model User — relasi dan metode bisnis
 */
class UserModelTest extends TestCase
{
    use RefreshDatabase;

    private User $karyawan;

    protected function setUp(): void
    {
        parent::setUp();

        $shift = Shift::create([
            'name'           => 'Pagi',
            'start_time'     => '08:00:00',
            'end_time'       => '16:00:00',
            'late_threshold' => '08:15:00',
        ]);

        $this->karyawan = User::factory()->create([
            'role'        => 'karyawan',
            'shift_id'    => $shift->id,
            'leave_quota' => 12,
        ]);
    }

    public function test_user_is_admin_return_false_untuk_karyawan()
    {
        $this->assertFalse($this->karyawan->isAdmin());
    }

    public function test_user_is_admin_return_true_untuk_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->assertTrue($admin->isAdmin());
    }

    public function test_relasi_attendances_berfungsi()
    {
        Attendance::create([
            'user_id'         => $this->karyawan->id,
            'attendance_date' => today(),
            'status'          => 'hadir',
        ]);

        $this->assertCount(1, $this->karyawan->attendances);
    }

    public function test_relasi_leave_requests_berfungsi()
    {
        LeaveRequest::factory()->create(['user_id' => $this->karyawan->id, 'type' => 'sakit', 'status' => 'pending']);

        $this->assertCount(1, $this->karyawan->leaveRequests);
    }

    public function test_relasi_shift_berfungsi()
    {
        $this->assertNotNull($this->karyawan->shift);
        $this->assertEquals('Pagi', $this->karyawan->shift->name);
    }

    public function test_remaining_leave_quota_default_penuh()
    {
        $this->assertEquals(12, $this->karyawan->remainingLeaveQuota());
    }

    public function test_remaining_leave_quota_nol_jika_semua_terpakai()
    {
        $this->karyawan->update(['leave_quota' => 3]);

        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'status'     => 'approved',
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date'   => now()->subDays(3)->toDateString(), // 3 hari
        ]);

        $this->assertEquals(0, $this->karyawan->fresh()->remainingLeaveQuota());
    }

    public function test_remaining_leave_quota_tidak_negatif()
    {
        $this->karyawan->update(['leave_quota' => 2]);

        // Entah bagaimana 3 hari cuti disetujui
        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'status'     => 'approved',
            'start_date' => now()->subDays(5)->toDateString(),
            'end_date'   => now()->subDays(3)->toDateString(), // 3 hari
        ]);

        $remaining = $this->karyawan->fresh()->remainingLeaveQuota();
        $this->assertGreaterThanOrEqual(0, $remaining);
    }

    public function test_seeder_8_user_tersimpan_di_database()
    {
        // 8 user dibuat langsung
        $names = ['Budi', 'Cahya', 'Dewi', 'Eka', 'Fitri', 'Gilang', 'Hana', 'Irfan'];
        foreach ($names as $name) {
            User::factory()->create(['name' => $name, 'role' => 'karyawan']);
        }

        // Verifikasi semua ada
        foreach ($names as $name) {
            $this->assertDatabaseHas('users', ['name' => $name, 'role' => 'karyawan']);
        }
    }
}
