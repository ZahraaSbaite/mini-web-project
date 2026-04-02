@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
    <header>
        <h1>Welcome Teacher, {{ Auth::user()->name }}</h1>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}">HOME</a></li>
                <li><a href="{{ route('teacher.dashboard') }}">DASHBOARD</a></li>
                <li><a href="{{ route('teacher.sessions') }}">PENDING SESSIONS</a></li>
                <li><a href="{{ route('courses.index') }}">COURSES</a></li>
                <li><a href="{{ route('teacher.courses.manage') }}">MANAGE COURSES</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit"
                            style="background:none;border:none;color:inherit;cursor:pointer;text-transform:uppercase;">Logout</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main>
        <div style="padding: 0 2rem; margin-bottom: 1.5rem;">
            <a href="{{ route('home') }}" class="back-arrow">← Back to Home</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success"
                style="margin: 1rem 2rem; padding: 1rem; background: #d1fae5; color: #059669; border-radius: 8px;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error"
                style="margin: 1rem 2rem; padding: 1rem; background: #fee2e2; color: #dc2626; border-radius: 8px;">
                {{ session('error') }}
            </div>
        @endif

        <section style="text-align: center; padding: 2rem;">
            <h2>Teacher Dashboard</h2>
            <p>Manage your courses and review student session requests.</p>
            <div style="margin-top: 1.5rem;">
                <a href="{{ route('teacher.courses.manage') }}" class="btn">Manage Courses</a>
                <a href="{{ route('teacher.sessions') }}" class="btn" style="margin-left: 10px;">View Pending
                    Sessions</a>
            </div>
        </section>
    </main>
@endsection
