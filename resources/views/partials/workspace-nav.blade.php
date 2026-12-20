@php
    $isAdmin = auth()->user()->role === 'admin';
    $isStaff = auth()->user()->role === 'staff';
    $navigation = $isAdmin ? [
        ['label' => 'Dashboard', 'icon' => 'speedometer2', 'route' => 'admin.dashboard', 'patterns' => ['admin.dashboard', 'dashboard']],
        ['label' => 'Customers', 'icon' => 'people', 'children' => [
            ['All users & clients', 'admin.users.index', ['admin.users.index', 'admin.users.show', 'admin.users.edit']],
            ['Add user', 'admin.users.create', ['admin.users.create']],
        ]],
        ['label' => 'Sales & leads', 'icon' => 'person-lines-fill', 'children' => [
            ['All leads', 'admin.leads.index', ['admin.leads.index', 'admin.leads.show', 'admin.leads.edit']],
            ['New lead', 'admin.leads.create', ['admin.leads.create']],
            ['Upcoming follow-ups', 'admin.leads.upcoming-follow-ups', ['admin.leads.upcoming-follow-ups']],
            ['Overdue follow-ups', 'admin.leads.overdue-follow-ups', ['admin.leads.overdue-follow-ups']],
        ]],
        ['label' => 'Projects', 'icon' => 'folder2-open', 'children' => [
            ['All projects', 'admin.projects.index', ['admin.projects.index', 'admin.projects.show', 'admin.projects.edit']],
            ['New project', 'admin.projects.create', ['admin.projects.create']],
            ['All tasks', 'admin.tasks.index', ['admin.tasks.index', 'admin.projects.tasks.*']],
        ]],
        ['label' => 'Invoicing', 'icon' => 'receipt', 'children' => [
            ['All invoices', 'admin.invoices.index', ['admin.invoices.index', 'admin.invoices.show', 'admin.invoices.edit']],
            ['Create invoice', 'admin.invoices.create', ['admin.invoices.create']],
            ['Pending invoices', 'admin.invoices.pending', ['admin.invoices.pending']],
            ['Paid invoices', 'admin.invoices.paid', ['admin.invoices.paid']],
        ]],
        ['label' => 'Reports', 'icon' => 'bar-chart-line', 'route' => 'admin.reports.index', 'patterns' => ['admin.reports.*']],
        ['label' => 'Website', 'icon' => 'globe2', 'children' => [
            ['Blog management', 'admin.blog.index', ['admin.blog.*']],
            ['Services', 'admin.services.index', ['admin.services.*']],
            ['Service categories', 'admin.service-categories.index', ['admin.service-categories.*']],
            ['Pricing plans', 'admin.pricing-plans.index', ['admin.pricing-plans.*']],
            ['Service packages', 'admin.service-packages.index', ['admin.service-packages.*']],
        ]],
    ] : [
        ['label' => 'Dashboard', 'icon' => 'speedometer2', 'route' => 'dashboard', 'patterns' => ['dashboard']],
        ['label' => 'My projects', 'icon' => 'folder2-open', 'route' => 'portal.projects.index', 'patterns' => ['portal.projects.*']],
    ];
    if (!$isAdmin && !$isStaff) {
        $navigation[] = ['label' => 'My invoices', 'icon' => 'receipt', 'route' => 'portal.invoices.index', 'patterns' => ['portal.invoices.*']];
    }
@endphp
<nav class="ws-nav crm-compact-nav" aria-label="Workspace navigation">
    @foreach($navigation as $index => $item)
        @if(isset($item['children']))
            @php
                $active = collect($item['children'])->contains(fn ($child) => request()->routeIs(...$child[2]));
            @endphp
            <details class="crm-nav-disclosure {{ $active ? 'is-current' : '' }}" data-nav-group data-nav-key="{{ $index }}" @if($active) open data-nav-active @endif>
                <summary><i class="bi bi-{{ $item['icon'] }}" aria-hidden="true"></i><span>{{ $item['label'] }}</span><i class="bi bi-chevron-right crm-chevron" aria-hidden="true"></i></summary>
                <div class="crm-nav-children">
                    @foreach($item['children'] as [$label, $name, $patterns])
                        <a data-nav-link href="{{ route($name) }}" @if(request()->routeIs(...$patterns)) aria-current="page" @endif><span class="crm-sub-indicator" aria-hidden="true"></span>{{ $label }}</a>
                    @endforeach
                </div>
            </details>
        @else
            <div class="crm-nav-direct" data-nav-group>
                <a data-nav-link href="{{ route($item['route']) }}" @if(request()->routeIs(...$item['patterns'])) aria-current="page" @endif><i class="bi bi-{{ $item['icon'] }}" aria-hidden="true"></i><span>{{ $item['label'] }}</span></a>
            </div>
        @endif
    @endforeach
    <div class="crm-nav-separator">Account</div>
    <div class="crm-nav-direct" data-nav-group>
        <a data-nav-link href="{{ route('account') }}" @if(request()->routeIs('account')) aria-current="page" @endif><i class="bi bi-gear" aria-hidden="true"></i><span>My account</span></a>
    </div>
    <div class="crm-nav-direct" data-nav-group>
        <a data-nav-link href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span>Public website</span></a>
    </div>
    <p class="crm-nav-empty" data-nav-empty hidden>No matching pages.</p>
</nav>
