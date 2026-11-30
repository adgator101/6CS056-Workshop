@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
    <h1>Contacts</h1>

    <p>
        <a href="{{ route('contacts.create') }}">Create Contact</a>
    </p>

    @forelse ($contacts as $contact)
        <div>
            <h2>{{ $contact->name }}</h2>
            <p>{{ $contact->email }}</p>
            <p>
                <a href="{{ route('contacts.show', $contact) }}">View</a>
                |
                <a href="{{ route('contacts.edit', $contact) }}">Edit</a>
                |
                <form method="POST" action="{{ route('contacts.destroy', $contact) }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </p>
        </div>
        <hr>
    @empty
        <p>No contacts found.</p>
    @endforelse
@endsection
