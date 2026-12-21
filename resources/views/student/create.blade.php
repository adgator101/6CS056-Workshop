@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Create Student</h1>
            <p class="mt-1 text-sm text-gray-600">Register a new student record in the system.</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <form action="/student" method="POST" class="space-y-5">
                @csrf

                @if ($errors->any())
                    <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <h3 class="font-semibold">Please fix the following errors:</h3>
                        <ul class="mt-1.5 list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <x-form-input name="name" label="Name" />

                <x-form-input name="email" label="Email" type="email" />

                <x-form-input name="phone" label="Phone" />

                <x-form-textarea name="address" label="Address" :rows="3" />

                <x-form-input name="date_of_birth" label="Date of Birth" type="date" />

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center">
                    <button type="submit"
                        class="cursor-pointer inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                        Create Student
                    </button>
                    <a href="/students"
                        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Back to Students
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
