<?php
namespace Tests\Feature;
use App\Models\{User,BlogPost};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
class BlogManagementTest extends TestCase
{
    use RefreshDatabase;
    public function test_admin_blog_lifecycle_and_visibility(): void
    {
        $admin=User::factory()->create(['role'=>'admin','status'=>'active']);
        $client=User::factory()->create(['role'=>'client','status'=>'active']);
        $data=['title'=>'Original automation guide','slug'=>'original-automation-guide','excerpt'=>'Practical automation steps.','content'=>"## Steps\n\nUseful content. <script>alert(1)</script> [bad](javascript:alert(1))",'category'=>'Automation','tags'=>'Workflow, CRM','meta_title'=>'Automation guide','meta_description'=>'Learn about automation.','focus_keyword'=>'workflow automation','status'=>'draft'];
        $this->actingAs($client)->get('/admin/blog')->assertForbidden();
        $this->actingAs($admin)->get('/admin/blog')->assertOk();
        $this->get('/admin/blog/create')->assertOk()->assertSee('blog-body')->assertSee('Visual')->assertSee('Markdown');
        $this->post('/admin/blog',$data)->assertRedirect();
        $post=BlogPost::where('slug',$data['slug'])->firstOrFail();
        $this->get(route('admin.blog.preview',$post))->assertOk()->assertDontSee('<script>alert(1)</script>',false);
        $this->get('/blog/'.$post->slug)->assertNotFound();
        $this->put(route('admin.blog.update',$post),array_merge($data,['status'=>'published','published_at'=>now()->addDay()->timezone('Asia/Kolkata')->format('Y-m-d\TH:i')]))->assertRedirect();
        $this->get('/blog/'.$post->slug)->assertNotFound();
        $this->put(route('admin.blog.update',$post),array_merge($data,['status'=>'published','published_at'=>now()->subMinute()->timezone('Asia/Kolkata')->format('Y-m-d\TH:i')]))->assertRedirect();
        $this->get('/blog/'.$post->slug)->assertOk()->assertSee('Useful content')->assertDontSee('<script>alert(1)</script>',false)->assertSee('BlogPosting');
        $this->get('/blog?q=Automation')->assertOk();
        $this->get('/blog/category/automation')->assertOk()->assertSee($post->title);
        $this->get('/blog/tag/workflow')->assertOk()->assertSee($post->title);
        $this->get('/sitemap.xml')->assertSee('/blog/'.$post->slug);
        $this->put(route('admin.blog.update',$post),array_merge($data,['status'=>'published','published_at'=>now()->subMinute()->timezone('Asia/Kolkata')->format('Y-m-d\TH:i'),'noindex'=>1]))->assertRedirect();
        $this->get('/blog/'.$post->slug)->assertOk()->assertSee('noindex,follow');
        $this->get('/sitemap.xml')->assertDontSee('/blog/'.$post->slug);
        $this->patch(route('admin.blog.archive',$post))->assertRedirect();
        $this->get('/blog/'.$post->slug)->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/blog/'.$post->slug);
    }
    public function test_editor_preserves_markdown_format_and_private_preview_renders_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $markdown = "## Formatting\n\n**Bold** and *italic*\n\n| Column A | Column B |\n| --- | --- |\n| One | Two |\n\n[Site](https://patrozen.com)\n\n~~~php\necho 1;\n~~~";
        $data = ['title' => 'Editor formatting sample', 'excerpt' => 'Editor test', 'content' => $markdown,
            'category' => 'Development', 'status' => 'draft'];
        $this->actingAs($admin)->post(route('admin.blog.store'), $data)->assertRedirect();
        $post = BlogPost::where('title', $data['title'])->firstOrFail();
        $this->assertSame($markdown, $post->content);
        $this->get(route('admin.blog.edit', $post))->assertOk()->assertSee($markdown);
        $this->get(route('admin.blog.preview', $post))->assertOk()->assertSee('<strong>Bold</strong>', false)
            ->assertSee('<table>', false)->assertSee('Column A');
    }

    public function test_inline_editor_image_upload_is_admin_only_and_validated(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $client = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $endpoint = route('admin.blog.images');
        $png = fn () => UploadedFile::fake()->createWithContent('photo.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+WfM4AAAAASUVORK5CYII='));
        $this->actingAs($client)->postJson($endpoint, ['image' => $png()])->assertForbidden();
        $this->actingAs($admin)->postJson($endpoint, ['image' => UploadedFile::fake()->create('script.svg', 1, 'image/svg+xml')])->assertUnprocessable();
        $this->postJson($endpoint, ['image' => $png()->size(4097)])->assertUnprocessable();
        $response = $this->postJson($endpoint, ['image' => $png()])->assertCreated()->assertJsonStructure(['url']);
        $path = parse_url($response->json('url'), PHP_URL_PATH);
        $this->assertStringStartsWith('/storage/blog/inline/', $path);
        Storage::disk('public')->assertExists(substr($path, strlen('/storage/')));
    }

    public function test_legacy_article_import_preserves_url(): void
    {
        $admin=User::factory()->create(['role'=>'admin','status'=>'active']);
        $this->actingAs($admin)->post('/admin/blog/import/website-launch-checklist')->assertRedirect();
        $this->get('/blog/website-launch-checklist')->assertOk()->assertSee('How the work connects');
        $this->assertDatabaseHas('blog_posts',['slug'=>'website-launch-checklist','status'=>'published']);
    }
    public function test_missing_blog_storage_shows_an_admin_setup_page_and_blocks_writes(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $client = User::factory()->create(['role' => 'client', 'status' => 'active']);
        Schema::shouldReceive('hasTable')->with('blog_posts')->andReturn(false);

        $this->actingAs($client)->get('/admin/blog')->assertForbidden();
        $this->actingAs($admin)->get('/admin/blog')
            ->assertStatus(503)
            ->assertViewIs('admin.blog.storage-unavailable')
            ->assertSee('Blog database setup required')
            ->assertDontSee('SQLSTATE');

        $this->get('/admin/blog/create')->assertStatus(503);
        $this->post('/admin/blog', ['title' => 'Do not save'])->assertStatus(503);
        $this->post('/admin/blog/import/website-launch-checklist')->assertStatus(503);
        $this->get('/admin/blog/1/edit')->assertNotFound();
        $this->get('/blog')->assertOk();
    }

    public function test_incomplete_blog_storage_does_not_attempt_to_query_articles(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        Schema::shouldReceive('hasTable')->with('blog_posts')->andReturn(true);
        Schema::shouldReceive('hasColumns')->with('blog_posts', \Mockery::type('array'))->andReturn(false);

        $this->actingAs($admin)->get('/admin/blog')
            ->assertStatus(503)->assertViewIs('admin.blog.storage-unavailable');
    }

    public function test_invalid_blog_filter_types_are_ignored_without_a_server_error(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $this->actingAs($admin)->get(route('admin.blog.index', [
            'q' => ['invalid'], 'status' => ['draft'], 'category' => ['development'],
        ]))->assertOk()->assertViewHasAll([
            'search' => '', 'statusFilter' => '', 'categoryFilter' => '',
        ]);
    }
}
