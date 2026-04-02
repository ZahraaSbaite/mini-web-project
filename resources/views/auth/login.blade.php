@extends('layouts.app')

@section('content')
    <header style="text-align: center; padding: 2rem;">
        <h1>Login to SkillSpot</h1>
    </header>

    <main>
        <form method="POST" action="{{ route('login') }}" class="auth-form" style="max-width: 400px; margin: 0 auto;">
            @csrf
            <div>
                <label for="email">Email:</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus />
            </div>
            <div style="margin-top: 1rem;">
                <label for="password">Password:</label>
                <input type="password" name="password" required />
            </div>

            <button type="submit" class="btn" style="width: 100%; margin-top: 1.5rem;">Login</button>

            <p style="margin-top: 1rem; text-align: center;">
                Don't have an account? <a href="{{ route('register') }}">Register</a>
            </p>
        </form>
    </main>
@endsection
