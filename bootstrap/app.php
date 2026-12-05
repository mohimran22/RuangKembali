<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
                    'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
                    'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
                    'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
                    'activerole'  => \App\Http\Middleware\ActiveRoleMiddleware::class,
                    'noindex' => \App\Http\Middleware\NoIndex::class,
                    'active.permission' => \App\Http\Middleware\ActivePermission::class,
                    'active.role'       => \App\Http\Middleware\ActiveRoleIs::class,
                ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->render(function (\Throwable $e, $request) {
            $status = match (true) {
                $e instanceof HttpExceptionInterface    => $e->getStatusCode(),
                $e instanceof AuthorizationException    => 403,
                default                                 => null,
            };

            if (in_array($status, [403, 429], true)) {
                Log::warning("HTTP {$status}", [
                    'url'     => $request->fullUrl(),
                    'method'  => $request->method(),
                    'user_id' => optional($request->user())->id,
                    'ip'      => $request->ip(),
                    'message' => $e->getMessage(),
                ]);
            }

            return null;   // penanganan dan tampilan bawaan tetap berjalan
        });

    })
    ->create();
