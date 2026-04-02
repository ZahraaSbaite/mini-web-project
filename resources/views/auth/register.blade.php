@extends('layouts.app')

@section('content')
    <header style="text-align: center; padding: 2rem;">
        <h1>Create your SkillSpot Account</h1>
    </header>

    <main>
        <form method="POST" action="{{ route('register') }}" class="auth-form" style="max-width: 500px; margin: 0 auto;">
            @csrf

            <div>
                <label for="name">Full Name:</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus />
                @error('name') <span style="color:red;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top: 1rem;">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required />
                @error('email') <span style="color:red;">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top: 1rem;">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required />
            </div>

            <div style="margin-top: 1rem;">
                <label for="password_confirmation">Confirm Password:</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required />
            </div>

            <div style="margin: 1.5rem 0; border: 1px solid #ddd; padding: 1rem; border-radius: 8px;">
                <label><strong>I want to join as a:</strong></label><br>
                <div style="margin-top: 0.5rem;">
                    <input type="radio" id="student" name="role" value="student" checked>
                    <label for="student">Student (Learn)</label>
                    
                    <input type="radio" id="teacher" name="role" value="teacher" style="margin-left: 20px;">
                    <label for="teacher">Teacher (Help others)</label>
                </div>
                @error('role') <span style="color:red;">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn" style="width: 100%;">Register</button>
            
            <p style="margin-top: 1rem; text-align: center;">
                Already have an account? <a href="{{ route('login') }}">Login here</a>
            </p>
        </form>
    </main>
@endsection