@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Available courses in the training institute.</p>
        </div>

        <a href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors whitespace-nowrap">
            Create Course
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($courses as $course)
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-5 flex flex-col gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        {{ $course->title }}
                        <span class="ml-1 inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700">
                            {{ $course->code }}
                        </span>
                    </h2>
                    @if ($course->description)
                        <p class="mt-1 text-sm text-gray-600">{{ $course->description }}</p>
                    @endif
                    @if (auth()->user()->role === 'admin')
                        <p class="mt-2 text-xs text-gray-500">Owner: {{ $course->user?->name ?? 'Unassigned' }}</p>
                    @endif
                </div>

                @can('manage-course', $course)
                    <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-gray-100 mt-auto">
                        <a href="{{ route('courses.show', $course) }}"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            View
                        </a>
                        <a href="{{ route('courses.edit', $course) }}"
                            class="inline-flex items-center rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100 transition-colors">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('courses.destroy', $course) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="cursor-pointer inline-flex items-center rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100 transition-colors">
                                Delete
                            </button>
                        </form>
                    </div>
                @endcan
            </div>
        @empty
            <div class="md:col-span-2 bg-white border border-gray-200 rounded-lg p-8 text-center text-sm text-gray-500">
                No courses found.
            </div>
        @endforelse
    </div>
@endsection
