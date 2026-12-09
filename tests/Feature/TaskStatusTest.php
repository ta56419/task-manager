<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_task_can_be_marked_completed(): void
    {
        $task = Task::factory()->create();

        $this->patch(route('tasks.update-status', $task))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('success', 'Task marked as completed.');

        $this->assertTrue($task->fresh()->isCompleted());
    }

    public function test_completed_task_can_be_marked_pending(): void
    {
        $task = Task::factory()->completed()->create();

        $this->patch(route('tasks.update-status', $task))
            ->assertSessionHas('success', 'Task marked as pending.');

        $this->assertFalse($task->fresh()->isCompleted());
    }

    public function test_task_list_shows_matching_action_for_each_status(): void
    {
        Task::factory()->create(['title' => 'Open task']);
        Task::factory()->completed()->create(['title' => 'Done task']);

        $this->get(route('tasks.index'))
            ->assertSee('Mark Completed')
            ->assertSee('Mark Pending')
            ->assertSee('badge-warning', false)
            ->assertSee('badge-success', false);
    }
}
