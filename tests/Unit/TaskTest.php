<?php

namespace Tests\Unit;

use App\Models\Task;
use PHPUnit\Framework\TestCase;

class TaskTest extends TestCase
{
    public function test_new_task_is_pending_by_default(): void
    {
        $task = new Task();

        $this->assertSame(Task::STATUS_PENDING, $task->status);
        $this->assertFalse($task->isCompleted());
    }

    public function test_task_with_completed_status_is_completed(): void
    {
        $task = new Task(['status' => Task::STATUS_COMPLETED]);

        $this->assertTrue($task->isCompleted());
    }
}
