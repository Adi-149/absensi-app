<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Shift;
use App\Models\User;
use App\Services\HolidayService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Process;

class AttendanceService
{
    protected HolidayService $holidayService;

    public function __construct(HolidayService $holidayService)
    {
        $this->holidayService = $holidayService;
    }

    /**
     * Determine attendance status based on current time and shift configuration.
     *
     * @param  Shift  $shift
     * @param  string $currentTime  Format H:i
     * @return array  ['status' => string, 'message' => string]
     */
    public function determineCheckInStatus(Shift $shift, string $currentTime): array
    {
        $lateTime = $shift->late_threshold ?? $shift->start_time;

        // Alpha threshold: 1 hour after late time
        $alphaTime = Carbon::parse($lateTime)
            ->addHour()
            ->format('H:i:s');

        if ($currentTime > $alphaTime) {
            return [
                'status' => 'alpha',
                'message' => 'Check-in ditolak secara sistem karena keterlambatan melebihi 1 jam (Status: Alpha).',
            ];
        }

        if ($currentTime > $lateTime) {
            return [
                'status' => 'telat',
                'message' => 'Check-in berhasil, tetapi Anda TELAT.',
            ];
        }

        return [
            'status' => 'hadir',
            'message' => 'Check-in berhasil.',
        ];
    }

    /**
     * Validate whether a user is allowed to check out at this time.
     *
     * @param  Shift  $shift
     * @param  string $currentTime  Format H:i
     * @return string|null  Error message if not allowed, null if allowed.
     */
    public function validateCheckOut(Shift $shift, string $currentTime): ?string
    {
        $checkOutTime = $shift->end_time;

        if ($currentTime < $checkOutTime) {
            return "Anda belum boleh check-out. Check-out hanya bisa dilakukan setelah jam {$checkOutTime}.";
        }

        return null;
    }

    /**
     * Resolve the user's shift, falling back to the first available shift.
     *
     * @param  User  $user
     * @return Shift
     */
    public function resolveShift(User $user): Shift
    {
        return $user->shift ?? Shift::first();
    }

    /**
     * Process and store a base64 selfie image from the attendance form.
     *
     * @param  string|null $base64Image  The base64 encoded image string.
     * @param  string      $prefix       e.g. 'checkin' or 'checkout'
     * @param  int         $userId
     * @return string|null  The stored image path, or null if no image.
     */
    public function storeImage(?string $base64Image, string $prefix, int $userId): ?string
    {
        if (!$base64Image) {
            return null;
        }

        $imageData = str_replace('data:image/png;base64,', '', $base64Image);
        $imageData = str_replace(' ', '+', $imageData);

        $imageName = "{$prefix}_{$userId}_" . time() . '.png';
        $imagePath = 'attendance/' . $imageName;

        Storage::disk('public')->put($imagePath, base64_decode($imageData));

        return $imagePath;
    }

    /**
     * Validate if the request is coming from the allowed office network.
     */
    public function isWithinOfficeNetwork(string $requestIp): bool
    {
        $officeIp = config('app.office_ip');

        // If office IP is not set, allow all (optional, or force strict)
        if (!$officeIp) {
            return true;
        }

        return $requestIp === $officeIp;
    }

    /**
     * Check if today is a holiday.
     */
    public function isTodayHoliday(): bool
    {
        return $this->holidayService->isHolidayOrWeekend(today());
    }

    /**
     * Verify face using Python recognizer script.
     *
     * Check-in ONLY allowed when Python returns match=true explicitly.
     * Any failure (no model, wrong user, low confidence, script error) → match=false.
     *
     * @param int $userId
     * @param string|null $imagePath (Relative to storage/app/public)
     * @return array ['success' => bool, 'match' => bool, 'message' => string]
     */
    public function verifyFace(int $userId, ?string $imagePath): array
    {
        // ── Guard: no image uploaded ──────────────────────────────────────
        if (!$imagePath) {
            return [
                'success' => false,
                'match'   => false,
                'message' => 'Foto selfie tidak ditemukan. Silakan ulangi.',
            ];
        }

        // ── Guard: user must have registered face master ──────────────────
        $user = User::find($userId);
        if (!$user || !$user->face_master) {
            return [
                'success' => false,
                'match'   => false,
                'message' => 'Foto Master Wajah belum didaftarkan. Silakan hubungi Admin.',
            ];
        }

        // ── Guard: model file must exist ──────────────────────────────────
        $modelPath = storage_path('app/face_models/trainer.yml');
        if (!file_exists($modelPath)) {
            return [
                'success' => false,
                'match'   => false,
                'message' => 'Model pengenalan wajah belum dilatih. Silakan hubungi Admin untuk Sync Model.',
            ];
        }

        $pythonPath = config('app.python_path', 'python');
        $scriptPath = base_path('python_scripts/recognizer.py');

        $result = Process::env([
            'SystemRoot'     => getenv('SystemRoot') ?: 'C:\\Windows',
            'PATH'           => getenv('PATH'),
            'FACE_THRESHOLD' => (string) config('app.face_threshold', 120.0),
        ])->run([$pythonPath, $scriptPath, 'verify', (string) $userId, $imagePath]);

        // ── Guard: Python process must succeed ────────────────────────────
        if (!$result->successful()) {
            return [
                'success' => false,
                'match'   => false,
                'message' => 'Gagal menjalankan verifikasi wajah. Coba lagi atau hubungi Admin.',
            ];
        }

        $output = json_decode(trim($result->output()), true);

        // ── Guard: output must be valid JSON with success=true ────────────
        if (!is_array($output) || !($output['success'] ?? false)) {
            return [
                'success' => false,
                'match'   => false,
                'message' => $output['message'] ?? 'Respons verifikasi wajah tidak valid.',
            ];
        }

        // ── Strict: match must be explicitly true ─────────────────────────
        // Python sets match = (is_correct_user AND is_confident).
        // We do NOT fall back to true — any ambiguity is treated as rejection.
        $match = ($output['match'] ?? false) === true;

        return [
            'success'    => true,
            'match'      => $match,
            'confidence' => $output['confidence'] ?? null,
            'predicted'  => $output['predicted_id'] ?? null,
            'message'    => $output['message'] ?? ($match ? 'Wajah dikenali.' : 'Wajah tidak cocok.'),
        ];
    }

    /**
     * Identify who the person in the image is (kiosk mode — no user_id input needed).
     * Returns user_id if the face is recognized with sufficient confidence.
     *
     * @param string|null $imagePath (Relative to storage/app/public)
     * @return array ['success' => bool, 'match' => bool, 'user_id' => int|null, 'confidence' => float|null, 'message' => string]
     */
    public function identifyFace(?string $imagePath): array
    {
        if (!$imagePath) {
            return [
                'success' => false,
                'match'   => false,
                'user_id' => null,
                'message' => 'Foto selfie tidak ditemukan. Silakan ulangi.',
            ];
        }

        $modelPath = storage_path('app/face_models/trainer.yml');
        if (!file_exists($modelPath)) {
            return [
                'success' => false,
                'match'   => false,
                'user_id' => null,
                'message' => 'Model pengenalan wajah belum dilatih. Hubungi Admin.',
            ];
        }

        $pythonPath = config('app.python_path', 'python');
        $scriptPath = base_path('python_scripts/recognizer.py');

        $result = Process::env([
            'SystemRoot'     => getenv('SystemRoot') ?: 'C:\\Windows',
            'PATH'           => getenv('PATH'),
            'FACE_THRESHOLD' => (string) config('app.face_threshold', 120.0),
        ])->run([$pythonPath, $scriptPath, 'identify', $imagePath]);

        if (!$result->successful()) {
            return [
                'success' => false,
                'match'   => false,
                'user_id' => null,
                'message' => 'Gagal menjalankan verifikasi wajah. Coba lagi atau hubungi Admin.',
            ];
        }

        $output = json_decode(trim($result->output()), true);

        if (!is_array($output) || !($output['success'] ?? false)) {
            return [
                'success' => false,
                'match'   => false,
                'user_id' => null,
                'message' => $output['message'] ?? 'Respons verifikasi wajah tidak valid.',
            ];
        }

        $match = ($output['match'] ?? false) === true;

        return [
            'success'    => true,
            'match'      => $match,
            'user_id'    => $match ? ($output['user_id'] ?? null) : null,
            'confidence' => $output['confidence'] ?? null,
            'message'    => $output['message'] ?? ($match ? 'Wajah dikenali.' : 'Wajah tidak dikenali.'),
        ];
    }
}
