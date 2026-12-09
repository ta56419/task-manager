<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_redirects_to_task_list(): void
    {
        $this->get('/')->assertRedirect(route('tasks.index'));
    }

    public function test_empty_task_list_shows_empty_state(): void
    {
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('No tasks yet');
    }

    public function test_tasks_are_listed_newest_first(): void
    {
        Task::factory()->create(['title' => 'Older task', 'created_at' => now()->subDay()]);
        Task::factory()->create(['title' => 'Newer task', 'created_at' => now()]);

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeInOrder(['Newer task', 'Older task']);
    }

    public function test_task_titles_are_escaped(): void
    {
        Task::factory()->create(['title' => '<script>alert(1)</script>']);

        $this->get(route('tasks.index'))
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
