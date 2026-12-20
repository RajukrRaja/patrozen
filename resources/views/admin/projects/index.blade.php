
{{-- resources/views/admin/projects/index.blade.php --}}

@extends('layouts.admin')

@section('title', 'Projects')

@section('content')
<div class="pm-page">
    <div class="pm-heading">
        <div>
            <h1>Projects</h1>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="pm-btn">
            + Create Project
        </a>
    </div>

    @if(session('success'))
        <div class="pm-alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="pm-alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.projects.index') }}"
          class="pm-filters">
        <input type="search" name="search"
               value="{{ request('search') }}"
               placeholder="Search project, code or client...">

        <select name="status">
            <option value="">All statuses</option>
            @foreach(['draft','planning','active','on_hold','completed','cancelled','archived'] as $status)
                <option value="{{ $status }}"
                    @selected(request('status') === $status)>
                    {{ ucwords(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>

        <select name="priority">
            <option value="">All priorities</option>
            @foreach(['low','medium','high','critical'] as $priority)
                <option value="{{ $priority }}"
                    @selected(request('priority') === $priority)>
                    {{ ucfirst($priority) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="pm-btn">Filter</button>
        <a href="{{ route('admin.projects.index') }}" class="pm-btn light">
            Reset
        </a>
    </form>

    <div class="pm-card">
        <div class="pm-table-wrap">
            <table class="pm-table">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Client</th>
                        <th>Owner</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Progress</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>
                                <a class="pm-project-link"
                                   href="{{ route('admin.projects.show', $project) }}">
                                    {{ $project->name }}
                                </a>
                                <small>{{ $project->project_code }}</small>
                            </td>
                            <td>{{ $project->client_name ?: '—' }}</td>
                            <td>{{ $project->owner?->name ?: 'Unassigned' }}</td>
                            <td>
                                <span class="pm-badge status-{{ $project->status }}">
                                    {{ ucwords(str_replace('_', ' ', $project->status)) }}
                                </span>
                            </td>
                            <td>
                                <span class="pm-badge priority-{{ $project->priority }}">
                                    {{ ucfirst($project->priority) }}
                                </span>
                            </td>
                            <td>
                                <div class="pm-progress">
                                    <span style="width: {{ min(100, max(0, (int) $project->progress)) }}%"></span>
                                </div>
                                <small>{{ (int) $project->progress }}%</small>
                            </td>
                            <td>
                                {{ $project->planned_end_date?->format('d M Y') ?? '—' }}
                            </td>
                            <td>
                                <div class="pm-actions">
                                    <a href="{{ route('admin.projects.show', $project) }}">View</a>
                                    <a href="{{ route('admin.projects.edit', $project) }}">Edit</a>
                                    <form method="POST"
                                          action="{{ route('admin.projects.destroy', $project) }}"
                                          onsubmit="return confirm('Delete this project?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="pm-delete">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="pm-empty">
                                No projects found. Create your first project.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pm-pagination">
            {{ $projects->links() }}
        </div>
    </div>
</div>

<style>
.pm-page{padding:24px;color:#252525}.pm-heading{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:24px}.pm-heading h1{font-size:27px;margin:0 0 6px}.pm-heading p{margin:0;color:#777}.pm-btn{display:inline-block;border:0;border-radius:7px;background:#f47721;color:white;padding:11px 16px;text-decoration:none;font-weight:600;cursor:pointer}.pm-btn.light{background:#fff;color:#444;border:1px solid #ddd}.pm-card{background:#fff;border:1px solid #eee;border-radius:12px;overflow:hidden}.pm-filters{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px}.pm-filters input,.pm-filters select,.pm-form input,.pm-form select,.pm-form textarea{box-sizing:border-box;padding:11px 12px;border:1px solid #ddd;border-radius:7px;background:white;max-width:100%}.pm-filters input{flex:1;min-width:220px}.pm-table-wrap{overflow-x:auto}.pm-table{border-collapse:collapse;width:100%;min-width:950px}.pm-table th,.pm-table td{padding:14px 16px;text-align:left;border-bottom:1px solid #eee;font-size:14px;vertical-align:middle}.pm-table th{background:#fafafa;color:#666;font-weight:600}.pm-table small{display:block;color:#888;margin-top:5px}.pm-project-link{font-weight:700;color:#282828;text-decoration:none}.pm-project-link:hover,.pm-actions a:hover{color:#f47721}.pm-badge{display:inline-block;padding:5px 8px;border-radius:20px;font-size:12px;background:#f1f1f1}.status-active,.status-completed{background:#e5f7eb;color:#18783c}.status-on_hold,.status-cancelled,.status-archived{background:#fce8e8;color:#a33333}.status-planning,.status-draft{background:#fff2dd;color:#9a5b00}.priority-critical{background:#ffe1e1;color:#b42318}.priority-high{background:#ffeadb;color:#a34a00}.priority-medium{background:#fff4cc;color:#806000}.priority-low{background:#e6f4ff;color:#155b88}.pm-progress{width:90px;height:7px;border-radius:10px;background:#eee;overflow:hidden;margin-bottom:5px}.pm-progress span{display:block;height:100%;background:#f47721}.pm-actions{display:flex;gap:10px;align-items:center}.pm-actions a{color:#555;text-decoration:none}.pm-actions form{margin:0}.pm-delete{border:0;background:none;color:#c0392b;cursor:pointer;padding:0}.pm-empty{text-align:center!important;padding:40px!important;color:#777}.pm-pagination{padding:16px}.pm-alert{padding:12px 15px;border-radius:8px;margin-bottom:16px}.pm-alert.success{background:#e8f8ee;color:#176b37}.pm-alert.error{background:#fff0f0;color:#a32121}.pm-alert ul{margin:0;padding-left:20px}@media(max-width:700px){.pm-page{padding:14px}.pm-heading{align-items:flex-start;flex-direction:column}.pm-filters>*{width:100%}}
</style>
@endsection
