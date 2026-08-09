<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Shift;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KioskFaceCheckInTest extends TestCase
{
    // Kita tidak gunakan RefreshDatabase agar database asli (yang berisi user Faris) tidak terhapus selama pengetesan ini
    
    public function test_simulasi_absensi_nyata_faris()
    {
        // 1. Dapatkan user Faris dari database asli
        $faris = User::where('name', 'like', '%faris%')->first();
        
        if (!$faris) {
            $this->markTestSkipped('User Faris tidak ditemukan di database asli.');
        }

        // Pastikan shift default ada untuk keperluan absensi
        if (Shift::count() === 0) {
            Shift::create([
                'name' => 'Default',
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'late_threshold' => '08:15:00'
            ]);
        }

        // 2. Load file sample_1.png asli milik Faris
        $imgPath = base_path('storage/app/public/faces/user_3/sample_1.png');
        if (!file_exists($imgPath)) {
            $this->markTestSkipped('File sample_1.png Faris tidak ada di path storage.');
        }

        $imgData = base64_encode(file_get_contents($imgPath));
        $base64Image = 'data:image/png;base64,' . $imgData;

        echo "\n=== PENGETESAN DAN SIMULASI WAJAH ASLI FARIS ===\n";
        echo "Nama Karyawan: " . $faris->name . "\n";
        echo "Email: " . $faris->email . "\n";
        echo "Lokasi File Wajah: " . $imgPath . "\n";

        // 3. Kirim request POST ke Kiosk Check-In
        $response = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
                         ->postJson('/kiosk/check-in', [
                             'image' => $base64Image
                         ]);

        echo "STATUS RESPONSE: " . $response->getStatusCode() . "\n";
        echo "BODY RESPONSE:\n";
        echo json_encode($response->json(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";

        // Cek apakah response sukses absensi
        $response->assertStatus(200);
        $this->assertTrue($response->json('success'));
        $this->assertEquals('Faris', $response->json('user_name'));
    }
}