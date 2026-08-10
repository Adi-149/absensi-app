<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Shift;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KioskFaceCheckInTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_simulasi_absensi_nyata_faris()
    {
        // 1. Setup shift default
        $shift = Shift::create([
            'name' => 'Default',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'late_threshold' => '08:15:00'
        ]);

        // 2. Setup user Faris
        $faris = User::create([
            'name' => 'Faris',
            'email' => 'faris@example.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
            'shift_id' => $shift->id,
            'face_master' => 'faces/user_3/sample_1.png'
        ]);

        // Mock gambar selfie base64
        $base64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

        // Mock AttendanceService/recognizer jika diperlukan, tapi controller memanggil shell python.
        // Agar python recognizer tidak error karena file image dummy, kita mock python script.
        // Namun cara paling elegan adalah mock output service. Untuk menyederhanakan, kita gunakan mock service di test ini:
        $mockResult = [
            'success' => true,
            'match' => true,
            'user_id' => $faris->id,
            'confidence' => 45.0,
            'message' => 'Wajah terdeteksi sebagai Faris'
        ];

        $attendanceServiceMock = \Mockery::mock(\App\Services\AttendanceService::class);
        $attendanceServiceMock->shouldReceive('storeImage')->andReturn('faces/user_3/temp_checkin.png');
        $attendanceServiceMock->shouldReceive('identifyFace')->andReturn($mockResult);
        $attendanceServiceMock->shouldReceive('resolveShift')->andReturn($shift);
        $attendanceServiceMock->shouldReceive('determineCheckInStatus')->andReturn([
            'status' => 'hadir',
            'message' => 'Check-in berhasil.'
        ]);

        $this->app->instance(\App\Services\AttendanceService::class, $attendanceServiceMock);

        // 3. Kirim request POST ke Kiosk Check-In
        $response = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
                         ->postJson('/kiosk/check-in', [
                             'image' => $base64Image
                         ]);

        $response->assertStatus(200);
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('user_name', 'Faris');
    }
}