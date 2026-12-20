<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Patrozen</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script src="{{ asset('js/crm-theme.js') }}?v=2"></script>
    <script src="{{ asset('js/crm-appearance.js') }}?v=2"></script>
    <link rel="stylesheet" href="{{ asset('css/crm-workspace.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/crm-auth.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/crm-polish.css') }}?v=1">
</head>
<body class="crm-auth">
    <div class="crm-auth-shell">
        <header class="crm-auth-header">
            <a class="crm-auth-brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" width="620" height="121" alt="Patrozen home"></a>
            <nav aria-label="Authentication navigation"><a class="crm-auth-back" href="{{ route('home') }}">← Website</a><button type="button" class="crm-theme-button" data-theme-toggle><span data-theme-label>Dark mode</span></button></nav>
        </header>
        <main class="crm-auth-access" aria-labelledby="auth-heading">
            <div class="crm-auth-form-wrap">
                @yield('content')
            </div>
        </main>
        <footer class="crm-auth-footer">
            <a href="{{ route('contact') }}">Contact support</a>
            <a href="{{ route('privacy') }}">Privacy policy</a>
            <a href="{{ route('terms') }}">Terms and conditions</a>
            <span>© {{ date('Y') }} Patrozen</span>
        </footer>
    </div>
    <script src="{{ asset('js/crm-workspace.js') }}?v=3" defer></script>
</body>
</html>
