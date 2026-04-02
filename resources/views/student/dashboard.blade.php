@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
    <header>
        <h1>Welcome {{ Auth::user()->name }}</h1>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('student.dashboard') }}">Book a Session</a></li>
                <li><a href="{{ route('student.sessions') }}">Sessions</a></li>
                <li><a href="{{ route('courses.index') }}">Courses</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit"
                            style="background:none;border:none;color:inherit;cursor:pointer;">Logout</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main>
        <div style="padding: 0 2rem; margin-bottom: 1.5rem;">
            <a href="{{ route('home') }}" class="back-arrow">Back to Home</a>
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

        <section id="book">
            <h2>Book a Studying Session</h2>
            <form method="POST" action="{{ route('student.sessions.store') }}">
                @csrf

                <label for="teacher">Select a teacher:</label>
                <select id="teacher" name="teacher_id" required>
                    <option value="">-- Select --</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>
                    @endforeach
                </select>

                <label for="course">Choose a Course:</label>
                <select id="course" name="course_id" required>
                    <option value="">-- Select --</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }} - {{ $course->category }}</option>
                    @endforeach
                </select>
                <div id="course-info" class="course-info"></div>

                <label for="date">Select Date:</label>
                <input type="datetime-local" id="date" name="date" required />

                <button type="submit">Book Session</button>
            </form>
        </section>
    </main>

    @push('scripts')
        <script>
            // Set minimum date to today
            const dateInput = document.getElementById('date');
            if (dateInput) {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                dateInput.min = now.toISOString().slice(0, 16);
            }

            // Show course description
            const courseSelect = document.getElementById('course');
            const courseInfo = document.getElementById('course-info');

            if (courseSelect && courseInfo) {
                courseSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const courseId = this.value;

                    if (courseId) {
                        // You can fetch course details via AJAX if needed
                        courseInfo.textContent = 'Loading course details...';

                        // For now, just show the selection
                        courseInfo.textContent = `Selected: ${selectedOption.text}`;
                    } else {
                        courseInfo.textContent = '';
                    }
                });
            }
        </script>
    @endpush
@endsection
