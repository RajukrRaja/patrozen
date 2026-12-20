
@extends('layouts.admin')

@section('title', 'User Details')
@section('page-title', 'User Details')
@section('page-subtitle', 'User Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">User Details</h1>
            <p class="mt-1 text-sm text-slate-500">View account profile and access information.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ url('/admin/users') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back to Users</a>

            <a href="{{ url('/admin/users/'.$user->id.'/edit') }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Edit User</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="glass-card rounded-2xl p-6 xl:col-span-1">
            <div class="flex flex-col items-center text-center">
                <div class="flex h-20 w-20 items-center justify-center overflow-hidden rounded-2xl bg-indigo-50 text-2xl font-bold text-indigo-700">
                    @if($user->avatar)
                        <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                    @endif
                </div>

                <h2 class="mt-4 text-lg font-bold text-slate-900">{{ $user->name }}</h2>
                <p class="mt-1 break-all text-sm text-slate-500">{{ $user->email }}</p>

                <div class="mt-4 flex flex-wrap justify-center gap-2">
                    <span class="rounded-lg bg-slate-100 px-3 py-1 text-xs font-semibold capitalize text-slate-700">{{ $user->role }}</span>

                    @php($status = strtolower($user->status ?? 'active'))

                    <span class="rounded-lg px-3 py-1 text-xs font-semibold capitalize {{ $status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($status === 'suspended' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                        {{ $status }}
                    </span>
                </div>
            </div>

            <div class="mt-6 border-t border-slate-100 pt-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Account ID</p>
                <p class="mt-1 text-sm font-semibold text-slate-800">#{{ $user->id }}</p>
            </div>

            <div class="mt-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Member Since</p>
                <p class="mt-1 text-sm text-slate-700">{{ $user->created_at?->format('d M Y') ?? '—' }}</p>
            </div>
        </div>

        <div class="glass-card rounded-2xl p-6 xl:col-span-2">
            <h2 class="font-semibold text-slate-900">Profile Information</h2>
            <p class="mt-1 text-xs text-slate-500">Contact, company and account activity.</p>

            <dl class="mt-6 grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-slate-400">Full Name</dt>
                    <dd class="mt-1.5 text-sm font-semibold text-slate-800">{{ $user->name ?: '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-400">Email Address</dt>
                    <dd class="mt-1.5 break-all text-sm font-semibold text-slate-800">{{ $user->email ?: '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-400">Phone</dt>
                    <dd class="mt-1.5 text-sm text-slate-700">{{ $user->phone ?: '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-400">Company Name</dt>
                    <dd class="mt-1.5 text-sm text-slate-700">{{ $user->company_name ?: '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-400">Company Website</dt>
                    <dd class="mt-1.5 break-all text-sm text-slate-700">
                        @if($user->company_website)
                            <a href="{{ $user->company_website }}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 hover:underline">{{ $user->company_website }}</a>
                        @else
                            —
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-400">Email Verified</dt>
                    <dd class="mt-1.5 text-sm text-slate-700">
                        {{ $user->email_verified_at ? $user->email_verified_at->format('d M Y, h:i A') : 'Not verified' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-400">Last Login</dt>
                    <dd class="mt-1.5 text-sm text-slate-700">
                        {{ $user->last_login_at ? $user->last_login_at->format('d M Y, h:i A') : 'Never' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-400">Last Login IP</dt>
                    <dd class="mt-1.5 text-sm text-slate-700">{{ $user->last_login_ip ?: '—' }}</dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-slate-400">Bio</dt>
                    <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $user->bio ?: 'No bio provided.' }}</dd>
                </div>
            </dl>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
                <p class="text-xs text-slate-400">
                    Updated {{ $user->updated_at?->diffForHumans() ?? '—' }}
                </p>

                <form method="POST" action="{{ url('/admin/users/'.$user->id) }}" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="rounded-xl border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
                        Delete User
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
