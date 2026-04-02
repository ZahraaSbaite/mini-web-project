@extends('layouts.app')

@section('title', 'Our Courses - SkillSpot')

@section('content')
    <header>
        <h1>Our Courses</h1>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}">HOME</a></li>
                @auth
                    @if (Auth::user()->role === 'teacher')
                        <li><a href="{{ route('teacher.dashboard') }}">DASHBOARD</a></li>
                        <li><a href="{{ route('teacher.sessions') }}">PENDING SESSIONS</a></li>
                        <li><a href="{{ route('courses.index') }}">COURSES</a></li>
                        <li><a href="{{ route('teacher.courses.manage') }}">MANAGE COURSES</a></li>
                    @else
                        <li><a href="{{ route('student.dashboard') }}">BOOK A SESSION</a></li>
                        <li><a href="{{ route('student.sessions') }}">SESSIONS</a></li>
                        <li><a href="{{ route('courses.index') }}">COURSES</a></li>
                    @endif
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit"
                                style="background:none;border:none;color:inherit;cursor:pointer;text-transform:uppercase;">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('courses.index') }}">COURSES</a></li>
                    <li><a href="{{ route('login') }}">LOGIN</a></li>
                    <li><a href="{{ route('register') }}">REGISTER</a></li>
                @endauth
            </ul>
        </nav>
    </header>

    <main>
        @php
            $categorizedCourses = [
                'major' => [
                    'title' => '🎓 Major Courses',
                    'desc' => 'Core computer science subjects for undergraduate students.',
                    'courses' => $courses->where('category', 'major'),
                ],
                'remedial' => [
                    'title' => '🛠️ Remedial Courses',
                    'desc' => 'Foundational topics to strengthen your academic readiness.',
                    'courses' => $courses->where('category', 'remedial'),
                ],
                'english' => [
                    'title' => '🇬🇧 English Courses',
                    'desc' => 'Improve communication and technical writing skills.',
                    'courses' => $courses->where('category', 'english'),
                ],
                'arabic' => [
                    'title' => '🇸🇦 Arabic Courses',
                    'desc' => 'Enhance Arabic proficiency for academic and professional contexts.',
                    'courses' => $courses->where('category', 'arabic'),
                ],
            ];
        @endphp

        @foreach ($categorizedCourses as $category => $data)
            @if ($data['courses']->isNotEmpty())
                <section class="course-category">
                    <h2>{{ $data['title'] }}</h2>
                    <p>{{ $data['desc'] }}</p>
                    <div class="course-grid">
                        @foreach ($data['courses'] as $course)
                            <div class="course-card">
                                <h3>{{ $course->name }}</h3>
                                <p>{{ $course->description }}</p>
                                @if ($course->teacher && $course->teacher->user)
                                    <small style="color: #6b7280; display: block; margin-top: 0.5rem;">
                                        Teacher: {{ $course->teacher->user->name }}
                                    </small>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach

        @if ($courses->isEmpty())
            <section style="text-align: center; padding: 3rem;">
                <p style="font-size: 1.2rem; color: #6b7280;">No courses available at the moment.</p>
                @auth
                    @if (Auth::user()->role === 'teacher')
                        <a href="{{ route('teacher.courses.manage') }}" class="btn" style="margin-top: 1rem;">Add Your First
                            Course</a>
                    @endif
                @endauth
            </section>
        @endif
    </main>
@endsection
