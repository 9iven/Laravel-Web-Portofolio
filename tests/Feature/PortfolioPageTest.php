<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load_successfully(): void
    {
        Project::factory()->create();
        Skill::factory()->create();

        $this->get('/')->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/education')->assertOk();
        $this->get('/projects')->assertOk();
        $this->get('/contact')->assertOk();
    }

    public function test_projects_daftar_redirects_to_projects(): void
    {
        $this->get('/projects/daftar')
            ->assertRedirect(route('projects'));
    }

    public function test_project_detail_page_loads_by_slug(): void
    {
        $project = Project::factory()->create();

        $this->get(route('projects.show', $project->slug))
            ->assertOk()
            ->assertSee($project->judul);
    }

    public function test_unknown_project_slug_returns_404(): void
    {
        $this->get('/projects/project-tidak-ada')
            ->assertNotFound();
    }
}