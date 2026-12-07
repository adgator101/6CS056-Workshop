@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h1>Log in</h1>
    <p>Sign in to see your tasks</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf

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
            <label for="remember">
                <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Remember me
            </label>
        </div>

        <p>
            <button type="submit">Log in</button>
            <a href="{{ route('register') }}">Create an account</a>
        </p>
    </form>
@endsection
