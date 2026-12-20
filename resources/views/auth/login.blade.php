@extends('layouts.auth')
@section('title', 'Sign in')
@section('content')
    <div class="crm-auth-heading"><h1 id="auth-heading">Welcome back</h1><p>Sign in to your Patrozen workspace.</p></div>
    @include('partials.auth.errors')
    <form method="POST" action="{{ route('login') }}" class="crm-auth-form">
        @csrf
        <div class="crm-auth-field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" placeholder="you@company.com" required maxlength="150">
        </div>
        @include('partials.auth.password', ['id' => 'password', 'name' => 'password', 'label' => 'Password', 'autocomplete' => 'current-password', 'maximum' => 1024])
        <label class="crm-auth-remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Keep me signed in</label>
        <button type="submit" class="crm-auth-submit">Sign in <span aria-hidden="true">→</span></button>
    </form>
    <p class="crm-auth-switch">New to Patrozen? <a href="{{ route('register') }}">Create an account</a></p>
    <a class="crm-auth-secondary" href="{{ route('admin.login') }}">Administrator sign-in</a>
@endsection
