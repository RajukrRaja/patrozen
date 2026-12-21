@php
    $workspaceTitle = match (true) {
        request()->routeIs('admin.analytics.*') => 'Visitor analytics',
        request()->routeIs('admin.leads.*') => 'Leads',
        request()->routeIs('admin.projects.tasks.*', 'admin.tasks.*') => 'Tasks',
        request()->routeIs('admin.projects.*', 'portal.projects.*') => 'Projects',
        request()->routeIs('admin.users.*') => 'Customers',
        request()->routeIs('admin.invoices.*', 'portal.invoices.*') => 'Invoices',
        request()->routeIs('admin.blog.*') => 'Blog',
        request()->routeIs('admin.services.*', 'admin.service-categories.*', 'admin.pricing-plans.*', 'admin.service-packages.*') => 'Website',
        default => 'Workspace',
    };
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $workspaceTitle) | Patrozen</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script src="{{ asset('js/crm-theme.js') }}?v=2"></script>
    <script src="{{ asset('js/crm-appearance.js') }}?v=2"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/site-resilience.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/workspace.css') }}?v=4">
    <link rel="stylesheet" href="{{ asset('css/patrozen-light.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/crm-workspace.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/crm-compact.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/crm-polish.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/crm-data-workspace.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/crm-studio.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/crm-appearance-options.css') }}?v=1">
</head>
@php
    $workspaceUser = auth()->user();
    $workspaceRole = $workspaceUser->role === 'user' ? 'Client' : ucfirst($workspaceUser->role);
    $initials = mb_strtoupper(mb_substr(trim($workspaceUser->name), 0, 1));
    $workspaceHome = $workspaceUser->role === 'admin' ? route('admin.dashboard') : route('dashboard');
@endphp
<body class="ws-body crm-compact crm-studio{{ request()->routeIs('*.create', '*.edit') ? ' crm-form-page' : '' }}" data-workspace-role="{{ $workspaceUser->role }}" data-workspace-user="{{ $workspaceUser->id }}">
    <a class="ws-skip" href="#workspace-content">Skip to content</a>
    <header class="ws-top crm-topbar">
        <div class="crm-studio-top-start">
            <button type="button" class="crm-top-icon crm-menu-toggle" aria-expanded="true" aria-controls="workspace-sidebar" aria-label="Toggle navigation" data-nav-toggle><i class="bi bi-layout-sidebar-inset" aria-hidden="true"></i></button>
            <a href="{{ $workspaceHome }}" class="crm-mobile-brand" aria-label="Patrozen dashboard"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="105" height="21"></a>
        </div>
        <div class="crm-top-main">
            <div class="crm-top-left">
                <a class="crm-home-label" href="{{ $workspaceHome }}" aria-label="Dashboard" title="Dashboard"><i class="bi bi-house-door" aria-hidden="true"></i></a>
                <i class="bi bi-chevron-right crm-crumb-divider" aria-hidden="true"></i>
                <span class="crm-breadcrumb">@yield('title', $workspaceTitle)</span>
            </div>
            <div class="crm-top-actions">
                <button type="button" class="crm-top-icon crm-nav-search-trigger" data-nav-search aria-label="Find a page" aria-keyshortcuts="Control+K Meta+K" title="Find a page (Ctrl/Command + K)"><i class="bi bi-search" aria-hidden="true"></i><span class="crm-command-label">Find a page</span><kbd>Ctrl K</kbd></button>
                @if($workspaceUser->role === 'admin')
                    <details class="crm-top-menu" data-top-menu>
                        <summary class="crm-quick-create"><i class="bi bi-plus-lg" aria-hidden="true"></i><span>Create</span><i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                        <div class="crm-top-dropdown">
                            <a href="{{ route('admin.leads.create') }}"><i class="bi bi-person-plus" aria-hidden="true"></i> New lead</a>
                            <a href="{{ route('admin.projects.create') }}"><i class="bi bi-folder-plus" aria-hidden="true"></i> New project</a>
                            <a href="{{ route('admin.invoices.create') }}"><i class="bi bi-receipt" aria-hidden="true"></i> New invoice</a>
                            <a href="{{ route('admin.users.create') }}"><i class="bi bi-people" aria-hidden="true"></i> New user</a>
                        </div>
                    </details>
                @endif
                @include('partials.workspace-appearance')
                <button type="button" class="crm-top-icon crm-theme-switch" data-theme-toggle aria-label="Switch color theme"><i class="bi bi-moon-stars" aria-hidden="true"></i><span class="crm-sr-only" data-theme-label>Dark mode</span></button>
                <span class="crm-top-divider"></span>
                <details class="crm-top-menu" data-top-menu>
                    <summary class="crm-top-icon pz-notif-bell" aria-label="Notifications"><i class="bi bi-bell" aria-hidden="true"></i>@if(auth()->user() && auth()->user()->unreadNotifications->count())<span style="background:#dc2626;color:#fff;border-radius:999px;padding:0 6px;font-size:11px;">{{ auth()->user()->unreadNotifications->count() }}</span>@endif</summary>
                    <div class="crm-top-dropdown" style="min-width:300px;max-height:380px;overflow:auto;">
                        @forelse(auth()->user()->notifications()->latest()->limit(10)->get() as $n)
                            <a href="{{ $n->data['url'] ?? '#' }}" style="{{ $n->read_at ? 'opacity:.6' : 'font-weight:600' }}">{{ $n->data['message'] ?? 'Notification' }} — {{ $n->data['name'] ?? '' }}<br><small>{{ $n->created_at->diffForHumans() }}</small></a>
                        @empty
                            <span class="crm-profile-info">No notifications yet</span>
                        @endforelse
                        <form method="POST" action="{{ route('admin.notifications.read-all') }}">@csrf<button type="submit">Mark all read</button></form>
                    </div>
                </details>
                <details class="crm-top-menu crm-profile-menu" data-top-menu>
                    <summary>
                        <span class="crm-avatar">{{ $initials }}</span>
                        <span class="crm-profile-name">{{ $workspaceUser->name }}</span>
                        <i class="bi bi-chevron-down" aria-hidden="true"></i>
                    </summary>
                    <div class="crm-top-dropdown">
                        <span class="crm-profile-info"><strong>{{ $workspaceUser->name }}</strong><small>{{ $workspaceRole }}</small></span>
                        <a href="{{ route('account') }}"><i class="bi bi-person-circle" aria-hidden="true"></i> My account</a>
                        <a href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Visit website</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sign out</button></form>
                    </div>
                </details>
            </div>
        </div>
    </header>
    <div class="ws-shell">
        <aside class="ws-sidebar" id="workspace-sidebar" aria-label="Sidebar">
            <div class="crm-studio-brand">
                <a href="{{ $workspaceHome }}" class="crm-studio-brand-link" title="Patrozen dashboard">
                    <span class="crm-studio-brand-mark" aria-hidden="true">P</span>
                    <span class="crm-studio-brand-copy"><strong>Patrozen</strong><small>{{ $workspaceRole }} workspace</small></span>
                </a>
                <button type="button" class="crm-studio-sidebar-dismiss" data-nav-dismiss aria-label="Close navigation"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
            </div>
            <div class="crm-sidebar-navigation" id="workspace-navigation">
                <div class="crm-nav-search">
                    <label for="crm-page-filter">Find a page</label>
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search" id="crm-page-filter" placeholder="Search navigation…" autocomplete="off" data-nav-filter>
                </div>
                @include('partials.workspace-nav')
            </div>
            <div class="crm-sidebar-footer">
                <a href="{{ route('account') }}" class="crm-sidebar-profile" title="My account">
                    <span class="crm-avatar">{{ $initials }}</span>
                    <span class="crm-sidebar-profile-copy"><strong>{{ $workspaceUser->name }}</strong><small>{{ $workspaceRole }}</small></span>
                    <i class="bi bi-gear" aria-hidden="true"></i>
                </a>
            </div>
        </aside>
        <button type="button" class="crm-sidebar-backdrop" data-nav-backdrop aria-label="Close navigation" hidden></button>
        <div class="ws-main">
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
    <script src="{{ asset('js/crm-workspace.js') }}?v=4" defer></script>
    <noscript><style>.crm-compact .ws-sidebar{position:static!important;transform:none!important;visibility:visible!important;width:auto!important}.crm-compact .ws-shell{display:block!important;padding-top:0!important}.crm-compact .ws-main{margin:0!important}.crm-compact .crm-topbar{position:static!important}.crm-menu-toggle,.crm-nav-search,.crm-theme-switch,.crm-nav-search-trigger{display:none!important}</style></noscript>
    <script src="{{ asset('js/crm-polish.js') }}?v=1" defer></script>
    <script src="{{ asset('js/crm-data-workspace.js') }}?v=2" defer></script>
    <script src="{{ asset('js/crm-studio.js') }}?v=1" defer></script>
    @stack('scripts')
</body>
</html>
