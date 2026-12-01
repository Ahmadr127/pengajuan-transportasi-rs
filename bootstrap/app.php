<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Aplikasi berjalan di balik reverse proxy / CDN yang menghentikan TLS.
        // Percayai header X-Forwarded-* agar Laravel mengenali request sebagai HTTPS.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO
                | Request::HEADER_X_FORWARDED_PREFIX,
        );

        $middleware->alias([
            'permission' => \App\Http\Middleware\PermissionMiddleware::class,
        ]);
        $middleware->appendToGroup('api', \App\Http\Middleware\LogApiRequests::class);
        $middleware->appendToGroup('api', \App\Http\Middleware\AuditRequestMiddleware::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\AuditRequestMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
