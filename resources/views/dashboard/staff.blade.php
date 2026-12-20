@extends('layouts.admin')
@section('title', 'Staff dashboard')
@section('content')
<header class="crm-page-heading"><div><p class="crm-overline">{{ now()->format('l, d F') }}</p><h1>Welcome back, {{ \Illuminate\Support\Str::before($user->name, ' ') }}</h1><p>Manage assigned work and deadlines.</p></div><a class="ws-btn secondary" href="{{ route('portal.projects.index') }}">My projects</a></header>
@include('partials.workspace-metrics')
<section class="ws-card crm-section">
    <div class="crm-card-heading"><div><h2>Assigned tasks</h2><p>Your tasks in accessible projects</p></div></div>
    <div class="ws-table"><table><thead><tr><th>Task</th><th>Project</th><th>Status</th><th>Due</th></tr></thead><tbody>
        @forelse($tasks as $task)
            <tr><td><strong>{{ $task->title }}</strong></td><td><a href="{{ route('portal.projects.show', $task->project) }}">{{ $task->project->name }}</a></td><td><span class="crm-status" data-status="{{ $task->status }}">{{ str_replace('_', ' ', $task->status) }}</span></td><td>{{ $task->due_date?->format('d M Y') ?? '—' }}</td></tr>
        @empty
            <tr><td colspan="4"><div class="crm-empty">No assigned tasks.</div></td></tr>
        @endforelse
    </tbody></table></div>
    <div class="crm-pagination">{{ $tasks->withQueryString()->links() }}</div>
</section>
<div class="crm-main-grid">@include('partials.workspace-milestones') @include('partials.workspace-statuses')</div>
@include('partials.workspace-projects')
@endsection
