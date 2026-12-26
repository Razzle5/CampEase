<?php

namespace App\Providers;

use App\Mail\ResendApiTransport;
use App\Services\CampOperationsService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        if ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
        RateLimiter::for('login', function (Request $request) {
            $identifier = Str::lower(trim((string) $request->input('email', '')));
            $key = $identifier.'|'.$request->ip();

            return Limit::perMinute(5)->by($key)->response(function (Request $request, array $headers) {
                $retryAfter = $headers['Retry-After'] ?? 60;

                return back()
                    ->withInput($request->only('email', 'remember'))
                    ->with('error', "Terlalu banyak percobaan login gagal. Silakan tunggu {$retryAfter} detik sebelum mencoba kembali.");
            });
        });

        View::composer(['components.sidebar-admin', 'layouts.admin'], function ($view): void {
            $pendingCount = app(CampOperationsService::class)->getPendingOrdersCount();
            $view->with('adminPendingOrdersCount', $pendingCount);
        });

        Mail::extend('resend_api', function (): ResendApiTransport {
            return new ResendApiTransport((string) config('services.resend.key', ''));
        });
    }
}
