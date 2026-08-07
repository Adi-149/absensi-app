<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'shift_id',
        'leave_quota',
        'face_master',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function approvedLeaveRequests()
    {
        return $this->hasMany(LeaveRequest::class, 'approved_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function remainingLeaveQuota(): int
    {
        // Hitung total hari cuti yang sudah disetujui (hanya tipe 'cuti')
        $usedLeave = $this->leaveRequests()
            ->where('type', 'cuti')
            ->where('status', 'approved')
            ->get()
            ->sum(function ($request) {
                $start = \Carbon\Carbon::parse($request->start_date);
                $end   = \Carbon\Carbon::parse($request->end_date);
                return $start->diffInDays($end) + 1;
            });

        return max(0, $this->leave_quota - $usedLeave);
    }
}
