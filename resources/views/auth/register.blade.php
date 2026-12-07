@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <style>
        .auth-card {
            max-width: 380px;
            margin: 40px auto;
            padding: 24px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: sans-serif;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        .auth-card h1 {
            margin: 0 0 16px;
            font-size: 22px;
        }
        .auth-field {
            margin-bottom: 14px;
        }
        .auth-field label {
            display: block;
            margin-bottom: 4px;
            font-size: 14px;
            font-weight: 600;
        }
        .auth-field input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .auth-error {
            color: #dc2626;
            font-size: 13px;
            margin: 4px 0 0;
        }
        .auth-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 16px;
        }
        .auth-actions button {
            padding: 8px 18px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .auth-actions a {
            font-size: 14px;
            color: #2563eb;
            text-decoration: none;
        }
    </style>

    <div class="auth-card">
        <h1>Register</h1>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="auth-field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <p class="auth-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <p class="auth-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <p class="auth-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <div class="auth-actions">
                <button type="submit">Register</button>
                <a href="{{ route('login') }}">Already have an account?</a>
            </div>
        </form>
    </div>
@endsection
