<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'         => $this->faker->randomElement(['Mathematics', 'English', 'Physics', 'History', 'Biology', 'Chemistry', 'Geography']),
            'code'         => strtoupper($this->faker->unique()->lexify('???') . $this->faker->numerify('###')),
            'teacher_name' => $this->faker->name(),
        ];
    }
}
