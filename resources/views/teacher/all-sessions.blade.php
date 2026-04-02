@extends('layouts.app')

@section('title', 'All My Sessions')

@section('content')
    <header>
        <h1>All My Sessions</h1>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}">HOME</a></li>
                <li><a href="{{ route('teacher.dashboard') }}">DASHBOARD</a></li>
                <li><a href="{{ route('teacher.sessions') }}">PENDING SESSIONS</a></li>
                <li><a href="{{ route('teacher.sessions.all') }}">ALL SESSIONS</a></li>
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

        <section>
            <h2>All My Study Sessions</h2>

            @if ($sessions->isEmpty())
                <p style="text-align: center; color: #6b7280; padding: 2rem;">You have no study sessions yet.</p>
            @else
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f3f4f6;">
                            <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Student</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Course</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Date & Time</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Status</th>
                            <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #e5e7eb;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sessions as $session)
                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                <td style="padding: 1rem;">{{ $session->student->user->name }}</td>
                                <td style="padding: 1rem;">{{ $session->course->name }}</td>
                                <td style="padding: 1rem;">
                                    {{ \Carbon\Carbon::parse($session->date)->format('M d, Y - h:i A') }}</td>
                                <td style="padding: 1rem;">
                                    <span
                                        style="padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 500;
                                         @if ($session->status === 'pending') background: #fef3c7; color: #92400e;
                                         @elseif($session->status === 'accepted') background: #d1fae5; color: #065f46;
                                         @elseif($session->status === 'rejected') background: #fee2e2; color: #991b1b;
                                         @else background: #f3f4f6; color: #374151; @endif">
                                        {{ ucfirst($session->status) }}
                                    </span>
                                </td>
                                <td style="padding: 1rem;">
                                    @if ($session->status === 'pending')
                                        <form method="POST" action="{{ route('teacher.sessions.accept', $session->id) }}"
                                            style="display:inline;">
                                            @csrf
                                            <button type="submit"
                                                style="background: #10b981; color: white; padding: 0.5rem 1rem; border: none; border-radius: 6px; cursor: pointer; margin-right: 0.5rem;">
                                                Accept
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('teacher.sessions.reject', $session->id) }}"
                                            style="display:inline;">
                                            @csrf
                                            <button type="submit"
                                                style="background: #dc2626; color: white; padding: 0.5rem 1rem; border: none; border-radius: 6px; cursor: pointer;"
                                                onclick="return confirm('Reject this session?')">
                                                Reject
                                            </button>
                                        </form>
                                    @else
                                        <span style="color: #6b7280;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    </main>
@endsection
