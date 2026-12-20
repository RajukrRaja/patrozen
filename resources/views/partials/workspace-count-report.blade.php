<section class="ws-card crm-section crm-count-report" data-widget="{{ $widget }}">
    <div class="crm-card-heading"><div><h2><i class="bi bi-{{ $icon }}" aria-hidden="true"></i> {{ $heading }}</h2><p>{{ $description }}</p></div><a class="crm-text-link" href="{{ $destination }}">View all <i class="bi bi-chevron-right" aria-hidden="true"></i></a></div>
    @php
        $reportTotal = array_sum($counts);
        $legendColors = ['#178b92', '#4b7acd', '#dba447', '#9277c5', '#50a585', '#c85c6d', '#8795ac'];
        $stops = [];
        $startPercent = 0;
        foreach (array_values($counts) as $index => $count) {
            $endPercent = $startPercent + ($reportTotal ? $count / $reportTotal * 100 : 0);
            $stops[] = $legendColors[$index % count($legendColors)].' '.$startPercent.'% '.$endPercent.'%';
            $startPercent = $endPercent;
        }
    @endphp
    <div class="crm-donut-layout">
        <div class="crm-ring" style="--ring: {{ count($stops) ? 'conic-gradient('.implode(', ', $stops).')' : 'var(--crm-line)' }}"><div><strong>{{ number_format($reportTotal) }}</strong><span>Total</span></div></div>
        <div class="crm-ring-legend">
            @forelse($counts as $status => $count)
                <div><span><i style="background:{{ $legendColors[$loop->index % count($legendColors)] }}"></i>{{ ucfirst(str_replace('_', ' ', $status)) }}</span><strong>{{ number_format($count) }}</strong></div>
            @empty
                <small>No records yet.</small>
            @endforelse
        </div>
    </div>
</section>
