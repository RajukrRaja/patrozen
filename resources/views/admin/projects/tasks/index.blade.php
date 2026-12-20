
{{-- resources/views/admin/projects/tasks/index.blade.php --}}

@extends('layouts.admin')

@section('title', 'Project Tasks')

@section('content')
<div class="pm-page">
    <div class="pm-heading">
        <div>
            <a href="{{ route('admin.projects.show', $project) }}" class="pm-back">← {{ $project->name }}</a>
            <h1>Project Tasks</h1>
        </div>
        <a href="{{ route('admin.projects.tasks.create', $project) }}" class="pm-btn">+ Add Task</a>
    </div>

    @if(session('success'))
        <div class="pm-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="pm-filters">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search tasks...">
        <select name="status">
            <option value="">All statuses</option>
            @foreach(['backlog','todo','in_progress','in_review','blocked','completed','cancelled'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ ucwords(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>
        <button class="pm-btn" type="submit">Filter</button>
        <a href="{{ route('admin.projects.tasks.index', $project) }}" class="pm-btn light">Reset</a>
    </form>

    <div class="pm-card">
        <div class="pm-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Assignee</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td>
                                <a class="pm-link" href="{{ route('admin.projects.tasks.show', [$project, $task]) }}">
                                    {{ $task->title }}
                                </a>
                                <small>{{ $task->task_code }}</small>
                            </td>
                            <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                            <td>{{ ucfirst($task->priority) }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $task->status)) }}</td>
                            <td>
                                <div class="pm-progress">
                                    <span style="width:{{ min(100, max(0, (int) $task->progress)) }}%"></span>
                                </div>
                                <small>{{ (int) $task->progress }}%</small>
                            </td>
                            <td>{{ $task->due_date?->format('d M Y') ?? '—' }}</td>
                            <td>
                                <div class="pm-actions">
                                    <a href="{{ route('admin.projects.tasks.show', [$project, $task]) }}">View</a>
                                    <a href="{{ route('admin.projects.tasks.edit', [$project, $task]) }}">Edit</a>
                                    <form action="{{ route('admin.projects.tasks.destroy', [$project, $task]) }}" method="POST"
                                          onsubmit="return confirm('Delete this task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="pm-delete" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="pm-empty">No tasks found for this project.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pm-pagination">{{ $tasks->links() }}</div>
    </div>
</div>

<style>
.pm-page{padding:24px;color:#282828}.pm-heading{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:24px}.pm-heading h1{margin:8px 0;font-size:27px}.pm-heading p{margin:0;color:#777}.pm-back{color:#e96c16;text-decoration:none}.pm-btn{display:inline-block;background:#f47721;color:white;border:0;border-radius:7px;padding:11px 15px;text-decoration:none;font-weight:600;cursor:pointer}.pm-btn.light{background:#fff;color:#444;border:1px solid #ddd}.pm-filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px}.pm-filters input,.pm-filters select{padding:11px;border:1px solid #ddd;border-radius:7px;background:white}.pm-filters input{flex:1;min-width:200px}.pm-card{background:#fff;border:1px solid #eee;border-radius:12px;overflow:hidden}.pm-table-wrap{overflow-x:auto}.pm-table-wrap table{width:100%;min-width:850px;border-collapse:collapse}.pm-table-wrap th,.pm-table-wrap td{padding:14px 16px;border-bottom:1px solid #eee;text-align:left;font-size:14px}.pm-table-wrap th{background:#fafafa;color:#666}.pm-link{font-weight:600;color:#292929;text-decoration:none}.pm-link:hover{color:#f47721}.pm-table-wrap small{display:block;color:#888;margin-top:5px}.pm-progress{width:85px;height:7px;background:#eee;border-radius:12px;overflow:hidden;margin-bottom:5px}.pm-progress span{display:block;height:100%;background:#f47721}.pm-actions{display:flex;align-items:center;gap:10px}.pm-actions a{color:#555;text-decoration:none}.pm-actions form{margin:0}.pm-delete{border:0;background:none;color:#c0392b;cursor:pointer;padding:0}.pm-empty{text-align:center;color:#888;padding:35px!important}.pm-pagination{padding:16px}.pm-success{padding:12px;background:#e8f8ee;color:#176b37;border-radius:8px;margin-bottom:16px}@media(max-width:650px){.pm-page{padding:14px}.pm-heading{align-items:flex-start;flex-direction:column}.pm-filters>*{width:100%;box-sizing:border-box}}
</style>
@endsection
