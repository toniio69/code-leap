<?php

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../vendor/laravel/sanctum/src'));
foreach ($it as $f) {
    if ($f->isFile() && $f->getExtension() === 'php') {
        require_once $f->getPathname();
    }
}

use App\Http\Middleware\ContentSecurityPolicy;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\ThrottleRequests;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            ContentSecurityPolicy::class,
        ]);

        $middleware->preventRequestForgery(except: [
            'paystack/webhook',
        ]);

        $middleware->alias([
            'auth' => Authenticate::class,
            'role' => RoleMiddleware::class,
            'admin' => EnsureUserIsAdmin::class,
            'instructor' => RoleMiddleware::class.':instructor',
            'student' => RoleMiddleware::class.':student',
            'verified' => EnsureEmailIsVerified::class,
            'password.confirm' => RequirePassword::class,
            'throttle' => ThrottleRequests::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
