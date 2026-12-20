@extends('layouts.admin')
@section('title', 'Duplicate checker')
@section('content')
<header class="crm-data-heading">
    <div>
        <h1>Duplicate checker</h1>
        <p class="text-muted mb-0">Find existing leads using an exact email address or phone number.</p>
    </div>
    <a class="crm-data-button" href="{{ route('admin.leads.index') }}"><i class="bi bi-list-ul" aria-hidden="true"></i> All leads</a>
</header>

@if($lookupErrors)
    <div class="ws-alert ws-error" role="alert">
        <strong>Check your search.</strong>
        <ul>@foreach($lookupErrors as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<section class="crm-dataset">
    <div class="crm-data-toolbar">
        <form method="GET" action="{{ route('admin.leads.duplicate-check') }}" class="crm-data-filter d-flex flex-wrap align-items-center">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <label for="duplicate-email">Email</label>
                <input name="email" id="duplicate-email" type="email" maxlength="191" value="{{ $criteria['email'] }}" autocomplete="off" placeholder="name@example.com">
                <label for="duplicate-phone">Phone</label>
                <input name="phone" id="duplicate-phone" type="tel" maxlength="30" value="{{ $criteria['phone'] }}" autocomplete="off" placeholder="Phone number">
            </div>
            @if($criteria['exclude_id'] !== '')
                <input type="hidden" name="exclude_id" value="{{ $criteria['exclude_id'] }}">
            @endif
            <button class="ws-btn" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Check duplicates</button>
            <a href="{{ route('admin.leads.duplicate-check') }}" class="crm-data-clear">Clear</a>
        </form>
    </div>
    @if($searched)
        <div class="crm-data-active" role="status">
            {{ number_format($results['count']) }} matching {{ $results['count'] === 1 ? 'lead' : 'leads' }}.
            @if($results['count'] > 20) Showing the 20 most recent matches. @endif
        </div>
        @include('admin.leads.partials.results-table', [
            'leads' => $results['leads'],
            'tableLabel' => 'Possible duplicate leads',
            'emptyMessage' => 'No matching leads found.',
        ])
    @else
        <div class="crm-studio-all-hidden">Enter a lead's email address or phone number to check for existing records.</div>
    @endif
</section>
@endsection
