<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',          // if you have web routes
        commands: __DIR__.'/../routes/console.php',
        health: '/up',                              // health check endpoint
        api: __DIR__.'/../routes/gateway.php'       // <--- add your API Gateway routes here
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register global middleware here if needed
        // Example: $middleware->add(\App\Http\Middleware\CorsMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Customize exception handling if needed
    })
    ->create();
