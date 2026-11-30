@extends('layouts.app')

@section('title', 'Create Contact')

@section('content')
    <h1>Create Contact</h1>

    <form method="POST" action="{{ route('contacts.store') }}">
        @csrf

        <div>
            <label for="name">Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <p>
            <button type="submit">Save</button>
            <a href="{{ route('contacts.index') }}">Cancel</a>
        </p>
    </form>
@endsection
