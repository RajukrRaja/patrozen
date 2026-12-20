@extends('layouts.admin')
@section('title', 'My invoices')
@section('content')
<header class="crm-page-heading"><div><h1>My invoices</h1><p>View your verified billing records.</p></div>
    @if($user->hasVerifiedEmail())
        <form class="crm-filter" method="GET">
            <label for="invoice-status">Status</label>
            <select id="invoice-status" name="status">
                <option value="">All invoices</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="paid" @selected($status === 'paid')>Paid</option>
            </select>
            <button class="ws-btn secondary" type="submit">Filter</button>
        </form>
    @endif
</header>
@if($user->hasVerifiedEmail())
    @include('partials.workspace-invoices')
@else
    @include('partials.workspace-verification')
@endif
@endsection
