@extends('layouts.app')

@section('title', 'Welcome to SkillSpot')

@section('content')
    <header>
        <h1>Welcome to SkillSpot</h1>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('courses.index') }}">Courses</a></li>
                @auth
                    @if (Auth::user()->role === 'teacher')
                        <li><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                        <li><a href="{{ route('teacher.sessions') }}">Pending Sessions</a></li>
                        <li><a href="{{ route('teacher.courses.manage') }}">Manage Courses</a></li>
                    @else
                        <li><a href="{{ route('student.dashboard') }}">Book a Session</a></li>
                        <li><a href="{{ route('student.sessions') }}">My Sessions</a></li>
                    @endif
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit"
                                style="background:none;border:none;color:inherit;cursor:pointer;">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </nav>
    </header>

    <main>
        <section id="intro">
            <h2>About Our Website</h2>
            <p>SkillSpot is an educational platform designed to help students get support and learn from
                others.</p>
            <h3>Our Services Include:</h3>
            <ul>
                <li>Taking sessions</li>
                <li>Giving courses</li>
                <li>Assignments</li>
            </ul>
        </section>

        <section id="appointment-info">
            <h2>Book Your Studying Session</h2>
            <p>Booking a studying session with us is easy! Choose the course, helper, and the time that works best for you.
            </p>
            @auth
                @if (Auth::user()->role === 'student')
                    <a href="{{ route('student.dashboard') }}" class="btn">Book a Session</a>
                @else
                    <a href="{{ route('teacher.dashboard') }}" class="btn">Go to Dashboard</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn" id="book-btn">Book a Session</a>
            @endauth
        </section>

        <section style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('courses.index') }}" class="btn">View All Courses</a>
        </section>
    </main>
@endsection
