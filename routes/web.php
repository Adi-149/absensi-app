<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    // Jika user sudah login, arahkan ke attendances
    if (Auth::check()) {
        return redirect()->route('attendances.index');
    }
    // Jika belum login, arahkan ke login
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return redirect()->route('attendances.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/attendances', [\App\Http\Controllers\AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/attendances/check-in', [\App\Http\Controllers\AttendanceController::class, 'checkIn'])->name('attendances.checkin');
    Route::post('/attendances/check-out', [\App\Http\Controllers\AttendanceController::class, 'checkOut'])->name('attendances.checkout');
    Route::get('/attendances/admin', [\App\Http\Controllers\AttendanceController::class, 'adminReport'])->name('attendances.admin');
    Route::get('/attendances/dashboard', [\App\Http\Controllers\AttendanceController::class, 'adminDashboard'])->name('attendances.dashboard');
    Route::get('/attendances/export/csv', [\App\Http\Controllers\AttendanceController::class, 'exportCSV'])->name('attendances.export.csv');
    Route::get('/attendances/export/pdf', [\App\Http\Controllers\AttendanceController::class, 'exportPDF'])->name('attendances.export.pdf');
    Route::post('/attendances/face-enroll/{user}', [\App\Http\Controllers\AttendanceController::class, 'enrollFace'])->name('attendances.face-enroll');
    Route::post('/attendances/face-train', [\App\Http\Controllers\AttendanceController::class, 'trainModel'])->name('attendances.face-train');
    Route::post('/attendances/face-self-enroll', [\App\Http\Controllers\AttendanceController::class, 'selfEnrollFace'])->name('attendances.face-self-enroll');
    Route::post('/attendances/reset-my-face', [\App\Http\Controllers\AttendanceController::class, 'resetMyFace'])->name('attendances.reset-my-face');

    Route::get('/admin/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::post('/admin/users/{user}/reset-face', [\App\Http\Controllers\UserController::class, 'resetFace'])->name('users.reset-face');
    Route::delete('/admin/users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/leaves', [\App\Http\Controllers\LeaveRequestController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/create', [\App\Http\Controllers\LeaveRequestController::class, 'create'])->name('leaves.create');
    Route::post('/leaves', [\App\Http\Controllers\LeaveRequestController::class, 'store'])->name('leaves.store');
    Route::get('/leaves/{leaveRequest}', [\App\Http\Controllers\LeaveRequestController::class, 'show'])->name('leaves.show');
    Route::get('/leaves/admin/list', [\App\Http\Controllers\LeaveRequestController::class, 'adminList'])->name('leaves.admin-list');
    Route::post('/leaves/{leaveRequest}/approve', [\App\Http\Controllers\LeaveRequestController::class, 'approve'])->name('leaves.approve');
    Route::post('/leaves/{leaveRequest}/reject', [\App\Http\Controllers\LeaveRequestController::class, 'reject'])->name('leaves.reject');

    Route::resource('shifts', \App\Http\Controllers\ShiftController::class);
});

require __DIR__.'/auth.php';
