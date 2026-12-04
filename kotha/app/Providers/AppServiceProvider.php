<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        // অধ্যায় ১৭: গেট
        Gate::define('access-admin', function (User $user) {
            return $user->email === 'admin@kotha.test';
        });

        // অধ্যায় ২২: মন্তব্যের রেট লিমিট — রাউটে ->middleware('throttle:comments')
        RateLimiter::for('comments', function (Request $request) {
            return Limit::perMinute(3)->by($request->user()?->id ?: $request->ip());
        });
    }
}
