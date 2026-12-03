<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'user_id'     => User::factory(),       // remove if posts table has no user_id
            'category_id' => Category::factory(),   // remove if posts table has no category_id
            'title'       => $title,
            'slug'        => str($title)->slug() . '-' . fake()->unique()->numberBetween(1, 999),
            'body'        => fake()->paragraphs(3, true),
        ];
    }
}