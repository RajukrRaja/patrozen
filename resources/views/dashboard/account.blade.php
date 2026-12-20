@extends('layouts.admin')
@section('title', 'My account')
@section('content')
<header class="crm-page-heading"><div><h1>My account</h1><p>Manage your profile, email verification and password.</p></div></header>
<div class="ws-grid">
    <section class="ws-card crm-section">
        <div class="crm-card-heading"><div><h2>Profile</h2><p>Contact and company details</p></div></div>
        <form method="POST" action="{{ route('account.update') }}" class="ws-form">
            @csrf
            @method('PATCH')
            <label>Name<input name="name" value="{{ old('name', $user->name) }}" required maxlength="100" autocomplete="name"></label>
            <label>Email<input value="{{ $user->email }}" readonly autocomplete="email"></label>
            <label>Phone<input name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" maxlength="20"></label>
            <label>Company<input name="company_name" value="{{ old('company_name', $user->company_name) }}" autocomplete="organization" maxlength="150"></label>
            <button class="ws-btn" type="submit">Save profile</button>
        </form>
        @if(!$user->hasVerifiedEmail())
            <form method="POST" action="{{ route('verification.send') }}" class="ws-form">
                @csrf
                <p>Verify your email to enable access to billing records.</p>
                <button class="ws-btn secondary" type="submit">Verify email</button>
            </form>
        @else
            <span class="crm-status" data-status="completed">Email verified</span>
        @endif
    </section>
    <section class="ws-card crm-section">
        <div class="crm-card-heading"><div><h2>Change password</h2><p>Use a unique password with at least 12 characters.</p></div></div>
        <form method="POST" action="{{ route('account.password') }}" class="ws-form">
            @csrf
            @method('PATCH')
            <label>Current password<input type="password" name="current_password" required autocomplete="current-password"></label>
            <label>New password<input type="password" name="password" minlength="12" maxlength="72" required autocomplete="new-password"></label>
            <label>Confirm password<input type="password" name="password_confirmation" minlength="12" maxlength="72" required autocomplete="new-password"></label>
            <button class="ws-btn" type="submit">Update password</button>
        </form>
    </section>
</div>
@endsection
