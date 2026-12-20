<form method="GET" action="{{ route(request()->routeIs('admin.reports.index') ? 'admin.reports.index' : 'admin.dashboard') }}" class="crm-report-filter">
    <label class="crm-sr-only" for="analytics-period">Period</label>
    <select name="period" id="analytics-period">
        @foreach([7, 30, 90] as $days)
            <option value="{{ $days }}" @selected($period === $days)>Last {{ $days }} days</option>
        @endforeach
    </select>
    <label class="crm-sr-only" for="analytics-currency">Currency</label>
    <select id="analytics-currency" name="currency">
        @forelse($finance['currencies'] as $currency)
            <option value="{{ $currency }}" @selected($currency === $finance['currency'])>{{ $currency }}</option>
        @empty
            <option value="{{ $finance['currency'] }}">{{ $finance['currency'] }}</option>
        @endforelse
    </select>
    <button class="ws-btn secondary" type="submit"><i class="bi bi-funnel" aria-hidden="true"></i> Apply</button>
</form>
