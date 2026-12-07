@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <h1>Tasks</h1>

    <p>
        <a href="{{ route('tasks.create') }}">Create Task</a>
    </p>

    @forelse ($tasks as $task)
        <div>
            <h2>{{ $task->title }}</h2>
            @if ($task->description)
                <p>{{ $task->description }}</p>
            @endif
            <p>Status: {{ $task->is_completed ? 'Completed' : 'Pending' }}</p>
            @can('view-all-tasks')
                <p>Owner: {{ $task->user?->name ?? 'Unassigned' }}</p>
            @endcan

            @can('manage-task', $task)
                <p>
                    <a href="{{ route('tasks.show', $task) }}">View</a>
                    |
                    <a href="{{ route('tasks.edit', $task) }}">Edit</a>
                    |
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </p>
            @endcan
        </div>
        <hr>
    @empty
        <p>No tasks found.</p>
    @endforelse
@endsection
