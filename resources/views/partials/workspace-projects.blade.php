<section class="ws-card crm-section">
    <div class="crm-card-heading">
        <div><h2>{{ $projectHeading ?? 'Projects' }}</h2><p>Delivery status and target dates</p></div>
        @unless(request()->routeIs('portal.projects.index'))
            <a class="crm-text-link" href="{{ route(auth()->user()->role === 'admin' ? 'admin.projects.index' : 'portal.projects.index') }}">View all →</a>
        @endunless
    </div>
    <div class="ws-table">
        <table>
            <thead><tr><th>Project</th><th>Status</th><th>Progress</th><th>Due date</th></tr></thead>
            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td><a href="{{ route(auth()->user()->role === 'admin' ? 'admin.projects.show' : 'portal.projects.show', $project) }}">{{ $project->name }}</a><small>{{ $project->project_code }}</small></td>
                        <td><span class="crm-status" data-status="{{ $project->status }}">{{ str_replace('_', ' ', $project->status) }}</span></td>
                        <td><div class="crm-progress-inline"><progress max="100" value="{{ max(0, min(100, $project->progress ?? 0)) }}" aria-label="{{ $project->name }} progress"></progress><span>{{ $project->progress ?? 0 }}%</span></div></td>
                        <td>{{ $project->planned_end_date?->format('d M Y') ?? 'Not scheduled' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="crm-empty">No projects available yet.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($projects instanceof \Illuminate\Contracts\Pagination\Paginator)
        <div class="crm-pagination">{{ $projects->withQueryString()->links() }}</div>
    @endif
</section>
