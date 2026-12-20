<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        if ($this->app->isProduction() || getenv('VERCEL')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        $flushPublicCache = static function (): void {
            try {
                \Illuminate\Support\Facades\Cache::forget('qs_home_public_v2');
                \Illuminate\Support\Facades\Cache::forget('qs_about_stats_v1');
            } catch (\Throwable) {
            }
        };

        \App\Models\Property::saved($flushPublicCache);
        \App\Models\Property::deleted($flushPublicCache);
        \App\Models\PropertyFeedback::saved($flushPublicCache);
        \App\Models\PropertyFeedback::deleted($flushPublicCache);
        \App\Models\Bedspace::saved($flushPublicCache);
        \App\Models\Bedspace::deleted($flushPublicCache);
    }
}
