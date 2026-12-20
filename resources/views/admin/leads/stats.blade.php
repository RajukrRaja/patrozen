@extends('layouts.admin')
@section('title', 'Lead statistics')
@section('content')
<header class="crm-data-heading">
    <div><h1>Lead statistics</h1></div>
    <a class="crm-data-button" href="{{ route('admin.leads.index') }}"><i class="bi bi-list-ul" aria-hidden="true"></i> All leads</a>
</header>

<div class="crm-metrics" aria-label="Lead overview">
    @foreach([
        ['Total leads', 'total', 'people', 'admin.leads.index'],
        ['Created today', 'created_today', 'person-plus', null],
        ['High priority', 'high_priority', 'flag', null],
        ['Unassigned', 'unassigned', 'person-dash', null],
        ['Overdue follow-ups', 'overdue_follow_ups', 'calendar-event', 'admin.leads.overdue-follow-ups'],
    ] as [$label, $key, $icon, $destination])
        <article class="crm-metric">
            <span class="crm-metric-icon"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>
            <div class="crm-metric-info">
                <span class="crm-metric-label">{{ $label }}</span>
                <strong class="crm-metric-value">{{ number_format($stats[$key]) }}</strong>
                @if($destination)<a href="{{ route($destination) }}" class="crm-text-link">View</a>@endif
            </div>
        </article>
    @endforeach
</div>

<div class="ws-grid">
    <section class="crm-studio-board">
        <header class="crm-studio-board-heading"><h2>Leads by status</h2></header>
        <div class="crm-data-scroll ws-table" role="region" aria-label="Leads by status" tabindex="0">
            <table class="crm-data-table">
                <thead><tr><th scope="col">Status</th><th scope="col" class="text-end">Leads</th></tr></thead>
                <tbody>
                    @forelse($stats['by_status'] as $status)
                        <tr><td>{{ $status->status_name ?? 'Unassigned' }}</td><td class="text-end">{{ number_format($status->total) }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="text-center py-4">No leads yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="crm-studio-board">
        <header class="crm-studio-board-heading"><h2>Leads by priority</h2></header>
        <div class="crm-data-scroll ws-table" role="region" aria-label="Leads by priority" tabindex="0">
            <table class="crm-data-table">
                <thead><tr><th scope="col">Priority</th><th scope="col" class="text-end">Leads</th></tr></thead>
                <tbody>
                    @forelse($stats['by_priority'] as $priority)
                        <tr><td>{{ ucfirst($priority->priority ?? 'Unspecified') }}</td><td class="text-end">{{ number_format($priority->total) }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="text-center py-4">No leads yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
