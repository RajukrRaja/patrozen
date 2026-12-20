<div class="ws-metrics crm-metrics">
    @foreach($metrics as $metric)
        <a class="ws-card ws-metric crm-metric crm-tone-{{ $metric['tone'] }}" href="{{ route($metric['route']) }}">
            <span class="crm-metric-icon" aria-hidden="true"><i class="bi bi-{{ $metric['icon'] ?? ['blue' => 'folder2-open', 'violet' => 'activity', 'green' => 'check2-circle', 'amber' => 'receipt'][$metric['tone']] }}"></i></span>
            <div class="crm-metric-info">
                <span class="crm-metric-label">{{ $metric['label'] }}</span>
                <div class="crm-metric-value"><strong>{{ $metric['value'] === null ? '—' : number_format($metric['value']) }}</strong>@if(isset($metric['total']))<span>/ {{ number_format($metric['total']) }}</span>@endif</div>
                <small>{{ $metric['detail'] }}</small>
                @if(isset($metric['total']))
                    <div class="crm-metric-track" aria-hidden="true"><span style="width:{{ $metric['total'] > 0 ? min(100, $metric['value'] / $metric['total'] * 100) : 0 }}%"></span></div>
                @endif
            </div>
        </a>
    @endforeach
</div>
