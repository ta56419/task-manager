<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class TaskErrorHandlingTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_error_on_create_shows_friendly_message(): void
    {
        Log::spy();
        Schema::drop('tasks');

        $this->from(route('tasks.create'))
            ->post(route('tasks.store'), ['title' => 'Will fail', 'status' => 'pending'])
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHas('error', 'The task could not be created. Please try again.')
            ->assertSessionHasInput('title', 'Will fail');

        Log::shouldHaveReceived('error')->once();
    }

    public function test_failed_status_change_keeps_task_unchanged(): void
    {
        Log::spy();
        $task = Task::factory()->create();
        Task::updating(fn () => throw new RuntimeException('Database is locked'));

        $this->from(route('tasks.index'))
            ->patch(route('tasks.update-status', $task))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('error');

        $this->assertFalse($task->fresh()->isCompleted());
        Log::shouldHaveReceived('error')->once();
    }

    public function test_failed_delete_keeps_task(): void
    {
        Log::spy();
        $task = Task::factory()->create();
        Task::deleting(fn () => throw new RuntimeException('Database is locked'));

        $this->from(route('tasks.index'))
            ->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('error', 'The task could not be deleted. Please try again.');

        $this->assertModelExists($task);
    }
}
