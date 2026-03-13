<?php

use App\Http\Middleware\{AdminMiddleware, Authenticated, RedirectIfAuthenticated, ErpMiddleware};
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'erp' => ErpMiddleware::class,
            'auth' => Authenticated::class,
            'guest' => RedirectIfAuthenticated::class,
            'auth.guard' => \App\Http\Middleware\EnsureCorrectGuard::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'api/*',
         ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
          $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->is('api/*')) {

                if ($e instanceof ValidationException) {
                    return response()->json(['errors' => $e->errors()], 422);
                }

            }
        });
    })->create();
