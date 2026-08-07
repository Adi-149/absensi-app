<?php

namespace Database\Factories;

use App\Models\LeaveRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveRequest>
 */
class LeaveRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('+1 day', '+60 days');
        $endDate   = fake()->dateTimeBetween($startDate, $startDate->format('Y-m-d') . ' +2 days');

        return [
            'user_id'    => \App\Models\User::factory(),
            'type'       => fake()->randomElement(['sakit', 'izin', 'cuti']),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date'   => $endDate->format('Y-m-d'),
            'reason'     => fake()->sentence(10),
            'status'     => 'pending',
        ];
    }
}
