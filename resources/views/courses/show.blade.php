@extends('layouts.app')

@section('title', $course->title)

@section('content')
    <h1>{{ $course->title }} ({{ $course->code }})</h1>

    @if ($course->description)
        <p>{{ $course->description }}</p>
    @endif

    @if (auth()->user()->role === 'admin')
        <p>Owner: {{ $course->user?->name ?? 'Unassigned' }}</p>
    @endif

    @can('manage-course', $course)
        <p>
            <a href="{{ route('courses.edit', $course) }}">Edit</a>
            |
            <form method="POST" action="{{ route('courses.destroy', $course) }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </p>
    @endcan

    <p>
        <a href="{{ route('courses.index') }}">Back to Courses</a>
    </p>
@endsection
