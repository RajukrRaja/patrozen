<?php

namespace Tests\Feature;

use App\Models\BlogPost;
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
}
