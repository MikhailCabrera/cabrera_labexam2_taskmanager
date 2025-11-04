@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-check2-square"></i> My Tasks</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-success"><i class="bi bi-plus-circle"></i> Add Task</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search tasks...">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
    </div>
</form>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($tasks->isEmpty())
    <div class="text-center mt-5 text-muted">
        <i class="bi bi-emoji-smile" style="font-size: 3rem;"></i>
        <p>No tasks found. Start by creating one!</p>
    </div>
@else
    <div class="row">
        @foreach($tasks as $task)
        <div class="col-md-4 mb-3">
            <div class="card {{ $task->status == 'completed' ? 'border-success' : '' }}">
                <div class="card-body">
                    <h5 class="card-title d-flex justify-content-between">
                        {{ $task->title }}
                        @if($task->status == 'completed')
                            <span class="badge bg-success">Done</span>
                        @else
                            <span class="badge bg-warning text-dark">{{ ucfirst($task->status) }}</span>
                        @endif
                    </h5>
                    <p class="card-text small text-muted">{{ $task->description }}</p>
                    <p class="small"><i class="bi bi-calendar-event"></i> Due: {{ $task->due_date ?? 'No date' }}</p>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @if($task->status != 'completed')
                        <form action="{{ route('tasks.complete', $task) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-outline-success"><i class="bi bi-check-lg"></i></button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
