<?php

namespace Tests\Feature;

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
}
