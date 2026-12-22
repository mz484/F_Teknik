<?php

namespace Database\Factories;

use App\Models\LabSchedule;
use App\Models\Laboratory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LabSchedule>
 */
class LabScheduleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        [$start, $end] = fake()->randomElement([
            ['08:00', '10:30'],
            ['10:30', '12:00'],
            ['13:00', '15:30'],
            ['15:30', '17:00'],
        ]);

        return [
            'laboratory_id' => Laboratory::factory(),
            'activity' => 'Praktikum '.fake()->words(2, true),
            'borrower_name' => fake()->name(),
            'date' => fake()->dateTimeBetween('now', '+3 weeks')->format('Y-m-d'),
            'start_time' => $start,
            'end_time' => $end,
            'status' => fake()->randomElement([
                LabSchedule::STATUS_PENDING,
                LabSchedule::STATUS_APPROVED,
                LabSchedule::STATUS_ONGOING,
            ]),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => ['status' => LabSchedule::STATUS_APPROVED]);
    }
}
