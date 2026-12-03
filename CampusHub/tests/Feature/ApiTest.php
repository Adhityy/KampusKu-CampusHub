<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_login_and_receive_a_bearer_token(): void
    {
        $user = User::factory()->create([
            'email' => 'student@campushub.com',
            'password' => 'student123',
            'role' => 'student',
        ]);

        $this->postJson('/api/login', [
            'email' => 'student@campushub.com',
            'password' => 'student123',
        ])->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonStructure(['token']);
    }

    public function test_events_can_be_searched_without_authentication(): void
    {
        Event::create([
            'title' => 'AI Summit',
            'category' => 'Technology',
            'starts_at' => '2026-12-05 09:00:00',
            'location' => 'Auditorium',
            'capacity' => 20,
        ]);
        Event::create([
            'title' => 'Design Workshop',
            'category' => 'Design',
            'starts_at' => '2026-12-06 09:00:00',
            'location' => 'Studio',
            'capacity' => 15,
        ]);

        $this->getJson('/api/events?search=AI')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.title', 'AI Summit')
            ->assertJsonPath('0.seats', 20);
    }

    public function test_student_can_register_once_cancel_and_get_seats_back(): void
    {
        $user = User::factory()->create();
        $event = $this->makeEvent();
        Sanctum::actingAs($user);

        $this->postJson('/api/registrations', ['event_id' => $event->id, 'quantity' => 2])
            ->assertCreated()
            ->assertJsonPath('ticket_quantity', 2)
            ->assertJsonPath('status', 'confirmed');

        $this->postJson('/api/registrations', ['event_id' => $event->id, 'quantity' => 1])
            ->assertStatus(409);

        $registrationId = $user->registrations()->firstOrFail()->id;
        $this->deleteJson("/api/registrations/{$registrationId}")
            ->assertOk()
            ->assertJsonPath('registration.status', 'cancelled');

        $this->getJson('/api/events?search=Test Event')
            ->assertOk()
            ->assertJsonPath('0.seats', 5);
    }

    public function test_registration_requires_authentication_and_cannot_exceed_capacity(): void
    {
        $event = $this->makeEvent(1);

        $this->postJson('/api/registrations', ['event_id' => $event->id, 'quantity' => 1])
            ->assertUnauthorized();

        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/registrations', ['event_id' => $event->id, 'quantity' => 2])
            ->assertStatus(409);
    }

    public function test_comment_requires_authentication_and_valid_rating(): void
    {
        $event = $this->makeEvent();
        $this->postJson("/api/events/{$event->id}/comments", [
            'content' => 'Great event.',
            'rating' => 5,
        ])->assertUnauthorized();

        Sanctum::actingAs(User::factory()->create());
        $this->postJson("/api/events/{$event->id}/comments", [
            'content' => '<img src=x onerror=alert(1)>Great event.',
            'rating' => 5,
        ])->assertCreated()
            ->assertJsonPath('content', 'Great event.')
            ->assertJsonPath('rating', 5);

        $this->postJson("/api/events/{$event->id}/comments", [
            'content' => 'Invalid rating.',
            'rating' => 6,
        ])->assertUnprocessable();

        $this->postJson("/api/events/{$event->id}/comments", [
            'content' => ['not', 'a', 'string'],
            'rating' => 5,
        ])->assertUnprocessable();
    }

    public function test_admin_stats_are_forbidden_for_students_and_available_to_admins(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'student']));
        $this->getJson('/api/admin/stats')->assertForbidden();

        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
        $this->getJson('/api/admin/stats')
            ->assertOk()
            ->assertJsonStructure(['events', 'users', 'registrations', 'comments']);
    }

    private function makeEvent(int $capacity = 5): Event
    {
        return Event::create([
            'title' => 'Test Event',
            'category' => 'Technology',
            'starts_at' => '2026-12-05 09:00:00',
            'location' => 'Auditorium',
            'capacity' => $capacity,
        ]);
    }
}
