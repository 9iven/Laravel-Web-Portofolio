<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'  => fake()->unique()->randomElement(['Laravel', 'PHP', 'Tailwind CSS', 'MySQL', 'JavaScript', 'Vue', 'React', 'Git']),
            'level' => fake()->numberBetween(60, 100),
        ];
    }
}