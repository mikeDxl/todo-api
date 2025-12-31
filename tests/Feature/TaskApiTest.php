<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_task(): void
    {
        $user = User::factory()->create();

        $payload = [
            'title' => 'Tarea protegida',
            'description' => 'Solo del usuario',
            'completed' => false,
        ];

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/tasks', $payload);

        $response->assertCreated()
            ->assertJsonFragment(['title' => 'Tarea protegida']);

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => 'Tarea protegida',
        ]);
    }

    public function test_guest_cannot_access_tasks(): void
    {
        $this->getJson('/api/tasks')->assertUnauthorized();
    }
}
