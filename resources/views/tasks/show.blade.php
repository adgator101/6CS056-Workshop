@extends('layouts.app')

@section('title', $task->title)

@section('content')
    <h1>{{ $task->title }}</h1>

    @if ($task->description)
        <p>{{ $task->description }}</p>
    @endif

    <p>Status: {{ $task->is_completed ? 'Completed' : 'Pending' }}</p>

    @can('view-all-tasks')
        <p>Owner: {{ $task->user?->name ?? 'Unassigned' }}</p>
    @endcan

    @can('manage-task', $task)
        <p>
            <a href="{{ route('tasks.edit', $task) }}">Edit</a>
            |
            <form method="POST" action="{{ route('tasks.destroy', $task) }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </p>
    @endcan

    <p>
        <a href="{{ route('tasks.index') }}">Back to Tasks</a>
    </p>
@endsection
