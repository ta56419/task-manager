<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tasks.create', ['task' => new Task()]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        try {
            Task::create($request->validated());
        } catch (\Throwable $e) {
            Log::error('Failed to create task', ['exception' => $e]);

            return back()->withInput()->with('error', 'The task could not be created. Please try again.');
        }

        return redirect()->route('tasks.index')->with('success', 'Task created.');
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        try {
            $task->update($request->validated());
        } catch (\Throwable $e) {
            Log::error('Failed to update task', ['task_id' => $task->id, 'exception' => $e]);

            return back()->withInput()->with('error', 'The task could not be updated. Please try again.');
        }

        return redirect()->route('tasks.index')->with('success', 'Task updated.');
    }

    public function updateStatus(Task $task): RedirectResponse
    {
        $newStatus = $task->isCompleted() ? Task::STATUS_PENDING : Task::STATUS_COMPLETED;

        try {
            $task->update(['status' => $newStatus]);
        } catch (\Throwable $e) {
            Log::error('Failed to change task status', ['task_id' => $task->id, 'exception' => $e]);

            return back()->with('error', 'The task status could not be changed. Please try again.');
        }

        $message = $task->isCompleted() ? 'Task marked as completed.' : 'Task marked as pending.';

        return redirect()->route('tasks.index')->with('success', $message);
    }

    public function destroy(Task $task): RedirectResponse
    {
        try {
            $task->delete();
        } catch (\Throwable $e) {
            Log::error('Failed to delete task', ['task_id' => $task->id, 'exception' => $e]);

            return back()->with('error', 'The task could not be deleted. Please try again.');
        }

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }
}
