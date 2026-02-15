<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
        // the need to go to  sanctum/csrf-cookie to get a "handshake" usually with insomia
        // stateful == long term memory
        $middleware->alias([
            'team.context' => \App\Http\Middleware\SetTeamContext::class,
        ]);

        // Manually configure CORS settings to allow credentials and your specific origin
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);

        // Force the CORS configuration
        $middleware->append(\Illuminate\Http\Middleware\HandleCors::class);

        $middleware->alias([
            'team.context' => \App\Http\Middleware\SetTeamContext::class,
        ]);

    })
    // ->withMiddleware(function (Middleware $middleware): void {
    //     $middleware->alias([
    //         'admin' => \App\Http\Middleware\CheckAdmin::class,
    //     ]);
    // })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
