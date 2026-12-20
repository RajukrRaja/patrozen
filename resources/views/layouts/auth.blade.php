<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Patrozen</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script src="{{ asset('js/crm-theme.js') }}?v=1"></script>
    <link rel="stylesheet" href="{{ asset('css/crm-workspace.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/crm-auth.css') }}?v=1">
</head>
<body class="crm-auth">
    <main class="crm-auth-shell">
        <aside class="crm-auth-visual">
            <img src="{{ asset('images/seo/development.webp') }}" class="crm-auth-photo" alt="" fetchpriority="high">
            <a class="crm-auth-brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" width="620" height="121" alt="Patrozen home"></a>
            <div class="crm-auth-visual-content">
                <h2>@yield('visual-title', 'Your projects. One connected workspace.')</h2>
                <p>@yield('visual-copy', 'Stay connected with the Patrozen team, track delivery and manage your billing in one secure portal.')</p>
                <div class="crm-auth-features">
                    <span><i aria-hidden="true">✓</i> Project milestones</span>
                    <span><i aria-hidden="true">✓</i> Secure billing access</span>
                    <span><i aria-hidden="true">✓</i> Dedicated support</span>
                </div>
            </div>
            <div class="crm-auth-visual-footer">© {{ date('Y') }} Patrozen</div>
        </aside>
        <section class="crm-auth-access" aria-labelledby="auth-heading">
            <header class="crm-auth-header">
                <a class="crm-auth-mobile-brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" width="620" height="121" alt="Patrozen home"></a>
                <a class="crm-auth-back" href="{{ route('home') }}">← Website</a>
                <button type="button" class="crm-theme-button" data-theme-toggle><span data-theme-label>Dark mode</span></button>
            </header>
            <div class="crm-auth-form-wrap">
                @yield('content')
            </div>
            <footer class="crm-auth-footer">
                <a href="{{ route('contact') }}">Contact support</a>
                <a href="{{ route('privacy') }}">Privacy policy</a>
                <a href="{{ route('terms') }}">Terms and conditions</a>
            </footer>
        </section>
    </main>
    <script src="{{ asset('js/crm-workspace.js') }}?v=1" defer></script>
</body>
</html>
