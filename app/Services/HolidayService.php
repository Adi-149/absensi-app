<?php

namespace App\Services;

use Carbon\Carbon;

class HolidayService
{
    /**
     * List of national holidays for 2026 (Example for Indonesia).
     * In a production app, this could come from an API or database.
     */
    protected array $holidays = [
        '2026-01-01', // Tahun Baru
        '2026-03-20', // Nyepi
        '2026-04-03', // Wafat Yesus Kristus
        '2026-04-10', // Idul Fitri (Estimasi)
        '2026-04-11', // Idul Fitri (Estimasi)
        '2026-05-01', // Hari Buruh
        '2026-05-14', // Kenaikan Yesus Kristus
        '2026-05-21', // Hari Raya Waisak
        '2026-06-01', // Hari Lahir Pancasila
        '2026-06-06', // Idul Adha (Estimasi)
        '2026-08-17', // Hari Kemerdekaan RI
        '2026-12-25', // Hari Natal
    ];

    /**
     * Check if a given date is a holiday or weekend.
     */
    public function isHolidayOrWeekend($date): bool
    {
        $carbonDate = Carbon::parse($date);

        // Check if weekend (Saturday or Sunday)
        if ($carbonDate->isWeekend()) {
            return true;
        }

        // Check if in holiday list
        return in_array($carbonDate->format('Y-m-d'), $this->holidays);
    }
}
