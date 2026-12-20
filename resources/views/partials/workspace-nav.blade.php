@php
    $isAdmin = auth()->user()->role === 'admin';
    $isStaff = auth()->user()->role === 'staff';
    $navGroups = $isAdmin ? [
        'Workspace' => [
            ['Overview', 'admin.dashboard', '▦', ['dashboard', 'admin.dashboard']],
            ['Users & clients', 'admin.users.index', '◉', ['admin.users.*']],
        ],
        'Sales' => [
            ['Leads', 'admin.leads.index', '◈', ['admin.leads.index', 'admin.leads.show', 'admin.leads.create', 'admin.leads.edit']],
            ['Upcoming follow-ups', 'admin.leads.upcoming-follow-ups', '◷', ['admin.leads.upcoming-follow-ups']],
            ['Overdue follow-ups', 'admin.leads.overdue-follow-ups', '!', ['admin.leads.overdue-follow-ups']],
        ],
        'Delivery' => [
            ['Projects & tasks', 'admin.projects.index', '▤', ['admin.projects.*']],
        ],
        'Finance' => [
            ['All invoices', 'admin.invoices.index', '▥', ['admin.invoices.index', 'admin.invoices.show', 'admin.invoices.create', 'admin.invoices.edit']],
            ['Pending invoices', 'admin.invoices.pending', '◴', ['admin.invoices.pending']],
            ['Paid invoices', 'admin.invoices.paid', '✓', ['admin.invoices.paid']],
        ],
        'Website' => [
            ['Blog management', 'admin.blog.index', '▧', ['admin.blog.*']],
            ['Services', 'admin.services.index', '◇', ['admin.services.*']],
            ['Service categories', 'admin.service-categories.index', '▦', ['admin.service-categories.*']],
            ['Pricing plans', 'admin.pricing-plans.index', '≡', ['admin.pricing-plans.*']],
            ['Service packages', 'admin.service-packages.index', '□', ['admin.service-packages.*']],
        ],
    ] : [
        'Workspace' => [
            ['Overview', 'dashboard', '▦', ['dashboard']],
            ['My projects', 'portal.projects.index', '▤', ['portal.projects.*']],
        ],
    ];
    if (!$isAdmin && !$isStaff) {
        $navGroups['Finance'] = [['My invoices', 'portal.invoices.index', '▥', ['portal.invoices.*']]];
    }
    $navGroups['Account'] = [
        ['My account', 'account', '◉', ['account']],
        ['Public website', 'home', '↗', ['home']],
    ];
@endphp
<nav class="ws-nav" aria-label="Workspace navigation">
    @foreach($navGroups as $group => $items)
        <section class="crm-nav-group" data-nav-group>
            <h2>{{ $group }}</h2>
            @foreach($items as [$label, $name, $icon, $patterns])
                <a data-nav-link href="{{ route($name) }}" @if(request()->routeIs(...$patterns)) aria-current="page" @endif>
                    <span class="crm-nav-icon" aria-hidden="true">{{ $icon }}</span><span>{{ $label }}</span>
                </a>
            @endforeach
        </section>
    @endforeach
    <p class="crm-nav-empty" data-nav-empty hidden>No matching pages.</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="ws-logout"><span class="crm-nav-icon" aria-hidden="true">↪</span> Sign out</button>
    </form>
</nav>
