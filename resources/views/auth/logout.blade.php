<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <title>Logging out...</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}" />
</head>

<body>
    <div style="text-align:center; padding:50px;">
        <h2>Logging out...</h2>
        <p>Please wait while we log you out.</p>
    </div>

    <script>
        // Auto-submit logout form
        setTimeout(() => {
            window.location.href = '{{ route('logout') }}';
        }, 500);
    </script>
</body>

</html>
