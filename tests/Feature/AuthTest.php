<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TEST SUITE: Autentikasi
 * Fitur: Login, Logout, Redirect berdasarkan role
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'name'     => 'Admin Test',
            'email'    => 'admin@test.com',
            'password' => bcrypt('sandi1234'),
            'role'     => 'admin',
        ]);
    }

    private function createKaryawan(array $attrs = []): User
    {
        return User::factory()->create(array_merge([
            'name'     => 'Karyawan Test',
            'email'    => 'karyawan@test.com',
            'password' => bcrypt('sandi1234'),
            'role'     => 'karyawan',
        ], $attrs));
    }

    /** @test */
    public function halaman_login_dapat_diakses()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /** @test */
    public function login_berhasil_dengan_kredensial_valid()
    {
        $admin = $this->createAdmin();

        $response = $this->post('/login', [
            'email'    => 'admin@test.com',
            'password' => 'sandi1234',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect();
    }

    /** @test */
    public function login_gagal_dengan_password_salah()
    {
        $this->createAdmin();

        $response = $this->post('/login', [
            'email'    => 'admin@test.com',
            'password' => 'wrongpassword',
        ]);

        $this->assertGuest();
    }

    /** @test */
    public function login_gagal_dengan_email_tidak_terdaftar()
    {
        $response = $this->post('/login', [
            'email'    => 'notexist@test.com',
            'password' => 'sandi1234',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors();
    }

    /** @test */
    public function admin_diredirect_ke_dashboard_setelah_login()
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
             ->get('/dashboard')
             ->assertRedirect(route('attendances.dashboard'));
    }

    /** @test */
    public function logout_berhasil()
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
             ->post('/logout')
             ->assertRedirect();

        $this->assertGuest();
    }

    /** @test */
    public function halaman_terproteksi_redirect_ke_login_jika_belum_login()
    {
        $this->get('/attendances')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
        $this->get('/leaves')->assertRedirect('/login');
    }
}
