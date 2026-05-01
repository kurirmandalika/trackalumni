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
    ->withMiddleware(function (Middleware $middleware) {
        // Railway terminates HTTPS at its proxy, so Laravel must trust the
        // forwarded protocol/host headers before generating route URLs.
        $middleware->trustProxies(at: '*');

        // Alias middleware custom
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // Kalau guest akses halaman protected → redirect ke '/'
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Kalau sudah login akses halaman guest (/) → redirect ke dashboard
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
