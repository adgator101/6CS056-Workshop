@extends('layouts.app')

@section('title', 'Edit Contact')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Contact</h1>
            <p class="mt-1 text-sm text-gray-600">Update details for {{ $contact->name }}.</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <form method="POST" action="{{ route('contacts.update', $contact) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <x-form-input name="name" label="Name" :value="$contact->name" />

                <x-form-input name="email" label="Email" type="email" :value="$contact->email" />

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center">
                    <button type="submit"
                        class="cursor-pointer inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                        Update
                    </button>
                    <a href="{{ route('contacts.show', $contact) }}"
                        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
