@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Create an account</h1>
    <p>Register to manage your own tasks</p>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div>
            <label for="name">Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" required>
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation">Confirm Password</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <p>
            <button type="submit">Register</button>
            <a href="{{ route('login') }}">I already have an account</a>
        </p>
    </form>
@endsection
