<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        static $counter = 1;

        return [
            'name'           => $this->faker->name(),
            'email'          => $this->faker->unique()->safeEmail(),
            'student_number' => 'S' . str_pad($counter++, 4, '0', STR_PAD_LEFT),
            'class_group'    => $this->faker->randomElement(['2A', '2B', '2C', '3A', '3B']),
        ];
    }
}
