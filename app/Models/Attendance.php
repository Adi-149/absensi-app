<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'attendance_date',
        'time_in',
        'image_in',
        'time_out',
        'image_out',
        'status',
        'note',
        'ip_address',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'time_in' => 'datetime:H:i:s',
        'time_out' => 'datetime:H:i:s',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function effectiveWorkingHours()
    {
        if (!$this->time_in || !$this->time_out) {
            return '-';
        }

        $duration = $this->time_in->diff($this->time_out);
        
        $hours = $duration->h + ($duration->days * 24);
        $minutes = $duration->i;

        if ($hours > 0) {
            return "{$hours}j {$minutes}m";
        }
        
        return "{$minutes}m";
    }
}
