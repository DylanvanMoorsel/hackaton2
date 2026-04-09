<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::inRandomOrder()->first()?->id ?? Student::factory(),
            'date'       => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'status'     => $this->faker->randomElement(['present', 'present', 'present', 'late', 'absent']),
            'notes'      => $this->faker->optional(0.2)->sentence(),
        ];
    }
}
