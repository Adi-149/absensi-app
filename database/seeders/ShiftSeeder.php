<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Shift::insert([
            [
                'name' => 'Shift Pagi',
                'start_time' => '07:00:00',
                'end_time' => '16:00:00',
                'late_threshold' => '07:30:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Shift Siang',
                'start_time' => '14:00:00',
                'end_time' => '22:00:00',
                'late_threshold' => '14:15:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Shift Malam',
                'start_time' => '22:00:00',
                'end_time' => '06:00:00',
                'late_threshold' => '22:15:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
