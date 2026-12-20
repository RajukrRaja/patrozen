<section class="ws-card crm-section">
    <div class="crm-card-heading"><div><h2>Milestones</h2><p>Open milestones and upcoming target dates</p></div></div>
    <div class="crm-timeline">
        @forelse($milestones as $milestone)
            <a class="crm-timeline-row" href="{{ route('portal.projects.show', $milestone->project) }}">
                <span class="crm-calendar-tile"><strong>{{ $milestone->planned_date->format('d') }}</strong><small>{{ $milestone->planned_date->format('M') }}</small></span>
                <span class="crm-timeline-copy"><strong>{{ $milestone->title }}</strong><small>{{ $milestone->project->name }}</small></span>
                <span class="crm-status" data-status="{{ $milestone->planned_date->lt(today()) ? 'delayed' : $milestone->status }}">{{ $milestone->planned_date->lt(today()) ? 'Past due' : str_replace('_', ' ', $milestone->status) }}</span>
            </a>
        @empty
            <div class="crm-empty">No open milestones scheduled.</div>
        @endforelse
    </div>
</section>
