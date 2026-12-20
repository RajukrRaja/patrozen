@extends('layouts.admin')
@section('title', 'My projects')
@section('content')
<header class="crm-page-heading"><div><h1>My projects</h1><p>Browse projects you own or have access to.</p></div>
    <form class="crm-filter" method="GET">
        <label for="project-status">Status</label>
        <select id="project-status" name="status">
            <option value="">All statuses</option>
            @foreach(['draft', 'planning', 'active', 'on_hold', 'completed', 'cancelled', 'archived'] as $option)
                <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst(str_replace('_', ' ', $option)) }}</option>
            @endforeach
        </select>
        <button class="ws-btn secondary" type="submit">Filter</button>
    </form>
</header>
@include('partials.workspace-projects')
@endsection
