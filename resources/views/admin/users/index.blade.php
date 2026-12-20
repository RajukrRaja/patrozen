@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<header class="crm-data-heading">
    <h1>Users <span class="crm-data-count">{{ number_format($users->total()) }}</span></h1>
    <a href="{{ route('admin.users.create') }}" class="ws-btn"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add user</a>
</header>

<section class="crm-dataset" data-crm-dataset="users">
    <div class="crm-data-toolbar">
        <form method="GET" action="{{ route('admin.users.index') }}" class="crm-data-filter">
            @include('partials.workspace-sort-inputs')
            <div class="crm-data-search">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" name="search" aria-label="Search users" placeholder="Search name, email, company…" value="{{ $search }}" maxlength="150">
            </div>
            <select name="role" aria-label="User role">
                <option value="">All roles</option>
                @foreach(['admin' => 'Admin', 'manager' => 'Manager', 'client' => 'Client', 'user' => 'User'] as $key => $label)
                    <option value="{{ $key }}" @selected($role === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="status" aria-label="User status">
                <option value="">All statuses</option>
                @foreach(['active', 'inactive', 'suspended'] as $option)
                    <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                @endforeach
            </select>
            <button type="submit" class="crm-data-button">Apply</button>
            @if($search !== '' || $role !== '' || $status !== '')
                <a class="crm-data-clear" href="{{ route('admin.users.index') }}">Clear</a>
            @endif
        </form>
        @include('partials.crm-data-tools')
    </div>
    <div class="crm-data-scroll ws-table" tabindex="0" aria-label="Users table">
        <table class="crm-data-table" data-grid-table>
            <thead>
                <tr>
                    @include('partials.workspace-sort-heading', ['label' => 'User', 'sortKey' => 'name', 'fixed' => true])
                    @include('partials.workspace-sort-heading', ['label' => 'Company', 'sortKey' => 'company'])
                    <th scope="col">Phone</th>
                    @include('partials.workspace-sort-heading', ['label' => 'Role', 'sortKey' => 'role'])
                    @include('partials.workspace-sort-heading', ['label' => 'Status', 'sortKey' => 'status'])
                    @include('partials.workspace-sort-heading', ['label' => 'Last login', 'sortKey' => 'login'])
                    <th scope="col" data-grid-action>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="crm-data-person">
                                <span class="crm-data-avatar" aria-hidden="true">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/'.$user->avatar) }}" alt="" loading="lazy">
                                    @else
                                        {{ mb_strtoupper(mb_substr(trim($user->name), 0, 1)) }}
                                    @endif
                                </span>
                                <div class="crm-data-person-info">
                                    <a href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a>
                                    <small>{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->company_name ?: '—' }}</td>
                        <td>{{ $user->phone ?: '—' }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td><span class="crm-data-status" data-state="{{ $user->status }}">{{ ucfirst($user->status) }}</span></td>
                        <td class="crm-data-muted">{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                        <td>
                            <div class="crm-data-row-actions">
                                <a class="crm-data-icon" href="{{ route('admin.users.show', $user) }}" title="View user" aria-label="View {{ $user->name }}"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                <a class="crm-data-icon" href="{{ route('admin.users.edit', $user) }}" title="Edit user" aria-label="Edit {{ $user->name }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="crm-data-icon danger" title="Delete user" aria-label="Delete {{ $user->name }}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="crm-data-empty">No users found. <a href="{{ route('admin.users.index') }}">Clear filters</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.crm-data-footer', ['records' => $users])
</section>
@endsection
