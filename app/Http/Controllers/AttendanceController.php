<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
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
            return redirect()->back()->with('error', 'Admin tidak diperbolehkan melakukan absensi.');
        }

        $today = today();
        $now = now();
        $currentTime = $now->format('H:i');
        $startTime = '07:00'; // Jam mulai kerja
        $lateTime = '07:30';  // Batas telat

        // Cek apakah sudah check-in hari ini
        $attendance = Attendance::where('user_id', $user->id)
                                ->where('attendance_date', $today)
                                ->first();

        if ($attendance && $attendance->time_in) {
            return redirect()->route('attendances.index')->with('warning', 'Anda sudah melakukan check-in hari ini.');
        }

        // Jika belum ada record, buat baru
        if (!$attendance) {
            $attendance = Attendance::create([
                'user_id' => $user->id,
                'attendance_date' => $today,
                'status' => 'hadir',
            ]);
        }

        // Tentukan status berdasarkan waktu
        $status = 'hadir';
        $message = 'Check-in berhasil.';

        if ($currentTime > $lateTime) {
            // Setelah 07:30 dianggap telat
            $status = 'telat';
            $message = 'Check-in berhasil, tetapi Anda TELAT (setelah 07:30).';
        }

        // Handle Image Upload
        $imagePath = null;
        if ($request->has('image')) {
            $imageData = $request->input('image');
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageName = 'checkin_' . $user->id . '_' . time() . '.png';
            $imagePath = 'attendance/' . $imageName;
            \Illuminate\Support\Facades\Storage::disk('public')->put($imagePath, base64_decode($imageData));
        }

        $attendance->update([
            'time_in' => $now,
            'status' => $status,
            'image_in' => $imagePath,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('attendances.index')->with('success', $message);
    }

    public function checkOut(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->back()->with('error', 'Admin tidak diperbolehkan melakukan absensi.');
        }

        $today = today();
        $now = now();
        $currentTime = $now->format('H:i');
        $checkOutTime = '16:00'; // Jam keluar kerja (4 PM)

        $attendance = Attendance::where('user_id', $user->id)->where('attendance_date', $today)->first();

        if (!$attendance || !$attendance->time_in) {
            return redirect()->route('attendances.index')->with('error', 'Silakan check-in terlebih dahulu.');
        }

        if ($attendance->time_out) {
            return redirect()->route('attendances.index')->with('warning', 'Anda sudah melakukan check-out hari ini.');
        }

        // Cek apakah waktu sudah mencapai jam check-out (16:00)
        if ($currentTime < $checkOutTime) {
            return redirect()->route('attendances.index')->with('error', 'Anda belum boleh check-out. Check-out hanya bisa dilakukan setelah jam 16:00 (4 PM).');
        }

        // Handle Image Upload
        $imagePath = null;
        if ($request->has('image')) {
            $imageData = $request->input('image');
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);
            $imageName = 'checkout_' . $user->id . '_' . time() . '.png';
            $imagePath = 'attendance/' . $imageName;
            \Illuminate\Support\Facades\Storage::disk('public')->put($imagePath, base64_decode($imageData));
        }

        $attendance->update([
            'time_out' => $now,
            'image_out' => $imagePath,
            'ip_address' => $request->ip(), // Update IP for checkout as well
        ]);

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

        return view('attendances.dashboard', compact(
            'period',
            'stats',
            'dailyStats',
            'totalUsers',
            'topEmployees',
            'bottomEmployees',
            'startDate',
            'endDate',
            'today'
        ));
    }

    public function exportCSV(Request $request)
    {
        $startDate = Carbon::parse($request->input('start_date', today()->startOfMonth()));
        $endDate = Carbon::parse($request->input('end_date', today()));
        $userId = $request->input('user_id', null);

        $query = Attendance::with('user')
            ->whereBetween('attendance_date', [$startDate, $endDate]);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $attendances = $query->get();

        // Generate CSV
        $csv = "Tanggal,Nama Karyawan,Email,Masuk,Pulang,Status,Catatan\n";
        foreach ($attendances as $attendance) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s"' . "\n",
                $attendance->attendance_date->format('d-m-Y'),
                $attendance->user->name,
                $attendance->user->email,
                $attendance->time_in ? $attendance->time_in->format('H:i:s') : '',
                $attendance->time_out ? $attendance->time_out->format('H:i:s') : '',
                ucfirst($attendance->status),
                $attendance->note ?? ''
            );
        }

        return response(
            $csv,
            200,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="absensi_' . now()->format('Y-m-d') . '.csv"',
            ]
        );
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
}
