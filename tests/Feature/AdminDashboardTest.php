<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TEST SUITE: Admin Dashboard & Laporan Absensi
 */
class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $karyawan;
    private Shift $shift;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shift = Shift::create([
            'name'           => 'Pagi',
            'start_time'     => '08:00:00',
            'end_time'       => '16:00:00',
            'late_threshold' => '08:15:00',
        ]);

        $this->admin = User::factory()->create([
            'email' => 'admin@test.com',
            'role'  => 'admin',
        ]);

        $this->karyawan = User::factory()->create([
            'email'    => 'karyawan@test.com',
            'role'     => 'karyawan',
            'shift_id' => $this->shift->id,
        ]);
    }

    public function test_admin_dapat_akses_dashboard()
    {
        $response = $this->actingAs($this->admin)->get('/attendances/dashboard');
        $response->assertStatus(200);
    }

    public function test_karyawan_tidak_bisa_akses_dashboard_admin()
    {
        $response = $this->actingAs($this->karyawan)->get('/attendances/dashboard');
        $response->assertStatus(403);
    }

    public function test_dashboard_menampilkan_statistik_hari_ini()
    {
        Attendance::create([
            'user_id'         => $this->karyawan->id,
            'attendance_date' => today(),
            'status'          => 'hadir',
        ]);

        $response = $this->actingAs($this->admin)->get('/attendances/dashboard?period=today');
        $response->assertStatus(200);
    }

    public function test_dashboard_filter_periode_minggu()
    {
        $response = $this->actingAs($this->admin)->get('/attendances/dashboard?period=week');
        $response->assertStatus(200);
    }

    public function test_dashboard_filter_periode_bulan()
    {
        $response = $this->actingAs($this->admin)->get('/attendances/dashboard?period=month');
        $response->assertStatus(200);
    }

    public function test_admin_dapat_lihat_laporan_absensi()
    {
        Attendance::create([
            'user_id'         => $this->karyawan->id,
            'attendance_date' => today(),
            'status'          => 'hadir',
        ]);

        $response = $this->actingAs($this->admin)->get('/attendances/admin');
        $response->assertStatus(200);
    }

    public function test_laporan_mendukung_pencarian_nama()
    {
        $response = $this->actingAs($this->admin)->get('/attendances/admin?q=karyawan');
        $response->assertStatus(200);
    }

    public function test_export_pdf_bisa_diakses_admin()
    {
        $response = $this->actingAs($this->admin)->get('/attendances/export/pdf');
        $response->assertStatus(200);
    }

    public function test_export_pdf_dengan_filter_tanggal()
    {
        $start = now()->startOfMonth()->format('Y-m-d');
        $end   = now()->format('Y-m-d');

        $response = $this->actingAs($this->admin)
            ->get("/attendances/export/pdf?start_date={$start}&end_date={$end}");

        $response->assertStatus(200);
    }

    public function test_karyawan_dapat_lihat_riwayat_absensinya_sendiri()
    {
        Attendance::create([
            'user_id'         => $this->karyawan->id,
            'attendance_date' => today(),
            'status'          => 'hadir',
        ]);

        $response = $this->actingAs($this->karyawan)->get('/attendances');
        $response->assertStatus(200);
    }

    public function test_admin_diredirect_dari_halaman_absensi_karyawan()
    {
        // Admin diarahkan ke halaman laporan, bukan halaman absensi personal
        $response = $this->actingAs($this->admin)->get('/attendances');
        $response->assertRedirect(route('attendances.admin'));
    }
}
