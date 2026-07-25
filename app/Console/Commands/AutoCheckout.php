<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use Carbon\Carbon;

class AutoCheckout extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:auto-checkout';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically checkout users who exceed 15 minutes past shift end and apply 2 hour deduction.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Define shift end time (16:00) and grace period (15 minutes)
        $now = Carbon::now();
        $shiftEnd = Carbon::createFromTime(16, 0, 0, $now->timezone);
        $deadline = $shiftEnd->copy()->addMinutes(15);

        // If current time is before deadline, nothing to do
        if ($now->lessThan($deadline)) {
            $this->info('Deadline not reached yet.');
            return 0;
        }

        // Find attendances for today where time_out is null and time_in exists
        $attendances = Attendance::whereDate('attendance_date', $now->toDateString())
            ->whereNotNull('time_in')
            ->whereNull('time_out')
            ->get();

        foreach ($attendances as $attendance) {
            // Auto set time_out to now minus the penalty hours (2h)
            $attendance->time_out = $now->copy()->subHours(2)->toTimeString();
            $existingNote = $attendance->note ?? '';
            $attendance->note = trim($existingNote . ' Auto checkout applied: -2 jam');
            $attendance->save();
            $this->info("Auto-checked out user ID {$attendance->user_id} for date {$attendance->attendance_date}");
        }

        return 0;
    }
}
?>
