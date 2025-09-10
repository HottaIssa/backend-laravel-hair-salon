<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = $this->faker->dateTimeBetween('now', '+1 month');
        $startTime = $this->faker->time('H:i:s', '16:00:00');
        $endTime = date('H:i:s', strtotime($startTime) + 1800); // +30min aprox.

        return [
            'customer_id' => User::all()->random()->id,
            'employee_id' => Employee::all()->random()->id,
            'service_id' => Service::all()->random()->id,
            'date' => $date->format('Y-m-d'),
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled', 'completed']),
        ];
    }
}
