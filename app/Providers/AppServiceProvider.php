<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Support\SeoCatalog;
use App\Models\PricingPlan;
use App\Support\HomepageCatalog;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([Service::class, PricingPlan::class] as $model) {
            $model::saved(static fn () => HomepageCatalog::invalidate());
            $model::deleted(static fn () => HomepageCatalog::invalidate());
            $model::restored(static fn () => HomepageCatalog::invalidate());
        }

        foreach ([Service::class, ServiceCategory::class] as $model) {
            $model::saved(static fn () => SeoCatalog::invalidate());
            $model::deleted(static fn () => SeoCatalog::invalidate());
            $model::restored(static fn () => SeoCatalog::invalidate());
        }

        foreach (['analytics-bootstrap' => 60, 'analytics-consent' => 20, 'analytics-event' => 240, 'analytics-admin' => 120, 'analytics-google' => 10] as $name => $limit) {
            RateLimiter::for($name, static fn (Request $request) => Limit::perMinute($limit)->by(
                $name.':'.($request->user()?->id ?? hash('sha256', (string) $request->ip()))
            ));
        }

        RateLimiter::for('ai-chat', static fn (Request $request) => [
            Limit::perMinute(10)->by('ai-ip:'.$request->ip()),
            Limit::perMinute(120)->by('ai-global'),
        ]);

        RateLimiter::for('admin-login', function (Request $request) {
            $email = $request->input('email');
            $identity = hash('sha256', is_string($email) ? strtolower(trim($email)) : '');
            return [
                Limit::perMinute(5)->by('admin-ip:'.$request->ip()),
                Limit::perMinute(3)->by('admin-account-ip:'.$identity.'|'.$request->ip()),
            ];
        });
    }
}
