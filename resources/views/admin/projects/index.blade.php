@extends('layouts.admin')
@section('title', 'Projects')
@section('content')
<header class="crm-data-heading">
    <h1>Projects <span class="crm-data-count">{{ number_format($projects->total()) }}</span></h1>
    <a href="{{ route('admin.projects.create') }}" class="ws-btn"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add project</a>
</header>
<section class="crm-dataset" data-crm-dataset="projects">
    <div class="crm-data-toolbar">
        <form method="GET" action="{{ route('admin.projects.index') }}" class="crm-data-filter">
            @include('partials.workspace-sort-inputs')
            <div class="crm-data-search"><i class="bi bi-search" aria-hidden="true"></i><input type="search" name="search" value="{{ request('search') }}" placeholder="Search projects…" aria-label="Search projects"></div>
            <select name="status" aria-label="Project status">
                <option value="">All statuses</option>
                @foreach(['draft','planning','active','on_hold','completed','cancelled','archived'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
            @if(request()->filled('priority'))
                <input type="hidden" name="priority" value="{{ request('priority') }}">
            @endif
            <button type="submit" class="crm-data-button">Apply</button>
            @if(request()->hasAny(['search','status','priority']))
                <a href="{{ route('admin.projects.index') }}" class="crm-data-clear">Clear</a>
            @endif
        </form>
        @include('partials.crm-data-tools')
    </div>
    @if(request()->filled('priority'))<div class="crm-data-active">Priority: {{ ucfirst(request('priority')) }}</div>@endif
    <div class="crm-data-scroll ws-table" aria-label="Projects table">
            <table class="crm-data-table pm-table" data-grid-table>
                <thead>
                    <tr>
                        @include('partials.workspace-sort-heading', ['label' => 'Project', 'sortKey' => 'name', 'fixed' => true])
                        @include('partials.workspace-sort-heading', ['label' => 'Client', 'sortKey' => 'client'])
                        <th>Owner</th>
                        @include('partials.workspace-sort-heading', ['label' => 'Status', 'sortKey' => 'status'])
                        @include('partials.workspace-sort-heading', ['label' => 'Priority', 'sortKey' => 'priority'])
                        @include('partials.workspace-sort-heading', ['label' => 'Progress', 'sortKey' => 'progress'])
                        @include('partials.workspace-sort-heading', ['label' => 'Due Date', 'sortKey' => 'due'])
                        <th scope="col" data-grid-action>Actions</th>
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
                                <div class="crm-data-progress">
                                    <span style="width: {{ min(100, max(0, (int) $project->progress)) }}%"></span>
                                </div>
                                <small class="crm-data-muted">{{ (int) $project->progress }}%</small>
                            </td>
                            <td>
                                {{ $project->planned_end_date?->format('d M Y') ?? '—' }}
                            </td>
                            <td>
                                <div class="crm-data-row-actions">
                                    <a href="{{ route('admin.projects.show', $project) }}" class="crm-data-icon" title="View project" aria-label="View project"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="crm-data-icon" title="Edit project" aria-label="Edit project"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                    <form method="POST"
                                          action="{{ route('admin.projects.destroy', $project) }}"
                                          onsubmit="return confirm('Delete this project?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="crm-data-icon danger" title="Delete project" aria-label="Delete project"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="crm-data-empty">
                                No projects found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
    </div>
    @include('partials.crm-data-footer', ['records' => $projects])
</section>
@endsection
