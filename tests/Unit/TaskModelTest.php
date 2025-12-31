<?php

namespace Tests\Unit;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_belongs_to_user(): void
    {
        $task = Task::factory()->create();
        $this->assertNotNull($task->user);
        $this->assertEquals($task->user_id, $task->user->id);
    }
}
