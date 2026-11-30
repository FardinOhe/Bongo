<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

/*
 * Windows + OneDrive fix: OneDrive marks synced folders as "ReadOnly", which PHP on
 * Windows reports as not writable, so Laravel refuses to write bootstrap/cache.
 * In that case, keep Laravel's small cache files in the system temp folder instead.
 * (Laravel treats only paths starting with "\" or "/" as absolute, so the drive letter is dropped.)
 */
if (PHP_OS_FAMILY === 'Windows' && ! is_writable(__DIR__.'/cache')) {
    $cacheDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'wws-agent-partner-cache';
    if (! is_dir($cacheDir)) {
        @mkdir($cacheDir, 0777, true);
    }
    $cacheDir = preg_replace('/^[A-Za-z]:/', '', $cacheDir);

    foreach ([
        'APP_PACKAGES_CACHE' => 'packages.php',
        'APP_SERVICES_CACHE' => 'services.php',
        'APP_CONFIG_CACHE' => 'config.php',
        'APP_ROUTES_CACHE' => 'routes-v7.php',
        'APP_EVENTS_CACHE' => 'events.php',
    ] as $key => $file) {
        if (getenv($key) === false) {
            $value = $cacheDir.'\\'.$file;
            putenv("{$key}={$value}");
            $_ENV[$key] = $_SERVER[$key] = $value;
        }
    }
}

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Admin panel
        $middleware->alias(['admin' => \App\Http\Middleware\EnsureAdmin::class]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
