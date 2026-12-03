<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_projects_list(): void
    {
        $project = Project::factory()->create();

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonFragment(['slug' => $project->slug]);
    }

    public function test_api_returns_single_project_by_slug(): void
    {
        $project = Project::factory()->create();

        $this->getJson("/api/projects/{$project->slug}")
            ->assertOk()
            ->assertJsonFragment(['slug' => $project->slug]);
    }

    public function test_api_returns_404_for_missing_project(): void
    {
        $this->getJson('/api/projects/slug-tidak-ada')
            ->assertNotFound();
    }

    public function test_api_returns_categories_and_technologies(): void
    {
        $category = Category::factory()->create();

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonFragment(['name' => $category->name]);

        $this->getJson('/api/technologies')
            ->assertOk();
    }
}