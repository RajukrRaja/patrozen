
@extends('layouts.admin')

@section('title', 'All Users')
@section('page-title', 'User Management')
@section('page-subtitle', 'Master')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">All Users</h1>
            <p class="mt-1 text-sm text-slate-500">Manage user accounts, roles and account status.</p>
        </div>
        <a href="{{ url('/admin/users/create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
            <span class="mr-2 text-lg leading-none">+</span> Create User
        </a>
    </div>

    <div class="glass-card overflow-hidden rounded-2xl">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">User Directory</h2>
                <p class="mt-1 text-xs text-slate-500">
                    {{ method_exists($users, 'total') ? $users->total() : $users->count() }} user(s) found
                </p>
            </div>

            <form method="GET" action="{{ url('/admin/users') }}" class="flex w-full gap-2 sm:w-auto">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name, email, phone..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 sm:w-72">
                <button type="submit" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Search</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">User</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Contact</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Role</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Last Login</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($users as $user)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl bg-indigo-50 text-sm font-bold text-indigo-700">
                                        @if($user->avatar)
                                            <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                                        @else
                                            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">ID: {{ $user->id }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="text-sm text-slate-700">{{ $user->email }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $user->phone ?: 'No phone added' }}</p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold capitalize text-slate-700">{{ $user->role }}</span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @php($status = strtolower($user->status ?? 'active'))
                                <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-semibold capitalize {{ $status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($status === 'suspended' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500">
                                {{ $user->last_login_at ? $user->last_login_at->format('d M Y, h:i A') : 'Never' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ url('/admin/users/'.$user->id) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">View</a>

                                    <a href="{{ url('/admin/users/'.$user->id.'/edit') }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">Edit</a>

                                    <form method="POST" action="{{ url('/admin/users/'.$user->id) }}" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-100 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-xl text-slate-400">U</div>
                                <h3 class="mt-3 text-sm font-semibold text-slate-900">No users found</h3>
                                <p class="mt-1 text-sm text-slate-500">Create a user or adjust your search.</p>
                                <a href="{{ url('/admin/users/create') }}" class="mt-4 inline-flex rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Create User</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($users, 'links'))
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $users->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
