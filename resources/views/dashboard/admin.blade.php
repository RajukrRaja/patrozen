@extends('layouts.admin')
@section('title', 'Business overview')
@section('content')
<header class="crm-page-heading">
    <div><p class="crm-overline">{{ now()->format('l, d F') }}</p><h1>Business overview</h1><p>Welcome back, {{ $user->name }}. Here's your business at a glance.</p></div>
    <div class="ws-actions">
        <a class="ws-btn secondary" href="{{ route('admin.projects.create') }}">New project</a>
        <a class="ws-btn" href="{{ route('admin.leads.create') }}">＋ New lead</a>
    </div>
</header>
@include('partials.workspace-metrics')
<div class="crm-main-grid">
    <section class="ws-card crm-section crm-trend-card">
        <div class="crm-card-heading">
            <div><h2>Lead acquisition</h2><p>New leads over the selected period</p></div>
            <nav class="crm-period" aria-label="Lead acquisition date range">
                @foreach([7, 30, 90] as $days)
                    <a href="{{ route('admin.dashboard', ['period' => $days]) }}" @if($period === $days) aria-current="true" @endif>{{ $days }}D</a>
                @endforeach
            </nav>
        </div>
        <div class="crm-trend-overview">
            <strong>{{ number_format($newLeads) }}</strong>
            <span class="crm-delta {{ $newLeads < $previousLeads ? 'crm-delta-down' : '' }}">{{ $newLeads >= $previousLeads ? '+' : '' }}{{ number_format($newLeads - $previousLeads) }} vs previous {{ $period }} days</span>
        </div>
        @php($peak = max(1, max(array_column($trend, 'total'))))
        <div class="crm-chart" aria-label="New leads by date">
            @foreach($trend as $point)
                <div class="crm-chart-column" title="{{ $point['range'] }}: {{ $point['total'] }} leads">
                    <div class="crm-chart-track"><div class="crm-chart-bar" style="--bar-height: {{ $point['total'] / $peak * 100 }}%"><span>{{ $point['total'] }}</span></div></div>
                    <small>{{ $point['label'] }}</small>
                </div>
            @endforeach
        </div>
    </section>
    <section class="ws-card crm-section">
        <div class="crm-card-heading"><div><h2>Lead pipeline</h2><p>Current stage distribution</p></div><a class="crm-text-link" href="{{ route('admin.leads.index') }}">View →</a></div>
        <div class="crm-pipeline-summary"><strong>{{ $winRate === null ? '—' : $winRate.'%' }}</strong><span>Win rate among won and lost leads</span></div>
        <div class="crm-pipeline">
            @forelse($pipeline as $stage)
                <div class="crm-pipeline-row">
                    <div><span>{{ $stage['name'] }}</span><strong>{{ number_format($stage['total']) }}</strong></div>
                    <div class="crm-pipeline-track"><span style="width: {{ $leadTotal ? $stage['total'] / $leadTotal * 100 : 0 }}%"></span></div>
                </div>
            @empty
                <div class="crm-empty">No pipeline stages yet.</div>
            @endforelse
        </div>
    </section>
</div>
<div class="crm-main-grid">
    <section class="ws-card crm-section">
        <div class="crm-card-heading"><div><h2>Follow-up agenda</h2><p>{{ number_format($followUpCount) }} due now · scheduled through the next 7 days</p></div><a class="crm-text-link" href="{{ route('admin.leads.overdue-follow-ups') }}">Manage →</a></div>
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
    @include('partials.workspace-statuses')
</div>
@include('partials.workspace-projects', ['projectHeading' => 'Recent projects'])
<div class="crm-main-grid">
    <section class="ws-card crm-section">
        <div class="crm-card-heading"><div><h2>Recent leads</h2><p>Latest customer enquiries</p></div><a class="crm-text-link" href="{{ route('admin.leads.index') }}">View all →</a></div>
        <div class="ws-table">
            <table>
                <thead><tr><th>Contact</th><th>Stage</th><th>Created</th></tr></thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr><td><a href="{{ route('admin.leads.show', $lead) }}">{{ trim($lead->first_name.' '.$lead->last_name) ?: 'View lead' }}</a><small>{{ $lead->company_name ?: '—' }}</small></td><td>{{ $lead->status?->name ?? 'Unassigned' }}</td><td>{{ $lead->created_at?->format('d M Y') ?? '—' }}</td></tr>
                    @empty
                        <tr><td colspan="3"><div class="crm-empty">No leads yet.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="crm-side-stack">
        @include('partials.workspace-balances')
        <a class="ws-btn secondary crm-full-button" href="{{ route('admin.invoices.create') }}">＋ Create invoice</a>
    </div>
</div>
@include('partials.workspace-invoices')
@endsection
