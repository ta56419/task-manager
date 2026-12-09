@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Tasks</h1>
        <span class="text-muted small">{{ trans_choice('{0} No tasks|{1} 1 task|[2,*] :count tasks', $tasks->count()) }}</span>
    </div>

    @forelse ($tasks as $task)
        <div class="task-card p-3 mb-3 {{ $task->isCompleted() ? 'is-completed' : '' }}">
            <div class="d-flex justify-content-between align-items-start">
                <h2 class="task-title font-weight-bold mb-1">{{ $task->title }}</h2>
                @if ($task->isCompleted())
                    <span class="badge badge-success ml-2">Completed</span>
                @else
                    <span class="badge badge-warning ml-2">Pending</span>
                @endif
            </div>

            @if ($task->description)
                <p class="task-description mb-2">{{ $task->description }}</p>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <span class="task-meta">Created {{ $task->created_at->format('M d, Y H:i') }}</span>

                <div class="d-flex mt-2 mt-sm-0">
                    <form method="POST" action="{{ route('tasks.update-status', $task) }}" class="mr-2">
                        @csrf
                        @method('PATCH')
                        @if ($task->isCompleted())
                            <button type="submit" class="btn btn-sm btn-outline-secondary" aria-label="Mark {{ $task->title }} as pending">Mark Pending</button>
                        @else
                            <button type="submit" class="btn btn-sm btn-success" aria-label="Mark {{ $task->title }} as completed">Mark Completed</button>
                        @endif
                    </form>

                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary mr-2" aria-label="Edit {{ $task->title }}">Edit</a>

                    <button type="button"
                            class="btn btn-sm btn-outline-danger"
                            aria-label="Delete {{ $task->title }}"
                            data-toggle="modal"
                            data-target="#deleteTaskModal"
                            data-task-title="{{ $task->title }}"
                            data-delete-url="{{ route('tasks.destroy', $task) }}">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="task-card p-5 text-center">
            <h2 class="h5">No tasks yet</h2>
            <p class="text-muted mb-4">Create your first task to start tracking your work.</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ New Task</a>
        </div>
    @endforelse

    <div class="modal fade" id="deleteTaskModal" tabindex="-1" role="dialog" aria-labelledby="deleteTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteTaskModalLabel">Delete task</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong id="deleteTaskTitle"></strong>? This cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                    <form method="POST" id="deleteTaskForm" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $('#deleteTaskModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            $('#deleteTaskTitle').text(button.data('task-title'));
            $('#deleteTaskForm').attr('action', button.data('delete-url'));
        });
    </script>
@endpush
