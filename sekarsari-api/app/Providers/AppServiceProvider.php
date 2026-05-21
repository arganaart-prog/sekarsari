<?php

namespace App\Providers;

use App\Events\CategoryChanged;
use App\Events\ProductChanged;
use App\Listeners\ClearCategoryCache;
use App\Listeners\ClearProductCache;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        // Deteksi jika diakses melalui terowongan aman (tunnel HTTPS)
        if (
            str_contains(request()->header('X-Forwarded-Proto', ''), 'https') ||
            str_contains(request()->header('X-Forwarded-Scheme', ''), 'https') ||
            str_ends_with(request()->getHost(), '.lhr.life') ||
            str_ends_with(request()->getHost(), '.loca.lt')
        ) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
            config(['session.secure' => true]);
            config(['session.same_site' => 'lax']);
        }

        Event::listen(ProductChanged::class, ClearProductCache::class);
        Event::listen(CategoryChanged::class, ClearCategoryCache::class);

        RateLimiter::for('admin-login', function (Request $request) {
            $email = Str::lower((string) $request->input('email', 'guest'));

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        RateLimiter::for('api-read', function (Request $request) {
            if (config('app.env') !== 'production') {
                return Limit::none();
            }
            return Limit::perMinute(120)->by($request->ip());
        });

        RateLimiter::for('chat-read', function (Request $request) {
            $sessionId = (string) $request->query('session_id', 'guest');

            return Limit::perMinute(60)->by($sessionId.'|'.$request->ip());
        });

        RateLimiter::for('chat-write', function (Request $request) {
            $sessionId = (string) $request->input('session_id', 'guest');

            return Limit::perMinute(10)->by($sessionId.'|'.$request->ip());
        });

        RateLimiter::for('admin-ai', function (Request $request) {
            $userId = optional($request->user())->getAuthIdentifier() ?: 'guest';

            return Limit::perMinute(10)->by($userId.'|'.$request->ip());
        });
    }
}
