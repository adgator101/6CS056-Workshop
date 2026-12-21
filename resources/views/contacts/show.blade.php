@extends('layouts.app')

@section('title', $contact->name)

@section('content')
    <div class="w-full max-w-3xl mx-auto">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $contact->name }}</h1>
                <p class="mt-1 text-sm text-gray-600">Contact record details.</p>
            </div>

            <a href="{{ route('contacts.index') }}"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors whitespace-nowrap">
                Back to Contacts
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $contact->email }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Created At</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $contact->created_at }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Updated At</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $contact->updated_at }}</dd>
                </div>
            </dl>

            <div class="flex flex-wrap items-center gap-3 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('contacts.edit', $contact) }}"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                    Edit
                </a>

                <form method="POST" action="{{ route('contacts.destroy', $contact) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="cursor-pointer inline-flex items-center justify-center rounded-md border border-red-200 bg-red-50 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-100 transition-colors">
                        Delete Contact
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
