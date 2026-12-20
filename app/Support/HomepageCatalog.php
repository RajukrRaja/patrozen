<?php

namespace App\Support;

use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

final class HomepageCatalog
{
    private const KEY = 'patrozen.homepage.catalog.v1';

    public static function services(): Collection
    {
        // Only public catalog data is cached, never session-specific page HTML or CSRF tokens.
        $load = static fn () => Service::query()
            ->select(['id', 'name', 'slug', 'starting_price', 'currency'])
            ->with(['pricingPlans' => static fn ($query) => $query
                ->select(['id', 'service_id', 'name', 'price', 'compare_at_price', 'currency',
                    'billing_type', 'delivery_days', 'revision_limit', 'unlimited_revisions', 'description', 'features'])
                ->where('is_active', true)->orderBy('price')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // A database cache would add a database round trip on every page request.
        if (!self::usesFastCache()) {
            return $load();
        }

        return Cache::remember(self::KEY, 120, $load);
    }

    public static function invalidate(): void
    {
        if (self::usesFastCache()) {
            Cache::forget(self::KEY);
        }
    }

    private static function usesFastCache(): bool
    {
        return in_array(config('cache.default'), ['file', 'redis', 'memcached', 'array'], true);
    }
}
