<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_can_be_created(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => 'Write release notes',
            'description' => 'Cover the new export option.',
            'status' => 'pending',
        ]);

        $response->assertRedirect(route('tasks.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tasks', [
            'title' => 'Write release notes',
            'status' => 'pending',
        ]);
    }

    public function test_title_is_required(): void
    {
        $response = $this->from(route('tasks.create'))->post(route('tasks.store'), [
            'title' => '',
            'description' => 'Should stay in the form',
            'status' => 'pending',
        ]);

        $response->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors('title')
            ->assertSessionHasInput('description', 'Should stay in the form');

        $this->assertSame(0, Task::count());
    }

    public function test_form_marks_invalid_field_after_failed_submit(): void
    {
        $this->from(route('tasks.create'))
            ->followingRedirects()
            ->post(route('tasks.store'), ['title' => '', 'status' => 'pending'])
            ->assertSee('Please fix the following:')
            ->assertSee('is-invalid', false)
            ->assertSee('aria-describedby="title-error"', false)
            ->assertSee('id="title-error"', false);
    }

    public function test_status_must_be_pending_or_completed(): void
    {
        $this->post(route('tasks.store'), [
            'title' => 'Invalid status',
            'status' => 'archived',
        ])->assertSessionHasErrors('status');

        $this->assertSame(0, Task::count());
    }

    public function test_title_and_description_lengths_are_limited(): void
    {
        $this->post(route('tasks.store'), [
            'title' => str_repeat('a', 256),
            'description' => str_repeat('b', 2001),
            'status' => 'pending',
        ])->assertSessionHasErrors(['title', 'description']);
    }
}
