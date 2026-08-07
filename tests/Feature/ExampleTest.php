<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Halaman kiosk (route /) bisa diakses tanpa login.
     * Kiosk adalah halaman publik — menampilkan UI absensi.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        // Kiosk adalah halaman publik, langsung menampilkan halaman (200)
        $response->assertStatus(200);
    }
}
