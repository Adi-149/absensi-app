<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Attendance;
use App\Services\HolidayService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Notifications\LeaveStatusNotification;

class LeaveRequestController extends Controller
{
    protected HolidayService $holidayService;

    public function __construct(HolidayService $holidayService)
    {
        $this->holidayService = $holidayService;
    }
    public function index()
    {
        $user = Auth::user();
        $leaveRequests = $user->leaveRequests()->latest()->paginate(10);

        return view('leaves.index', compact('leaveRequests'));
    }

    public function create()
    {
        return view('leaves.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:sakit,izin,cuti',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10|max:500',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // Validasi durasi berdasarkan tipe permohonan
        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $durationDays = $endDate->diffInDays($startDate) + 1;

        if ($validated['type'] === 'sakit' && $durationDays > 7) {
            return back()->withErrors(['end_date' => 'Izin sakit maksimal 7 hari (1 minggu).'])->withInput();
        }

        if ($validated['type'] === 'cuti' && $durationDays > 3) {
            return back()->withErrors(['end_date' => 'Cuti maksimal 3 hari per permohonan.'])->withInput();
        }

        if ($validated['type'] === 'cuti' && $durationDays > Auth::user()->remainingLeaveQuota()) {
            return back()->withErrors(['type' => 'Sisa kuota cuti Anda tidak mencukupi (Sisa: ' . Auth::user()->remainingLeaveQuota() . ' hari).'])->withInput();
        }

        $documentPath = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('leave-documents', 'public');
        }

        LeaveRequest::create([
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'document_path' => $documentPath,
            'status' => 'pending',
        ]);

        return redirect()->route('leaves.index')->with('success', 'Permohonan izin berhasil diajukan.');
    }

    public function adminList()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $leaveRequests = LeaveRequest::with('user')
            ->latest()
            ->paginate(15);

        return view('leaves.admin-list', compact('leaveRequests'));
    }

    public function show(LeaveRequest $leaveRequest)
    {
        if (!Auth::user()->isAdmin() && Auth::id() !== $leaveRequest->user_id) {
            abort(403);
        }

        return view('leaves.show', compact('leaveRequest'));
    }

    public function approve(Request $request, LeaveRequest $leaveRequest)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        DB::transaction(function () use ($request, $leaveRequest) {
            $leaveRequest->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'admin_note' => $request->input('admin_note'),
            ]);

            // Auto create attendance records for approved leave
            $this->createAttendanceForApprovedLeave($leaveRequest);
        });

        // Notify User (outside transaction — notification failure shouldn't rollback approval)
        $leaveRequest->user->notify(new LeaveStatusNotification($leaveRequest));

        return redirect()->route('leaves.admin-list')->with('success', 'Izin berhasil disetujui.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'admin_note' => 'required|string|min:5',
        ]);

        $leaveRequest->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'admin_note' => $validated['admin_note'],
        ]);

        // Notify User
        $leaveRequest->user->notify(new LeaveStatusNotification($leaveRequest));

        return redirect()->route('leaves.admin-list')->with('success', 'Izin berhasil ditolak.');
    }

    private function createAttendanceForApprovedLeave(LeaveRequest $leaveRequest)
    {
        $currentDate = $leaveRequest->start_date;
        $endDate = $leaveRequest->end_date;

        while ($currentDate <= $endDate) {
            // Skip if holiday or weekend
            if (!$this->holidayService->isHolidayOrWeekend($currentDate)) {
                Attendance::firstOrCreate(
                    [
                        'user_id' => $leaveRequest->user_id,
                        'attendance_date' => $currentDate,
                    ],
                    [
                        'status' => $leaveRequest->type,
                        'note' => "Permohonan {$leaveRequest->type} disetujui",
                    ]
                );
            }

            $currentDate = $currentDate->addDay();
        }
    }
}

