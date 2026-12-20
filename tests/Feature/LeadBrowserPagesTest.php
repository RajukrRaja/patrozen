<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadBrowserPagesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'status' => 'active']);
    }

    public function test_browser_routes_render_html_even_when_there_are_no_leads(): void
    {
        $this->actingAs($this->admin());

        foreach ([
            ['upcoming-follow-ups', 'follow-ups', 'No upcoming follow-ups found'],
            ['overdue-follow-ups', 'follow-ups', 'No overdue follow-ups found'],
            ['stats', 'stats', 'Lead statistics'],
            ['duplicate-check', 'duplicates', 'Enter a lead'],
        ] as [$route, $view, $message]) {
            $response = $this->get(route('admin.leads.'.$route), ['Accept' => 'text/html'])
                ->assertOk()
                ->assertViewIs('admin.leads.'.$view)
                ->assertSee($message)
                ->assertSee('crm-studio.css');
            $this->assertStringContainsString('text/html', $response->headers->get('Content-Type'));
            $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
            $this->assertStringContainsString('Accept', $response->headers->get('Vary'));
        }
    }

    public function test_follow_up_pages_filter_and_preserve_pagination_parameters(): void
    {
        $this->actingAs($this->admin());
        $this->freezeTime();

        $first = Lead::create(['first_name' => 'Scheduled lead one', 'next_follow_up_at' => now()->addDay()]);
        $second = Lead::create(['first_name' => 'Scheduled lead two', 'next_follow_up_at' => now()->addDays(3)]);
        $late = Lead::create(['first_name' => 'Overdue customer', 'next_follow_up_at' => now()->subDay()]);
        Lead::create(['first_name' => 'Outside range', 'next_follow_up_at' => now()->addDays(15)]);
        Lead::create(['first_name' => 'Not scheduled']);

        $this->get(route('admin.leads.upcoming-follow-ups', ['days' => 5, 'per_page' => 1]))
            ->assertOk()
            ->assertViewHas('leads', fn ($leads) => $leads->total() === 2
                && $leads->first()->is($first)
                && str_contains($leads->nextPageUrl() ?? '', 'days=5')
                && str_contains($leads->nextPageUrl() ?? '', 'per_page=1'))
            ->assertSee('Scheduled lead one')
            ->assertDontSee('Overdue customer')
            ->assertDontSee('Outside range');

        $this->get(route('admin.leads.upcoming-follow-ups', ['days' => 5, 'per_page' => 1, 'page' => 2]))
            ->assertOk()
            ->assertViewHas('leads', fn ($leads) => $leads->first()->is($second));

        $this->get(route('admin.leads.overdue-follow-ups'))
            ->assertOk()
            ->assertViewHas('leads', fn ($leads) => $leads->total() === 1 && $leads->first()->is($late))
            ->assertSee('Overdue customer')
            ->assertDontSee('Scheduled lead one');

        $this->getJson(route('admin.leads.upcoming-follow-ups', ['days' => 5, 'per_page' => 1]))
            ->assertOk()->assertJsonPath('total', 2)->assertJsonPath('data.0.id', $first->id);
        $this->getJson(route('admin.leads.overdue-follow-ups'))
            ->assertOk()->assertJsonPath('total', 1)->assertJsonPath('data.0.id', $late->id);
    }

    public function test_duplicate_checker_handles_navigation_search_and_api_without_leaking_unrelated_records(): void
    {
        $this->actingAs($this->admin());
        $match = Lead::create(['first_name' => 'Matching customer', 'email' => 'match@example.test', 'phone' => '9876543210']);
        $exclude = Lead::create(['first_name' => 'Excluded customer', 'email' => 'match@example.test']);
        Lead::create(['first_name' => 'Unrelated customer', 'email' => 'other@example.test']);

        $this->get(route('admin.leads.duplicate-check', ['search' => 'Matching name']))
            ->assertOk()->assertViewHas('searched', false);

        $this->get(route('admin.leads.duplicate-check', ['search' => 'match@example.test']))
            ->assertOk()
            ->assertViewHas('results', fn ($results) => $results['count'] === 2)
            ->assertSee('Matching customer')
            ->assertDontSee('Unrelated customer');

        $this->get(route('admin.leads.duplicate-check', ['search' => '9876543210']))
            ->assertOk()->assertViewHas('results', fn ($results) => $results['count'] === 1)
            ->assertSee('Matching customer');

        $this->getJson(route('admin.leads.duplicate-check', [
            'email' => 'match@example.test', 'exclude_id' => $exclude->id,
        ]))->assertOk()->assertJsonPath('has_duplicates', true)->assertJsonPath('count', 1)
            ->assertJsonPath('leads.0.id', $match->id);

        $this->getJson(route('admin.leads.duplicate-check', ['phone' => '0']))
            ->assertOk()->assertJsonPath('count', 0)->assertJsonPath('has_duplicates', false);

        $this->getJson(route('admin.leads.duplicate-check'))
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'phone']);
    }

    public function test_statistics_remain_available_as_html_or_json(): void
    {
        $this->actingAs($this->admin());
        Lead::create(['first_name' => 'Urgent customer', 'priority' => 'urgent', 'next_follow_up_at' => now()->subDay()]);
        Lead::create(['first_name' => 'New customer', 'priority' => 'low']);

        $this->get(route('admin.leads.stats'))->assertOk()
            ->assertViewHas('stats', fn ($stats) => $stats['total'] === 2 && $stats['high_priority'] === 1 && $stats['overdue_follow_ups'] === 1)
            ->assertSee('Leads by status')->assertSee('Leads by priority');

        $this->getJson(route('admin.leads.stats'))->assertOk()
            ->assertJsonPath('total', 2)
            ->assertJsonPath('high_priority', 1)
            ->assertJsonPath('overdue_follow_ups', 1)
            ->assertJsonStructure(['created_today', 'unassigned', 'by_status', 'by_priority']);

        $this->get(route('admin.leads.stats'), ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => '*/*'])
            ->assertOk()->assertJsonPath('total', 2);
    }

    public function test_malformed_filters_still_render_html_and_json_clients_receive_validation_errors(): void
    {
        $this->actingAs($this->admin());

        $this->get(route('admin.leads.upcoming-follow-ups', ['days' => 91]))
            ->assertUnprocessable()->assertViewIs('admin.leads.follow-ups')->assertSee('Check your filters');
        $this->get(route('admin.leads.overdue-follow-ups', ['per_page' => 0]))
            ->assertUnprocessable()->assertViewIs('admin.leads.follow-ups');
        $this->get(route('admin.leads.duplicate-check', ['email' => 'not-an-email']))
            ->assertUnprocessable()->assertViewIs('admin.leads.duplicates')->assertSee('Check your search');

        $this->getJson(route('admin.leads.upcoming-follow-ups', ['days' => 91]))
            ->assertUnprocessable()->assertJsonValidationErrors(['days']);
        $this->getJson(route('admin.leads.duplicate-check', ['email' => 'not-an-email']))
            ->assertUnprocessable()->assertJsonValidationErrors(['email']);
    }

    public function test_all_four_endpoints_remain_admin_only(): void
    {
        $client = User::factory()->create(['role' => 'client', 'status' => 'active']);

        foreach (['upcoming-follow-ups', 'overdue-follow-ups', 'stats', 'duplicate-check'] as $route) {
            $this->get(route('admin.leads.'.$route))->assertRedirect();
        }

        $this->actingAs($client);
        foreach (['upcoming-follow-ups', 'overdue-follow-ups', 'stats', 'duplicate-check'] as $route) {
            $this->get(route('admin.leads.'.$route))->assertForbidden();
            $this->getJson(route('admin.leads.'.$route))->assertForbidden();
        }
    }
}
