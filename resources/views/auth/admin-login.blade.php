@extends('layouts.auth')
@section('title', 'Administrator sign-in')
@section('visual-title', 'Manage your business from one place.')
@section('visual-copy', 'Coordinate customer relationships, delivery and invoicing in the Patrozen CRM.')
@section('content')
    <div class="crm-auth-heading"><h1 id="auth-heading">Administrator sign-in</h1><p>Access your authorized management workspace.</p></div>
    @if($signedIn)
        <div class="crm-auth-notice" role="status">You are signed in to another account. Sign out before attempting administrator access.</div>
        <form method="POST" action="{{ route('logout') }}" class="crm-auth-form">
            @csrf
            <button type="submit" class="crm-auth-submit">Sign out <span aria-hidden="true">→</span></button>
        </form>
    @else
        @include('partials.auth.errors')
        <form method="POST" action="{{ route('admin.login.store') }}" class="crm-auth-form">
            @csrf
            <div class="crm-auth-field">
                <label for="admin-email">Email address</label>
                <input id="admin-email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required maxlength="150">
            </div>
            @include('partials.auth.password', ['id' => 'admin-password', 'name' => 'password', 'label' => 'Password', 'autocomplete' => 'current-password', 'maximum' => 1024])
            <button type="submit" class="crm-auth-submit">Sign in as administrator <span aria-hidden="true">→</span></button>
        </form>
    @endif
    <a href="{{ route('login') }}" class="crm-auth-secondary">Client sign-in</a>
@endsection
