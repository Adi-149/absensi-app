<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendancesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;
    protected $userId;

    public function __construct($startDate, $endDate, $userId = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->userId = $userId;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Attendance::with('user')
            ->whereBetween('attendance_date', [$this->startDate, $this->endDate]);

        if ($this->userId) {
            $query->where('user_id', $this->userId);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Karyawan',
            'Email',
            'Masuk',
            'Pulang',
            'Jam Kerja',
            'Status',
            'Catatan',
        ];
    }

    /**
    * @var Attendance $attendance
    */
    public function map($attendance): array
    {
        return [
            $attendance->attendance_date->format('d-m-Y'),
            $attendance->user->name,
            $attendance->user->email,
            $attendance->time_in ? $attendance->time_in->format('H:i:s') : '',
            $attendance->time_out ? $attendance->time_out->format('H:i:s') : '',
            $attendance->effectiveWorkingHours(),
            ucfirst($attendance->status),
            $attendance->note ?? '',
        ];
    }
}
