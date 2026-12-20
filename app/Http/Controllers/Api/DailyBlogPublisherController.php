<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DailyBlogPublisherController extends Controller
{
    private const CATEGORIES = ['Development', 'Commerce', 'Marketing', 'Automation', 'AI'];

    private function today(): string
    {
        return now('Asia/Kolkata')->toDateString();
    }

    private function existingToday(string $day)
    {
        return BlogPost::query()->where('slug', 'like', '%-daily-'.$day)->first();
    }

    private function summary(BlogPost $post): array
    {
        return [
            'title' => $post->title,
            'slug' => $post->slug,
            'category' => $post->category,
            'focus_keyword' => $post->focus_keyword,
            'status' => $post->display_status,
            'published_at' => $post->published_at?->toIso8601String(),
            'url' => route('blog.show', $post->slug),
        ];
    }

    private function unavailable(): JsonResponse
    {
        return response()->json(['message' => 'Blog storage is not ready. Verify deployment and migrations.'], 503);
    }

    public function status(): JsonResponse
    {
        if (!BlogPost::storageReady()) {
            return $this->unavailable();
        }
        $day = $this->today();
        $post = $this->existingToday($day);
        return response()->json([
            'ready' => true,
            'date_ist' => $day,
            'timezone' => 'Asia/Kolkata',
            'daily_article' => $post ? $this->summary($post) : null,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function articles(Request $request): JsonResponse
    {
        if (!BlogPost::storageReady()) {
            return $this->unavailable();
        }
        $request->validate(['page' => 'sometimes|integer|min:1|max:500']);
        $posts = BlogPost::query()->latest('id')->paginate(80, ['*'], 'page');
        $legacy = [];
        foreach (config('patrozen-seo.blogs', []) as $slug => $entry) {
            $legacy[] = ['title' => $entry[0], 'slug' => $slug, 'category' => $entry[3], 'url' => route('blog.show', $slug)];
        }
        return response()->json([
            'articles' => $posts->getCollection()->map(fn (BlogPost $post) => $this->summary($post))->values(),
            'legacy' => $request->integer('page', 1) === 1 ? $legacy : [],
            'page' => $posts->currentPage(),
            'last_page' => $posts->lastPage(),
        ]);
    }

    public function publish(Request $request): JsonResponse
    {
        if (!BlogPost::storageReady()) {
            return $this->unavailable();
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'min:10', 'max:180'],
            'excerpt' => ['required', 'string', 'min:30', 'max:500'],
            'content' => ['required', 'string', 'min:900', 'max:100000'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'tags' => ['required', 'array', 'min:1', 'max:10'],
            'tags.*' => ['required', 'string', 'max:64'],
            'meta_title' => ['required', 'string', 'min:10', 'max:100'],
            'meta_description' => ['required', 'string', 'min:30', 'max:200'],
            'focus_keyword' => ['required', 'string', 'min:3', 'max:150'],
        ]);

        $day = $this->today();
        try {
            return Cache::lock('patrozen-blog-publisher:'.$day, 60)->block(5, function () use ($data, $day) {
                if ($post = $this->existingToday($day)) {
                    // A retry or concurrent invocation must not publish a second article.
                    return response()->json(['created' => false, 'reason' => 'already_published_today', 'article' => $this->summary($post)]);
                }

                $base = Str::slug($data['title']);
                if (blank($base)) {
                    return response()->json(['message' => 'The title must make a usable URL slug.'], 422);
                }
                $normalizedTitle = Str::lower(trim($data['title']));
                $normalizedKeyword = Str::lower(trim($data['focus_keyword']));
                $legacy = config('patrozen-seo.blogs', []);
                $duplicateLegacy = array_key_exists($base, $legacy) || collect($legacy)->contains(fn ($entry) => Str::lower(trim($entry[0])) === $normalizedTitle);
                if ($duplicateLegacy || BlogPost::query()
                    ->where('slug', $base)
                    ->orWhereRaw('LOWER(title) = ?', [$normalizedTitle])
                    ->orWhereRaw('LOWER(focus_keyword) = ?', [$normalizedKeyword])
                    ->exists()) {
                    return response()->json(['message' => 'An existing article already covers this exact title or focus keyword. Choose another topic.'], 409);
                }

                $tagSlugs = array_values(array_unique(array_filter(array_map(fn ($tag) => Str::slug($tag), $data['tags']))));
                if (empty($tagSlugs)) {
                    return response()->json(['message' => 'Supply at least one valid tag.'], 422);
                }
                $group = match ($data['category']) {
                    'Commerce' => 'commerce',
                    'Marketing' => 'marketing',
                    'AI', 'Automation' => 'automation',
                    default => 'development',
                };
                $image = 'images/seo/'.$group.'.webp';
                $suffix = '-daily-'.$day;
                $slug = rtrim(Str::substr($base, 0, 180 - strlen($suffix)), '-').$suffix;
                $post = BlogPost::create([
                    ...$data,
                    'slug' => $slug,
                    'category_slug' => Str::slug($data['category']),
                    'tags' => $tagSlugs,
                    'featured_image' => is_file(public_path($image)) ? $image : null,
                    'image_alt' => is_file(public_path($image)) ? 'Patrozen '.$group.' editorial illustration' : null,
                    'status' => 'published',
                    'published_at' => now(),
                    'noindex' => false,
                    'author_id' => null,
                ]);
                return response()->json(['created' => true, 'article' => $this->summary($post)], 201);
            });
        } catch (LockTimeoutException) {
            return response()->json(['message' => 'Daily publication is busy. Check status before retrying.'], 409);
        }
    }
}
