<section class="ws-card crm-section" data-widget="sources">
    <div class="crm-card-heading"><div><h2><i class="bi bi-signpost-split" aria-hidden="true"></i> Lead sources</h2><p>Acquisition channels · last {{ $period }} days</p></div></div>
    <div class="crm-pipeline">
        @forelse($leadSources as $source)
            <div class="crm-pipeline-row"><div><span>{{ $source['name'] }}</span><strong>{{ number_format($source['total']) }} <small>{{ $newLeads ? round($source['total'] / $newLeads * 100) : 0 }}%</small></strong></div><div class="crm-pipeline-track"><span style="width: {{ $newLeads ? $source['total'] / $newLeads * 100 : 0 }}%"></span></div></div>
        @empty
            <div class="crm-empty">No leads recorded in this period.</div>
        @endforelse
    </div>
</section>
