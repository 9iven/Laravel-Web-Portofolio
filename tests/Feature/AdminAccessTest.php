<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_protected_routes(): void
    {
        $protectedRoutes = [
            '/dashboard',
            '/profile',
            '/posts',
            '/post/dashboard',
            '/post/projects',
            '/post/categories',
            '/post/skills',
            '/post/experiences',
            '/post/educations',
            '/post/contacts',
        ];

        foreach ($protectedRoutes as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_authenticated_user_can_access_admin_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/posts')->assertOk();
        $this->actingAs($user)->get('/post/projects')->assertOk();
        $this->actingAs($user)->get('/post/categories')->assertOk();
        $this->actingAs($user)->get('/post/skills')->assertOk();
        $this->actingAs($user)->get('/post/contacts')->assertOk();
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password-uji'),
        ]);

        $this->post('/login', [
            'email'    => $user->email,
            'password' => 'password-uji',
        ])->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email'    => $user->email,
            'password' => 'salah',
        ]);

        $this->assertGuest();
    }
}