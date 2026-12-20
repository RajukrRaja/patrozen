<div class="ws-metrics crm-metrics">
    @foreach($metrics as $metric)
        <a class="ws-card ws-metric crm-metric crm-tone-{{ $metric['tone'] }}" href="{{ route($metric['route']) }}">
            <div class="crm-metric-top">
                <span>{{ $metric['label'] }}</span>
                <span class="crm-metric-icon" aria-hidden="true">{{ ['blue' => '◈', 'violet' => '◉', 'green' => '▤', 'amber' => '▥'][$metric['tone']] }}</span>
            </div>
            <strong>{{ $metric['value'] === null ? '—' : number_format($metric['value']) }}</strong>
            <small>{{ $metric['detail'] }}</small>
        </a>
    @endforeach
</div>
