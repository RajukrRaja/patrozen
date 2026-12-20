<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Support\BlogPublisherLimits;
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

    private function automaticToday(string $day)
    {
        return BlogPost::query()->where(fn ($query) => $query
            ->where('slug', 'like', '%-daily-'.$day)
            ->orWhere('slug', 'like', '%-auto-%-'.$day));
    }

    private function existingToday(string $day)
    {
        return $this->automaticToday($day)->orderBy('id')->first();
    }

    private function manualToday(string $day)
    {
        return BlogPost::query()->where('slug', 'like', '%-manual-%-'.$day);
    }

    private function quota(string $day): array
    {
        return BlogPublisherLimits::quota($day);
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
            'automatic_articles' => $this->automaticToday($day)->orderBy('id')->get()->map(fn (BlogPost $post) => $this->summary($post))->values(),
            'manual_articles' => $this->manualToday($day)->orderBy('id')->get()->map(fn (BlogPost $post) => $this->summary($post))->values(),
            'quota' => $this->quota($day),
            'settings_ready' => BlogPublisherLimits::storageReady(),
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
        return $this->publishArticle($request, false);
    }

    public function publishManual(Request $request): JsonResponse
    {
        return $this->publishArticle($request, true);
    }

    private function publishArticle(Request $request, bool $manual): JsonResponse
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

        try {
            // Serialize both routes, including retries spanning an IST date boundary.
            return Cache::lock(BlogPublisherLimits::LOCK, 60)->block(5, function () use ($data, $manual) {
                $day = $this->today();
                $quota = $this->quota($day);

                $base = Str::slug($data['title']);
                if (blank($base)) {
                    return response()->json(['message' => 'The title must make a usable URL slug.'], 422);
                }
                $normalizedTitle = Str::lower(trim($data['title']));
                $normalizedKeyword = Str::lower(trim($data['focus_keyword']));
                // Stable fingerprint means an identical manual topic is idempotent even after midnight.
                $fingerprint = substr(hash('sha256', $normalizedTitle."\0".$normalizedKeyword), 0, 32);
                if ($manual && ($post = BlogPost::query()->where('slug', 'like', '%-manual-'.$fingerprint.'-%')->first())) {
                    if (Str::lower(trim($post->title)) !== $normalizedTitle || Str::lower(trim((string) $post->focus_keyword)) !== $normalizedKeyword) {
                        return response()->json(['message' => 'An existing article already uses this topic identifier.'], 409);
                    }

                    return response()->json(['created' => false, 'reason' => 'already_published_topic', 'article' => $this->summary($post), 'quota' => $this->quota($day)]);
                }

                if (!$manual) {
                    $previous = BlogPost::query()
                        ->where(fn ($query) => $query->where('slug', 'like', '%-daily-%')
                            ->orWhere('slug', 'like', '%-auto-'.$fingerprint.'-%'))
                        ->whereRaw('LOWER(TRIM(title)) = ?', [$normalizedTitle])
                        ->whereRaw('LOWER(TRIM(focus_keyword)) = ?', [$normalizedKeyword])
                        ->first();
                    if ($previous) {
                        return response()->json(['created' => false, 'reason' => 'already_published_topic', 'article' => $this->summary($previous), 'quota' => $quota]);
                    }
                    // Backwards compatible for the original one-automatic-post configuration.
                    if ($quota['automatic_limit'] === 1 && ($post = $this->existingToday($day))) {
                        return response()->json(['created' => false, 'reason' => 'already_published_today', 'article' => $this->summary($post), 'quota' => $quota]);
                    }
                }
                $remaining = $manual ? $quota['manual_remaining'] : $quota['automatic_remaining'];
                if ($remaining === 0) {
                    return response()->json([
                        'message' => 'The configured '.($manual ? 'manual' : 'automatic').' publishing limit for today has been reached.',
                        'reason' => $manual ? 'manual_daily_limit_reached' : 'automatic_daily_limit_reached',
                        'quota' => $quota,
                    ], 429);
                }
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
                $suffix = $manual ? '-manual-'.$fingerprint.'-'.$day :
                    ($quota['automatic_published_today'] === 0 ? '-daily-'.$day : '-auto-'.$fingerprint.'-'.$day);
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
                return response()->json(['created' => true, 'article' => $this->summary($post), 'quota' => $this->quota($day)], 201);
            });
        } catch (LockTimeoutException) {
            return response()->json(['message' => 'Publication is busy. Check status and existing topics before retrying.'], 409);
        }
    }
}
