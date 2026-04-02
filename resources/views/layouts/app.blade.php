<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'SkillSpot - Study Session Management')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}" />
    @stack('styles')
</head>

<body>
    @yield('content')

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>SkillSpot</h3>
                    <p>Empowering learners worldwide through quality education.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('courses.index') }}">Courses</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact Us</h4>
                    <ul>
                        <li>Email: <a href="mailto:info@SkillSpot.com">info@SkillSpot.com</a></li>
                        <li>Phone: 01557755</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 SkillSpot. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('auth.js') }}"></script>
    <script src="{{ asset('sessions.js') }}"></script>
    <script src="{{ asset('coursesManager.js') }}"></script>
    @stack('scripts')
</body>

</html>
