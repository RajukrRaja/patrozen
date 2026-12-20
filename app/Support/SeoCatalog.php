<?php

namespace App\Support;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Cache;
use Throwable;

final class SeoCatalog
{
    private const PREFIX = 'patrozen.seo.catalog.v1.';

    public static function services(): array
    {
        return self::remember('services', static function (): array {
            $catalog = config('patrozen-seo.services');
            foreach (Service::withTrashed()->with('category')->orderBy('sort_order')->get() as $service) {
                $slug = $service->slug;
                if (!$service->is_active || $service->trashed()) {
                    unset($catalog[$slug]);
                    continue;
                }
                $default = $catalog[$slug] ?? [];
                $catalog[$slug] = [
                    'title' => $service->name,
                    'group' => $default['group'] ?? 'development',
                    'category' => $service->category?->is_active ? $service->category->slug : null,
                    'description' => trim(strip_tags($service->description ?: $service->tagline ?: '')) ?: ($default['description'] ?? 'Discuss your requirements, scope and expected deliverables with Patrozen.'),
                    'items' => $service->deliverables ?: ($default['items'] ?? $service->highlights ?? []),
                    'technologies' => $service->technologies ?? [],
                    'price' => $service->starting_price,
                    'currency' => $service->currency,
                    'meta_title' => $service->meta_title,
                    'meta_description' => $service->meta_description,
                    'noindex' => empty($default) && blank($service->description) && blank($service->deliverables),
                    'updated' => $service->updated_at?->toAtomString(),
                ];
            }
            return $catalog;
        });
    }

    public static function categories(): array
    {
        return self::remember('categories', static function (): array {
            $groups = config('patrozen-seo.groups');
            foreach (ServiceCategory::withTrashed()->get() as $category) {
                if (!$category->is_active || $category->trashed()) {
                    unset($groups[$category->slug]);
                    continue;
                }
                $groups[$category->slug] = [$category->name, strip_tags($category->description ?: 'Explore available services in this category.')];
            }
            return $groups;
        });
    }

    private static function remember(string $key, callable $load): array
    {
        $store = self::store();
        if ($store === null) {
            return $load();
        }

        try {
            $cached = Cache::store($store)->get(self::PREFIX.$key);
            if (is_array($cached)) {
                return $cached;
            }
        } catch (Throwable $exception) {
            report($exception);
            return $load();
        }

        $data = $load();
        try {
            Cache::store($store)->put(self::PREFIX.$key, $data, 300);
        } catch (Throwable $exception) {
            report($exception);
        }

        return $data;
    }

    public static function invalidate(): void
    {
        $store = self::store();
        if ($store === null) {
            return;
        }

        try {
            foreach (['services', 'categories'] as $key) {
                Cache::store($store)->forget(self::PREFIX.$key);
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private static function store(): ?string
    {
        $store = config('cache.default');
        if ($store === 'database') {
            return 'file';
        }
        return in_array($store, ['array', 'file', 'redis', 'memcached'], true) ? $store : null;
    }
}
