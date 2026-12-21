<?php

use App\Console\Commands\ImportKibBAssets;
use App\Console\Commands\SetupUmpegAccounts;
use App\Http\Middleware\EnsureUmpegAdmin;
use App\Http\Middleware\EnsureUmpegRole;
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
        ImportKibBAssets::class,
        SetupUmpegAccounts::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'umpeg.admin' => EnsureUmpegAdmin::class,
            'umpeg.role' => EnsureUmpegRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
