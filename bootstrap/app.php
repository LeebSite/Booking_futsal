<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\LogActivity;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Log aktivitas user untuk request mutasi (POST/PUT/PATCH/DELETE).
        // Middleware ini sudah ada tapi belum pernah didaftarkan.
        $middleware->append(LogActivity::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
