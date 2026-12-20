<section class="ws-card crm-section" data-widget="pipeline">
    <div class="crm-card-heading"><div><h2><i class="bi bi-diagram-3" aria-hidden="true"></i> Lead pipeline</h2><p>Live stage distribution</p></div><a class="crm-text-link" href="{{ route('admin.leads.index') }}">Manage <i class="bi bi-chevron-right" aria-hidden="true"></i></a></div>
    <div class="crm-pipeline-summary">
        <div class="crm-small-stat"><strong>{{ number_format($leadTotal) }}</strong><span>Total leads</span></div>
        <div class="crm-small-stat"><strong>{{ number_format($wonLeads) }}</strong><span>Won</span></div>
        <div class="crm-small-stat"><strong>{{ $winRate === null ? '—' : $winRate.'%' }}</strong><span>Win rate</span></div>
    </div>
    <div class="crm-pipeline">
        @forelse($pipeline as $stage)
            <div class="crm-pipeline-row"><div><span>{{ $stage['name'] }}</span><strong>{{ number_format($stage['total']) }}</strong></div><div class="crm-pipeline-track"><span style="width: {{ $leadTotal ? $stage['total'] / $leadTotal * 100 : 0 }}%"></span></div></div>
        @empty
            <div class="crm-empty">No pipeline stages yet.</div>
        @endforelse
    </div>
    <div class="crm-chart-footer"><span>Win rate = won / (won + lost)</span><span>{{ number_format($clientTotal) }} client accounts</span></div>
</section>
