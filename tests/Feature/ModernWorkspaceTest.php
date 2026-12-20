<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModernWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_saves_company_without_granting_privileged_role(): void
    {
        $payload = [
            'name' => 'New Customer',
            'email' => 'customer@example.test',
            'company_name' => 'Customer Company',
            'password' => 'new-Customer-1234',
            'password_confirmation' => 'new-Customer-1234',
        ];

        $this->post('/register', $payload + ['role' => 'admin'])->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->post('/register', $payload)->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.test',
            'company_name' => 'Customer Company',
            'role' => 'user',
        ]);
        $this->get('/dashboard')->assertOk()->assertSee('Client dashboard')->assertSee('Verify your email');
        $this->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_reports_real_leads_for_selected_period(): void
    {
        $this->travelTo(now()->startOfDay()->addHours(12));
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        Lead::create(['first_name' => 'Recent customer']);
        Lead::create(['first_name' => 'Previous customer'])->forceFill(['created_at' => now()->subDays(10)])->save();

        $this->actingAs($admin)->get(route('admin.dashboard', ['period' => 7]))
            ->assertOk()
            ->assertViewHas('period', 7)
            ->assertViewHas('newLeads', 1)
            ->assertViewHas('previousLeads', 1)
            ->assertViewHas('trend', fn ($trend) => array_sum(array_column($trend, 'total')) === 1)
            ->assertSee('Lead acquisition');

        $this->get(route('admin.dashboard', ['period' => 90]))
            ->assertOk()->assertViewHas('newLeads', 2);

        $this->get(route('admin.dashboard', ['period' => 999]))
            ->assertOk()->assertViewHas('period', 30);
    }

    public function test_portal_list_milestones_and_billing_do_not_expose_other_clients(): void
    {
        $client = User::factory()->create(['status' => 'active', 'role' => 'client']);
        $other = User::factory()->create(['status' => 'active', 'role' => 'client']);
        $own = Project::create(['name' => 'Owned Project', 'slug' => 'owned-project', 'project_code' => 'CRM-1', 'owner_id' => $client->id, 'status' => 'active']);
        $private = Project::create(['name' => 'Other Private Project', 'slug' => 'other-private-project', 'project_code' => 'CRM-2', 'owner_id' => $other->id]);

        ProjectMilestone::create(['project_id' => $own->id, 'title' => 'Owned milestone', 'planned_date' => today()->addDay()]);
        ProjectMilestone::create(['project_id' => $private->id, 'title' => 'Other private milestone', 'planned_date' => today()->addDay()]);

        foreach ([[$client, 'MY-BILL', 'sent'], [$other, 'OTHER-BILL', 'sent'], [$client, 'DRAFT-BILL', 'draft']] as [$customer, $number, $status]) {
            Invoice::create([
                'customer_name' => $customer->name, 'customer_email' => $customer->email,
                'invoice_number' => $number, 'issue_date' => today(), 'due_date' => today()->addWeek(),
                'currency' => 'INR', 'total' => 500, 'balance_due' => 500, 'status' => $status,
            ]);
        }

        $this->actingAs($client)->get('/dashboard')->assertOk()
            ->assertSee('Owned milestone')->assertDontSee('Other private milestone')->assertDontSee('Other Private Project');
        $this->get(route('portal.projects.index', ['status' => 'active']))
            ->assertOk()->assertSee('Owned Project')->assertDontSee('Other Private Project');
        $this->get(route('portal.invoices.index', ['status' => 'pending']))
            ->assertOk()->assertSee('MY-BILL')->assertDontSee('OTHER-BILL')->assertDontSee('DRAFT-BILL');

        $client->forceFill(['email_verified_at' => null])->save();
        $this->actingAs($client->fresh())->get(route('portal.invoices.index'))
            ->assertOk()->assertSee('Verify your email')->assertDontSee('MY-BILL');
    }
}
