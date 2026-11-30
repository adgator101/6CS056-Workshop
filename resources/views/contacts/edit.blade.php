@extends('layouts.app')

@section('title', 'Edit Contact')

@section('content')
    <h1>Edit Contact</h1>

    <form method="POST" action="{{ route('contacts.update', $contact) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $contact->name) }}">
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email', $contact->email) }}">
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <p>
            <button type="submit">Update</button>
            <a href="{{ route('contacts.show', $contact) }}">Cancel</a>
        </p>
    </form>
@endsection
