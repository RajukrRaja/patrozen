<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\LeadSource;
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

    public function admin(int $period, ?string $requestedCurrency = null): array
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
        $leadTotal = Lead::count();
        $projectStatuses = $this->statusCounts(Project::query());
        $invoiceStatuses = $this->statusCounts(Invoice::query());
        $taskQuery = ProjectTask::query()->whereHas('project');
        $taskStatuses = $this->statusCounts($taskQuery);
        $taskTotal = array_sum($taskStatuses);
        $openTasks = (clone $taskQuery)->whereNotIn('status', ['completed', 'cancelled']);
        $openTaskCount = (clone $openTasks)->count();
        $overdueTasks = (clone $openTasks)->whereDate('due_date', '<', $today)->count();
        $pendingCount = $pending->count();
        $overdueInvoices = (clone $pending)->whereDate('due_date', '<', $today)->count();
        $finance = $this->finance($start, $end, $period, $trend, $requestedCurrency);
        $won = Lead::whereHas('status', fn ($status) => $status->where('is_won', true))->count();
        $lost = Lead::whereHas('status', fn ($status) => $status->where('is_lost', true))->count();

        $sources = LeadSource::query()
            ->withCount(['leads' => fn ($query) => $query->whereBetween('created_at', [$start, $end])])
            ->orderByDesc('leads_count')->orderBy('name')->limit(6)->get()
            ->filter(fn ($source) => $source->leads_count > 0)
            ->map(fn ($source) => ['name' => $source->name, 'total' => (int) $source->leads_count])->values();
        $untracked = (clone $periodLeads)->whereNull('source_id')->count();
        if ($untracked > 0) {
            $sources->push(['name' => 'Unspecified', 'total' => $untracked]);
        }
        $other = $newLeads - $sources->sum('total');
        if ($other > 0) {
            $sources->push(['name' => 'Other sources', 'total' => $other]);
        }

        return [
            'period' => $period,
            'newLeads' => $newLeads,
            'previousLeads' => $previousLeads,
            'trend' => $trend,
            'pipeline' => $pipeline,
            'leadTotal' => $leadTotal,
            'wonLeads' => $won,
            'lostLeads' => $lost,
            'clientTotal' => (clone $clients)->count(),
            'invoiceStatuses' => $invoiceStatuses,
            'taskStatuses' => $taskStatuses,
            'leadSources' => $sources,
            'finance' => $finance,
            'overdueInvoices' => $overdueInvoices,
            'overdueTasks' => $overdueTasks,
            'openTaskCount' => $openTaskCount,
            'workQueue' => (clone $openTasks)->with(['project', 'assignee'])->whereNotNull('due_date')
                ->orderBy('due_date')->orderBy('id')->limit(6)->get(),
            'winRate' => $won + $lost > 0 ? round($won / ($won + $lost) * 100) : null,
            'metrics' => [
                ['label' => 'Invoices awaiting payment', 'value' => $pendingCount, 'total' => array_sum($invoiceStatuses), 'detail' => $overdueInvoices.' overdue', 'route' => 'admin.invoices.pending', 'tone' => 'amber', 'icon' => 'receipt'],
                ['label' => 'Converted leads', 'value' => $won, 'total' => $leadTotal, 'detail' => $newLeads.' new in '.$period.' days', 'route' => 'admin.leads.index', 'tone' => 'green', 'icon' => 'person-check'],
                ['label' => 'Projects in progress', 'value' => (int) ($projectStatuses['active'] ?? 0), 'total' => array_sum($projectStatuses), 'detail' => ($projectStatuses['completed'] ?? 0).' completed', 'route' => 'admin.projects.index', 'tone' => 'blue', 'icon' => 'folder2-open'],
                ['label' => 'Open tasks', 'value' => $openTaskCount, 'total' => $taskTotal, 'detail' => $overdueTasks.' past due', 'route' => 'admin.tasks.index', 'tone' => 'violet', 'icon' => 'list-check'],
            ],
            'followUpCount' => $due,
            'followUps' => $followUps->with('status')->where('next_follow_up_at', '<=', $today->copy()->addDays(7)->endOfDay())->orderBy('next_follow_up_at')->limit(6)->get(),
            'projects' => Project::latest()->limit(6)->get(),
            'leads' => Lead::with('status')->latest()->limit(6)->get(),
            'invoices' => Invoice::latest()->limit(6)->get(),
            'balances' => $this->balances(Invoice::query()),
            'projectStatuses' => $projectStatuses,
        ];
    }

    private function finance($start, $end, int $period, array $trend, ?string $requestedCurrency): array
    {
        $payments = InvoicePayment::query()->completed()->whereHas('invoice')->whereNotNull('paid_at');
        $currencies = Invoice::query()->distinct()->pluck('currency')
            ->merge((clone $payments)->distinct()->pluck('currency'))
            ->filter()->unique()->sort()->values();
        $currency = $currencies->contains($requestedCurrency) ? $requestedCurrency : ($currencies->first() ?? 'INR');
        $invoices = Invoice::query()->where('currency', $currency);
        $pending = (clone $invoices)->pending();
        $outstanding = (float) (clone $pending)->sum('balance_due');
        $overdue = (float) (clone $pending)->whereDate('due_date', '<', today())->sum('balance_due');
        $paid = (clone $payments)->where('currency', $currency);
        $current = (clone $paid)->whereBetween('paid_at', [$start, $end]);
        $previousStart = $start->copy()->subDays($period);
        $previous = (clone $paid)->where('paid_at', '>=', $previousStart)->where('paid_at', '<', $start);
        $currentDaily = (clone $current)->selectRaw('DATE(paid_at) AS day, SUM(amount) AS aggregate')
            ->groupByRaw('DATE(paid_at)')->pluck('aggregate', 'day');
        $previousDaily = (clone $previous)->selectRaw('DATE(paid_at) AS day, SUM(amount) AS aggregate')
            ->groupByRaw('DATE(paid_at)')->pluck('aggregate', 'day');
        $series = [];
        $bucketSize = (int) ceil($period / 10);

        foreach ($trend as $index => $bucket) {
            $offset = $index * $bucketSize;
            $length = min($bucketSize, $period - $offset);
            $actual = 0;
            $prior = 0;
            for ($day = $offset; $day < $offset + $length; $day++) {
                $actual += (float) ($currentDaily[$start->copy()->addDays($day)->toDateString()] ?? 0);
                $prior += (float) ($previousDaily[$previousStart->copy()->addDays($day)->toDateString()] ?? 0);
            }
            $series[] = ['label' => $bucket['label'], 'range' => $bucket['range'], 'current' => $actual, 'previous' => $prior];
        }

        return [
            'currency' => $currency,
            'currencies' => $currencies,
            'outstanding' => $outstanding,
            'overdue' => $overdue,
            'received' => (float) $current->sum('amount'),
            'previous' => (float) $previous->sum('amount'),
            'series' => $series,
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
