<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_form_shows_current_values(): void
    {
        $task = Task::factory()->create(['title' => 'Book meeting room']);

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSee('Book meeting room')
            ->assertSee('Update Task');
    }

    public function test_task_can_be_updated(): void
    {
        $task = Task::factory()->create();

        $this->put(route('tasks.update', $task), [
            'title' => 'Updated title',
            'description' => null,
            'status' => 'completed',
        ])->assertRedirect(route('tasks.index'))->assertSessionHas('success');

        $task->refresh();
        $this->assertSame('Updated title', $task->title);
        $this->assertNull($task->description);
        $this->assertTrue($task->isCompleted());
    }

    public function test_invalid_update_keeps_the_original_task(): void
    {
        $task = Task::factory()->create(['title' => 'Original']);

        $this->put(route('tasks.update', $task), [
            'title' => '',
            'status' => 'pending',
        ])->assertSessionHasErrors('title');

        $this->assertSame('Original', $task->fresh()->title);
    }
}
