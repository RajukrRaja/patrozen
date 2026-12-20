<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Workspace') | Patrozen</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script src="{{ asset('js/crm-theme.js') }}?v=1"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/site-resilience.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/workspace.css') }}?v=4">
    <link rel="stylesheet" href="{{ asset('css/patrozen-light.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/crm-workspace.css') }}?v=1">
</head>
@php
    $workspaceUser = auth()->user();
    $workspaceRole = $workspaceUser->role === 'user' ? 'Client' : ucfirst($workspaceUser->role);
    $initials = mb_strtoupper(mb_substr(trim($workspaceUser->name), 0, 1));
@endphp
<body class="ws-body">
    <a class="ws-skip" href="#workspace-content">Skip to content</a>
    <div class="ws-shell">
        <aside class="ws-sidebar" id="workspace-sidebar">
            <div class="crm-sidebar-header">
                <a class="ws-brand" href="{{ route('dashboard') }}">
                    <img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="160" height="32">
                    <small>{{ $workspaceRole }} workspace</small>
                </a>
                <button type="button" class="crm-icon-button crm-menu-toggle" aria-expanded="false" aria-controls="workspace-navigation" data-nav-toggle>☰ <span class="crm-menu-text">Menu</span></button>
            </div>
            <div id="workspace-navigation" class="crm-sidebar-navigation">
                <div class="crm-nav-search">
                    <label for="crm-page-filter">Find a page</label>
                    <input type="search" id="crm-page-filter" placeholder="Search navigation…" autocomplete="off" data-nav-filter>
                </div>
                @include('partials.workspace-nav')
            </div>
            <div class="crm-sidebar-account">
                <span class="crm-avatar">{{ $initials }}</span>
                <a href="{{ route('account') }}"><strong>{{ $workspaceUser->name }}</strong><small>{{ $workspaceRole }}</small></a>
            </div>
        </aside>
        <div class="ws-main">
            <header class="ws-top">
                <div class="crm-top-left">
                    <span class="crm-breadcrumb">{{ $workspaceRole }} workspace <span aria-hidden="true">/</span> <strong>@yield('title', 'Overview')</strong></span>
                </div>
                <div class="crm-top-actions">
                    <span class="crm-top-date">{{ now()->format('D, d M Y') }}</span>
                    <button type="button" class="crm-theme-button" data-theme-toggle aria-label="Switch color theme"><span data-theme-label>Dark mode</span></button>
                    <a class="crm-top-account" href="{{ route('account') }}" aria-label="My account"><span class="crm-avatar">{{ $initials }}</span></a>
                </div>
            </header>
            <main id="workspace-content" class="ws-content">
                @hasSection('page-title')
                    <h1 class="ws-heading">@yield('page-title')</h1>
                @endif
                @if(session('success'))
                    <div class="ws-alert" role="status">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="ws-alert ws-error" role="alert">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="ws-alert ws-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="{{ asset('js/site-resilience.js') }}?v=2" defer></script>
    <script src="{{ asset('js/crm-workspace.js') }}?v=1" defer></script>
    <noscript><style>.ws-sidebar .ws-nav{display:flex!important}.crm-menu-toggle,.crm-nav-search,.crm-theme-button{display:none!important}</style></noscript>
    @stack('scripts')
</body>
</html>
