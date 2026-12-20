@extends('layouts.admin')
@section('title', 'Tasks')
@section('content')
<header class="crm-page-heading"><div><h1>Tasks</h1><p>Manage work across all projects</p></div><a class="ws-btn secondary" href="{{ route('admin.projects.index') }}"><i class="bi bi-folder" aria-hidden="true"></i> Projects</a></header>
<section class="ws-card crm-section">
    <form class="crm-task-filter" method="GET" action="{{ route('admin.tasks.index') }}">
        <label class="crm-sr-only" for="task-search">Search tasks</label><input type="search" id="task-search" name="search" value="{{ $search }}" placeholder="Search task, code or project…" maxlength="150">
        <label class="crm-sr-only" for="task-status">Task status</label><select id="task-status" name="status">
            <option value="">All tasks</option>
            @foreach(['open' => 'Open', 'overdue' => 'Overdue', 'backlog' => 'Backlog', 'todo' => 'To do', 'in_progress' => 'In progress', 'in_review' => 'In review', 'blocked' => 'Blocked', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="ws-btn"><i class="bi bi-funnel" aria-hidden="true"></i> Filter</button><a class="ws-btn secondary" href="{{ route('admin.tasks.index') }}">Reset</a>
    </form>
    @include('partials.workspace-task-table', ['taskRows' => $tasks])
    <div class="crm-pagination">{{ $tasks->links() }}</div>
</section>
@endsection
