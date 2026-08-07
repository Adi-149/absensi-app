<?php

namespace Tests\Feature;

use App\Models\LeaveRequest;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KioskLeaveTest extends TestCase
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
            'name'        => 'Budi Santoso',
            'email'       => 'karyawan@test.com',
            'role'        => 'karyawan',
            'leave_quota' => 12,
        ]);
    }

    public function test_kiosk_dapat_diakses_tanpa_login()
    {
        $response = $this->get('/kiosk');
        $response->assertStatus(200);
    }

    public function test_kiosk_halaman_utama_muat_dengan_daftar_karyawan()
    {
        $response = $this->get('/kiosk');
        $response->assertStatus(200);
        // Halaman kiosk memuat nama instansi/perusahaan
        $response->assertSeeText('PT. SAMBOENG MARGO UTOMO');
    }

    private function kioskPost(array $data): \Illuminate\Testing\TestResponse
    {
        return $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->post('/kiosk/leave', $data);
    }

    public function test_submit_izin_kiosk_berhasil()
    {
        $tomorrow = now()->addDay()->format('Y-m-d');

        $response = $this->kioskPost([
            'user_id'    => $this->karyawan->id,
            'type'       => 'sakit',
            'start_date' => $tomorrow,
            'end_date'   => $tomorrow,
            'reason'     => 'Sakit demam tinggi perlu istirahat',
        ]);

        $this->assertDatabaseHas('leave_requests', [
            'user_id' => $this->karyawan->id,
            'type'    => 'sakit',
            'status'  => 'pending',
        ]);
    }

    public function test_submit_izin_kiosk_gagal_tanpa_user_id()
    {
        $tomorrow = now()->addDay()->format('Y-m-d');

        $response = $this->kioskPost([
            'type'       => 'izin',
            'start_date' => $tomorrow,
            'end_date'   => $tomorrow,
            'reason'     => 'Keperluan mendesak keluarga',
        ]);

        $response->assertSessionHasErrors('user_id');
    }

    public function test_submit_izin_kiosk_gagal_user_id_tidak_valid()
    {
        $tomorrow = now()->addDay()->format('Y-m-d');

        $response = $this->kioskPost([
            'user_id'    => 99999,
            'type'       => 'izin',
            'start_date' => $tomorrow,
            'end_date'   => $tomorrow,
            'reason'     => 'Keperluan mendesak keluarga',
        ]);

        $response->assertSessionHasErrors('user_id');
    }

    public function test_kiosk_cuti_ditolak_jika_durasi_lebih_dari_3_hari()
    {
        // start = hari-30, end = hari-34 => diffInDays=4+1=5 hari > 3 maks
        $start = now()->addDays(30)->format('Y-m-d');
        $end   = now()->addDays(34)->format('Y-m-d');

        $response = $this->kioskPost([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'start_date' => $start,
            'end_date'   => $end,
            'reason'     => 'Liburan panjang keluarga besar',
        ]);

        $response->assertSessionHasErrors('end_date');
    }

    public function test_kiosk_cuti_ditolak_jika_kuota_habis()
    {
        $this->karyawan->update(['leave_quota' => 0]);
        $start = now()->addDays(30)->format('Y-m-d');

        $response = $this->kioskPost([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'start_date' => $start,
            'end_date'   => $start,
            'reason'     => 'Keperluan penting sangat mendesak',
        ]);

        $response->assertSessionHasErrors('type');
    }

    public function test_kiosk_cuti_dibatasi_3_hari_per_bulan()
    {
        $nextMonth = now()->addMonths(1);

        LeaveRequest::factory()->create([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'status'     => 'pending',
            'start_date' => $nextMonth->copy()->startOfMonth()->addDay()->toDateString(),
            'end_date'   => $nextMonth->copy()->startOfMonth()->addDays(3)->toDateString(),
        ]);

        $response = $this->kioskPost([
            'user_id'    => $this->karyawan->id,
            'type'       => 'cuti',
            'start_date' => $nextMonth->copy()->startOfMonth()->addDays(5)->toDateString(),
            'end_date'   => $nextMonth->copy()->startOfMonth()->addDays(5)->toDateString(),
            'reason'     => 'Masih butuh cuti lagi bulan ini',
        ]);

        $response->assertSessionHasErrors('type');
    }

    public function test_kiosk_sakit_ditolak_jika_lebih_dari_7_hari()
    {
        // start = hari-1, end = hari-9 => diffInDays=8+1=9 hari > 7 maks
        $start = now()->addDay()->format('Y-m-d');
        $end   = now()->addDays(9)->format('Y-m-d');

        $response = $this->kioskPost([
            'user_id'    => $this->karyawan->id,
            'type'       => 'sakit',
            'start_date' => $start,
            'end_date'   => $end,
            'reason'     => 'Sakit berat dan perlu rawat inap lama',
        ]);

        $response->assertSessionHasErrors('end_date');
    }
}