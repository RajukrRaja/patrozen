<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\LeadStatus;
use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompactWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_use_selected_currency_and_completed_payments_only(): void
    {
        $this->travelTo(now()->startOfDay()->addHours(12));
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $invoice = Invoice::create([
            'invoice_number' => 'COMPACT-INR',
            'customer_name' => 'Customer',
            'issue_date' => today()->subDays(10),
            'due_date' => today()->subDay(),
            'status' => 'sent',
            'currency' => 'INR',
            'total' => 1000,
            'balance_due' => 500,
            'amount_paid' => 500,
        ]);
        $other = Invoice::create([
            'invoice_number' => 'COMPACT-USD',
            'customer_name' => 'Other customer',
            'issue_date' => today(),
            'due_date' => today()->addWeek(),
            'status' => 'sent',
            'currency' => 'USD',
            'total' => 100,
            'balance_due' => 100,
        ]);

        foreach ([[$invoice, 'INR', 200, 'completed', now()], [$invoice, 'INR', 300, 'completed', now()->subDays(9)], [$invoice, 'INR', 100, 'failed', now()], [$other, 'USD', 10, 'completed', now()]] as [$bill, $currency, $amount, $status, $paidAt]) {
            InvoicePayment::create([
                'invoice_id' => $bill->id,
                'currency' => $currency,
                'amount' => $amount,
                'status' => $status,
                'payment_method' => 'other',
                'paid_at' => $paidAt,
            ]);
        }

        $this->actingAs($admin)->get(route('admin.reports.index', ['period' => 7, 'currency' => 'INR']))
            ->assertOk()
            ->assertViewHas('finance', fn ($finance) =>
                $finance['currency'] === 'INR'
                && $finance['received'] === 200.0
                && $finance['previous'] === 300.0
                && $finance['outstanding'] === 500.0
                && $finance['overdue'] === 500.0
                && array_sum(array_column($finance['series'], 'current')) == 200
            )
            ->assertSee('Payment records');

        $this->get(route('admin.reports.index', ['period' => 7, 'currency' => 'USD']))
            ->assertOk()
            ->assertViewHas('finance', fn ($finance) => $finance['currency'] === 'USD' && $finance['received'] === 10.0);
    }

    public function test_task_report_and_source_report_are_real_and_admin_only(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $client = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $source = LeadSource::create(['name' => 'Partner referral', 'slug' => 'partner-referral']);
        $won = LeadStatus::create(['name' => 'Contract won', 'slug' => 'contract-won', 'is_won' => true]);
        Lead::create(['first_name' => 'Referral customer', 'source_id' => $source->id, 'status_id' => $won->id]);
        $project = Project::create(['name' => 'Delivery project', 'slug' => 'delivery-project', 'project_code' => 'COMP-01', 'owner_id' => $admin->id, 'status' => 'active']);
        ProjectTask::create(['project_id' => $project->id, 'task_code' => 'COMP-T1', 'title' => 'Past due task', 'status' => 'todo', 'due_date' => today()->subDay()]);
        ProjectTask::create(['project_id' => $project->id, 'task_code' => 'COMP-T2', 'title' => 'Finished task', 'status' => 'completed', 'due_date' => today()->subDay()]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()->assertViewHas('openTaskCount', 1)->assertViewHas('overdueTasks', 1)
            ->assertViewHas('wonLeads', 1)->assertViewHas('leadSources', fn ($sources) => $sources->contains(fn ($item) => $item['name'] === 'Partner referral' && $item['total'] === 1))
            ->assertSee('Task deadlines')->assertSee('data-widget-settings', false)
            ->assertSee('data-appearance-panel', false)->assertSee('crm-polish.css')
            ->assertSee('data-appearance-choice', false)->assertDontSee('Live stage distribution');

        $this->get(route('admin.tasks.index', ['status' => 'overdue']))
            ->assertOk()->assertSee('Past due task')->assertDontSee('Finished task');
        $this->get(route('admin.tasks.index', ['status' => 'completed', 'search' => 'Finished']))
            ->assertOk()->assertSee('Finished task')->assertDontSee('Past due task');

        $this->actingAs($client)->get(route('admin.reports.index'))->assertForbidden();
        $this->get(route('admin.tasks.index'))->assertForbidden();
        $this->get(route('dashboard'))->assertOk()->assertDontSee('Past due task')->assertDontSee(route('admin.reports.index'), false);
    }
}
