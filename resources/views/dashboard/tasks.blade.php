@extends('layouts.admin')
@section('title', 'Tasks')
@section('content')
<header class="crm-page-heading"><div><h1>Tasks</h1></div><a class="ws-btn secondary" href="{{ route('admin.projects.index') }}"><i class="bi bi-folder" aria-hidden="true"></i> Projects</a></header>
<section class="crm-dataset" data-crm-dataset="tasks">
    <div class="crm-data-toolbar">
    <form class="crm-data-filter" method="GET" action="{{ route('admin.tasks.index') }}">
        @include('partials.workspace-sort-inputs')
        <div class="crm-data-search"><i class="bi bi-search" aria-hidden="true"></i><label class="crm-sr-only" for="task-search">Search tasks</label><input type="search" id="task-search" name="search" value="{{ $search }}" placeholder="Search task, code or project…" maxlength="150"></div>
        <label class="crm-sr-only" for="task-status">Task status</label><select id="task-status" name="status">
            <option value="">All tasks</option>
            @foreach(['open' => 'Open', 'overdue' => 'Overdue', 'backlog' => 'Backlog', 'todo' => 'To do', 'in_progress' => 'In progress', 'in_review' => 'In review', 'blocked' => 'Blocked', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="crm-data-button">Apply</button>@if($search || $status)<a class="crm-data-clear" href="{{ route('admin.tasks.index') }}">Clear</a>@endif
    </form>
        @include('partials.crm-data-tools')
    </div>
    @include('partials.workspace-task-table', ['taskRows' => $tasks, 'dataGrid' => true])
    @include('partials.crm-data-footer', ['records' => $tasks])
</section>
@endsection
