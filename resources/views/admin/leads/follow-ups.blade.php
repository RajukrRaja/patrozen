@extends('layouts.admin')
@section('title', $title)
@section('content')
<header class="crm-data-heading">
    <div>
        <h1>{{ $title }} <span class="crm-data-count">{{ number_format($leads->total()) }}</span></h1>
        <p class="text-muted mb-0">{{ $upcoming ? 'Leads scheduled for follow-up within the selected date range.' : 'Leads whose scheduled follow-up time has passed.' }}</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a class="crm-data-button" href="{{ route('admin.leads.index') }}"><i class="bi bi-list-ul" aria-hidden="true"></i> All leads</a>
        <a class="ws-btn" href="{{ route($upcoming ? 'admin.leads.overdue-follow-ups' : 'admin.leads.upcoming-follow-ups') }}">
            {{ $upcoming ? 'Overdue follow-ups' : 'Upcoming follow-ups' }}
        </a>
    </div>
</header>

@if($filterErrors)
    <div class="ws-alert ws-error" role="alert">
        <strong>Check your filters.</strong>
        <ul>@foreach($filterErrors as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<section class="crm-dataset">
    <div class="crm-data-toolbar">
        <form action="{{ route($upcoming ? 'admin.leads.upcoming-follow-ups' : 'admin.leads.overdue-follow-ups') }}" method="GET" class="crm-data-filter d-flex flex-wrap align-items-center">
            @if($upcoming)
                <label for="followup-days">Within next</label>
                <input id="followup-days" name="days" type="number" min="1" max="90" value="{{ $days }}" required style="width:76px" aria-label="Look ahead in days">
                <span>days</span>
            @endif
            <label for="followup-per-page">Rows per page</label>
            <input id="followup-per-page" name="per_page" type="number" min="1" max="100" value="{{ $perPage }}" required style="width:80px">
            <button class="crm-data-button" type="submit">Apply filters</button>
            <a class="crm-data-clear" href="{{ route($upcoming ? 'admin.leads.upcoming-follow-ups' : 'admin.leads.overdue-follow-ups') }}">Reset</a>
        </form>
    </div>
    @include('admin.leads.partials.results-table', [
        'tableLabel' => $title,
        'emptyMessage' => $upcoming ? 'No upcoming follow-ups found for this date range.' : 'No overdue follow-ups found.',
        'overdue' => !$upcoming,
    ])
    @include('partials.crm-data-footer', ['records' => $leads])
</section>
@endsection
