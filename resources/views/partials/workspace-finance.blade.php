<section class="ws-card crm-section crm-finance" data-widget="finance">
    <div class="crm-card-heading"><div><h2><i class="bi bi-wallet2" aria-hidden="true"></i> Finance overview</h2><p>{{ $finance['currency'] }} · Last {{ $period }} days</p></div><a class="crm-text-link" href="{{ route('admin.invoices.index') }}">Invoices <i class="bi bi-chevron-right" aria-hidden="true"></i></a></div>
    <div class="crm-finance-values">
        <a href="{{ route('admin.invoices.paid') }}" class="crm-finance-value crm-finance-featured"><span>Payments received</span><strong>{{ $finance['currency'] }} {{ number_format($finance['received'], 2) }}</strong></a>
        <a href="{{ route('admin.invoices.pending') }}" class="crm-finance-value"><span>Outstanding</span><strong>{{ $finance['currency'] }} {{ number_format($finance['outstanding'], 2) }}</strong></a>
        <a href="{{ route('admin.invoices.pending') }}" class="crm-finance-value"><span>Past due</span><strong class="crm-negative">{{ $finance['currency'] }} {{ number_format($finance['overdue'], 2) }}</strong></a>
    </div>
    @php($peak = max(1, ...array_map(fn ($bucket) => max($bucket['current'], $bucket['previous']), $finance['series'])))
    <div class="crm-chart-header">
        <strong>Payment records</strong>
        <div class="crm-chart-legend"><span><i></i> Current</span><span><i></i> Previous</span></div>
    </div>
    <div class="crm-chart-frame">
        <div class="crm-chart-axis" aria-hidden="true">
            @for($tick = 4; $tick >= 0; $tick--)
                <span>{{ number_format($peak * $tick / 4, $peak < 10 ? 2 : 0) }}</span>
            @endfor
        </div>
        <div class="crm-chart crm-payment-chart" aria-label="Recorded payments by period">
            @foreach($finance['series'] as $bucket)
                <div class="crm-chart-column">
                    <div class="crm-chart-track">
                        <div class="crm-paired-bars">
                            <div class="crm-chart-bar crm-current-bar" style="--bar-height: {{ max(0, $bucket['current'] / $peak * 100) }}%" tabindex="0" role="img" aria-label="{{ $bucket['range'] }}: {{ $finance['currency'] }} {{ number_format($bucket['current'], 2) }}" data-chart-value="{{ $bucket['range'] }}: {{ $finance['currency'] }} {{ number_format($bucket['current'], 2) }}"><span class="crm-sr-only">Current {{ number_format($bucket['current'], 2) }}</span></div>
                            <div class="crm-chart-bar crm-previous-bar" style="--bar-height: {{ max(0, $bucket['previous'] / $peak * 100) }}%" tabindex="0" role="img" aria-label="Previous period: {{ $finance['currency'] }} {{ number_format($bucket['previous'], 2) }}" data-chart-value="Previous period: {{ $finance['currency'] }} {{ number_format($bucket['previous'], 2) }}"><span class="crm-sr-only">Previous {{ number_format($bucket['previous'], 2) }}</span></div>
                        </div>
                    </div>
                    <small>{{ $bucket['label'] }}</small>
                </div>
            @endforeach
        </div>
    </div>
    <div class="crm-chart-footer"><span>Previous {{ $period }} days: <strong>{{ $finance['currency'] }} {{ number_format($finance['previous'], 2) }}</strong></span><span>Completed payment records only</span></div>
</section>
