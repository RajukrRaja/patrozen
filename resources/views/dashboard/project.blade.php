@extends('layouts.admin')
@section('title', $project->name)
@section('content')
<header class="crm-page-heading"><div><p class="crm-overline">{{ $project->project_code }}</p><h1>{{ $project->name }}</h1><p>Project delivery and milestones</p></div><a class="ws-btn secondary" href="{{ route('portal.projects.index') }}">← My projects</a></header>
<div class="crm-main-grid">
    <section class="ws-card crm-section">
        <div class="crm-card-heading"><div><h2>Delivery progress</h2><p>Current completion recorded by your project team</p></div><span class="crm-status" data-status="{{ $project->status }}">{{ str_replace('_', ' ', $project->status) }}</span></div>
        <div class="crm-trend-overview"><strong>{{ $project->progress ?? 0 }}%</strong></div>
        <progress class="crm-project-progress" max="100" value="{{ max(0, min(100, $project->progress ?? 0)) }}" aria-label="Project completion"></progress>
    </section>
    <section class="ws-card crm-section">
        <div class="crm-card-heading"><div><h2>Schedule</h2><p>Planned project dates</p></div></div>
        <div class="crm-balance-list"><div class="crm-balance"><span>Start date</span><strong>{{ $project->start_date?->format('d M Y') ?? 'Not scheduled' }}</strong></div><div class="crm-balance"><span>Target date</span><strong>{{ $project->planned_end_date?->format('d M Y') ?? 'Not scheduled' }}</strong></div></div>
    </section>
</div>
<section class="ws-card crm-section">
    <div class="crm-card-heading"><div><h2>Milestones</h2><p>Delivery checkpoints and status</p></div></div>
    <div class="ws-table"><table><thead><tr><th>Milestone</th><th>Status</th><th>Target date</th></tr></thead><tbody>
        @forelse($project->milestones as $milestone)
            <tr><td><strong>{{ $milestone->title }}</strong></td><td><span class="crm-status" data-status="{{ $milestone->status }}">{{ str_replace('_', ' ', $milestone->status) }}</span></td><td>{{ $milestone->planned_date?->format('d M Y') ?? '—' }}</td></tr>
        @empty
            <tr><td colspan="3"><div class="crm-empty">No milestones scheduled.</div></td></tr>
        @endforelse
    </tbody></table></div>
</section>
@endsection
