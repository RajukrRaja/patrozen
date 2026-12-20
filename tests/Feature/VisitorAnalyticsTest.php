<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Analytics\TrafficClassifier;
use App\Services\Analytics\VisitorTracker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class VisitorAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private function event(string $type = 'page_view', array $changes = []): array
    {
        return array_replace([
            'type' => $type,
            'path' => '/services',
            'event_key' => (string) Str::uuid(),
        ], $changes);
    }

    private function consentingBrowser(): static
    {
        return $this->withCredentials()->withHeader('User-Agent', 'Mozilla/5.0 Chrome/120.0 Safari/537.36')
            ->withCookie(VisitorTracker::VISITOR_COOKIE, (string) Str::uuid())
            ->withCookie(VisitorTracker::CONSENT_COOKIE, 'granted');
    }

    public function test_no_collection_without_consent_or_for_known_bots(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 Chrome/120.0')
            ->postJson('/visitor-analytics/event', $this->event())
            ->assertNoContent();
        $this->assertDatabaseCount('analytics_visitors', 0);

        $this->consentingBrowser()->withHeader('User-Agent', 'Googlebot/2.1')
            ->postJson('/visitor-analytics/event', $this->event())
            ->assertNoContent();
        $this->assertDatabaseCount('analytics_sessions', 0);
    }

    public function test_consent_endpoint_sets_cookies_and_bootstrap_is_not_cacheable(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 Chrome/120.0')
            ->getJson('/visitor-analytics/bootstrap')
            ->assertOk()->assertJsonPath('consent', 'unknown')
            ->assertJsonStructure(['csrf', 'allowed', 'consent']);
        $this->postJson('/visitor-analytics/consent', ['choice' => 'granted'])
            ->assertOk()
            ->assertJsonPath('consent', 'granted')
            ->assertCookie(VisitorTracker::VISITOR_COOKIE)
            ->assertCookie(VisitorTracker::CONSENT_COOKIE);
        $this->assertDatabaseCount('analytics_visitors', 0);
    }

    public function test_pageviews_are_deduplicated_and_source_is_attributed(): void
    {
        $this->consentingBrowser();
        $event = $this->event('page_view', ['utm_source' => 'Google', 'utm_medium' => 'cpc']);
        $this->postJson('/visitor-analytics/event', $event)->assertNoContent();
        $this->postJson('/visitor-analytics/event', $event)->assertNoContent();
        $this->postJson('/visitor-analytics/event', $this->event('page_view', ['path' => '/pricing']))->assertNoContent();
        $this->assertDatabaseCount('analytics_visitors', 1);
        $this->assertDatabaseCount('analytics_sessions', 1);
        $this->assertDatabaseCount('analytics_events', 2);
        $this->assertDatabaseHas('analytics_sessions', [
            'channel' => 'Paid', 'source' => 'google', 'landing_path' => '/services',
            'exit_path' => '/pricing', 'pageviews' => 2,
        ]);
    }

    public function test_heartbeat_does_not_create_events_and_expired_sessions_restart(): void
    {
        $this->consentingBrowser();
        $this->postJson('/visitor-analytics/event', $this->event())->assertNoContent();
        $this->travel(25)->seconds();
        $this->postJson('/visitor-analytics/event', $this->event('heartbeat'))->assertNoContent();
        $this->assertDatabaseCount('analytics_events', 1);
        $this->assertDatabaseHas('analytics_sessions', ['engaged_seconds' => 25]);
        $this->travel(31)->minutes();
        $this->postJson('/visitor-analytics/event', $this->event())->assertNoContent();
        $this->assertDatabaseCount('analytics_sessions', 2);
        $this->assertDatabaseHas('analytics_sessions', ['returning' => true]);
    }

    public function test_server_verified_lead_is_counted_once_and_clicks_are_separate(): void
    {
        $this->consentingBrowser();
        $this->postJson('/visitor-analytics/event', $this->event())->assertNoContent();
        $this->postJson('/visitor-analytics/event', $this->event('whatsapp_click'))->assertNoContent();
        $this->postJson('/visitor-analytics/event', $this->event('generate_lead'))->assertUnprocessable();
        $lead = ['name' => 'Analytics Test', 'phone' => '9876543210', 'service' => 'Website'];
        $this->postJson('/instant-contact', $lead)->assertOk()->assertJsonPath('created', true);
        $this->postJson('/instant-contact', $lead)->assertOk()->assertJsonPath('created', false);
        $this->assertDatabaseHas('analytics_sessions', ['leads' => 1, 'contact_clicks' => 1]);
        $this->assertDatabaseHas('analytics_events', ['type' => 'generate_lead']);
    }

    public function test_privacy_withdrawal_removes_history_and_private_paths_are_rejected(): void
    {
        $this->consentingBrowser();
        $this->postJson('/visitor-analytics/event', $this->event('page_view', ['path' => '/invoice/private-token']))->assertNoContent();
        $this->assertDatabaseCount('analytics_events', 0);
        $this->postJson('/visitor-analytics/event', $this->event())->assertNoContent();
        $this->postJson('/visitor-analytics/consent', ['choice' => 'denied'])
            ->assertOk()->assertJsonPath('consent', 'denied');
        $this->assertDatabaseCount('analytics_visitors', 0);
        $this->assertDatabaseCount('analytics_sessions', 0);
        $this->assertDatabaseCount('analytics_events', 0);
    }

    public function test_dashboard_report_is_admin_only_and_reports_real_counts(): void
    {
        $this->consentingBrowser();
        $this->postJson('/visitor-analytics/event', $this->event())->assertNoContent();
        $this->getJson('/admin/analytics/summary')->assertUnauthorized();
        $this->actingAs(User::factory()->create(['role' => 'client', 'status' => 'active']))
            ->getJson('/admin/analytics/summary')->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $this->get('/admin/analytics')->assertOk()->assertSee('Visitor analytics')->assertSee('Conversion funnel');
        $this->getJson('/admin/analytics/summary?days=7')->assertOk()
            ->assertJsonPath('summary.visitors', 1)
            ->assertJsonPath('summary.sessions', 1)
            ->assertJsonPath('summary.pageviews', 1);
        $this->getJson('/admin/analytics/live')->assertOk()->assertJsonPath('active', 1);
        $this->get('/admin/analytics/export?days=7')->assertOk()->assertDownload();
        $this->getJson('/admin/analytics/summary?days=1000')->assertUnprocessable();
        $this->getJson('/admin/analytics/google')->assertOk()->assertJsonPath('status', 'not_configured');
    }

    public function test_retention_prunes_old_sessions_and_events(): void
    {
        config(['visitor-analytics.retention_days' => 7]);
        $this->consentingBrowser();
        $this->postJson('/visitor-analytics/event', $this->event())->assertNoContent();
        DB::table('analytics_sessions')->update(['last_seen_at' => now()->subDays(8)]);
        DB::table('analytics_visitors')->update(['last_seen_at' => now()->subDays(8)]);
        $this->artisan('analytics:prune')->assertSuccessful();
        $this->assertDatabaseCount('analytics_visitors', 0);
        $this->assertDatabaseCount('analytics_events', 0);
    }

    public function test_classifier_handles_public_paths_and_known_channels(): void
    {
        $classifier = app(TrafficClassifier::class);
        $request = \Illuminate\Http\Request::create('https://patrozen.com/');
        $this->assertNull($classifier->path('/admin/analytics'));
        $this->assertNull($classifier->path('/services?email=private'));
        $this->assertSame('/blog/article', $classifier->path('/blog/article'));
        $this->assertSame('Organic search', $classifier->attribution(['referrer_host' => 'www.google.co.in'], $request)['channel']);
        $this->assertSame('Social', $classifier->attribution(['referrer_host' => 'www.linkedin.com'], $request)['channel']);
        $this->assertSame('Direct', $classifier->attribution(['referrer_host' => 'www.patrozen.com'], $request)['channel']);
    }
}
