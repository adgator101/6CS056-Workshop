@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>

    <p>
        <a href="{{ route('courses.create') }}">Create Course</a>
    </p>

    @forelse ($courses as $course)
        <div>
            <h2>{{ $course->title }} ({{ $course->code }})</h2>
            @if ($course->description)
                <p>{{ $course->description }}</p>
            @endif
            @if (auth()->user()->role === 'admin')
                <p>Owner: {{ $course->user?->name ?? 'Unassigned' }}</p>
            @endif

            @can('manage-course', $course)
                <p>
                    <a href="{{ route('courses.show', $course) }}">View</a>
                    |
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>
                    |
                    <form method="POST" action="{{ route('courses.destroy', $course) }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </p>
            @endcan
        </div>
        <hr>
    @empty
        <p>No courses found.</p>
    @endforelse
@endsection
