@php $eventTable = $eventTable ?? false; @endphp
<section class="va-panel va-breakdown">
    <header class="va-panel-head">
        <div><h2>{{ $title }}</h2></div>
        <span class="va-muted">Top 15</span>
    </header>
    <div class="va-table-scroll">
        <table class="va-table">
            <thead>
                <tr>
                    <th scope="col">{{ $label }}</th>
                    @if($eventTable)
                        <th scope="col">{{ $key === 'pages' ? 'Views' : 'Events' }}</th>
                    @else
                        <th scope="col">Sessions</th>
                        <th scope="col">Views</th>
                        <th scope="col">Leads</th>
                    @endif
                </tr>
            </thead>
            <tbody data-va-table="{{ $key }}" data-columns="{{ $eventTable ? 2 : 4 }}">
                @forelse($rows as $row)
                    <tr>
                        <td title="{{ $row['label'] }}">{{ $row['label'] }}</td>
                        @if($eventTable)
                            <td>{{ number_format($row['total']) }}</td>
                        @else
                            <td>{{ number_format($row['sessions']) }}</td>
                            <td>{{ number_format($row['pageviews']) }}</td>
                            <td>{{ number_format($row['leads']) }}</td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $eventTable ? 2 : 4 }}" class="va-empty">No data in this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
