@extends('layouts.app')

@section('title', $contact->name)

@section('content')
    <h1>{{ $contact->name }}</h1>

    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Created At:</strong> {{ $contact->created_at }}</p>
    <p><strong>Updated At:</strong> {{ $contact->updated_at }}</p>

    <p>
        <a href="{{ route('contacts.edit', $contact) }}">Edit</a>
        |
        <a href="{{ route('contacts.index') }}">Back to Contacts</a>
    </p>

    <form method="POST" action="{{ route('contacts.destroy', $contact) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Delete Contact</button>
    </form>
@endsection
