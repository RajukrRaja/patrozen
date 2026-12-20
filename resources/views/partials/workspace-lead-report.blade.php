<section class="ws-card crm-section crm-trend-card" data-widget="lead-trend">
    <div class="crm-card-heading"><div><h2><i class="bi bi-graph-up-arrow" aria-hidden="true"></i> Lead acquisition</h2></div><a class="crm-text-link" href="{{ route('admin.leads.index') }}">View leads <i class="bi bi-chevron-right" aria-hidden="true"></i></a></div>
    <div class="crm-trend-overview">
        <strong>{{ number_format($newLeads) }}</strong>
        <span class="crm-delta {{ $newLeads < $previousLeads ? 'crm-delta-down' : '' }}">{{ $newLeads >= $previousLeads ? '+' : '' }}{{ number_format($newLeads - $previousLeads) }} vs previous {{ $period }} days</span>
    </div>
    @php($peak = max(1, max(array_column($trend, 'total'))))
    <div class="crm-chart-frame">
        <div class="crm-chart-axis" aria-hidden="true">
            @for($tick = 4; $tick >= 0; $tick--)
                <span>{{ number_format($peak * $tick / 4, $peak < 4 ? 2 : 0) }}</span>
            @endfor
        </div>
        <div class="crm-chart" aria-label="New leads by date">
            @foreach($trend as $point)
                <div class="crm-chart-column">
                    <div class="crm-chart-track"><div class="crm-chart-bar" tabindex="0" role="img" aria-label="{{ $point['range'] }}: {{ $point['total'] }} leads" data-chart-value="{{ $point['range'] }}: {{ $point['total'] }} leads" style="--bar-height: {{ $point['total'] / $peak * 100 }}%"><span>{{ $point['total'] }}</span></div></div>
                    <small>{{ $point['label'] }}</small>
                </div>
            @endforeach
        </div>
    </div>
</section>
