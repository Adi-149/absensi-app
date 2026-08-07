<?php

namespace Tests\Feature;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TEST SUITE: Manajemen Shift
 */
class ShiftTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create([
            'email' => 'admin@test.com',
            'role'  => 'admin',
        ]);
    }

    public function test_admin_dapat_lihat_daftar_shift()
    {
        Shift::create([
            'name'           => 'Shift Pagi',
            'start_time'     => '08:00:00',
            'end_time'       => '16:00:00',
            'late_threshold' => '08:15:00',
        ]);

        $response = $this->actingAs($this->admin)->get('/shifts');
        $response->assertStatus(200);
        $response->assertSee('Shift Pagi');
    }

    public function test_admin_dapat_buat_shift_baru()
    {
        $response = $this->actingAs($this->admin)->post('/shifts', [
            'name'           => 'Shift Malam',
            'start_time'     => '22:00',
            'end_time'       => '06:00',
            'late_threshold' => '22:15',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('shifts', ['name' => 'Shift Malam']);
    }

    public function test_shift_name_wajib_diisi()
    {
        $response = $this->actingAs($this->admin)->post('/shifts', [
            'name'       => '',
            'start_time' => '08:00',
            'end_time'   => '16:00',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_admin_dapat_update_shift()
    {
        $shift = Shift::create([
            'name'           => 'Shift Lama',
            'start_time'     => '08:00:00',
            'end_time'       => '16:00:00',
            'late_threshold' => '08:15:00',
        ]);

        $response = $this->actingAs($this->admin)->put("/shifts/{$shift->id}", [
            'name'           => 'Shift Baru',
            'start_time'     => '09:00',
            'end_time'       => '17:00',
            'late_threshold' => '09:15',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('shifts', ['name' => 'Shift Baru']);
    }

    public function test_admin_dapat_hapus_shift()
    {
        $shift = Shift::create([
            'name'           => 'Shift Hapus',
            'start_time'     => '08:00:00',
            'end_time'       => '16:00:00',
            'late_threshold' => '08:15:00',
        ]);

        $response = $this->actingAs($this->admin)->delete("/shifts/{$shift->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('shifts', ['id' => $shift->id]);
    }

    public function test_tamu_tidak_bisa_akses_halaman_shift()
    {
        $response = $this->get('/shifts');
        $response->assertRedirect('/login');
    }
}
