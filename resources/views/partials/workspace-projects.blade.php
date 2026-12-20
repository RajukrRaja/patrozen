@php($isDataPage = request()->routeIs("portal.projects.index"))
<section @if($isDataPage) class="crm-dataset" data-crm-dataset="portal-projects" @else class="ws-card crm-section" @endif>
    @if($isDataPage)
        <div class="crm-data-toolbar">@include('partials.crm-data-tools')</div>
    @else
    <div class="crm-card-heading">
        <div><h2>{{ $projectHeading ?? 'Projects' }}</h2></div>
        @unless(request()->routeIs('portal.projects.index'))
            <a class="crm-text-link" href="{{ route(auth()->user()->role === 'admin' ? 'admin.projects.index' : 'portal.projects.index') }}">View all →</a>
        @endunless
    </div>
    @endif
    <div class="ws-table @if($isDataPage) crm-data-scroll @endif">
        <table @if($isDataPage) class="crm-data-table" data-grid-table @endif>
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
        @if($isDataPage && $projects instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
            @include('partials.crm-data-footer', ['records' => $projects->withQueryString()])
        @else
            <div class="crm-pagination">{{ $projects->withQueryString()->links() }}</div>
        @endif
    @endif
</section>
