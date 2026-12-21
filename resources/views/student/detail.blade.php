@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="w-full max-w-3xl mx-auto">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
                <p class="mt-1 text-sm text-gray-600">Viewing record for {{ $student->name }}.</p>
            </div>

            <a href="/students"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors whitespace-nowrap">
                Back to Students
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->id }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->email }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->phone }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->date_of_birth?->format('Y-m-d') ?? '—' }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->address ?? '—' }}</dd>
                </div>
            </dl>

            <div class="flex flex-wrap items-center gap-3 mt-8 pt-6 border-t border-gray-200">
                <a href="/students/{{ $student->id }}/edit"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                    Edit Student
                </a>
                <a href="/students"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Back to Students
                </a>
            </div>
        </div>
    </div>
@endsection
