<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_can_be_deleted(): void
    {
        $task = Task::factory()->create();

        $this->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('success', 'Task deleted.');

        $this->assertModelMissing($task);
    }

    public function test_deleting_a_missing_task_returns_404(): void
    {
        $this->delete(route('tasks.destroy', 999))->assertNotFound();
    }

    public function test_delete_button_carries_title_and_url_for_the_modal(): void
    {
        $task = Task::factory()->create(['title' => 'Old draft']);

        $this->get(route('tasks.index'))
            ->assertSee('data-task-title="Old draft"', false)
            ->assertSee('data-delete-url="'.route('tasks.destroy', $task).'"', false)
            ->assertSee('id="deleteTaskModal"', false);
    }
}
