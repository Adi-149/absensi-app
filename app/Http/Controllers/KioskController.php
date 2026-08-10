<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Services\AttendanceService;
use App\Services\HolidayService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KioskController extends Controller
{
    protected AttendanceService $attendanceService;
    protected HolidayService $holidayService;

    public function __construct(AttendanceService $attendanceService, HolidayService $holidayService)
    {
        $this->attendanceService = $attendanceService;
        $this->holidayService    = $holidayService;
    }

    /**
     * Tampilkan halaman kiosk publik (tanpa login).
     */
    public function index()
    {
        // Daftar karyawan aktif (bukan admin) untuk dropdown form izin
        $employees = User::where('role', 'karyawan')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('kiosk.index', compact('employees'));
    }

    /**
     * Tentukan waktu sekarang (mendukung simulasi jam via session dev_mock_hour)
     */
    private function getSimulatedNow()
    {
        $now = now();
        if (session()->has('dev_mock_hour')) {
            $hour = session('dev_mock_hour');
            $now = Carbon::today()->setHour($hour)->setMinute(0)->setSecond(0);
        }
        return $now;
    }

    /**
     * Proses Check-In via face recognition (kiosk mode — tanpa login).
     * Sistem mengidentifikasi siapa orangnya dari foto selfie.
     */
    public function checkIn(Request $request)
    {
        $today = today();
        $now   = $this->getSimulatedNow();

        // 1. Simpan gambar sementara
        $imagePath = $this->attendanceService->storeImage($request->input('image'), 'checkin', 0);

        // 2. Identifikasi wajah (bukan verify — ini mode kiosk)
        $faceResult = $this->attendanceService->identifyFace($imagePath);

        if (!$faceResult['match'] || !$faceResult['user_id']) {
            // Hapus foto yang sudah diupload
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            return response()->json([
                'success' => false,
                'message' => $faceResult['message'] ?? 'Wajah tidak dikenali. Pastikan wajah Anda sudah terdaftar dan pencahayaan cukup.',
            ], 422);
        }

        $userId = $faceResult['user_id'];
        $user   = User::find($userId);

        if (!$user || $user->isAdmin()) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            return response()->json(['success' => false, 'message' => 'Akun tidak ditemukan atau tidak diizinkan absen.'], 403);
        }

        // 3. Cek sudah check-in hari ini
        $attendance = Attendance::where('user_id', $userId)
            ->where('attendance_date', $today)
            ->first();

        if ($attendance && $attendance->time_in) {
            // Cek jika ternyata user sudah menyelesaikan CHECK-OUT hari ini
            if ($attendance->time_out) {
                if ($imagePath) Storage::disk('public')->delete($imagePath);
                return response()->json([
                    'success'       => false,
                    'reason_code'   => 'already_checkout',
                    'message'       => "Halo {$user->name}! Anda sudah melakukan check-out hari ini pada " . Carbon::parse($attendance->time_out)->format('H:i') . '.',
                    'user_name'     => $user->name,
                    'user_id'       => $user->id,
                    'checkout_time' => Carbon::parse($attendance->time_out)->format('H:i'),
                ], 422);
            }

            // Jika baru check-in (belum check-out), periksa apakah sudah jam pulang
            $shift = $this->attendanceService->resolveShift($user);
            $canCheckOut = ($now->format('H:i:s') >= $shift->end_time);

            if ($canCheckOut) {
                // AUTO-CHECKOUT LANGSUNG DI REQUEST YANG SAMA
                // Ganti prefix nama file dari checkin ke checkout
                $correctPath = str_replace(['checkin_0_', 'checkin_'], ["checkout_{$userId}_", "checkout_{$userId}_"], $imagePath);
                Storage::disk('public')->move($imagePath, $correctPath);
                $imagePath = $correctPath;

                $isAlpha = ($attendance->status === 'alpha');
                $checkoutTime = $isAlpha 
                    ? Carbon::parse($today->format('Y-m-d') . ' ' . $shift->end_time)
                    : $now;

                $attendance->update([
                    'time_out'   => $checkoutTime,
                    'image_out'  => $imagePath,
                    'ip_address' => $request->ip(),
                ]);

                $successMessage = $isAlpha
                    ? 'Check-out berhasil otomatis. Anda tercatat Alpha!'
                    : 'Check-out berhasil otomatis. Selamat beristirahat!';

                return response()->json([
                    'success'    => true,
                    'type'       => 'checkout',
                    'message'    => $successMessage,
                    'user_name'  => $user->name,
                    'user_id'    => $user->id,
                    'time'       => $checkoutTime->format('H:i'),
                    'date'       => $today->translatedFormat('l, d F Y'),
                    'confidence' => $faceResult['confidence'] ?? null,
                ]);
            }

            // Jika belum jam pulang, kembalikan status terkunci
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            return response()->json([
                'success'       => false,
                'reason_code'   => 'already_checkin',
                'message'       => "Halo {$user->name}! Anda sudah melakukan check-in hari ini pada " . Carbon::parse($attendance->time_in)->format('H:i') . '.',
                'user_name'     => $user->name,
                'user_id'       => $user->id,
                'checkin_time'  => Carbon::parse($attendance->time_in)->format('H:i'),
                'checkout_open' => false,
                'checkout_from' => Carbon::parse($shift->end_time)->format('H:i'),
            ], 422);
        }

        // 4. Rename file dengan user_id yang benar
        $correctPath = str_replace('checkin_0_', "checkin_{$userId}_", $imagePath);
        Storage::disk('public')->move($imagePath, $correctPath);
        $imagePath = $correctPath;

        // 5. Resolve shift dan tentukan status
        $shift       = $this->attendanceService->resolveShift($user);
        $statusInfo  = $this->attendanceService->determineCheckInStatus($shift, $now->format('H:i:s'));

        // 6. Buat atau update attendance record
        if (!$attendance) {
            $attendance = Attendance::create([
                'user_id'         => $userId,
                'attendance_date' => $today,
                'status'          => 'hadir',
            ]);
        }

        $isAlpha = ($statusInfo['status'] === 'alpha');
        $checkoutTime = $isAlpha 
            ? Carbon::parse($today->format('Y-m-d') . ' ' . $shift->end_time)
            : null;

        $attendance->update([
            'time_in'    => $now,
            'time_out'   => $checkoutTime,
            'status'     => $statusInfo['status'],
            'image_in'   => $imagePath,
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success'       => true,
            'type'          => 'checkin',
            'message'       => $isAlpha ? 'Check-in tercatat. Anda terlambat >1 jam (Tercatat Alpha)!' : $statusInfo['message'],
            'user_name'     => $user->name,
            'user_id'       => $user->id,
            'status'        => $statusInfo['status'],
            'time'          => $now->format('H:i'),
            'date'          => $today->translatedFormat('l, d F Y'),
            'checkout_from' => Carbon::parse($shift->end_time)->format('H:i'),
            'confidence'    => $faceResult['confidence'] ?? null,
        ]);
    }

    /**
     * Proses Check-Out via face recognition (kiosk mode — tanpa login).
     */
    public function checkOut(Request $request)
    {
        $today = today();
        $now   = $this->getSimulatedNow();

        // 1. Simpan gambar sementara
        $imagePath = $this->attendanceService->storeImage($request->input('image'), 'checkout', 0);

        // 2. Identifikasi wajah
        $faceResult = $this->attendanceService->identifyFace($imagePath);

        if (!$faceResult['match'] || !$faceResult['user_id']) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            return response()->json([
                'success' => false,
                'message' => $faceResult['message'] ?? 'Wajah tidak dikenali. Pastikan wajah Anda sudah terdaftar.',
            ], 422);
        }

        $userId = $faceResult['user_id'];
        $user   = User::find($userId);

        if (!$user || $user->isAdmin()) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            return response()->json(['success' => false, 'message' => 'Akun tidak ditemukan atau tidak diizinkan absen.'], 403);
        }

        // 3. Cek attendance hari ini
        $attendance = Attendance::where('user_id', $userId)
            ->where('attendance_date', $today)
            ->first();

        if (!$attendance || !$attendance->time_in) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            return response()->json([
                'success'   => false,
                'message'   => "Halo {$user->name}! Anda belum melakukan check-in hari ini.",
                'user_name' => $user->name,
            ], 422);
        }

        if ($attendance->time_out) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            return response()->json([
                'success'   => false,
                'message'   => "Halo {$user->name}! Anda sudah melakukan check-out hari ini pada " . Carbon::parse($attendance->time_out)->format('H:i') . '.',
                'user_name' => $user->name,
            ], 422);
        }

        // 4. Validasi waktu check-out
        $shift         = $this->attendanceService->resolveShift($user);
        $checkoutError = $this->attendanceService->validateCheckOut($shift, $now->format('H:i:s'));

        if ($checkoutError) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            return response()->json([
                'success'     => false,
                'reason_code' => 'early_checkout',
                'message'     => $checkoutError,
                'user_name'   => $user->name,
            ], 422);
        }

        // 5. Rename file dengan user_id yang benar
        $correctPath = str_replace('checkout_0_', "checkout_{$userId}_", $imagePath);
        Storage::disk('public')->move($imagePath, $correctPath);
        $imagePath = $correctPath;

        $isAlpha = ($attendance->status === 'alpha');
        $checkoutTime = $isAlpha 
            ? Carbon::parse($today->format('Y-m-d') . ' ' . $shift->end_time)
            : $now;

        $attendance->update([
            'time_out'   => $checkoutTime,
            'image_out'  => $imagePath,
            'ip_address' => $request->ip(),
        ]);

        $successMessage = $isAlpha
            ? 'Check-out berhasil. Anda tercatat Alpha!'
            : 'Check-out berhasil. Selamat beristirahat!';

        return response()->json([
            'success'    => true,
            'type'       => 'checkout',
            'message'    => $successMessage,
            'user_name'  => $user->name,
            'time'       => $checkoutTime->format('H:i'),
            'date'       => $today->translatedFormat('l, d F Y'),
            'confidence' => $faceResult['confidence'] ?? null,
        ]);
    }

    /**
     * Proses pengajuan izin/cuti/sakit dari kiosk (tanpa login).
     * User memilih namanya dari dropdown.
     */
    public function storeLeave(Request $request)
    {
        $validated = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'type'       => 'required|in:sakit,izin,cuti',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'required|string|min:5|max:500',
            'document'   => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // Pastikan user_id bukan admin
        $user = User::findOrFail($validated['user_id']);
        if ($user->isAdmin()) {
            return back()->withErrors(['user_id' => 'Akun ini tidak diizinkan mengajukan izin melalui kiosk.'])->withInput();
        }

        // Validasi durasi
        $startDate   = Carbon::parse($validated['start_date']);
        $endDate     = Carbon::parse($validated['end_date']);
        $durationDays = $startDate->diffInDays($endDate) + 1;

        if ($validated['type'] === 'sakit' && $durationDays > 7) {
            return back()->withErrors(['end_date' => 'Izin sakit maksimal 7 hari.'])->withInput();
        }

        if ($validated['type'] === 'cuti') {
            if ($durationDays > 3) {
                return back()->withErrors(['end_date' => 'Cuti maksimal 3 hari per permohonan.'])->withInput();
            }

            // 1. Batasi maksimal 3 hari cuti dalam bulan pengajuan yang sama
            $targetMonth = $startDate->month;
            $targetYear  = $startDate->year;

            $existingCutiDaysThisMonth = LeaveRequest::where('user_id', $user->id)
                ->where('type', 'cuti')
                ->where('status', '!=', 'rejected')
                ->where(function($q) use ($targetMonth, $targetYear) {
                    $q->whereMonth('start_date', $targetMonth)
                      ->whereYear('start_date', $targetYear);
                })
                ->get()
                ->sum(function($leave) {
                    $start = Carbon::parse($leave->start_date);
                    $end   = Carbon::parse($leave->end_date);
                    return $start->diffInDays($end) + 1;
                });

            if (($existingCutiDaysThisMonth + $durationDays) > 3) {
                return back()->withErrors(['type' => "Kuota cuti Anda bulan ini melebihi batas. Maksimal cuti adalah 3 hari per bulan (Anda sudah mengambil/mengajukan {$existingCutiDaysThisMonth} hari)."])->withInput();
            }

            // 2. Larangan mengambil cuti di 2 bulan setelah mengambil cuti sebelumnya (Cool-down 2 bulan)
            // Cek apakah ada cuti yang disetujui/diajukan pada 2 bulan sebelum tanggal pengajuan ini
            $twoMonthsAgo = $startDate->copy()->subMonths(2)->startOfMonth();
            $oneDayBefore = $startDate->copy()->subDay(); // Cek range: [2 bulan lalu, 1 hari sebelum pengajuan]

            $hasRecentCuti = LeaveRequest::where('user_id', $user->id)
                ->where('type', 'cuti')
                ->where('status', '!=', 'rejected')
                ->where(function($q) use ($twoMonthsAgo, $oneDayBefore) {
                    $q->whereBetween('start_date', [$twoMonthsAgo, $oneDayBefore])
                      ->orWhereBetween('end_date', [$twoMonthsAgo, $oneDayBefore]);
                })
                ->exists();

            if ($hasRecentCuti) {
                return back()->withErrors(['type' => "Anda tidak dapat mengambil cuti. Cuti hanya diperbolehkan jika Anda tidak mengambil cuti pada 2 bulan sebelumnya (masa tenang 2 bulan)."])->withInput();
            }

            // Cek kuota global tahunan
            if ($durationDays > $user->remainingLeaveQuota()) {
                return back()->withErrors(['type' => "Sisa kuota cuti tahunan {$user->name} tidak mencukupi (Sisa: {$user->remainingLeaveQuota()} hari)."])->withInput();
            }
        }

        $documentPath = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('leave-documents', 'public');
        }

        LeaveRequest::create([
            'user_id'       => $validated['user_id'],
            'type'          => $validated['type'],
            'start_date'    => $validated['start_date'],
            'end_date'      => $validated['end_date'],
            'reason'        => $validated['reason'],
            'document_path' => $documentPath,
            'status'        => 'pending',
        ]);

        return back()->with('leave_success', "Permohonan {$validated['type']} atas nama {$user->name} berhasil diajukan dan menunggu persetujuan admin.");
    }

    /**
     * Verifikasi wajah khusus untuk membuka kunci form izin/cuti/sakit.
     * Mengidentifikasi wajah, lalu mengembalikan ID, nama, dan sisa kuota cuti.
     */
    public function verifyForLeave(Request $request)
    {
        // 1. Simpan gambar sementara
        $imagePath = $this->attendanceService->storeImage($request->input('image'), 'leave_verify', 0);

        // 2. Identifikasi wajah menggunakan service
        $faceResult = $this->attendanceService->identifyFace($imagePath);

        // Hapus file gambar verifikasi sementara agar tidak memenuhi storage
        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        if (!$faceResult['match'] || !$faceResult['user_id']) {
            return response()->json([
                'success' => false,
                'message' => 'Wajah Anda tidak dikenali. Pengajuan izin gagal dibuka.',
            ], 422);
        }

        $userId = $faceResult['user_id'];
        $user   = User::find($userId);

        if (!$user || $user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak ditemukan atau tidak diizinkan mengajukan izin.',
            ], 403);
        }

        return response()->json([
            'success'         => true,
            'user_id'         => $user->id,
            'user_name'       => $user->name,
            'remaining_quota' => $user->remainingLeaveQuota(),
            'message'         => "Identitas terverifikasi: {$user->name}",
        ]);
    }
}
