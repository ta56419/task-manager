@extends('layouts.app')

@section('title', 'New Task')

@section('content')
    <div class="form-card p-4">
        <h1 class="h4 mb-4">New Task</h1>

        <form method="POST" action="{{ route('tasks.store') }}" novalidate>
            @include('tasks._form', ['submitLabel' => 'Create Task'])
        </form>
    </div>
@endsection
