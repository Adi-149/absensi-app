<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ─────────────────────────────────────────────────────────────
//  PUBLIC KIOSK ROUTES (tidak memerlukan login)
// ─────────────────────────────────────────────────────────────

// Halaman utama: langsung ke kiosk
Route::get('/', [\App\Http\Controllers\KioskController::class, 'index'])->name('kiosk.index');
Route::get('/kiosk', [\App\Http\Controllers\KioskController::class, 'index'])->name('kiosk');

// Absensi via face recognition (AJAX / JSON)
Route::post('/kiosk/check-in',  [\App\Http\Controllers\KioskController::class, 'checkIn'])->name('kiosk.checkin');
Route::post('/kiosk/check-out', [\App\Http\Controllers\KioskController::class, 'checkOut'])->name('kiosk.checkout');

// Pengajuan izin/cuti/sakit dari kiosk (form POST biasa)
Route::post('/kiosk/leave', [\App\Http\Controllers\KioskController::class, 'storeLeave'])->name('kiosk.leave');

// Verifikasi wajah khusus membuka form izin/cuti
Route::post('/kiosk/verify-for-leave', [\App\Http\Controllers\KioskController::class, 'verifyForLeave'])->name('kiosk.verify-for-leave');

// ─────────────────────────────────────────────────────────────
//  DASHBOARD REDIRECT (legacy — masih dipakai Breeze)
// ─────────────────────────────────────────────────────────────
Route::get('/dashboard', function () {
    return redirect()->route('attendances.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ─────────────────────────────────────────────────────────────
//  ADMIN ROUTES (wajib login)
// ─────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Absensi admin (laporan, dashboard, face enrollment)
    Route::get('/attendances', [\App\Http\Controllers\AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/attendances/check-in', [\App\Http\Controllers\AttendanceController::class, 'checkIn'])->name('attendances.checkin');
    Route::post('/attendances/check-out', [\App\Http\Controllers\AttendanceController::class, 'checkOut'])->name('attendances.checkout');
    Route::get('/attendances/admin', [\App\Http\Controllers\AttendanceController::class, 'adminReport'])->name('attendances.admin');
    Route::get('/attendances/dashboard', [\App\Http\Controllers\AttendanceController::class, 'adminDashboard'])->name('attendances.dashboard');
    Route::get('/attendances/export/pdf', [\App\Http\Controllers\AttendanceController::class, 'exportPDF'])->name('attendances.export.pdf');
    Route::post('/attendances/face-enroll/{user}', [\App\Http\Controllers\AttendanceController::class, 'enrollFace'])->name('attendances.face-enroll');
    Route::post('/attendances/face-enroll-multi/{user}', [\App\Http\Controllers\AttendanceController::class, 'enrollFaceMulti'])->name('attendances.face-enroll-multi');
    Route::post('/attendances/face-train', [\App\Http\Controllers\AttendanceController::class, 'trainModel'])->name('attendances.face-train');
    Route::post('/attendances/face-self-enroll', [\App\Http\Controllers\AttendanceController::class, 'selfEnrollFace'])->name('attendances.face-self-enroll');
    Route::post('/attendances/face-self-enroll-multi', [\App\Http\Controllers\AttendanceController::class, 'selfEnrollFaceMulti'])->name('attendances.face-self-enroll-multi');
    Route::post('/attendances/reset-my-face', [\App\Http\Controllers\AttendanceController::class, 'resetMyFace'])->name('attendances.reset-my-face');

    // Manajemen user
    Route::get('/admin/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::post('/admin/users/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('users.update');
    Route::post('/admin/users/{user}/reset-face', [\App\Http\Controllers\UserController::class, 'resetFace'])->name('users.reset-face');
    Route::delete('/admin/users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');

    // Pengajuan izin — admin list dan approval
    Route::get('/leaves', [\App\Http\Controllers\LeaveRequestController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/create', [\App\Http\Controllers\LeaveRequestController::class, 'create'])->name('leaves.create');
    Route::post('/leaves', [\App\Http\Controllers\LeaveRequestController::class, 'store'])->name('leaves.store');
    Route::get('/leaves/{leaveRequest}', [\App\Http\Controllers\LeaveRequestController::class, 'show'])->name('leaves.show');
    Route::get('/leaves/admin/list', [\App\Http\Controllers\LeaveRequestController::class, 'adminList'])->name('leaves.admin-list');
    Route::post('/leaves/{leaveRequest}/approve', [\App\Http\Controllers\LeaveRequestController::class, 'approve'])->name('leaves.approve');
    Route::post('/leaves/{leaveRequest}/reject', [\App\Http\Controllers\LeaveRequestController::class, 'reject'])->name('leaves.reject');

    Route::resource('shifts', \App\Http\Controllers\ShiftController::class);
});

// ─────────────────────────────────────────────────────────────
//  DEVELOPMENT HELPERS (Hanya aktif untuk testing/lokal)
// ─────────────────────────────────────────────────────────────
Route::prefix('dev-helper')->group(function () {
    Route::post('/set-time/{hour}', function ($hour) {
        session(['dev_mock_hour' => (int)$hour]);
        return response()->json(['success' => true, 'message' => "Waktu simulasi diset ke jam $hour:00"]);
    })->name('dev.set-time');

    Route::post('/clear-attendance', function () {
        \App\Models\Attendance::truncate();
        return response()->json(['success' => true, 'message' => 'Semua data riwayat absensi berhasil dihapus!']);
    })->name('dev.clear-attendance');
});

require __DIR__.'/auth.php';
