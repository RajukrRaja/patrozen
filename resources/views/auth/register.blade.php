@extends('layouts.auth')
@section('title', 'Create your account')
@section('content')
    <div class="crm-auth-heading"><h1 id="auth-heading">Create your account</h1><p>Set up your client workspace to follow your projects and invoices.</p></div>
    @include('partials.auth.errors')
    <form method="POST" action="{{ route('register') }}" class="crm-auth-form">
        @csrf
        <div class="crm-auth-field">
            <label for="name">Full name</label>
            <input id="name" name="name" type="text" autocomplete="name" value="{{ old('name') }}" placeholder="Your full name" maxlength="100" required>
        </div>
        <div class="crm-auth-field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" placeholder="you@company.com" maxlength="150" required>
        </div>
        <div class="crm-auth-row">
            <div class="crm-auth-field">
                <label for="phone">Phone <span>(optional)</span></label>
                <input id="phone" name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" placeholder="+91" maxlength="20">
            </div>
            <div class="crm-auth-field">
                <label for="company_name">Company <span>(optional)</span></label>
                <input id="company_name" name="company_name" autocomplete="organization" value="{{ old('company_name') }}" placeholder="Company name" maxlength="150">
            </div>
        </div>
        @include('partials.auth.password', ['id' => 'password', 'name' => 'password', 'label' => 'Password', 'autocomplete' => 'new-password', 'minimum' => 12, 'strength' => true])
        @include('partials.auth.password', ['id' => 'password_confirmation', 'name' => 'password_confirmation', 'label' => 'Confirm password', 'autocomplete' => 'new-password', 'minimum' => 12, 'strength' => false])
        <p class="crm-auth-terms">By creating an account, you agree to our <a href="{{ route('terms') }}">Terms</a> and <a href="{{ route('privacy') }}">Privacy policy</a>.</p>
        <button type="submit" class="crm-auth-submit">Create account <span aria-hidden="true">→</span></button>
    </form>
    <p class="crm-auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
