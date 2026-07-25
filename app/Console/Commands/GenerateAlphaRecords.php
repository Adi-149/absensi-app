<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Attendance;
use App\Services\HolidayService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class GenerateAlphaRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-alpha';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate alpha attendance records for employees who did not check in today.';

    /**
     * Execute the console command.
     */
    public function handle(HolidayService $holidayService)
    {
        $today = today();

        // Skip if today is a holiday or weekend
        if ($holidayService->isHolidayOrWeekend($today)) {
            $this->info('Today is a holiday or weekend. Skipping alpha generation.');
            return;
        }

        $this->info('Generating alpha records for ' . $today->format('Y-m-d'));

        // Get all employees (exclude admins)
        $employees = User::where('role', 'karyawan')->get();

        foreach ($employees as $employee) {
            // Check if user already has an attendance record for today
            $exists = Attendance::where('user_id', $employee->id)
                ->where('attendance_date', $today)
                ->exists();

            if (!$exists) {
                Attendance::create([
                    'user_id' => $employee->id,
                    'attendance_date' => $today,
                    'status' => 'alpha',
                    'note' => 'Otomatis oleh sistem (Tidak absen)',
                ]);
                $this->line("Created alpha record for: {$employee->name}");
            }
        }

        $this->info('Alpha generation completed.');
    }
}
