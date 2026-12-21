@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="w-full max-w-md mx-auto my-4 sm:my-10">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Register</h1>
            <p class="text-sm text-gray-600 mb-6">Create a new Institute Management account.</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <x-form-input name="name" label="Name" required />

                <x-form-input name="email" label="Email" type="email" required />

                <x-form-input name="password" label="Password" type="password" required />

                <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                    <button type="submit"
                        class="cursor-pointer inline-flex items-center justify-center rounded-md bg-blue-600 px-5 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                        Register
                    </button>
                    <a href="{{ route('login') }}"
                        class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline text-center">
                        Already have an account?
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
