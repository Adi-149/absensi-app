<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveStatusNotification extends Notification
{
    use Queueable;

    protected $leaveRequest;

    public function __construct($leaveRequest)
    {
        $this->leaveRequest = $leaveRequest;
    }

    public function via(object $notifiable): array
    {
        return ['database']; // Support database notification for now
    }

    public function toArray(object $notifiable): array
    {
        return [
            'leave_id' => $this->leaveRequest->id,
            'status' => $this->leaveRequest->status,
            'type' => $this->leaveRequest->type,
            'start_date' => $this->leaveRequest->start_date->format('Y-m-d'),
            'end_date' => $this->leaveRequest->end_date->format('Y-m-d'),
            'message' => "Permohonan {$this->leaveRequest->type} Anda " . ($this->leaveRequest->status === 'approved' ? 'DISETUJUI' : 'DITOLAK'),
        ];
    }
}
