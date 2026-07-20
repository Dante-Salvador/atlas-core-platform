<?php

use App\Console\Commands\AtlasRebuildDatabaseCommand;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        AtlasRebuildDatabaseCommand::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        // The web middleware group supplied by Laravel is sufficient for the
        // Blade session flow. Screen-specific middleware is added by routes.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
