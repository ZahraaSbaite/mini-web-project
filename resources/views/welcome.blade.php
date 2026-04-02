<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Welcome to SkillSpot</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}" />
</head>

<body class="welcome-page">
    <header>
        <h1>SkillSpot</h1>
        <nav>
            <ul>
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}">Register</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="intro">
            <h2>Learn Together, Grow Together</h2>
            <p>SkillSpot is an educational platform designed for students to get support and learn from
                others.</p>
        </section>

        <section id="cta">
            <h3>Ready to start?</h3>
            <div class="btn-group">
                <a href="{{ route('register') }}" class="btn">Join as a Student</a>
                <a href="{{ route('register') }}" class="btn">Join as a Teacher</a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SkillSpot. All rights reserved.</p>
    </footer>
</body>

</html>
