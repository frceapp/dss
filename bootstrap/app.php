<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->report(function (\Throwable $e): void {
            if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL')) {
                error_log(sprintf('[VERCEL_EX] %s: %s @ %s:%d', $e::class, $e->getMessage(), $e->getFile(), $e->getLine()));
            }
        });
    })->create();

if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL')) {
    $vercelStorage = '/tmp/storage';

    foreach ([
        $vercelStorage.'/framework/cache/data',
        $vercelStorage.'/framework/sessions',
        $vercelStorage.'/framework/views',
        $vercelStorage.'/logs',
    ] as $directory) {
        if (! is_dir($directory)) {
            @mkdir($directory, 0777, true);
        }
    }

    $app->useStoragePath($vercelStorage);
}

return $app;
