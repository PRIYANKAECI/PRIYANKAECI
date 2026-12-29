<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
       // health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'session.check' => \App\Http\Middleware\SessionHandling::class,
            'session.owner' => \App\Http\Middleware\VerifySessionOwnership::class,
            'cors' => \App\Http\Middleware\Cors::class,
            'revalidate' => \App\Http\Middleware\RevalidateBackHistory::class,
            'block.urls' => \App\Http\Middleware\BlockUrls::class,
            'filter.xss' => \App\Http\Middleware\XSS::class,
            'atomic.lock' => \App\Http\Middleware\AtomicLockMiddleware::class,
            'nonce.csp' => \App\Http\Middleware\AddNonceAndCSP::class,
            'iawc.check' => \App\Http\Middleware\IndiaAWebCentreCheck::class,
            'trusted.hosts' => \App\Http\Middleware\TrustHosts::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
