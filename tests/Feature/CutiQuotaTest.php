<?php

namespace Tests\Feature;

use App\Models\LeaveRequest;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TEST SUITE: Logika Kuota & Cooldown Cuti
 * Validasi aturan: maks 3 hari/bulan dan cooldown 2 bulan
 */
class CutiQuotaTest extends TestCase
{
    use RefreshDatabase;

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

        $this->karyawan = User::factory()->create([
            'email'       => 'karyawan@test.com',
            'role'        => 'karyawan',
            'leave_quota' => 12,
        ]);
    }

    /**
     * Skenario: Karyawan belum pernah cuti — boleh cuti
     */
    public function test_cuti_pertama_kali_diizinkan()
    {
        $start = now()->addMonths(3)->startOfMonth()->addDays(1)->toDateString();

        $response = $this->actingAs($this->karyawan)->post('/leaves', [
            'type'       => 'cuti',
            'start_date' => $start,
            'end_date'   => $start,
            'reason'     => 'Liburan keluarga besar penting',
        ]);

        $response->assertRedirect(route('leaves.index'));
        $response->assertSessionHasNoErrors();
    }

    /**
     * Skenario: Karyawan sudah ambil 3 hari cuti bulan ini — tidak boleh tambah lagi
     */
    public function test_cuti_melebihi_3_hari_per_bulan_ditolak_di_kiosk()
    {
        $nextMonth = now()->addMonths(3);

        // Sudah ada 3 hari cuti di bulan depan
        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'status'     => 'approved',
            'start_date' => $nextMonth->copy()->startOfMonth()->addDay()->toDateString(),
            'end_date'   => $nextMonth->copy()->startOfMonth()->addDays(3)->toDateString(),
        ]);

        // Coba tambah 1 hari lagi
        $response = $this->post('/kiosk/leave', [
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'start_date' => $nextMonth->copy()->startOfMonth()->addDays(5)->toDateString(),
            'end_date'   => $nextMonth->copy()->startOfMonth()->addDays(5)->toDateString(),
            'reason'     => 'Masih butuh cuti lagi bulan ini',
        ]);

        $response->assertSessionHasErrors('type');
    }

    /**
     * Skenario: Cooldown 2 bulan — baru saja cuti bulan lalu, tidak boleh cuti bulan ini
     */
    public function test_cuti_diblokir_jika_dalam_2_bulan_cooldown_di_kiosk()
    {
        // Cuti bulan lalu (1 bulan yang lalu = dalam window 2 bulan)
        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'status'     => 'approved',
            'start_date' => now()->subMonth()->startOfMonth()->addDay()->toDateString(),
            'end_date'   => now()->subMonth()->startOfMonth()->addDay()->toDateString(),
        ]);

        // Coba cuti bulan ini
        $response = $this->post('/kiosk/leave', [
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date'   => now()->addDays(5)->toDateString(),
            'reason'     => 'Ingin cuti lagi bulan ini',
        ]);

        $response->assertSessionHasErrors('type');
    }

    /**
     * Skenario: Cuti 3+ bulan lalu — cooldown sudah selesai, boleh cuti lagi
     */
    public function test_cuti_diizinkan_setelah_cooldown_3_bulan()
    {
        // Cuti 3 bulan lalu (sudah keluar dari window 2 bulan)
        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'status'     => 'approved',
            'start_date' => now()->subMonths(3)->startOfMonth()->addDay()->toDateString(),
            'end_date'   => now()->subMonths(3)->startOfMonth()->addDay()->toDateString(),
        ]);

        // Cuti bulan depan (3+ bulan kemudian) — harus diizinkan
        $nextMonth = now()->addMonths(1);
        $response = $this->actingAs($this->karyawan)->post('/leaves', [
            'type'       => 'cuti',
            'start_date' => $nextMonth->startOfMonth()->addDays(5)->toDateString(),
            'end_date'   => $nextMonth->startOfMonth()->addDays(5)->toDateString(),
            'reason'     => 'Sudah cukup lama tidak cuti keluarga',
        ]);

        $response->assertRedirect(route('leaves.index'));
        $response->assertSessionHasNoErrors();
    }

    /**
     * Skenario: Remaining quota hitung dengan benar
     */
    public function test_remaining_quota_dihitung_dengan_benar()
    {
        $this->karyawan->update(['leave_quota' => 12]);

        // 3 hari cuti disetujui
        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'status'     => 'approved',
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date'   => now()->subDays(8)->toDateString(),
        ]);

        // 2 hari cuti disetujui
        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'status'     => 'approved',
            'start_date' => now()->subDays(100)->toDateString(),
            'end_date'   => now()->subDays(99)->toDateString(),
        ]);

        // Pending: tidak dihitung
        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'status'     => 'pending',
            'start_date' => now()->subDays(200)->toDateString(),
            'end_date'   => now()->subDays(198)->toDateString(),
        ]);

        // Quota = 12 - 3 - 2 = 7
        $this->assertEquals(7, $this->karyawan->fresh()->remainingLeaveQuota());
    }
}
