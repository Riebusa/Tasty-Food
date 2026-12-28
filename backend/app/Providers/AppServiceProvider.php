<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // API publik: 60 permintaan per menit per IP
        RateLimiter::for('api-publik', fn (Request $request) => Limit::perMinute(60)->by($request->ip()));

        // Kirim pesan kontak: 5 per menit per IP
        RateLimiter::for('api-kontak', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        // Login admin: 5 percobaan per menit per kombinasi email dan IP
        RateLimiter::for('api-login', fn (Request $request) => Limit::perMinute(5)
            ->by(Str::lower((string) $request->input('email')).'|'.$request->ip()));

        // Endpoint admin: 120 permintaan per menit per akun
        RateLimiter::for('api-admin', fn (Request $request) => Limit::perMinute(120)
            ->by($request->user()?->getAuthIdentifier() ?: $request->ip()));
    }
}