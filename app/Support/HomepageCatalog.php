<?php

namespace App\Support;

use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

final class HomepageCatalog
{
    private const KEY = 'patrozen.homepage.catalog.v2';
    private const TTL = 120;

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

        // On the single-server deployment, keep this public catalog in the file
        // cache when Laravel's default store is database-backed. Do not change
        // the default cache/session stores or cache personalized HTML.
        $store = self::storeName();
        if ($store === null) {
            return $load();
        }

        try {
            $cache = Cache::store($store);
            $cached = $cache->get(self::KEY);
            if ($cached instanceof Collection) {
                return $cached;
            }
        } catch (\Exception $exception) {
            report($exception);
            return $load();
        }

        $services = $load();
        try {
            $cache->put(self::KEY, $services, self::TTL);
        } catch (\Exception $exception) {
            // A cache failure must not prevent the homepage from rendering.
            report($exception);
        }

        return $services;
    }

    public static function invalidate(): void
    {
        $store = self::storeName();
        if ($store !== null) {
            try {
                Cache::store($store)->forget(self::KEY);
            } catch (\Exception $exception) {
                // The short TTL bounds staleness if the cache is temporarily unavailable.
                report($exception);
            }
        }
    }

    private static function storeName(): ?string
    {
        $default = config('cache.default');
        if ($default === 'database') {
            return 'file';
        }

        return in_array($default, ['file', 'redis', 'memcached', 'array'], true) ? $default : null;
    }
}
