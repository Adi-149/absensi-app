<?php

namespace App\Http\Controllers;

use App\Exports\AttendancesExport;
use App\Models\Attendance;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    protected AttendanceService $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }
    public function index(Request $request)
    {
        $user = Auth::user();
        $today = today();

        if ($user->isAdmin()) {
            return redirect()->route('attendances.admin');
        }

        $attendances = $user->attendances()->latest('attendance_date')->paginate(15);
        $attendanceToday = $user->attendances()->where('attendance_date', $today)->first();

        return view('attendances.index', compact('attendances', 'attendanceToday', 'today'));
    }

    public function checkIn(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            if ($request->ajax()) return response()->json(['success' => false, 'message' => 'Admin tidak diperbolehkan melakukan absensi.'], 403);
            return redirect()->back()->with('error', 'Admin tidak diperbolehkan melakukan absensi.');
        }

        // Network Validation
        if (!$this->attendanceService->isWithinOfficeNetwork($request->ip())) {
            if ($request->ajax()) return response()->json(['success' => false, 'message' => 'Anda harus terhubung ke Wi-Fi Kantor untuk melakukan absensi.'], 403);
            return redirect()->back()->with('error', 'Anda harus terhubung ke Wi-Fi Kantor untuk melakukan absensi.');
        }

        $today = today();
        $now = now();
        $currentTime = $now->format('H:i:s');
        
        $shift = $this->attendanceService->resolveShift($user);
        $statusInfo = $this->attendanceService->determineCheckInStatus($shift, $currentTime);

        // Cek apakah sudah check-in hari ini
        $attendance = Attendance::where('user_id', $user->id)
                                ->where('attendance_date', $today)
                                ->first();

        if ($attendance && $attendance->time_in) {
            if ($request->ajax()) return response()->json(['success' => false, 'message' => 'Anda sudah melakukan check-in hari ini.'], 422);
            return redirect()->route('attendances.index')->with('warning', 'Anda sudah melakukan check-in hari ini.');
        }

        // Jika belum ada record, buat baru — tandai sebagai 'baru dibuat'
        $newlyCreated = false;
        if (!$attendance) {
            $attendance = Attendance::create([
                'user_id'         => $user->id,
                'attendance_date' => $today,
                'status'          => 'hadir',
            ]);
            $newlyCreated = true;
        }

        // Handle Image Upload via Service
        $imagePath = $this->attendanceService->storeImage($request->input('image'), 'checkin', $user->id);

        // Face Recognition Verification — STRICT: harus match=true
        $faceResult = $this->attendanceService->verifyFace($user->id, $imagePath);
        if (!$faceResult['match']) {
            // Rollback: hapus foto yang sudah diupload
            if ($imagePath) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($imagePath);
            }
            // Rollback: hapus record attendance yang baru dibuat (bukan yang sudah lama)
            if ($newlyCreated) {
                $attendance->delete();
            }
            $errorMsg = $faceResult['message'] ?? 'Wajah tidak cocok atau tidak terdeteksi. Silakan coba lagi.';
            if ($request->ajax()) return response()->json(['success' => false, 'message' => $errorMsg, 'confidence' => $faceResult['confidence'] ?? null], 422);
            return redirect()->route('attendances.index')->with('error', $errorMsg);
        }

        $attendance->update([
            'time_in'    => $now,
            'status'     => $statusInfo['status'],
            'image_in'   => $imagePath,
            'ip_address' => $request->ip(),
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success'         => true,
                'message'         => $statusInfo['message'],
                'status'          => $statusInfo['status'],
                'time_in'         => $now->format('H:i:s'),
                'attendance_date' => $today->format('d M Y'),
            ]);
        }

        return redirect()->route('attendances.index')->with('success', $statusInfo['message']);
    }

    public function checkOut(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            if ($request->ajax()) return response()->json(['success' => false, 'message' => 'Admin tidak diperbolehkan melakukan absensi.'], 403);
            return redirect()->back()->with('error', 'Admin tidak diperbolehkan melakukan absensi.');
        }

        // Network Validation
        if (!$this->attendanceService->isWithinOfficeNetwork($request->ip())) {
            if ($request->ajax()) return response()->json(['success' => false, 'message' => 'Anda harus terhubung ke Wi-Fi Kantor untuk melakukan absensi.'], 403);
            return redirect()->back()->with('error', 'Anda harus terhubung ke Wi-Fi Kantor untuk melakukan absensi.');
        }

        $today = today();
        $now = now();
        $currentTime = $now->format('H:i:s');
        
        $shift = $this->attendanceService->resolveShift($user);
        $checkoutError = $this->attendanceService->validateCheckOut($shift, $currentTime);

        if ($checkoutError) {
            if ($request->ajax()) return response()->json(['success' => false, 'message' => $checkoutError], 422);
            return redirect()->route('attendances.index')->with('error', $checkoutError);
        }

        $attendance = Attendance::where('user_id', $user->id)->where('attendance_date', $today)->first();

        if (!$attendance || !$attendance->time_in) {
            if ($request->ajax()) return response()->json(['success' => false, 'message' => 'Silakan check-in terlebih dahulu.'], 422);
            return redirect()->route('attendances.index')->with('error', 'Silakan check-in terlebih dahulu.');
        }

        if ($attendance->time_out) {
            if ($request->ajax()) return response()->json(['success' => false, 'message' => 'Anda sudah melakukan check-out hari ini.'], 422);
            return redirect()->route('attendances.index')->with('warning', 'Anda sudah melakukan check-out hari ini.');
        }

        // Handle Image Upload via Service
        $imagePath = $this->attendanceService->storeImage($request->input('image'), 'checkout', $user->id);

        // Face Recognition Verification — STRICT: harus match=true
        $faceResult = $this->attendanceService->verifyFace($user->id, $imagePath);
        if (!$faceResult['match']) {
            // Rollback: hapus foto yang sudah diupload
            if ($imagePath) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($imagePath);
            }
            $errorMsg = $faceResult['message'] ?? 'Wajah tidak cocok atau tidak terdeteksi. Silakan coba lagi.';
            if ($request->ajax()) return response()->json(['success' => false, 'message' => $errorMsg, 'confidence' => $faceResult['confidence'] ?? null], 422);
            return redirect()->route('attendances.index')->with('error', $errorMsg);
        }

        $attendance->update([
            'time_out'   => $now,
            'image_out'  => $imagePath,
            'ip_address' => $request->ip(),
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success'  => true,
                'message'  => 'Check-out berhasil.',
                'time_out' => $now->format('H:i:s'),
            ]);
        }

        return redirect()->route('attendances.index')->with('success', 'Check-out berhasil.');
    }

    public function adminReport(Request $request)
    {
        $attendances = Attendance::with('user')
            ->when($request->input('q'), function ($query, $q) {
                $query->whereHas('user', fn($q2) => $q2->where('name', 'like', "%{$q}%"));
            })
            ->latest('attendance_date')
            ->paginate(20);

        return view('attendances.admin', compact('attendances'));
    }

    public function adminDashboard(Request $request)
    {
        // Only admin can access
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $period = $request->input('period', 'today'); // today, week, month
        $today = today();

        // Calculate date range based on period
        if ($period === 'week') {
            $startDate = $today->copy()->startOfWeek();
            $endDate = $today->copy()->endOfWeek();
        } elseif ($period === 'month') {
            $startDate = $today->copy()->startOfMonth();
            $endDate = $today->copy()->endOfMonth();
        } else {
            $startDate = $today;
            $endDate = $today;
        }

        // Get all users for context
        $totalUsers = \App\Models\User::where('role', 'karyawan')->count();

        // Statistics query
        $statsQuery = Attendance::whereBetween('attendance_date', [$startDate, $endDate]);

        // Count by status
        $stats = [
            'hadir' => (clone $statsQuery)->where('status', 'hadir')->count(),
            'sakit' => (clone $statsQuery)->where('status', 'sakit')->count(),
            'izin' => (clone $statsQuery)->where('status', 'izin')->count(),
            'alpha' => (clone $statsQuery)->where('status', 'alpha')->count(),
        ];

        // Daily breakdown for chart (only for week/month)
        $dailyStats = [];
        if ($period !== 'today') {
            $currentDate = $startDate->copy();
            while ($currentDate <= $endDate) {
                $dayStats = Attendance::whereDate('attendance_date', $currentDate)
                    ->selectRaw('status, COUNT(*) as count')
                    ->groupBy('status')
                    ->get()
                    ->pluck('count', 'status')
                    ->toArray();

                $dailyStats[] = [
                    'date' => $currentDate->format('Y-m-d'),
                    'displayDate' => $currentDate->format('d M'),
                    'hadir' => $dayStats['hadir'] ?? 0,
                    'sakit' => $dayStats['sakit'] ?? 0,
                    'izin' => $dayStats['izin'] ?? 0,
                    'alpha' => $dayStats['alpha'] ?? 0,
                ];

                $currentDate->addDay();
            }
        }

        // Top employees (most present)
        $topEmployees = Attendance::where('status', 'hadir')
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->with('user')
            ->selectRaw('user_id, COUNT(*) as hadir_count')
            ->groupBy('user_id')
            ->orderByDesc('hadir_count')
            ->limit(5)
            ->get();

        // Bottom employees (most absent)
        $bottomEmployees = Attendance::where('status', 'alpha')
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->with('user')
            ->selectRaw('user_id, COUNT(*) as alpha_count')
            ->groupBy('user_id')
            ->orderByDesc('alpha_count')
            ->limit(5)
            ->get();

        // Most late employees
        $mostLateEmployees = Attendance::where('status', 'telat')
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->with('user')
            ->selectRaw('user_id, COUNT(*) as late_count')
            ->groupBy('user_id')
            ->orderByDesc('late_count')
            ->limit(5)
            ->get();

        return view('attendances.dashboard', compact(
            'period',
            'stats',
            'dailyStats',
            'totalUsers',
            'topEmployees',
            'bottomEmployees',
            'mostLateEmployees',
            'startDate',
            'endDate',
            'today'
        ));
    }



    public function exportPDF(Request $request)
    {
        $startDate = Carbon::parse($request->input('start_date', today()->startOfMonth()));
        $endDate = Carbon::parse($request->input('end_date', today()));
        $userId = $request->input('user_id', null);

        $query = Attendance::with('user')
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->orderBy('attendance_date', 'desc');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $attendances = $query->get();
        $user = Auth::user();

        return view('attendances.export-pdf', compact('attendances', 'startDate', 'endDate', 'user'));
    }
    /**
     * Enroll single photo (LEGACY — admin enroll 1 foto).
     * Masih dipertahankan untuk kompatibilitas.
     */
    public function enrollFace(Request $request, \App\Models\User $user)
    {
        $request->validate(['image' => 'required']);

        $imagePath = $this->attendanceService->storeImage($request->image, 'faces/user', $user->id);
        $newPath   = "faces/user_{$user->id}.png";
        \Illuminate\Support\Facades\Storage::disk('public')->move($imagePath, $newPath);
        $user->update(['face_master' => $newPath]);

        return redirect()->back()->with('success', 'Foto master wajah disimpan. Jangan lupa Sync Model.');
    }

    /**
     * Enroll satu foto dari wizard 5-langkah (admin enroll karyawan).
     * Body JSON: { image: base64, sample_index: 1..5, user_id: int }
     */
    public function enrollFaceMulti(Request $request, \App\Models\User $user)
    {
        $request->validate([
            'image'        => 'required|string',
            'sample_index' => 'required|integer|min:1|max:5',
        ]);

        $idx     = (int) $request->sample_index;
        $dir     = "faces/user_{$user->id}";
        $tmpPath = $this->attendanceService->storeImage($request->image, $dir . '/tmp', $idx);
        $newPath = "{$dir}/sample_{$idx}.png";

        \Illuminate\Support\Facades\Storage::disk('public')->move($tmpPath, $newPath);

        // Update face_master to point at folder (marker)
        $user->update(['face_master' => $dir]);

        return response()->json([
            'success'       => true,
            'sample_index'  => $idx,
            'message'       => $idx < 5
                ? "Foto {$idx}/5 tersimpan. Lanjutkan ke pose berikutnya."
                : "Semua 5 foto berhasil disimpan.",
        ]);
    }

    /**
     * Self-enroll multi-foto: karyawan enroll dirinya sendiri via wizard.
     */
    public function selfEnrollFaceMulti(Request $request)
    {
        $request->validate([
            'image'        => 'required|string',
            'sample_index' => 'required|integer|min:1|max:5',
        ]);

        $user    = \Illuminate\Support\Facades\Auth::user();
        $idx     = (int) $request->sample_index;
        $dir     = "faces/user_{$user->id}";
        $tmpPath = $this->attendanceService->storeImage($request->image, $dir . '/tmp', $idx);
        $newPath = "{$dir}/sample_{$idx}.png";

        \Illuminate\Support\Facades\Storage::disk('public')->move($tmpPath, $newPath);
        $user->update(['face_master' => $dir]);

        if ($idx === 5) {
            return response()->json(['success' => true, 'done' => true,  'message' => 'Semua foto wajah berhasil disimpan.']);
        }

        return response()->json(['success' => true, 'done' => false, 'sample_index' => $idx]);
    }


    public function trainModel()
    {
        $pythonPath = config('app.python_path', 'python');
        $scriptPath = base_path('python_scripts/recognizer.py');
        
        $result = \Illuminate\Support\Facades\Process::env([
            'SystemRoot' => getenv('SystemRoot') ?: 'C:\\Windows',
            'PATH' => getenv('PATH'),
        ])->run([$pythonPath, $scriptPath, 'train']);
        
        if ($result->successful()) {
            $output = json_decode($result->output(), true);
            return redirect()->back()->with('success', $output['message'] ?? 'Model berhasil dilatih.');
        }

        return redirect()->back()->with('error', 'Gagal melatih model: ' . $result->errorOutput());
    }

    public function selfEnrollFace(Request $request)
    {
        $request->validate(['image' => 'required']);
        $user = Auth::user();

        $imagePath = $this->attendanceService->storeImage($request->image, 'faces/user', $user->id);
        
        // Fix path to be user_id based as expected by script
        $newPath = "faces/user_{$user->id}.png";
        \Illuminate\Support\Facades\Storage::disk('public')->move($imagePath, $newPath);

        $user->update(['face_master' => $newPath]);

        // Auto-train model so user can immediately check-in
        $pythonPath = config('app.python_path', 'python');
        $scriptPath = base_path('python_scripts/recognizer.py');
        \Illuminate\Support\Facades\Process::env([
            'SystemRoot' => getenv('SystemRoot') ?: 'C:\\Windows',
            'PATH' => getenv('PATH'),
        ])->run([$pythonPath, $scriptPath, 'train']);

        return response()->json(['success' => true, 'message' => 'Wajah Anda berhasil didaftarkan. Anda sekarang dapat melakukan absensi.']);
    }

    public function resetMyFace()
    {
        $user = Auth::user();
        if ($user->face_master) {
            // Delete file
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->face_master);
            
            // Set face_master to null
            $user->update(['face_master' => null]);
            
            // Retrain the model
            $pythonPath = config('app.python_path', 'python');
            $scriptPath = base_path('python_scripts/recognizer.py');
            \Illuminate\Support\Facades\Process::env([
                'SystemRoot' => getenv('SystemRoot') ?: 'C:\\Windows',
                'PATH' => getenv('PATH'),
            ])->run([$pythonPath, $scriptPath, 'train']);
        }

        return redirect()->route('attendances.index')->with('success', 'Master wajah berhasil direset. Silakan daftarkan wajah baru Anda.');
    }
}
