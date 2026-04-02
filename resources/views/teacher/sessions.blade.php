@extends('layouts.app')

@section('title', 'Pending Sessions')

@push('styles')
    <style>
        .session-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1.2rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .session-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }

        .student-name {
            font-weight: bold;
            color: #2563eb;
        }

        .session-course {
            font-size: 1.1rem;
            margin: 0.3rem 0;
        }

        .session-date {
            color: #6b7280;
            font-size: 0.95rem;
        }

        .session-actions {
            margin-top: 1rem;
            text-align: right;
        }

        .accept-btn {
            background: #10b981 !important;
            color: white !important;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 0.5rem;
        }

        .reject-btn {
            background: #dc2626 !important;
            color: white !important;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .no-sessions {
            text-align: center;
            padding: 2rem;
            color: #6b7280;
        }
    </style>
@endpush

@section('content')
    <header>
        <h1>Pending Session Requests</h1>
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

    <main style="padding: 2rem;">
        <div style="margin-bottom: 1.5rem;">
            <a href="{{ route('teacher.dashboard') }}" class="back-arrow">← Back to Dashboard</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success"
                style="margin-bottom: 1rem; padding: 1rem; background: #d1fae5; color: #059669; border-radius: 8px;">
                {{ session('success') }}
            </div>
        @endif

        <div id="sessions-container">
            @if ($pendingSessions->isEmpty())
                <div class="no-sessions">
                    <h3>No pending sessions</h3>
                    <p>Students will appear here when they book sessions.</p>
                </div>
            @else
                <h2>Student Requests</h2>

                @foreach ($pendingSessions as $session)
                    <div class="session-card">
                        <div class="session-header">
                            <span class="student-name">{{ $session->student->user->name }}</span>
                            <span
                                class="session-date">{{ \Carbon\Carbon::parse($session->date)->format('M d, Y - h:i A') }}</span>
                        </div>
                        <div class="session-course">{{ $session->course->name }}</div>
                        <div class="session-actions">
                            <form method="POST" action="{{ route('teacher.sessions.accept', $session->id) }}"
                                style="display:inline;">
                                @csrf
                                <button type="submit" class="accept-btn">Accept</button>
                            </form>
                            <form method="POST" action="{{ route('teacher.sessions.reject', $session->id) }}"
                                style="display:inline;">
                                @csrf
                                <button type="submit" class="reject-btn"
                                    onclick="return confirm('Reject this session?')">Reject</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </main>
@endsection
