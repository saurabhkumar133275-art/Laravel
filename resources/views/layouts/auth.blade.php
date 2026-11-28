<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Sprintboard</title>
    <meta name="description" content="Sign in to Sprintboard, your agile sprint management workspace.">
    <link rel="stylesheet" href="{{ asset('css/sprints.css') }}">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-brand-panel" aria-label="About Sprintboard">
            <a class="auth-brand" href="{{ route('login') }}">
                <span class="brand-mark">S</span>
                <span><strong>Sprintboard</strong><small>Agile Sprint System</small></span>
            </a>
            <div class="auth-brand-copy">
                <span class="auth-kicker">MOVE WORK FORWARD</span>
                <h1>Great work starts with a team in sync.</h1>
                <p>Plan your sprints, keep everyone aligned, and make meaningful progress together.</p>
            </div>
            <div class="auth-panel-footer">A clearer path from planning to progress.</div>
        </section>

        <section class="auth-content">
            <div class="auth-card">
                @yield('content')
            </div>
            <p class="auth-copyright">© {{ date('Y') }} Sprintboard</p>
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((toggleButton) => {
            toggleButton.addEventListener('click', () => {
                const input = document.getElementById(toggleButton.getAttribute('aria-controls'));
                const showPassword = input.type === 'password';
                input.type = showPassword ? 'text' : 'password';
                toggleButton.setAttribute('aria-pressed', String(showPassword));
                toggleButton.textContent = showPassword ? 'Hide' : 'Show';
            });
        });
    </script>
</body>
</html>
