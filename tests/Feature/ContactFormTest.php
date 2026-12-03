<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Jobs\SendContactNotification;
use Illuminate\Support\Facades\Queue;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_saves_valid_message(): void
    {
        $response = $this->post(route('contact.store'), [
            'name'    => 'Budi Santoso',
            'email'   => 'budi@example.com',
            'subject' => 'Project Inquiry', // remove if your table/validation has no subject
            'message' => 'Halo, saya ingin berdiskusi tentang proyek web.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contacts', [
            'email' => 'budi@example.com',
        ]);
    }

    public function test_contact_form_fails_validation_when_empty(): void
    {
        Queue::fake();
        $response = $this->post(route('contact.store'), []);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contacts', 0);
        Queue::assertNotPushed(SendContactNotification::class);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        $payload = [
            'name'    => 'Spammer',
            'email'   => 'spam@example.com',
            'subject' => 'Test',
            'message' => 'Testing rate limit.',
        ];

        for ($i = 0; $i < 3; $i++) {
            $this->post(route('contact.store'), $payload);
        }

        // 4th request within 1 minute should hit throttle:contact
        $this->post(route('contact.store'), $payload)
            ->assertTooManyRequests();
    }
}