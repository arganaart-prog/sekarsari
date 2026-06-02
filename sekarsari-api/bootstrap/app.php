<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withCommands([
        __DIR__.'/../app/Console/Commands',
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $trustedProxies = env('TRUSTED_PROXIES');
        if ($trustedProxies !== null && $trustedProxies !== '') {
            $middleware->trustProxies(
                at: $trustedProxies === '*' ? '*' : array_map('trim', explode(',', $trustedProxies))
            );
        }

        $middleware->append(\App\Http\Middleware\XRequestIdMiddleware::class);
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        $middleware->api(prepend: [
            \Illuminate\Http\Middleware\HandleCors::class,
        ]);

        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'allowed.origin' => \App\Http\Middleware\EnsureAllowedOrigin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, Request $request) {
            if (!$request->is('api/*')) {
                return null;
            }

            $traceId = (string) ($request->attributes->get('request_id')
                ?? $request->header('X-Request-Id', ''));

            if ($e instanceof ValidationException) {
                return response()->json([
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'Data yang dikirim tidak valid.',
                    'errors' => $e->errors(),
                    'trace_id' => $traceId,
                ], 422)->header('X-Request-Id', $traceId);
            }

            $status = $e instanceof HttpExceptionInterface
                ? $e->getStatusCode()
                : 500;

            $isProduction = app()->environment('production');

            return response()->json([
                'code' => $status >= 500 ? 'INTERNAL_SERVER_ERROR' : 'REQUEST_ERROR',
                'message' => $isProduction
                    ? ($status >= 500 ? 'Terjadi gangguan pada server.' : ($e->getMessage() ?: 'Permintaan tidak dapat diproses.'))
                    : $e->getMessage(),
                'errors' => [],
                'trace_id' => $traceId,
            ], $status)->header('X-Request-Id', $traceId);
        });
    })->create();
