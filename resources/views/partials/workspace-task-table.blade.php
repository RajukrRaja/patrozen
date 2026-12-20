<div class="ws-table @if($dataGrid ?? false) crm-data-scroll @endif">
    <table @if($dataGrid ?? false) class="crm-data-table" data-grid-table @endif>
        <thead>
            <tr>
                @if($dataGrid ?? false)
                    @include('partials.workspace-sort-heading', ['label' => 'Task', 'sortKey' => 'title', 'fixed' => true])
                    <th>Project</th>
                    <th>Assignee</th>
                    @include('partials.workspace-sort-heading', ['label' => 'Status', 'sortKey' => 'status'])
                    @include('partials.workspace-sort-heading', ['label' => 'Due date', 'sortKey' => 'due'])
                @else
                    <th data-grid-fixed>Task</th>
                    <th>Project</th>
                    <th>Assignee</th>
                    <th>Status</th>
                    <th>Due date</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($taskRows as $task)
                <tr>
                    <td><a href="{{ route('admin.projects.tasks.show', [$task->project, $task]) }}">{{ $task->title }}</a><small>{{ $task->task_code }}</small></td>
                    <td><a href="{{ route('admin.projects.show', $task->project) }}">{{ $task->project->name }}</a></td>
                    <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                    <td><span class="crm-status" data-status="{{ $task->status }}">{{ str_replace('_', ' ', $task->status) }}</span></td>
                    <td @class(['crm-negative' => $task->due_date?->lt(today()) && !in_array($task->status, ['completed', 'cancelled'], true)])>{{ $task->due_date?->format('d M Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="crm-empty">No tasks match this view.</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
