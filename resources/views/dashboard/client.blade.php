@extends('layouts.admin')
@section('title', 'Client dashboard')
@section('content')
<header class="crm-page-heading">
    <div><h1>Client dashboard</h1><p>{{ now()->format('D, d M Y') }} · Welcome back, {{ $user->name }}</p></div>
    <div class="ws-actions"><a class="ws-btn secondary" href="{{ route('account') }}">My account</a><a class="ws-btn" href="{{ route('contact') }}">Request support</a></div>
</header>
@include('partials.workspace-metrics')
@if(!$user->hasVerifiedEmail())
    @include('partials.workspace-verification')
@endif
<div class="crm-main-grid">
    @include('partials.workspace-milestones')
    @include('partials.workspace-statuses')
</div>
@include('partials.workspace-projects', ['projectHeading' => 'My projects'])
@if($user->hasVerifiedEmail())
    @include('partials.workspace-balances')
    @include('partials.workspace-invoices')
@endif
@endsection
