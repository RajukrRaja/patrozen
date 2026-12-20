<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeadStatus;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\ProjectTask;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class WorkspaceAnalytics
{
    public function projects(User $user): Builder
    {
        return Project::query()->where(function ($query) use ($user) {
            $query->where('owner_id', $user->id)
                ->orWhereHas('members', fn ($members) => $members
                    ->where('user_id', $user->id)
                    ->whereNull('left_at'));
        });
    }

    public function invoices(User $user): Builder
    {
        $query = Invoice::query()->whereIn('status', ['sent', 'paid']);

        return $user->hasVerifiedEmail()
            ? $query->where('customer_email', $user->email)
            : $query->whereRaw('1 = 0');
    }

    public function balances(Builder $query)
    {
        return (clone $query)->pending()
            ->selectRaw('currency, SUM(balance_due) AS outstanding')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();
    }

    public function admin(int $period): array
    {
        $period = in_array($period, [7, 30, 90], true) ? $period : 30;
        $today = now()->startOfDay();
        $start = $today->copy()->subDays($period - 1);
        $end = $today->copy()->endOfDay();
        $periodLeads = Lead::query()->whereBetween('created_at', [$start, $end]);
        $daily = (clone $periodLeads)
            ->selectRaw('DATE(created_at) AS day, COUNT(*) AS aggregate')
            ->groupByRaw('DATE(created_at)')
            ->pluck('aggregate', 'day');
        $trend = [];
        $bucketSize = (int) ceil($period / 10);

        for ($offset = 0; $offset < $period; $offset += $bucketSize) {
            $from = $start->copy()->addDays($offset);
            $to = $start->copy()->addDays(min($period - 1, $offset + $bucketSize - 1));
            $total = 0;

            for ($date = $from->copy(); $date->lte($to); $date->addDay()) {
                $total += (int) ($daily[$date->toDateString()] ?? 0);
            }

            $trend[] = [
                'label' => $from->format('d M'),
                'range' => $from->isSameDay($to) ? $from->format('d M Y') : $from->format('d M').' – '.$to->format('d M Y'),
                'total' => $total,
            ];
        }

        $pipeline = LeadStatus::query()
            ->withCount('leads')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->filter(fn ($status) => $status->is_active || $status->leads_count > 0)
            ->map(fn ($status) => ['name' => $status->name, 'total' => $status->leads_count])
            ->values();

        $unassigned = Lead::whereNull('status_id')->count();

        if ($unassigned > 0) {
            $pipeline->push(['name' => 'Unassigned', 'total' => $unassigned]);
        }

        $followUps = Lead::query()->whereNotNull('next_follow_up_at');
        $due = (clone $followUps)->where('next_follow_up_at', '<=', now())->count();
        $newLeads = $periodLeads->count();
        $previousLeads = Lead::whereBetween('created_at', [
            $start->copy()->subDays($period),
            $start->copy()->subMicrosecond(),
        ])->count();
        $clients = User::whereIn('role', ['client', 'user']);
        $pending = Invoice::pending();
        $won = Lead::whereHas('status', fn ($status) => $status->where('is_won', true))->count();
        $lost = Lead::whereHas('status', fn ($status) => $status->where('is_lost', true))->count();

        return [
            'period' => $period,
            'newLeads' => $newLeads,
            'previousLeads' => $previousLeads,
            'trend' => $trend,
            'pipeline' => $pipeline,
            'leadTotal' => Lead::count(),
            'winRate' => $won + $lost > 0 ? round($won / ($won + $lost) * 100) : null,
            'metrics' => [
                ['label' => 'Total leads', 'value' => Lead::count(), 'detail' => $newLeads.' new in '.$period.' days', 'route' => 'admin.leads.index', 'tone' => 'blue'],
                ['label' => 'Clients', 'value' => (clone $clients)->count(), 'detail' => (clone $clients)->where('status', 'active')->count().' active accounts', 'route' => 'admin.users.index', 'tone' => 'violet'],
                ['label' => 'Active projects', 'value' => Project::where('status', 'active')->count(), 'detail' => Project::where('status', 'completed')->count().' completed', 'route' => 'admin.projects.index', 'tone' => 'green'],
                ['label' => 'Pending invoices', 'value' => $pending->count(), 'detail' => (clone $pending)->whereDate('due_date', '<', $today)->count().' overdue', 'route' => 'admin.invoices.pending', 'tone' => 'amber'],
            ],
            'followUpCount' => $due,
            'followUps' => $followUps->with('status')->where('next_follow_up_at', '<=', $today->copy()->addDays(7)->endOfDay())->orderBy('next_follow_up_at')->limit(6)->get(),
            'projects' => Project::latest()->limit(6)->get(),
            'leads' => Lead::with('status')->latest()->limit(6)->get(),
            'invoices' => Invoice::latest()->limit(6)->get(),
            'balances' => $this->balances(Invoice::query()),
            'projectStatuses' => $this->statusCounts(Project::query()),
        ];
    }

    public function portal(User $user): array
    {
        $projects = $this->projects($user);
        $projectTotal = (clone $projects)->count();
        $data = [
            'metrics' => [
                ['label' => 'My projects', 'value' => $projectTotal, 'detail' => 'Assigned to your workspace', 'route' => 'portal.projects.index', 'tone' => 'blue'],
                ['label' => 'Active projects', 'value' => (clone $projects)->where('status', 'active')->count(), 'detail' => 'Currently in delivery', 'route' => 'portal.projects.index', 'tone' => 'violet'],
                ['label' => 'Completed projects', 'value' => (clone $projects)->where('status', 'completed')->count(), 'detail' => 'Successfully delivered', 'route' => 'portal.projects.index', 'tone' => 'green'],
            ],
            'projects' => (clone $projects)->latest()->limit(6)->get(),
            'projectStatuses' => $this->statusCounts($projects),
            'milestones' => ProjectMilestone::query()
                ->whereIn('project_id', (clone $projects)->select('projects.id'))
                ->where('status', '!=', 'completed')
                ->whereNotNull('planned_date')
                ->with('project')
                ->orderBy('planned_date')
                ->limit(6)
                ->get(),
        ];

        if ($user->role === 'staff') {
            $tasks = ProjectTask::where('assigned_to', $user->id)
                ->whereIn('project_id', (clone $projects)->select('projects.id'));
            $data['metrics'][] = [
                'label' => 'Assigned tasks',
                'value' => (clone $tasks)->count(),
                'detail' => (clone $tasks)->whereNotIn('status', ['completed', 'cancelled'])->count().' open',
                'route' => 'portal.projects.index',
                'tone' => 'amber',
            ];
            $data['tasks'] = $tasks->with('project')->latest()->paginate(10, ['*'], 'tasks');

            return $data;
        }

        $invoices = $this->invoices($user);
        $data['metrics'][] = [
            'label' => 'My invoices',
            'value' => $user->hasVerifiedEmail() ? (clone $invoices)->count() : null,
            'detail' => $user->hasVerifiedEmail() ? (clone $invoices)->pending()->count().' awaiting payment' : 'Verify your email to unlock',
            'route' => 'portal.invoices.index',
            'tone' => 'amber',
        ];
        $data['invoices'] = (clone $invoices)->latest()->limit(6)->get();
        $data['balances'] = $this->balances($invoices);

        return $data;
    }

    private function statusCounts(Builder $query): array
    {
        return (clone $query)->selectRaw('status, COUNT(*) AS aggregate')
            ->groupBy('status')->orderBy('status')->pluck('aggregate', 'status')->all();
    }
}
