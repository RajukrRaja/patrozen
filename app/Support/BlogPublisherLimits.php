<?php

namespace App\Support;

use App\Models\BlogPost;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class BlogPublisherLimits
{
    public const LOCK = 'patrozen-blog-publisher:write';
    public const MAX_PER_KIND = 20;

    public static function storageReady(): bool
    {
        return Schema::hasTable('blog_publisher_settings');
    }

    public static function get(): array
    {
        $defaults = ['manual_limit' => 4, 'automatic_limit' => 1];
        if (!self::storageReady()) {
            return $defaults;
        }
        $row = DB::table('blog_publisher_settings')->where('id', 1)->first();
        if (!$row) {
            return $defaults;
        }

        return [
            'manual_limit' => max(0, min(self::MAX_PER_KIND, (int) $row->manual_limit)),
            'automatic_limit' => max(0, min(self::MAX_PER_KIND, (int) $row->automatic_limit)),
        ];
    }

    public static function quota(string $day): array
    {
        $limits = self::get();
        $manual = BlogPost::query()->where('slug', 'like', '%-manual-%-'.$day)->count();
        $automatic = BlogPost::query()->where(fn ($query) => $query->where('slug', 'like', '%-daily-'.$day)->orWhere('slug', 'like', '%-auto-%-'.$day))->count();
        $manualRemaining = max(0, $limits['manual_limit'] - $manual);
        $automaticRemaining = max(0, $limits['automatic_limit'] - $automatic);

        return [
            ...$limits,
            'daily_limit' => $limits['manual_limit'] + $limits['automatic_limit'],
            'published_today' => $manual + $automatic,
            'remaining_today' => $manualRemaining + $automaticRemaining,
            'manual_published_today' => $manual,
            'manual_remaining' => $manualRemaining,
            'automatic_published_today' => $automatic,
            'automatic_remaining' => $automaticRemaining,
        ];
    }

    public static function save(int $manual, int $automatic): void
    {
        DB::table('blog_publisher_settings')->updateOrInsert(
            ['id' => 1],
            ['manual_limit' => $manual, 'automatic_limit' => $automatic]
        );
    }
}
