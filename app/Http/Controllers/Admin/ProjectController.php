<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\User;
use Illuminate\Http\Request;
use App\Support\WorkspaceTableSort;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    /**
     * Display all projects.
     */
    public function index(Request $request)
    {
        $query = Project::query()
            ->with('owner')
            ->withCount(['tasks', 'members', 'milestones']);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('project_code', 'like', "%{$search}%")
                    ->orWhere('client_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if (!WorkspaceTableSort::apply($query, $request, [
            'name' => 'name',
            'client' => 'client_name',
            'status' => 'status',
            'priority' => 'priority',
            'progress' => 'progress',
            'due' => 'planned_end_date',
        ])) {
            $query->latest()->orderByDesc('id');
        }

        $projects = $query
            ->paginate(15)
            ->withQueryString();

        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show project creation form.
     */
    public function create()
    {
        $users = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.projects.create', compact('users'));
    }

    /**
     * Store a new project.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'client_email' => ['nullable', 'email', 'max:255'],
            'description' => ['nullable', 'string'],
            'project_type' => ['nullable', 'string', 'max:100'],
            'owner_id' => ['nullable', 'integer', 'exists:users,id'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'start_date' => ['nullable', 'date'],
            'planned_end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high', 'critical']),
            ],
            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'planning',
                    'active',
                    'on_hold',
                    'completed',
                    'cancelled',
                    'archived',
                ]),
            ],
            'visibility' => [
                'required',
                Rule::in(['private', 'team', 'organization']),
            ],
        ]);

        $project = DB::transaction(function () use ($validated, $request) {
            $name = $validated['name'];
            $slug = $this->uniqueSlug($name);

            $project = Project::create([
                'project_code' => $this->generateProjectCode(),
                'name' => $name,
                'slug' => $slug,
                'client_name' => $validated['client_name'] ?? null,
                'client_email' => $validated['client_email'] ?? null,
                'description' => $validated['description'] ?? null,
                'project_type' => $validated['project_type'] ?? null,
                'owner_id' => $validated['owner_id'] ?? $request->user()->id,
                'budget' => $validated['budget'] ?? 0,
                'currency' => strtoupper($validated['currency'] ?? 'INR'),
                'start_date' => $validated['start_date'] ?? null,
                'planned_end_date' => $validated['planned_end_date'] ?? null,
                'priority' => $validated['priority'],
                'status' => $validated['status'],
                'visibility' => $validated['visibility'],
                'progress' => 0,
                'started_at' => $validated['status'] === 'active'
                    ? now()
                    : null,
                'completed_at' => $validated['status'] === 'completed'
                    ? now()
                    : null,
            ]);

          // Add the creator as a project member if not already present.
$project->memberUsers()->syncWithoutDetaching([
    $request->user()->id => [
        'role' => 'owner',
        'added_by' => $request->user()->id,
        'joined_at' => now(),
    ],
]);

            $this->logActivity(
                $project,
                $request,
                'project_created',
                'Project created: ' . $project->name,
                null,
                $project->only([
                    'name',
                    'project_code',
                    'status',
                    'priority',
                ])
            );

            return $project;
        });

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Project created successfully.');
    }

    /**
     * Display a project.
     */
    public function show(Project $project)
    {
        $project->load([
            'owner',
            'members.user',
            'scopes.creator',
            'scopes.approver',
            'milestones',
            'deliverables',
            'risks.owner',
            'scopeChanges.requester',
            'attachments.uploader',
            'comments.user',
            'activities.user',
        ]);

        $project->loadCount([
            'tasks',
            'members',
            'milestones',
            'deliverables',
            'risks',
        ]);

        $tasks = $project->tasks()
            ->with(['assignee', 'creator'])
            ->latest()
            ->paginate(10);

        $clientUsers = User::whereIn('role',['client','user'])->where('status','active')->orderBy('name')->get(['id','name','email']);
        return view('admin.projects.show', compact('project','tasks','clientUsers'));
    }

    /**
     * Show project edit form.
     */
    public function edit(Project $project)
    {
        $users = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.projects.edit', compact(
            'project',
            'users'
        ));
    }

    /**
     * Update a project.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'client_email' => ['nullable', 'email', 'max:255'],
            'description' => ['nullable', 'string'],
            'project_type' => ['nullable', 'string', 'max:100'],
            'owner_id' => ['nullable', 'integer', 'exists:users,id'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'start_date' => ['nullable', 'date'],
            'planned_end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'actual_end_date' => ['nullable', 'date'],
            'progress' => ['required', 'integer', 'between:0,100'],
            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high', 'critical']),
            ],
            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'planning',
                    'active',
                    'on_hold',
                    'completed',
                    'cancelled',
                    'archived',
                ]),
            ],
            'visibility' => [
                'required',
                Rule::in(['private', 'team', 'organization']),
            ],
        ]);

        $oldValues = $project->only([
            'name',
            'status',
            'priority',
            'progress',
            'budget',
            'planned_end_date',
        ]);

        DB::transaction(function () use (
            $validated,
            $project,
            $request,
            $oldValues
        ) {
            $newName = $validated['name'];

            $project->name = $newName;
            $project->slug = $this->uniqueSlug(
                $newName,
                $project->id
            );

            $project->client_name = $validated['client_name'] ?? null;
            $project->client_email = $validated['client_email'] ?? null;
            $project->description = $validated['description'] ?? null;
            $project->project_type = $validated['project_type'] ?? null;
            $project->owner_id = $validated['owner_id'] ?? null;
            $project->budget = $validated['budget'] ?? 0;
            $project->currency = strtoupper($validated['currency'] ?? 'INR');
            $project->start_date = $validated['start_date'] ?? null;
            $project->planned_end_date = $validated['planned_end_date'] ?? null;
            $project->actual_end_date = $validated['actual_end_date'] ?? null;
            $project->progress = $validated['progress'];
            $project->priority = $validated['priority'];
            $project->status = $validated['status'];
            $project->visibility = $validated['visibility'];

            if ($project->status === 'active' && !$project->started_at) {
                $project->started_at = now();
            }

            if ($project->status === 'completed') {
                $project->completed_at ??= now();
                $project->actual_end_date ??= now()->toDateString();
                $project->progress = 100;
            } else {
                $project->completed_at = null;
            }

            $project->save();

            $this->logActivity(
                $project,
                $request,
                'project_updated',
                'Project updated: ' . $project->name,
                $oldValues,
                $project->only([
                    'name',
                    'status',
                    'priority',
                    'progress',
                    'budget',
                    'planned_end_date',
                ])
            );
        });

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Soft-delete a project.
     */
    public function destroy(Request $request, Project $project)
    {
        DB::transaction(function () use ($request, $project) {
            $this->logActivity(
                $project,
                $request,
                'project_deleted',
                'Project deleted: ' . $project->name,
                $project->only(['name', 'project_code', 'status']),
                null
            );

            $project->delete();
        });

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    /**
     * Generate a unique project code.
     */
    private function generateProjectCode(): string
    {
        do {
            $code = 'PRJ-' . now()->format('Ymd') . '-'
                . strtoupper(Str::random(5));
        } while (Project::where('project_code', $code)->exists());

        return $code;
    }

    /**
     * Generate a unique slug.
     */
    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'project';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Project::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Record a project activity.
     */
    private function logActivity(
        Project $project,
        Request $request,
        string $event,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        ProjectActivity::create([
            'project_id' => $project->id,
            'user_id' => $request->user()->id,
            'event' => $event,
            'subject_type' => Project::class,
            'subject_id' => $project->id,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'metadata' => [],
            'ip_address' => $request->ip(),
        ]);
    }
}
