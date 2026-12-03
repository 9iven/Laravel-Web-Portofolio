<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $judul = fake()->sentence(3);

        return [
            'judul'             => $judul,
            'slug'              => str($judul)->slug() . '-' . fake()->unique()->numberBetween(1, 999),
            'kategori'          => fake()->randomElement(['Web Development', 'Mobile App', 'UI/UX']),
            'category_id'       => Category::factory(),
            'deskripsi'         => fake()->paragraph(),
            'short_description' => fake()->sentence(10),
            'teknologi'         => 'Laravel, Tailwind CSS, MySQL',
            'tautan'            => fake()->url(),
            'repository_url'    => 'https://github.com/example/' . fake()->slug(2),
            'project_date'      => fake()->date(),
            'status'            => 'published',
            'is_featured'       => true,
        ];
    }
}