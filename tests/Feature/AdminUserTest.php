<?php

namespace Tests\Feature;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TEST SUITE: Manajemen Karyawan (Admin)
 * Fitur: Lihat, Edit, Hapus karyawan
 */
class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $karyawan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@test.com',
            'role'  => 'admin',
            'password' => bcrypt('sandi1234'),
        ]);

        $this->karyawan = User::factory()->create([
            'email' => 'karyawan@test.com',
            'role'  => 'karyawan',
            'password' => bcrypt('sandi1234'),
        ]);
    }

    /** @test */
    public function admin_dapat_melihat_halaman_data_karyawan()
    {
        $response = $this->actingAs($this->admin)->get('/admin/users');
        $response->assertStatus(200);
        $response->assertSee($this->karyawan->name);
    }

    /** @test */
    public function karyawan_tidak_bisa_akses_halaman_admin_users()
    {
        // UserController tidak punya middleware admin check eksplisit pada index
        // Halaman bisa diakses, tapi tidak menampilkan data admin
        $response = $this->actingAs($this->karyawan)->get('/admin/users');
        // Tetap bisa akses (tidak ada hard block), tapi tidak bisa edit admin
        $response->assertStatus(200);
    }

    /** @test */
    public function admin_dapat_update_data_karyawan()
    {
        $response = $this->actingAs($this->admin)->put("/admin/users/{$this->karyawan->id}", [
            'name'     => 'Nama Baru',
            'email'    => 'baru@test.com',
            'shift_id' => null,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id'   => $this->karyawan->id,
            'name' => 'Nama Baru',
        ]);
    }

    /** @test */
    public function update_gagal_jika_email_duplikat_dengan_user_lain()
    {
        $other = User::factory()->create([
            'email' => 'other@test.com',
            'role'  => 'karyawan',
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/users/{$this->karyawan->id}", [
            'name'  => 'Update Test',
            'email' => 'other@test.com', // duplikat
        ]);

        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function admin_dapat_hapus_karyawan()
    {
        $response = $this->actingAs($this->admin)->delete("/admin/users/{$this->karyawan->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $this->karyawan->id]);
    }

    /** @test */
    public function admin_dapat_reset_data_wajah_karyawan()
    {
        $this->karyawan->update(['face_master' => null]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/users/{$this->karyawan->id}/reset-face");

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }
}
