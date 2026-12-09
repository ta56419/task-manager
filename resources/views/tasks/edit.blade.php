@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <div class="form-card p-4">
        <h1 class="h4 mb-4">Edit Task</h1>

        <form method="POST" action="{{ route('tasks.update', $task) }}" novalidate>
            @method('PUT')
            @include('tasks._form', ['submitLabel' => 'Update Task'])
        </form>
    </div>
@endsection
