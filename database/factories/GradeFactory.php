<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

class GradeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::inRandomOrder()->first()?->id ?? Student::factory(),
            'subject_id' => Subject::inRandomOrder()->first()?->id ?? Subject::factory(),
            'score'      => $this->faker->randomFloat(1, 1.0, 10.0),
            'date'       => $this->faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'notes'      => $this->faker->optional(0.3)->sentence(),
        ];
    }
}
