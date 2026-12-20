@extends('layouts.admin')

@section('title', 'Visitor analytics')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/visitor-dashboard.css') }}?v=1">
@endpush

@section('content')
@php
    $current = $report['summary'];
    $previous = $report['previous'];
    $metrics = [
        ['visitors', 'Unique visitors', 'people', 'number'],
        ['sessions', 'Sessions', 'activity', 'number'],
        ['pageviews', 'Page views', 'eye', 'number'],
        ['leads', 'Website leads', 'person-check', 'number'],
        ['engagement_rate', 'Engagement rate', 'graph-up', 'percent'],
        ['conversion_rate', 'Lead conversion rate', 'bullseye', 'percent'],
        ['avg_seconds', 'Avg. engaged time', 'clock', 'duration'],
        ['clicks', 'Contact clicks', 'cursor', 'number'],
    ];
    $format = fn ($value, $kind) => match ($kind) {
        'percent' => number_format($value, 1).'%',
        'duration' => floor($value / 60).'m '.($value % 60).'s',
        default => number_format($value),
    };
@endphp
<div class="va-workspace"
    data-live-url="{{ route('admin.analytics.live') }}"
    data-summary-url="{{ route('admin.analytics.summary', ['days' => $days]) }}"
    data-google-url="{{ route('admin.analytics.google', ['days' => $days]) }}"
    data-report='@json($report, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)'
    data-live='@json($live, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)'>

    <header class="va-heading">
        <div>
            <div class="va-title-line">
                <h1>Visitor analytics</h1>
                <span class="va-status {{ $trackingEnabled ? 'is-active' : '' }}">
                    <span class="va-dot"></span>{{ $trackingEnabled ? 'Collecting with consent' : 'Tracking disabled' }}
                </span>
            </div>
            <p>{{ $report['range']['from'] }} — {{ $report['range']['to'] }} · Session-based reporting</p>
        </div>
        <div class="va-actions">
            <nav class="va-range" aria-label="Analytics date range">
                @foreach([1 => 'Today', 7 => '7D', 30 => '30D', 90 => '90D'] as $period => $label)
                <a href="{{ route('admin.analytics.index', ['days' => $period]) }}" @if($days === $period) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <button class="va-btn" type="button" data-va-refresh title="Refresh analytics"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i><span>Refresh</span></button>
            <a class="va-btn" href="{{ route('admin.analytics.export', ['days' => $days]) }}"><i class="bi bi-download" aria-hidden="true"></i><span>CSV</span></a>
        </div>
    </header>

    <div class="va-metric-band">
        <section class="va-live-metric">
            <span class="va-label"><span class="va-pulse"></span> Active now</span>
            <strong data-va-active>{{ number_format($live['active']) }}</strong>
            <span class="va-metric-foot">Last 90 seconds</span>
        </section>
        @foreach($metrics as [$key, $label, $icon, $kind])
            @php
                $change = $current[$key] - $previous[$key];
                $delta = $kind === 'percent' ? round($change, 1) : ($previous[$key] > 0 ? round($change / $previous[$key] * 100, 1) : null);
            @endphp
            <section class="va-metric">
                <span class="va-label"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i>{{ $label }}</span>
                <strong data-va-metric="{{ $key }}" data-format="{{ $kind }}">{{ $format($current[$key], $kind) }}</strong>
                <span class="va-metric-foot">
                    <span data-va-delta="{{ $key }}" class="{{ $delta > 0 ? 'va-positive' : ($delta < 0 ? 'va-negative' : '') }}">
                        {{ $delta === null ? '—' : ($delta > 0 ? '+' : '').$delta.($kind === 'percent' ? ' pp' : '%') }}
                    </span>
                    <span>vs prior period</span>
                </span>
            </section>
        @endforeach
    </div>

    <div class="va-primary">
        <section class="va-panel va-trend">
            <header class="va-panel-head">
                <div>
                    <h2>Traffic over time</h2>
                    <p>By session start date · Today is partial</p>
                </div>
                <div class="va-chart-switch" role="group" aria-label="Chart metric">
                    <button type="button" aria-pressed="true" data-va-chart="sessions">Sessions</button>
                    <button type="button" aria-pressed="false" data-va-chart="pageviews">Views</button>
                    <button type="button" aria-pressed="false" data-va-chart="leads">Leads</button>
                </div>
            </header>
            <div class="va-chart" data-va-chart-area aria-label="Traffic trend" role="img"></div>
            <details class="va-chart-details">
                <summary>Daily values</summary>
                <div class="va-table-scroll">
                    <table class="va-table">
                        <thead><tr><th scope="col">Date</th><th scope="col">Sessions</th><th scope="col">Views</th><th scope="col">Leads</th></tr></thead>
                        <tbody data-va-trend-rows>
                            @foreach($report['trend'] as $row)
                            <tr><td>{{ $row['day'] }}</td><td>{{ number_format($row['sessions']) }}</td><td>{{ number_format($row['pageviews']) }}</td><td>{{ number_format($row['leads']) }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        </section>
        <section class="va-panel va-live">
            <header class="va-panel-head">
                <div><h2><span class="va-pulse"></span> Live activity</h2><p data-va-live-status role="status">Refreshing every 15 seconds</p></div>
                <i class="bi bi-broadcast va-panel-icon" aria-hidden="true"></i>
            </header>
            <div class="va-live-count"><strong data-va-active>{{ number_format($live['active']) }}</strong><span>active visitors</span></div>
            <h3 class="va-subtitle">Current pages</h3>
            <div data-va-live-pages class="va-live-pages">
                @forelse($live['pages'] as $row)
                    <div class="va-live-row"><span title="{{ $row['label'] }}">{{ $row['label'] }}</span><strong>{{ number_format($row['total']) }}</strong></div>
                @empty
                    <p class="va-empty">No active visitors right now.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="va-secondary">
        <section class="va-panel va-acquisition">
            <header class="va-panel-head">
                <div><h2>Acquisition channels</h2><p>Sessions by first-touch source</p></div>
                <i class="bi bi-signpost-split va-panel-icon" aria-hidden="true"></i>
            </header>
            <div class="va-channel-chart" data-va-channels>
                @forelse($report['channels'] as $row)
                    @php $share = $current['sessions'] ? 100 * $row['sessions'] / $current['sessions'] : 0; @endphp
                    <div class="va-channel-row">
                        <div><span>{{ $row['label'] }}</span><strong>{{ number_format($row['sessions']) }} <small>{{ number_format($share, 1) }}%</small></strong></div>
                        <div class="va-progress"><span style="width:{{ $share }}%"></span></div>
                    </div>
                @empty
                    <p class="va-empty">No traffic in this period.</p>
                @endforelse
            </div>
        </section>
        <section class="va-panel va-funnel">
            <header class="va-panel-head"><div><h2>Conversion funnel</h2><p>Sessions reaching each milestone</p></div><i class="bi bi-funnel va-panel-icon" aria-hidden="true"></i></header>
            <div class="va-funnel-steps" data-va-funnel>
                @foreach([['Sessions', 'sessions'], ['Engaged sessions', 'engaged_sessions'], ['Contact intent', 'intent_sessions'], ['Confirmed enquiries', 'converted_sessions']] as [$label, $key])
                    @php $share = $current['sessions'] ? 100 * $current[$key] / $current['sessions'] : 0; @endphp
                    <div class="va-funnel-row">
                        <div><span>{{ $label }}</span><strong>{{ number_format($current[$key]) }} <small>{{ number_format($share, 1) }}%</small></strong></div>
                        <div class="va-progress"><span style="width:{{ $share }}%"></span></div>
                    </div>
                @endforeach
            </div>
            <p class="va-muted">Contact intent includes phone/WhatsApp clicks or a submitted enquiry. Enquiries are recorded only after a new CRM lead is created.</p>
        </section>
        <section class="va-panel va-audience">
            <header class="va-panel-head"><div><h2>Visitor mix</h2><p>New and returning sessions</p></div><i class="bi bi-people va-panel-icon" aria-hidden="true"></i></header>
            <div data-va-mix class="va-mix">
                <div><span>New sessions</span><strong>{{ number_format($current['sessions'] - $current['returning_sessions']) }}</strong></div>
                <div><span>Returning sessions</span><strong>{{ number_format($current['returning_sessions']) }}</strong></div>
            </div>
            <h3 class="va-subtitle">Devices</h3>
            <div class="va-channel-chart" data-va-devices>
                @forelse($report['devices'] as $row)
                    <div class="va-live-row"><span>{{ $row['label'] }}</span><strong>{{ number_format($row['sessions']) }}</strong></div>
                @empty
                    <p class="va-empty">No device data yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="va-detail-grid">
        @include('admin.analytics.breakdown', ['title' => 'Top pages', 'key' => 'pages', 'rows' => $report['pages'], 'eventTable' => true, 'label' => 'Page'])
        @include('admin.analytics.breakdown', ['title' => 'Traffic sources', 'key' => 'sources', 'rows' => $report['sources'], 'label' => 'Source'])
        @include('admin.analytics.breakdown', ['title' => 'Entry pages', 'key' => 'landings', 'rows' => $report['landings'], 'label' => 'Landing page'])
        @include('admin.analytics.breakdown', ['title' => 'Exit pages', 'key' => 'exits', 'rows' => $report['exits'], 'label' => 'Exit page'])
        @include('admin.analytics.breakdown', ['title' => 'Campaigns', 'key' => 'campaigns', 'rows' => $report['campaigns'], 'label' => 'Campaign'])
        @include('admin.analytics.breakdown', ['title' => 'Browsers', 'key' => 'browsers', 'rows' => $report['browsers'], 'label' => 'Browser'])
        @include('admin.analytics.breakdown', ['title' => 'Conversion events', 'key' => 'conversions', 'rows' => $report['conversions'], 'eventTable' => true, 'label' => 'Event'])
    </div>

    <section class="va-panel va-google">
        <header class="va-panel-head">
            <div><h2><i class="bi bi-google" aria-hidden="true"></i> Google Analytics 4</h2><p>Independent Google Data API report</p></div>
            <button class="va-btn" type="button" data-va-google @disabled(!$gaConfigured)><i class="bi bi-cloud-arrow-down" aria-hidden="true"></i> Load GA4</button>
        </header>
        <div class="va-google-grid">
            @foreach(['active_users' => 'Active users', 'sessions' => 'Sessions', 'pageviews' => 'Views', 'key_events' => 'Key events'] as $key => $label)
                <div><span>{{ $label }}</span><strong data-va-ga="{{ $key }}">—</strong></div>
            @endforeach
        </div>
        <p class="va-muted" data-va-google-status role="status">{{ $gaConfigured ? 'Load the Google report for this date range. Counts can differ from first-party analytics.' : 'Configure a GA4 property and read-only service account to enable this report.' }}</p>
    </section>

    <footer class="va-footer">
        <span><i class="bi bi-shield-check" aria-hidden="true"></i> Consent-only tracking · Known bot filtering · No stored IP addresses</span>
        <span>Raw session retention: {{ $retentionDays }} days · <span data-va-refresh-status role="status">Ready</span></span>
    </footer>
</div>
@endsection

@push('scripts')
<script defer src="{{ asset('js/visitor-dashboard.js') }}?v=1"></script>
@endpush
