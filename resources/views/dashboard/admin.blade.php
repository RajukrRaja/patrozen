@extends('layouts.admin')
@section('title', 'Business overview')
@section('content')
<header class="crm-page-heading crm-dashboard-heading">
    <div><h1>Business overview</h1><p>{{ now()->format('D, d M Y') }} · Welcome back, {{ $user->name }}</p></div>
    <div class="crm-dashboard-actions">
        @include('partials.workspace-report-filter')
        <details class="crm-top-menu crm-widget-menu" data-top-menu data-widget-settings>
            <summary class="ws-btn secondary"><i class="bi bi-sliders" aria-hidden="true"></i> Widgets</summary>
            <div class="crm-top-dropdown crm-widget-options">
                @foreach(['finance' => 'Finance overview', 'pipeline' => 'Lead pipeline', 'lead-trend' => 'Lead acquisition', 'sources' => 'Lead sources', 'invoice-status' => 'Invoices overview', 'project-status' => 'Projects overview', 'task-status' => 'Tasks overview', 'task-queue' => 'Task deadlines', 'followups' => 'Follow-up agenda', 'projects' => 'Recent projects', 'leads' => 'Recent leads', 'invoices' => 'Recent invoices'] as $key => $label)
                    <label><input type="checkbox" data-widget-choice="{{ $key }}" checked> {{ $label }}</label>
                @endforeach
                <button type="button" data-widget-reset class="crm-widget-reset">Reset dashboard</button>
            </div>
        </details>
        <a class="ws-btn" href="{{ route('admin.reports.index', ['period' => $period, 'currency' => $finance['currency']]) }}"><i class="bi bi-bar-chart" aria-hidden="true"></i> Reports</a>
    </div>
</header>
@include('partials.workspace-metrics')
<div class="crm-dashboard-grid">
    <div class="crm-main-grid crm-widget-row">
        @include('partials.workspace-finance')
        @include('partials.workspace-pipeline')
    </div>
    <div class="crm-report-grid crm-widget-row">
        @include('partials.workspace-count-report', ['widget' => 'invoice-status', 'icon' => 'receipt', 'heading' => 'Invoice overview', 'description' => 'Current document status', 'counts' => $invoiceStatuses, 'destination' => route('admin.invoices.index')])
        @include('partials.workspace-count-report', ['widget' => 'project-status', 'icon' => 'folder2-open', 'heading' => 'Projects overview', 'description' => 'Current delivery status', 'counts' => $projectStatuses, 'destination' => route('admin.projects.index')])
        @include('partials.workspace-count-report', ['widget' => 'task-status', 'icon' => 'list-check', 'heading' => 'Tasks overview', 'description' => 'Current work status', 'counts' => $taskStatuses, 'destination' => route('admin.tasks.index')])
    </div>
    <div class="crm-main-grid crm-widget-row">
        @include('partials.workspace-lead-report')
        @include('partials.workspace-sources')
    </div>
    <div class="crm-main-grid crm-widget-row">
        <section class="ws-card crm-section" data-widget="task-queue">
            <div class="crm-card-heading"><div><h2><i class="bi bi-calendar2-check" aria-hidden="true"></i> Task deadlines</h2><p>{{ $openTaskCount }} open · {{ $overdueTasks }} past due</p></div><a class="crm-text-link" href="{{ route('admin.tasks.index', ['status' => 'open']) }}">All tasks <i class="bi bi-chevron-right" aria-hidden="true"></i></a></div>
            @include('partials.workspace-task-table', ['taskRows' => $workQueue])
        </section>
        <section class="ws-card crm-section" data-widget="followups">
            <div class="crm-card-heading"><div><h2><i class="bi bi-calendar-event" aria-hidden="true"></i> Follow-up agenda</h2><p>{{ number_format($followUpCount) }} due now · next 7 days</p></div><a class="crm-text-link" href="{{ route('admin.leads.overdue-follow-ups') }}">Manage <i class="bi bi-chevron-right" aria-hidden="true"></i></a></div>
            <div class="crm-timeline">
                @forelse($followUps as $lead)
                    <a class="crm-timeline-row" href="{{ route('admin.leads.show', $lead) }}">
                        <span class="crm-calendar-tile"><strong>{{ $lead->next_follow_up_at->format('d') }}</strong><small>{{ $lead->next_follow_up_at->format('M') }}</small></span>
                        <span class="crm-timeline-copy"><strong>{{ trim($lead->first_name.' '.$lead->last_name) ?: 'View lead' }}</strong><small>{{ $lead->company_name ?: ($lead->status?->name ?? 'Lead') }} · {{ $lead->next_follow_up_at->format('g:i A') }}</small></span>
                        <span class="crm-status" data-status="{{ $lead->next_follow_up_at->lte(now()) ? 'delayed' : 'upcoming' }}">{{ $lead->next_follow_up_at->lte(now()) ? 'Due' : 'Upcoming' }}</span>
                    </a>
                @empty
                    <div class="crm-empty">No follow-ups due in this window.</div>
                @endforelse
            </div>
        </section>
    </div>
    <div data-widget="projects">
        @include('partials.workspace-projects', ['projectHeading' => 'Recent projects'])
    </div>
    <div class="crm-main-grid crm-widget-row">
        <section class="ws-card crm-section" data-widget="leads">
            <div class="crm-card-heading"><div><h2><i class="bi bi-people" aria-hidden="true"></i> Recent leads</h2><p>Latest customer enquiries</p></div><a class="crm-text-link" href="{{ route('admin.leads.index') }}">View all <i class="bi bi-chevron-right" aria-hidden="true"></i></a></div>
            <div class="ws-table"><table><thead><tr><th>Contact</th><th>Stage</th><th>Created</th></tr></thead><tbody>
                @forelse($leads as $lead)
                    <tr><td><a href="{{ route('admin.leads.show', $lead) }}">{{ trim($lead->first_name.' '.$lead->last_name) ?: 'View lead' }}</a><small>{{ $lead->company_name ?: '—' }}</small></td><td>{{ $lead->status?->name ?? 'Unassigned' }}</td><td>{{ $lead->created_at?->format('d M Y') ?? '—' }}</td></tr>
                @empty
                    <tr><td colspan="3"><div class="crm-empty">No leads yet.</div></td></tr>
                @endforelse
            </tbody></table></div>
        </section>
        <div class="crm-side-stack" data-widget="invoices">
            @include('partials.workspace-balances')
            @include('partials.workspace-invoices')
        </div>
    </div>
</div>
@endsection
