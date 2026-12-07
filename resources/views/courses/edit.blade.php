@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1>Edit Course</h1>

    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Title</label><br>
            <input type="text" id="title" name="title" value="{{ old('title', $course->title) }}" required>
            @error('title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="code">Code</label><br>
            <input type="text" id="code" name="code" value="{{ old('code', $course->code) }}" required>
            @error('code')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4">{{ old('description', $course->description) }}</textarea>
            @error('description')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <p>
            <button type="submit">Update</button>
            <a href="{{ route('courses.index') }}">Cancel</a>
        </p>
    </form>
@endsection
