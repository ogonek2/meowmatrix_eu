<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Readable by public JS for GA gating (must stay plaintext)
        $middleware->encryptCookies(except: [
            'mm_cookie_consent',
        ]);

        $middleware->append([
            \App\Http\Middleware\ConfigureHostUrls::class,
            \App\Http\Middleware\ForceHttpsAndCanonicalHost::class,
            \App\Http\Middleware\ApplyPathRedirects::class,
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\SecurityHeaders::class,
        ]);

        $middleware->redirectGuestsTo(function () {
            if (\App\Support\Host::cmsConfigured() && ! \App\Support\Host::isCmsRequest()) {
                return \App\Support\Host::cmsUrl('/login');
            }

            return route('admin.login');
        });
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));

        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
