<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPublisherTest extends TestCase
{
    use RefreshDatabase;

    private const TOKEN = 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa';

    protected function setUp(): void
    {
        parent::setUp();
        config(['patrozen-blog-publisher.enabled' => true, 'patrozen-blog-publisher.token_sha256' => hash('sha256', self::TOKEN)]);
    }

    private function payload(string $title = 'A guide to checkout accessibility'): array
    {
        return [
            'title' => $title,
            'excerpt' => 'A practical guide for improving checkout accessibility and usability.',
            'content' => "## A practical checklist\n\n".str_repeat("Use readable labels, confirm errors and test the checkout with keyboard navigation. ", 15),
            'category' => 'Commerce',
            'tags' => ['Accessibility', 'Checkout'],
            'meta_title' => 'A guide to checkout accessibility',
            'meta_description' => 'Practical checks for accessible website checkout and error handling.',
            'focus_keyword' => 'accessible checkout checklist',
        ];
    }

    public function test_bridge_rejects_invalid_access_and_can_be_disabled(): void
    {
        $this->getJson('/api/blog-publisher/status')->assertUnauthorized();
        $this->withToken(str_repeat('b', 64))->postJson('/api/blog-publisher/daily', $this->payload())->assertUnauthorized();
        $this->withToken(str_repeat('b', 64))->postJson('/api/blog-publisher/manual', $this->payload())->assertUnauthorized();
        config(['patrozen-blog-publisher.enabled' => false]);
        $this->withToken(self::TOKEN)->getJson('/api/blog-publisher/status')->assertUnauthorized();
        $this->assertDatabaseCount('blog_posts', 0);
    }

    public function test_daily_publisher_creates_one_post_and_retries_are_idempotent(): void
    {
        $this->withToken(self::TOKEN)->getJson('/api/blog-publisher/status')->assertOk()->assertJsonPath('daily_article', null);
        $this->postJson('/api/blog-publisher/daily', ['title' => 'Incomplete'])->assertUnprocessable();
        $response = $this->postJson('/api/blog-publisher/daily', $this->payload())->assertCreated()->assertJsonPath('created', true);
        $slug = $response->json('article.slug');
        $this->assertDatabaseHas('blog_posts', ['slug' => $slug, 'status' => 'published', 'noindex' => false]);
        $this->getJson('/api/blog-publisher/status')->assertOk()->assertJsonPath('daily_article.slug', $slug);
        $this->postJson('/api/blog-publisher/daily', $this->payload('Another article for today'))->assertOk()->assertJsonPath('created', false)->assertJsonPath('article.slug', $slug);
        $this->assertDatabaseCount('blog_posts', 1);
        $this->getJson('/api/blog-publisher/articles')->assertOk()->assertJsonPath('articles.0.slug', $slug);
        $this->get('/blog/'.$slug)->assertOk()->assertSee('A practical checklist');
    }

    public function test_duplicate_topic_is_rejected_on_next_day(): void
    {
        $this->withToken(self::TOKEN)->postJson('/api/blog-publisher/daily', $this->payload())->assertCreated();
        $this->travel(1)->days();
        $this->postJson('/api/blog-publisher/daily', $this->payload('Different title for same topic'))->assertConflict();
        $this->assertDatabaseCount('blog_posts', 1);
        $data = $this->payload('A new article about product search');
        $data['focus_keyword'] = 'product search checklist';
        $this->postJson('/api/blog-publisher/daily', $data)->assertCreated();
        $this->assertDatabaseCount('blog_posts', 2);
    }

    public function test_four_manual_articles_preserve_the_automatic_slot_and_retries(): void
    {
        $this->withToken(self::TOKEN)->getJson('/api/blog-publisher/status')
            ->assertOk()->assertJsonPath('quota.daily_limit', 5)->assertJsonPath('quota.manual_remaining', 4);

        $first = null;
        for ($i = 1; $i <= 4; $i++) {
            $data = $this->payload('Manual article about ecommerce topic '.$i);
            $data['focus_keyword'] = 'distinct ecommerce topic '.$i;
            $response = $this->postJson('/api/blog-publisher/manual', $data)->assertCreated()
                ->assertJsonPath('created', true)->assertJsonPath('quota.manual_remaining', 4 - $i);
            if ($i === 1) {
                $first = $response->json('article.slug');
            }
        }

        $extra = $this->payload('Another distinct manual article');
        $extra['focus_keyword'] = 'additional ecommerce topic';
        $this->postJson('/api/blog-publisher/manual', $extra)->assertStatus(429)
            ->assertJsonPath('reason', 'manual_daily_limit_reached')->assertJsonPath('quota.automatic_remaining', 1);

        $firstData = $this->payload('Manual article about ecommerce topic 1');
        $firstData['focus_keyword'] = 'distinct ecommerce topic 1';
        $this->postJson('/api/blog-publisher/manual', $firstData)->assertOk()
            ->assertJsonPath('created', false)->assertJsonPath('article.slug', $first);
        $this->postJson('/api/blog-publisher/daily', $this->payload())->assertCreated()
            ->assertJsonPath('quota.remaining_today', 0);
        $this->getJson('/api/blog-publisher/status')->assertOk()
            ->assertJsonCount(4, 'manual_articles')->assertJsonPath('quota.published_today', 5);
        $this->assertDatabaseCount('blog_posts', 5);
        $this->get('/blog/'.$first)->assertOk()->assertSee('A practical checklist');

        $this->travel(1)->days();
        $this->postJson('/api/blog-publisher/manual', $firstData)->assertOk()
            ->assertJsonPath('created', false)->assertJsonPath('article.slug', $first);
        $this->postJson('/api/blog-publisher/manual', $extra)->assertCreated()
            ->assertJsonPath('quota.manual_remaining', 3);
        $this->assertDatabaseCount('blog_posts', 6);
    }

    public function test_manual_duplicate_and_invalid_content_rejected_when_automatic_exists(): void
    {
        $this->withToken(self::TOKEN)->postJson('/api/blog-publisher/daily', $this->payload())->assertCreated();
        $this->postJson('/api/blog-publisher/manual', ['title' => 'Incomplete'])->assertUnprocessable();
        $this->postJson('/api/blog-publisher/manual', $this->payload('New title but same focus keyword'))->assertConflict();
        $different = $this->payload('A useful article about product filtering');
        $different['focus_keyword'] = 'product filtering usability';
        $this->postJson('/api/blog-publisher/manual', $different)->assertCreated()
            ->assertJsonPath('quota.published_today', 2)->assertJsonPath('quota.manual_remaining', 3);
        $this->assertDatabaseCount('blog_posts', 2);
    }

    public function test_admin_settings_control_both_automatic_and_manual_api_limits(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $client = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $endpoint = route('admin.blog.publishing-settings');
        $this->actingAs($client)->putJson($endpoint, ['manual_limit' => 2, 'automatic_limit' => 2])->assertForbidden();
        $this->actingAs($admin)->get('/admin/blog')->assertOk()->assertSee('MCP publishing settings');
        $this->putJson($endpoint, ['manual_limit' => 21, 'automatic_limit' => -1])->assertUnprocessable();
        $this->put($endpoint, ['manual_limit' => 2, 'automatic_limit' => 2])->assertRedirect(route('admin.blog.index'));
        $this->assertDatabaseHas('blog_publisher_settings', ['id' => 1, 'manual_limit' => 2, 'automatic_limit' => 2]);
        $this->withToken(self::TOKEN)->getJson('/api/blog-publisher/status')->assertOk()
            ->assertJsonPath('quota.manual_limit', 2)->assertJsonPath('quota.automatic_limit', 2);

        $first = $this->payload('A first automatic product guide');
        $first['focus_keyword'] = 'first automatic product topic';
        $second = $this->payload('A second automatic product guide');
        $second['focus_keyword'] = 'second automatic product topic';
        $a = $this->postJson('/api/blog-publisher/daily', $first)->assertCreated()->json('article.slug');
        $b = $this->postJson('/api/blog-publisher/daily', $second)->assertCreated()->assertJsonPath('quota.automatic_remaining', 0)->json('article.slug');
        $this->assertNotSame($a, $b);
        $this->postJson('/api/blog-publisher/daily', $first)->assertOk()
            ->assertJsonPath('created', false)->assertJsonPath('article.slug', $a);
        $this->postJson('/api/blog-publisher/daily', $this->payload('Third automatic article'))->assertStatus(429);
        $this->postJson('/api/blog-publisher/manual', $this->payload('A manual checkout article'))->assertCreated()
            ->assertJsonPath('quota.manual_remaining', 1);
        $this->getJson('/api/blog-publisher/status')->assertOk()->assertJsonCount(2, 'automatic_articles')
            ->assertJsonPath('quota.published_today', 3);
        $this->put($endpoint, ['manual_limit' => 0, 'automatic_limit' => 0])->assertRedirect();
        $data = $this->payload('New distinct manual article');
        $data['focus_keyword'] = 'new distinct topic';
        $this->postJson('/api/blog-publisher/manual', $data)->assertStatus(429);
        $this->assertDatabaseCount('blog_posts', 3);
    }
}
